<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Auth\Register\StoreEducationManagerRequest;
use App\Http\Requests\Store\Auth\Register\StoreParticipantRequest;
use App\Http\Resources\Education\EducationSchoolResource;
use App\Models\EducationManager;
use App\Models\EducationSchool;
use App\Models\Participant;
use App\Models\Role;
use App\Models\User;
use Auth;
use Exception;
use Illuminate\Auth\Events\Registered;
use Inertia\Inertia;

class RegisterController extends Controller
{
    public function create()
    {
        $education_schools = EducationSchoolResource::collection(EducationSchool::with(['directions'])->get());
        return Inertia::render('auth/RegisterPage', [
            'schools' => $education_schools
        ]);
    }

    public function storeManager(StoreEducationManagerRequest $request)
    {
        $role = Role::where('slug', $request->role)->first();
        try {
            $user = User::create([
                'surname' => $request->surname,
                'name' => $request->name,
                'patronymic' => $request->patronymic,
                'email' => $request->email,
                'password' => $request->password,
                'phone' => $request->phone,
                'role_id' => $role->id
            ]);

            EducationManager::create([
                'is_verified_by_admin' => false,
                'user_id' => $user->id,
                'education_school_id' => $request->education_school_id,
            ]);

            return redirect()->route('index')->with('success', 'Ваша заявка отправлена на рассмотрение администратору.');
        } catch (Exception $e) {
            return back()->with('error', 'Не удалось выполнить регистрацию, попробуйте позже.');
        }
    }

    public function storeParticipant(StoreParticipantRequest $request)
    {
        $role = Role::where('slug', $request->role)->first();
        try {
            $user = User::create([
                'surname' => $request->surname,
                'name' => $request->name,
                'patronymic' => $request->patronymic,
                'email' => $request->email,
                'password' => $request->password,
                'phone' => $request->phone,
                'role_id' => $role->id
            ]);

            Participant::create([
                'birth_date' => $request->birth_date,
                'course' => $request->course,
                'user_id' => $user->id,
                'education_school_id' => $request->education_school_id,
                'education_direction_id' => $request->education_direction_id,
            ]);

            event(new Registered($user));

            Auth::login($user);

            return redirect()->route('index');
        } catch (Exception $e) {
            dd($e->getMessage());
            return back()->with('error', 'Не удалось выполнить регистрацию, попробуйте позже.');
        }
    }
}
