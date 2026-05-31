<?php

namespace App\Http\Controllers\Web\Admin\Education;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Education\StoreEducationSchoolRequest;
use App\Http\Requests\Update\Education\UpdateEducationSchoolRequest;
use App\Http\Resources\Education\EducationDirectionResource;
use App\Models\EducationDirection;
use App\Models\EducationSchool;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminEducationSchoolController extends Controller
{
    public function index(Request $request)
    {
        $schools = EducationSchool::filter($request->all())->paginate(20)->withQueryString();
        $directions = EducationDirectionResource::collection(EducationDirection::get());

        return Inertia::render('admin/education/school/IndexPage', [
            'schools' => $schools,
            'directions' => $directions,
        ]);
    }

    public function create()
    {
        $directions = EducationDirectionResource::collection(EducationDirection::orderBy('name')->get());

        return Inertia::render('admin/education/school/CreatePage', [
            'directions' => $directions,
        ]);
    }

    public function store(StoreEducationSchoolRequest $request)
    {
        $school = EducationSchool::create($request->validated());

        if ($request->has('direction_ids')) {
            $school->directions()->sync($request->direction_ids);
        }

        return redirect()
            ->route('admin.education-schools.index')
            ->with('success', 'Учебное заведение создано.');
    }

    public function edit(EducationSchool $school)
    {
        $school->load('directions');
        $directions = EducationDirectionResource::collection(EducationDirection::orderBy('name')->get());
        $selectedDirections = $school->directions;

        return Inertia::render('admin/education/school/EditPage', [
            'school' => $school,
            'directions' => $directions,
            'selectedDirections' => $selectedDirections,
        ]);
    }

    public function update(UpdateEducationSchoolRequest $request, EducationSchool $school)
    {
        $school->update($request->validated());


        if ($request->has('direction_ids')) {
            $school->directions()->sync($request->direction_ids);
        }

        return redirect()
            ->route('admin.education-schools.index')
            ->with('success', 'Данные обновлены.');
    }

    public function destroy(EducationSchool $school)
    {
        if ($school->participants()->exists()) {
            return back()->with('error', 'Невозможно удалить: есть привязанные участники.');
        }

        $school->delete();

        return redirect()
            ->route('admin.education-schools.index')
            ->with('success', 'Учебное заведение удалено.');
    }
}
