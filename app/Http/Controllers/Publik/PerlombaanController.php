<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Services\Dokumen\PembuatPdfService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class PerlombaanController extends Controller
{
    public function __construct(
        private readonly PapanSkorService $papanSkorService,
        private readonly PembuatPdfService $pembuatPdfService,
    ) {}

    public function index()
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $scoreboardData = collect($this->papanSkorService->buildForEvent($activeEvent));
        $kwarcabsCount = Kwarcab::count();

        $catalogData = $scoreboardData->map(fn (array $comp): array => [
            'id' => (int) $comp['id'],
            'code' => $comp['code'],
            'name' => $comp['name'],
            'category' => $comp['category'],
            'day_number' => $comp['day_number'] !== null ? (int) $comp['day_number'] : null,
            'location_post' => $comp['location_post'],
            'start_time' => $comp['start_time'],
            'end_time' => $comp['end_time'],
            'scoring_window_minutes' => (int) ($comp['scoring_window_minutes'] ?? 0),
            'assigned_judges_count' => (int) ($comp['assigned_judges_count'] ?? 0),
            'status' => $comp['status'] ?? 'terjadwal',
            'description' => $comp['description'],
            'required_docs' => $comp['required_docs'] ?? [],
            'criteria' => $comp['criteria'] ?? [],
            'juknis_url' => route('perlombaan.juknis', (int) $comp['id']),
            'rubrik_url' => route('perlombaan.rubrik', (int) $comp['id']),
        ])->values();

        $categories = $catalogData->pluck('category')->filter()->unique()->sort()->values()->all();
        $dayCounts = $catalogData->groupBy('day_number')->map->count()->all();
        $uniqueDaysCount = $catalogData->pluck('day_number')->filter()->unique()->count();
        $daysCount = $uniqueDaysCount > 0 ? $uniqueDaysCount : 4;

        $judgeCounts = $catalogData->pluck('assigned_judges_count')->filter(fn (int $v): bool => $v > 0);
        $judgeRange = $judgeCounts->isEmpty()
            ? '3–5'
            : ($judgeCounts->min() === $judgeCounts->max()
                ? (string) $judgeCounts->min()
                : $judgeCounts->min().'–'.$judgeCounts->max());

        $windowMinutes = $catalogData->pluck('scoring_window_minutes')->filter(fn (int $v): bool => $v > 0);
        $windowRange = $windowMinutes->isEmpty()
            ? '30–60'
            : ($windowMinutes->min() === $windowMinutes->max()
                ? (string) $windowMinutes->min()
                : $windowMinutes->min().'–'.$windowMinutes->max());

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

        return view('publik.perlombaan', [
            'activeEvent' => $activeEvent,
            'catalogData' => $catalogData->all(),
            'categories' => $categories,
            'dayCounts' => $dayCounts,
            'daysCount' => $daysCount,
            'judgeRange' => $judgeRange,
            'windowRange' => $windowRange,
            'eventYear' => $eventYear,
            'eventDateRange' => $eventDateRange,
            'stats' => [
                'kwarcabs_count' => $kwarcabsCount,
                'competitions_count' => $catalogData->count(),
            ],
            'publicNotice' => $activeEvent->publicNoticeFor('perlombaan', $catalogData->isEmpty()),
        ]);
    }

    public function unduhJuknis(Competition $competition): Response
    {
        $competition->load(['event', 'rubricCriteria']);

        $startTime = $competition->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '--:--';
        $endTime = $competition->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '--:--';
        $eventName = $competition->event?->name ?? 'LT-IV Aceh';

        $lines = [
            'Kegiatan: '.$eventName,
            'Mata Lomba: '.$competition->code.' - '.$competition->name,
            'Bidang: '.($competition->category ?: '-'),
            'Jadwal: '.($competition->day_number ? 'Hari '.$competition->day_number : 'Jadwal menyusul').' | '.$startTime.' - '.$endTime.' WIB',
            'Lokasi Pos: '.($competition->location_post ?: '-'),
            '',
            'DESKRIPSI LOMBA:',
            ...$this->wrapPdfLines($competition->description ?: 'Belum ada deskripsi.'),
            '',
            'PETUNJUK PELAKSANAAN:',
            ...$this->wrapPdfLines($competition->instructions ?: 'Mengikuti ketentuan resmi Panitia Kwarda Aceh.'),
            '',
            'RINGKASAN INDIKATOR RUBRIK:',
        ];

        foreach ($competition->rubricCriteria as $idx => $criterion) {
            $weightPercent = (int) round(((float) $criterion->weight) * 100);
            $lines[] = ($idx + 1).'. '.$criterion->name.' (Bobot '.$weightPercent.'%, Skor '.$criterion->min_score.'-'.$criterion->max_score.')';
        }

        $pdfBinary = $this->pembuatPdfService->generate(
            'JUKNIS LOMBA: '.$competition->code.' - '.$competition->name,
            $lines,
        );

        $filename = 'Juknis-'.$competition->code.'-'.Str::slug($competition->name).'.pdf';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function unduhRubrik(Competition $competition): Response
    {
        $competition->load(['event', 'rubricCriteria']);

        $startTime = $competition->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '--:--';
        $endTime = $competition->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '--:--';

        $lines = [
            'Mata Lomba: '.$competition->code.' - '.$competition->name,
            'Bidang: '.($competition->category ?: '-'),
            'Jadwal: '.($competition->day_number ? 'Hari '.$competition->day_number : 'Jadwal menyusul').' | '.$startTime.' - '.$endTime.' WIB',
            'Jumlah Juri Panel: '.(int) $competition->assigned_judges_count.' Juri',
            '',
            'INDIKATOR & BOBOT PENILAIAN:',
        ];

        foreach ($competition->rubricCriteria as $idx => $criterion) {
            $weightPercent = (int) round(((float) $criterion->weight) * 100);
            $lines[] = ($idx + 1).'. '.$criterion->name.' - Bobot '.$weightPercent.'% (Rentang '.$criterion->min_score.'-'.$criterion->max_score.')';
            if (trim((string) $criterion->description) !== '') {
                foreach ($this->wrapPdfLines('   '.$criterion->description, 78) as $wrapped) {
                    $lines[] = $wrapped;
                }
            }
        }

        $lines[] = '';
        $lines[] = 'KETENTUAN PENILAIAN RESMI:';
        $lines[] = '- Nilai akhir dihitung otomatis dari rata-rata berbobot seluruh juri panel.';
        $lines[] = '- Dewan juri menilai tanpa melihat asal sekolah atau Kwarcab.';
        $lines[] = '- Penetapan hasil seri mengikuti aturan resmi Panitia LT-IV Aceh.';

        $pdfBinary = $this->pembuatPdfService->generate(
            'RUBRIK PENILAIAN: '.$competition->code.' - '.$competition->name,
            $lines,
        );

        $filename = 'Rubrik-'.$competition->code.'-'.Str::slug($competition->name).'.pdf';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function wrapPdfLines(string $text, int $width = 82): array
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        if ($clean === '') {
            return ['-'];
        }

        return explode("\n", wordwrap($clean, $width, "\n", true));
    }
}
