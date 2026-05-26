<?php

namespace App\Http\Controllers\Web\Olympiad;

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
        $olympiads = Olympiad::with(['direction'])->filter($request->all())->paginate(12)->withQueryString();
        $directions = OlympiadDirection::get();
        $statuses = Olympiad::getStatuses();
        $filters = $request->all();

        return Inertia::render('HomePage', compact(['olympiads', 'directions', 'statuses', 'filters']));
    }

    public function show(string $olympiad)
    {
        $olympiad_data = Olympiad::with(['direction', 'news', 'participantTypes'])->where('slug', $olympiad)->first();
        $applications = OlympiadApplicationResource::collection(OlympiadApplication::with(['educationManager', 'participantEducationSchool', 'participantEducationDirection'])->where('olympiad_id', $olympiad_data->id)->get());
        $application_status = null;

        $participant = auth()->user()->participant ?? null;
        if (auth()->check() && $participant) {
            $application_status = OlympiadApplication::where('participant_id', $participant->id)
                ->where('olympiad_id', $olympiad_data->id)->first()->status ?? null;
        }

        return Inertia::render('olympiad/ShowPage', [
            'olympiad' => $olympiad_data,
            'application_status' => $application_status,
            'applications' => $applications
        ]);
    }
}
