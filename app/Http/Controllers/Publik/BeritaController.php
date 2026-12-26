<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\Kwarcab;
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
        $kwarcabsCount = Kwarcab::count();
        $competitionsCount = Competition::where('event_id', $activeEvent->id)->count();

        $startAt = $activeEvent->start_date?->copy()->timezone('Asia/Jakarta');
        $endAt = $activeEvent->end_date?->copy()->timezone('Asia/Jakarta');
        $eventYear = $startAt ? $startAt->format('Y') : now('Asia/Jakarta')->format('Y');

        $compEndAt = $startAt
            ? (($endAt && $startAt->diffInDays($endAt) >= 4) ? $startAt->copy()->addDays(3) : ($endAt ?? $startAt->copy()->addDays(3)))
            : null;

        $eventDateRange = ($startAt && $compEndAt)
            ? ($startAt->month === $compEndAt->month && $startAt->year === $compEndAt->year
                ? $startAt->day.'–'.$compEndAt->day.' '.$startAt->translatedFormat('F Y')
                : $startAt->translatedFormat('d M').' – '.$compEndAt->translatedFormat('d M Y'))
            : '4–7 April '.$eventYear;

        return view('publik.berita', [
            'activeEvent' => $activeEvent,
            'newsPosts' => $newsPosts,
            'categories' => $categories,
            'eventYear' => $eventYear,
            'eventDateRange' => $eventDateRange,
            'stats' => [
                'kwarcabs_count' => $kwarcabsCount,
                'competitions_count' => $competitionsCount,
            ],
            'publicNotice' => $activeEvent->publicNoticeFor('berita', $newsPosts->isEmpty()),
        ]);
    }
}
