<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\Application\UpdateOlympiadApplicationScoreRequest;
use App\Http\Resources\Olympiad\OlympiadApplicationResource;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use Exception;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OlympiadResultController extends Controller
{
    public function index(string $olympiad)
    {
        $current_olympiad = Olympiad::where('slug', $olympiad)->first();
        $applications = OlympiadApplicationResource::collection(OlympiadApplication::with(['educationManager', 'participantEducationSchool'])->where('olympiad_id', $current_olympiad->id)->orderByDesc('qualification_score')->get());

        return Inertia::render('olympiad/result/IndexPage', [
            'applications' => $applications,
            'olympiad' => $current_olympiad,
        ]);
    }

    public function edit(string $olympiad)
    {
        $current_olympiad = Olympiad::where('slug', $olympiad)->first();
        $applications = OlympiadApplicationResource::collection(OlympiadApplication::with(['educationManager', 'participantEducationSchool'])->where('olympiad_id', $current_olympiad->id)->orderByDesc('qualification_score')->get());

        return Inertia::render('olympiad/result/EditPage', [
            'applications' => $applications,
            'olympiad' => $current_olympiad
        ]);
    }

    public function update(UpdateOlympiadApplicationScoreRequest $request, string $olympiad)
    {
        try {
            DB::beginTransaction();

            $olympiadId = Olympiad::where('slug', $olympiad)->value('id');
            if (!$olympiadId) {
                return back()->with('error', 'Олимпиада не найдена.');
            }

            $scoresData = $request->validated()['scores'];
            $ids = collect($scoresData)->pluck('id');

            $validCount = OlympiadApplication::where('olympiad_id', $olympiadId)
                ->whereIn('id', $ids)
                ->count();

            if ($validCount !== $ids->count()) {
                return back()->with('error', 'Некоторые заявки не принадлежат данной олимпиаде.');
            }

            foreach ($scoresData as $item) {
                DB::table('olympiad_applications')
                    ->where('id', $item['id'])
                    ->update([
                        'qualification_score' => $item['qualification_score'],
                        'updated_at' => now(),
                    ]);
            }

            DB::commit();
            return back()->with('success', 'Баллы успешно сохранены.');

        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка при сохранении баллов.');
        }
    }
}
