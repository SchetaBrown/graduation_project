<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Resources\Olympiad\OlympiadApplicationResource;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadDirection;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OlympiadController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $olympiad_query = Olympiad::with(['direction']);

        $olympiads = $olympiad_query->filter($request->all())->orderBy('status')->paginate(12)->withQueryString();
        $directions = OlympiadDirection::get();
        $statuses = Olympiad::getStatuses();
        $filters = $request->all();

        return Inertia::render('HomePage', compact(['olympiads', 'directions', 'statuses', 'filters']));
    }

    public function show(string $olympiad)
    {
        $olympiad_data = Olympiad::with(['direction', 'news', 'participantTypes'])
            ->where('slug', $olympiad)
            ->firstOrFail();

        $applications = OlympiadApplicationResource::collection(
            OlympiadApplication::with(['educationManager', 'participantEducationSchool', 'participantEducationDirection'])
                ->where('olympiad_id', $olympiad_data->id)
                ->where('status', Status::APPROVED)
                ->get()
        );

        $application_status = null;

        if (auth()->check() && auth()->user()->participant) {
            $participant = auth()->user()->participant;

            $latestApplication = OlympiadApplication::where('participant_id', $participant->id)
                ->where('olympiad_id', $olympiad_data->id)
                ->latest('id')
                ->first();

            $application_status = $latestApplication?->status;
        }

        return Inertia::render('olympiad/ShowPage', [
            'olympiad' => $olympiad_data,
            'application_status' => $application_status,
            'applications' => $applications,
        ]);
    }
}
