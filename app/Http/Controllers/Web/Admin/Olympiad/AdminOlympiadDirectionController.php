<?php

namespace App\Http\Controllers\Web\Admin\Olympiad;

use App\Http\Controllers\Controller;
use App\Models\OlympiadDirection;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminOlympiadDirectionController extends Controller
{
    public function index(Request $request)
    {
        $directions = OlympiadDirection::filter($request->all())->paginate(20);

        return Inertia::render('admin/olympiad/direction/IndexPage', [
            'directions' => $directions
        ]);
    }
}
