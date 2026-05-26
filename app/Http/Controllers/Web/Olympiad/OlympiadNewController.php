<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Http\Controllers\Controller;
use App\Models\OlympiadNew;
use Inertia\Inertia;

class OlympiadNewController extends Controller
{
    public function show(string $olympiad, string $new)
    {
        $current_new = OlympiadNew::with(['olympiad'])->whereSlug($new)->first();
        $olympiad_news = OlympiadNew::whereHas('olympiad', function ($q) use ($olympiad) {
            $q->whereSlug($olympiad);
        })->get();

        return Inertia::render('olympiad/new/ShowPage', [
            'current_new' => $current_new,
            'news' => $olympiad_news,
        ]);
    }

    public function store() {

    }

    public function update() {

    }

    public function destroy() {
        
    }
}
