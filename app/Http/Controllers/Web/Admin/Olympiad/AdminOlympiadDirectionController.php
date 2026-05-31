<?php

namespace App\Http\Controllers\Web\Admin\Olympiad;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Olympiad\StoreOlympiadDirectionRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadDirectionRequest;
use App\Models\OlympiadDirection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

    public function store(StoreOlympiadDirectionRequest $request)
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['name']);

        OlympiadDirection::create($validated);

        return redirect()
            ->route('admin.olympiad-directions.index')
            ->with('success', 'Направление олимпиады создано.');
    }

    public function update(UpdateOlympiadDirectionRequest $request, OlympiadDirection $direction)
    {
        $direction->update($request->validated());

        return redirect()
            ->route('admin.olympiad-directions.index')
            ->with('success', 'Направление олимпиады обновлено.');
    }

    public function destroy(OlympiadDirection $direction)
    {
        if ($direction->olympiads()->exists()) {
            dd(1);
            return back()->with('error', 'Невозможно удалить: направление используется в активных олимпиадах.');
        }

        $direction->delete();

        return redirect()
            ->route('admin.olympiad-directions.index')
            ->with('success', 'Направление удалено.');
    }
}
