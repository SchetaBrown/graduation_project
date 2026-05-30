<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Olympiad\StoreOlympiadApplicationRequest;
use App\Models\EducationManager;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadGroup;
use App\Models\Participant;
use App\Services\PdfDocumentService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OlympiadApplicationController extends Controller
{
    public function show()
    {
        $applications = OlympiadApplication::with(['olympiad', 'olympiadApplicationDocuments', 'olympiadApplicationDocuments.document'])->where('participant_id', auth()->user()->participant->id ?? null)->paginate(20);
        return Inertia::render('profile/OlympiadApplicationPage', [
            'applications' => $applications
        ]);
    }
    public function create(string $olympiad)
    {
        $olympiad = Olympiad::with(['direction'])->whereSlug($olympiad)->first();
        $participant = Participant::with(['user', 'educationSchool', 'educationDirection'])->whereHas('user', function ($q) {
            $q->where('email', auth()->user()->email);
        })->first();

        $education_managers = $participant
            ? EducationManager::where('education_school_id', $participant->education_school_id)
                ->where('is_verified_by_admin', true)
                ->get()
                ->map(function ($manager) {
                    $user = $manager->user;
                    return [
                        'id' => $manager->id,
                        'full_name' => "{$user->fullName} ({$user->login})",
                    ];
                })
            : collect();

        return Inertia::render('olympiad/register/CreatePage', compact(['education_managers', 'olympiad', 'participant']));
    }

    public function store(StoreOlympiadApplicationRequest $request, string $olympiad)
    {
        $participant = Participant::findOrFail($request->participant_id);
        $current_olympiad = Olympiad::where('slug', $olympiad)->firstOrFail();

        $pdf_service = app(PdfDocumentService::class);

        try {
            if (Carbon::now()->greaterThan($current_olympiad->reg_end)) {
                throw new Exception('Регистрация на эту олимпиаду завершена.');
            }

            $existingApplication = OlympiadApplication::where('participant_id', $request->participant_id)
                ->where('olympiad_id', $current_olympiad->id)
                ->first();


            if ($existingApplication && $existingApplication->status !== 'rejected') {
                throw new Exception('Заявка на эту олимпиаду уже была подана ранее.');
            }

            DB::beginTransaction();


            $group = OlympiadGroup::where('olympiad_id', $current_olympiad->id)->where('education_manager_id', $request->education_manager_id)->first();


            $olympiad_application = OlympiadApplication::create([
                'olympiad_group_id' => $group->id,
                'participant_full_name' => $participant->user->getFullNameAttribute(),
                'participant_course' => $participant->course,
                'participant_education_school_id' => $participant->education_school_id,
                'participant_education_direction_id' => $participant->education_direction_id,
                'participant_id' => $participant->id,
                'olympiad_id' => $current_olympiad->id,
                'education_manager_id' => $request->education_manager_id,
                'qualification_score' => $request->qualification_score ?? 0,
                'contest_status' => $request->contest_status ?? Status::IN_CONTEST,
                'status' => Status::PENDING_EDUCATION_MANAGER,
            ]);

            $pdf_service->generateParticipantApplication($olympiad_application);
            $pdf_service->generateConsentParticipant($participant, $olympiad_application);

            DB::commit();

            return redirect()->route('olympiads.show', ['olympiad' => $current_olympiad->slug])
                ->with('success', 'Ваша заявка направлена на рассмотрение руководителю');
        } catch (Exception $e) {
            dd($e->getMessage());
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}
