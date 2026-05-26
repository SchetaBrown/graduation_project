<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\OlympiadApplication;
use App\Models\Participant;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $participant_count = Participant::count();
        $application_count = OlympiadApplication::count();
        return Inertia::render('admin/DashboardPage', [
            'participant_count' => $participant_count,
            'application_count' => $application_count
        ]);
    }
}
