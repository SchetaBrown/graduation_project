<?php

namespace App\Http\Middleware\Role;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ParticipantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if ($user->isParticipant() || $user->isEducationManager() || $user->isOlympiadManager() || $user->isAdmin()) {
            return $next($request);
        }

        return back()->with('warning', 'Повысьте уровень доступа');
    }
}
