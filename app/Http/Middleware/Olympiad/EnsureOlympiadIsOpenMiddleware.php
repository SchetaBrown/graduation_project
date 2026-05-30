<?php

namespace App\Http\Middleware\Olympiad;

use App\Enums\Status;
use App\Models\Olympiad;
use Closure;
use Illuminate\Http\Request;

class EnsureOlympiadIsOpenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $slug = $request->route('olympiad') ?? $request->query('olympiad');

        if (!$slug) {
            return abort(400, 'Параметр олимпиады не указан.');
        }

        $olympiad = Olympiad::whereSlug($slug)->first();
        if (!$olympiad) {
            return abort(404, 'Олимпиада не найдена.');
        }

        $blockedStatuses = [Status::COMPLETED, Status::REGISTER_CLOSED];

        if (in_array($olympiad->status, $blockedStatuses, true)) {
            return abort(403, 'Регистрация закрыта или олимпиада завершена. Изменение заявок невозможно.');
        }

        return $next($request);
    }
}
