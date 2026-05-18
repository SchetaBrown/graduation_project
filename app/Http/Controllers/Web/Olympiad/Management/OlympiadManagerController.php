<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Http\Controllers\Controller;
use App\Models\Olympiad;
use App\Models\OlympiadGroup;
use Inertia\Inertia;

class OlympiadManagerController extends Controller
{
    public function show(string $olympiad)
    {
        $current_olympiad = Olympiad::whereSlug($olympiad)->first();
        $groups = OlympiadGroup::with([
            'manager',
            'manager.educationSchool',
            'manager.user',
            'participants.user',
            'participants.educationSchool',
            'participants.applications.olympiadApplicationDocuments.document',
            'consentDocument',
            'applicationDocument',
        ])
            ->where('olympiad_id', $current_olympiad->id)
            ->whereHas('participants.applications', fn($q) => $q->where('olympiad_id', $current_olympiad->id))
            ->get();

        return Inertia::render('olympiad/management/olympiad-manager/ShowPage', [
            'groups' => $groups,
            'olympiad' => $current_olympiad,
        ]);
    }

    public function update()
    {

    }
}
