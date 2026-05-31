<?php

namespace App\Http\Middleware;

use App\Http\Resources\User\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $auth_status = Auth::check();

        $user_info = $auth_status ? auth()->user()->load(['role']) : null;

        return [
            ...parent::share($request),
            'csrf_token' => csrf_token(),
            'is_auth' => $auth_status ? [
                'user_role' => $user_info->role->name,
                'user_info' => new UserResource($user_info),
            ] : null,
            'flash' => [
                'success' => fn() => $request->session()->get('success'),
                'error' => fn() => $request->session()->get('error'),
                'warning' => fn() => $request->session()->get('warning'),
                'info' => fn() => $request->session()->get('info'),
                'message' => fn() => $request->session()->get('message'),
            ],
        ];
    }
}
