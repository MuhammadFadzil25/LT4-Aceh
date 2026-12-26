<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Models\NewsPost;
use Carbon\Carbon;
use Illuminate\Http\Response;

class SeoPublikController extends Controller
{
    public function sitemap(): Response
    {
        $event = Event::where('is_active', true)->first();
        $fallbackDate = $this->formatDate($event?->updated_at ?? now('Asia/Jakarta'));

        $eventId = $event?->id;
        $competitionLastMod = $eventId
            ? $this->formatDate(Competition::where('event_id', $eventId)->max('updated_at'), $fallbackDate)
            : $fallbackDate;
        $scheduleLastMod = $eventId
            ? $this->formatDate(EventSchedule::where('event_id', $eventId)->max('updated_at'), $fallbackDate)
            : $fallbackDate;
        $newsLastMod = $eventId
            ? $this->formatDate(NewsPost::where('event_id', $eventId)->whereNotNull('published_at')->max('updated_at'), $fallbackDate)
            : $fallbackDate;

        $urls = [
            ['loc' => route('landing'), 'lastmod' => $fallbackDate, 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('perlombaan'), 'lastmod' => $competitionLastMod, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('pendaftaran'), 'lastmod' => $fallbackDate, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('jadwal'), 'lastmod' => $scheduleLastMod, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('berita'), 'lastmod' => $newsLastMod, 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => route('live-score'), 'lastmod' => $competitionLastMod, 'changefreq' => 'always', 'priority' => '0.9'],
            ['loc' => route('klasemen'), 'lastmod' => $competitionLastMod, 'changefreq' => 'hourly', 'priority' => '0.8'],
        ];

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
            $lines[] = '  <url>';
            $lines[] = '    <loc>'.$loc.'</loc>';
            $lines[] = '    <lastmod>'.$item['lastmod'].'</lastmod>';
            $lines[] = '    <changefreq>'.$item['changefreq'].'</changefreq>';
            $lines[] = '    <priority>'.$item['priority'].'</priority>';
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function llms(): Response
    {
        $event = Event::where('is_active', true)->first();
        $eventName = (string) ($event?->name ?: 'Lomba Tingkat IV (LT-IV) Pramuka Penggalang Aceh');
        $location = (string) ($event?->location ?: 'Seulawah Scout Camp, Pidie, Aceh');
        $startAt = $event?->start_date?->copy()->timezone('Asia/Jakarta');
        $endAt = $event?->end_date?->copy()->timezone('Asia/Jakarta');
        $dateText = ($startAt && $endAt)
            ? $startAt->translatedFormat('d F Y').' – '.$endAt->translatedFormat('d F Y')
            : 'Jadwal resmi diumumkan pada halaman Jadwal';

        $content = implode("\n", [
            '# '.$eventName,
            '',
            '> Portal resmi Lomba Tingkat IV (LT-IV) Pramuka Penggalang Kwartir Daerah Gerakan Pramuka Aceh.',
            '',
            '- Penyelenggara: Kwartir Daerah Gerakan Pramuka Aceh (https://pramukaaceh.id)',
            '- Lokasi: '.$location,
            '- Pelaksanaan: '.$dateText,
            '- Format Regu: 8 peserta per regu (6 Inti termasuk PINRU + 2 Cadangan)',
            '',
            '## Halaman Resmi',
            '',
            '- [Beranda]('.route('landing').'): Ringkasan resmi kegiatan, hitung mundur, informasi lokasi, berita terbaru, dan studio twibbon.',
            '- [Perlombaan & Juknis]('.route('perlombaan').'): Katalog mata lomba, rubrik penilaian, dan unduhan juknis resmi.',
            '- [Pendaftaran]('.route('pendaftaran').'): Ketentuan resmi kontingen Kwartir Cabang, alur pendaftaran, dan dokumen template.',
            '- [Jadwal]('.route('jadwal').'): Rundown kegiatan dan jadwal pelaksanaan perlombaan LT-IV Aceh.',
            '- [Berita & Dokumentasi]('.route('berita').'): Liputan dan pengumuman resmi dari panitia Kwarda Aceh.',
            '- [Live Score]('.route('live-score').'): Papan skor langsung penilaian dewan juri untuk Regu Putra dan Regu Putri.',
            '- [Klasemen Medali]('.route('klasemen').'): Rekap perolehan medali dan peringkat umum kontingen Kwarcab se-Aceh.',
            '',
            '## Sitemap',
            '',
            '- '.route('seo.sitemap'),
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    private function formatDate(mixed $value, ?string $fallback = null): string
    {
        if ($value instanceof Carbon) {
            return $value->copy()->timezone('Asia/Jakarta')->toAtomString();
        }

        if (is_string($value) && trim($value) !== '') {
            return Carbon::parse($value)->timezone('Asia/Jakarta')->toAtomString();
        }

        return $fallback ?? now('Asia/Jakarta')->toAtomString();
    }
}
