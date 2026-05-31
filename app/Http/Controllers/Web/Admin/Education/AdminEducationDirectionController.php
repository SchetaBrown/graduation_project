<?php

namespace App\Http\Controllers\Web\Admin\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Education\StoreEducationDirectionRequest;
use App\Http\Requests\Update\Education\UpdateEducationDirectionRequest;
use App\Models\EducationDirection;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminEducationDirectionController extends Controller
{
    public function index(Request $request)
    {
        $directions = EducationDirection::filter($request->only(['search', 'code', 'sort']))
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/education/direction/IndexPage', [
            'directions' => $directions,
            'filters' => $request->only(['search', 'code', 'sort']),
        ]);
    }

    public function store(StoreEducationDirectionRequest $request)
    {
        EducationDirection::create($request->validated());

        return back()
            ->with('success', 'Направление успешно создано.');
    }

    public function update(UpdateEducationDirectionRequest $request, EducationDirection $direction)
    {
        $direction->update($request->validated());

        return back()
            ->with('success', 'Направление успешно обновлено.');
    }

    public function destroy(EducationDirection $direction)
    {
        $hasParticipants = $direction->participants()->exists();
        $hasSchools = $direction->schools()->exists();

        if ($hasParticipants || $hasSchools) {
            return back()->with('error', 'Невозможно удалить: направление используется участниками или учебными заведениями.');
        }

        $direction->delete();

        return back()
            ->with('success', 'Направление удалено.');
    }
}
