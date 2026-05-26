<?php

namespace App\Http\Controllers\Web\Admin\Olympiad;

use App\Http\Controllers\Controller;
use App\Models\Olympiad;
use App\Models\OlympiadDirection;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminOlympiadController extends Controller
{
    public function index(Request $request)
    {
        $olympiads = Olympiad::with(['direction'])->filter($request->all())->paginate(20);
        $directions = OlympiadDirection::get();
        $statuses = Olympiad::getStatuses();

        return Inertia::render('admin/olympiad/IndexPage', [
            'olympiads' => $olympiads,
            'directions' => $directions,
            'statuses' => $statuses,
        ]);
    }
}
