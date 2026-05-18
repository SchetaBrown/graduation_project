<?php

namespace App\Http\Middleware\Role;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->user()->isAdmin()) {
            return $next($request);
        }

        return back()->with('warning', 'Повысьте уровень доступа');
    }
}
