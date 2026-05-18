<?php

namespace App\Http\Middleware\Role;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EducationManagerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if ($user->isEducationManager() || $user->isOlympiadManager() || $user->isAdmin()) {
            return $next($request);
        }

        return back()->with('warning', 'Повысьте уровень доступа до Руководителя УЗ');
    }
}
