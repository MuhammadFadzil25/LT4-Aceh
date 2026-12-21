<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\NewsPost;

class BeritaController extends Controller
{
    public function index()
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $newsPosts = NewsPost::with('competition')
            ->where('event_id', $activeEvent->id)
            ->orderByDesc('published_at')
            ->get();

        $categories = $newsPosts->pluck('category')->unique()->values()->all();

        return view('publik.berita', [
            'activeEvent' => $activeEvent,
            'newsPosts' => $newsPosts,
            'categories' => $categories,
            'publicNotice' => $activeEvent->publicNoticeFor('berita', $newsPosts->isEmpty()),
        ]);
    }
}
