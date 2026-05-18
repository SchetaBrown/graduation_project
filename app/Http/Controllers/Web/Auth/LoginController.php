<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Auth\Login\StoreLoginUserRequest;
use App\Models\EducationManager;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{
    public function create()
    {
        return Inertia::render('auth/LoginPage');
    }

    public function store(StoreLoginUserRequest $request)
    {
        try {

            if (!Auth::attempt($request->only(['email', 'password']))) {
                return redirect()->back()
                    ->with('error', 'Неверный email или пароль');
            }

            $user = User::where('email', $request->email)->first();

            if ($user->isEducationManager()) {
                $manager = EducationManager::where('user_id', $user->id)->first();

                if (!$manager || !$manager->is_verified_by_admin) {
                    Auth::logout();
                    return redirect()->back()
                        ->with('info', 'Ваша заявка в рассмотрении');
                }
            }

            return redirect()->intended();
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Возникла ошибка, попробуйте позже');
        }
    }

    public function destroy()
    {
        Auth::logout();

        return redirect()->route('index');
    }
}
