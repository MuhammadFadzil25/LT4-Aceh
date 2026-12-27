<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Services\Perlombaan\JadwalLombaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ManajemenJadwalPanitiaController extends Controller
{
    public function __construct(
        private readonly JadwalLombaService $jadwalLombaService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request)
    {
        $event = $this->activeEvent();

        $competitions = Competition::where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('code')
            ->get();

        $generalSchedules = EventSchedule::where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('sort_order')
            ->get();

        $scheduleDays = $this->jadwalLombaService->susunAgendaKwarda($event, $competitions, $generalSchedules);
        $unscheduledCompetitions = $competitions
            ->filter(fn (Competition $c) => $c->day_number === null || $c->start_at === null || $c->end_at === null)
            ->map(fn (Competition $c) => [
                'id' => $c->id,
                'code' => $c->code,
                'name' => $c->name,
                'day_number' => $c->day_number ?? 1,
                'location_post' => $c->location_post ?: '',
                'start_time' => $c->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '08:00',
                'end_time' => $c->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '10:00',
                'scoring_window_minutes' => $c->scoring_window_minutes ?? 45,
                'pic_name' => $c->pic_name,
            ])
            ->values()
            ->all();

        return view('panitia.jadwal', [
            'activeEvent' => $event,
            'scheduleDays' => $scheduleDays,
            'unscheduledCompetitions' => $unscheduledCompetitions,
            'generalCategories' => EventSchedule::CATEGORIES,
            'initialDay' => max(0, min(4, (int) $request->query('hari', 0))),
            'editGeneralId' => $request->query('edit_umum') ? (int) $request->query('edit_umum') : null,
            'stats' => [
                'days_count' => count($scheduleDays),
                'general_count' => $generalSchedules->count(),
                'competitions_count' => $competitions->count(),
                'completed_count' => $competitions->where('status', 'selesai')->count(),
            ],
        ]);
    }

    public function perbarui(Request $request, Competition $competition)
    {
        $this->pastikanHakAksesKwarda('kelola_jadwal');

        $validated = $request->validate([
            'day_number' => ['required', 'integer', 'min:1', 'max:4'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'scoring_window_minutes' => ['nullable', 'integer', 'min:15', 'max:180'],
            'location_post' => ['required', 'string', 'max:120'],
        ]);
        $validated['scoring_window_minutes'] = (int) (($validated['scoring_window_minutes'] ?? null) ?: ($competition->scoring_window_minutes ?? 45));

        $this->jadwalLombaService->perbaruiJadwalLomba($this->activeEvent(), $competition, $validated, Auth::user());

        return redirect()
            ->route('panitia.jadwal.index', ['hari' => $validated['day_number']])
            ->with('success', 'Jadwal '.$competition->code.' · '.$competition->name.' berhasil diperbarui.');
    }

    public function simpanUmum(Request $request)
    {
        $this->pastikanHakAksesKwarda('kelola_jadwal');

        $event = $this->activeEvent();

        $validated = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:24',
                Rule::unique('event_schedules', 'code')->where(fn ($q) => $q->where('event_id', $event->id)),
            ],
            'title' => ['required', 'string', 'max:255'],
            'day_number' => ['required', 'integer', 'min:0', 'max:4'],
            'location_post' => ['required', 'string', 'max:120'],
            'pic_name' => ['nullable', 'string', 'max:120'],
            'pic_phone' => ['nullable', 'string', 'max:32'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $schedule = $this->jadwalLombaService->simpanJadwalUmum($event, $validated, Auth::user());

        return redirect()
            ->route('panitia.jadwal.index', ['hari' => $validated['day_number']])
            ->with('success', 'Jadwal umum '.$schedule->code.' berhasil ditambahkan.');
    }

    public function perbaruiUmum(Request $request, EventSchedule $eventSchedule)
    {
        $this->pastikanHakAksesKwarda('kelola_jadwal');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'day_number' => ['required', 'integer', 'min:0', 'max:4'],
            'location_post' => ['required', 'string', 'max:120'],
            'pic_name' => ['nullable', 'string', 'max:120'],
            'pic_phone' => ['nullable', 'string', 'max:32'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->jadwalLombaService->perbaruiJadwalUmum($this->activeEvent(), $eventSchedule, $validated, Auth::user());

        return redirect()
            ->route('panitia.jadwal.index', ['hari' => $validated['day_number']])
            ->with('success', 'Jadwal umum '.$eventSchedule->code.' berhasil diperbarui.');
    }

    public function hapusUmum(EventSchedule $eventSchedule)
    {
        $this->pastikanHakAksesKwarda('kelola_jadwal');

        $result = $this->jadwalLombaService->hapusJadwalUmum($eventSchedule, Auth::user());

        return redirect()
            ->route('panitia.jadwal.index', ['hari' => $result['day_number']])
            ->with('success', 'Jadwal umum '.$result['label'].' berhasil dihapus.');
    }
}
