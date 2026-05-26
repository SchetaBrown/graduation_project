<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Olympiad\StoreOlympiadNewRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadNewRequest;
use App\Models\Olympiad;
use App\Models\OlympiadNew;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class OlympiadNewController extends Controller
{
    public function index(string $olympiad)
    {
        $news = OlympiadNew::whereHas('olympiad', function ($q) use ($olympiad) {
            $q->where('slug', $olympiad);
        })->paginate(20);
        $current_olympiad = Olympiad::whereSlug($olympiad)->first();

        return Inertia::render('olympiad/management/new/IndexPage', [
            'news' => $news,
            'olympiad' => $current_olympiad
        ]);
    }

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

    public function store(StoreOlympiadNewRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

            OlympiadNew::create([
                'title' => $data['title'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'publish_date' => now(),
                'olympiad_id' => $request->olympiad_id,
            ]);

            DB::commit();
            return back()->with('success', 'Новость успешно создана.');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ошибка при создании новости.');
        }
    }

    public function update(UpdateOlympiadNewRequest $request, string $olympiad, string $new)
    {
        $current_new = OlympiadNew::where('slug', $new)->first();
        try {
            DB::beginTransaction();

            $data = $request->validated();
            if ($data['title'] !== $current_new->title) {
                $data['slug'] = Str::slug($data['title']);
            }

            $current_new->update($data);

            DB::commit();
            return back()->with('success', 'Новость успешно обновлена.');

        } catch (Exception $e) {
            dd($e->getMessage());
            DB::rollBack();
            return back()->with('error', 'Ошибка при обновлении новости.');
        }
    }

    public function destroy(string $olympiad, string $new)
    {
        $current_new = OlympiadNew::where('slug', $new)->first();
        try {
            DB::beginTransaction();
            $current_new->delete();
            DB::commit();
            return back()->with('success', 'Новость успешно удалена.');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ошибка при удалении новости.');
        }
    }
}
