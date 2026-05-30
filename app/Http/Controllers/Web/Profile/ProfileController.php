<?php

namespace App\Http\Controllers\Web\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\User\UpdateUserPasswordRequest;
use App\Http\Resources\User\EducationManagerResource;
use App\Http\Resources\User\ParticipantResource;
use App\Http\Resources\User\UserResource;
use App\Models\EducationManager;
use App\Models\Participant;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function index()
    {
        $data = null;
        $user = auth()->user()->load(['role']);

        if ($user->isParticipant()) {
            $data = new ParticipantResource(Participant::with(['educationSchool', 'educationDirection', 'user', 'user.role'])->where('user_id', $user->id)->first());
        } elseif ($user->isEducationManager()) {
            $data = new EducationManagerResource(EducationManager::with(['educationSchool', 'user', 'user.role'])->where('user_id', $user->id)->first());
        } else {
            $data = new UserResource(User::with(['role'])->where('id', $user->id)->first());
        }

        return Inertia::render('profile/ProfilePage', [
            'user' => $data,
            'role' => $user->role->slug
        ]);
    }

    public function updatePassword(UpdateUserPasswordRequest $request)
    {
        try {
            $user = $request->user();

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return back()->with('success', 'Пароль успешно обновлён.');
        } catch (Exception $e) {
            return back()->with('error', 'Ошибка при обновлении пароля. Попробуйте позже.');
        }
    }
}
