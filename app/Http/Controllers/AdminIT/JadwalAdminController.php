<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Services\Perlombaan\JadwalLombaService;
use App\Services\Perlombaan\ManajemenLombaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class JadwalAdminController extends Controller
{
    public function __construct(
        private readonly ManajemenLombaService $manajemenLombaService,
        private readonly JadwalLombaService $jadwalLombaService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $event = $this->activeEvent();
        $competitions = $this->manajemenLombaService->mappedCompetitions($event);

        $nowWib = now('Asia/Jakarta');

        $generalSchedules = EventSchedule::where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('sort_order')
            ->get()
            ->map(function (EventSchedule $g) use ($nowWib) {
                $dayNum = (int) $g->day_number;
                $effectiveStatus = $this->jadwalLombaService->resolveEffectiveStatus($g->status, $g->start_at, $g->end_at, 'umum', $nowWib);

                return [
                    'id' => $g->id,
                    'code' => $g->code,
                    'title' => $g->title,
                    'day_number' => $dayNum,
                    'day_label' => $dayNum === 0 ? 'H-1' : 'Hari '.$dayNum,
                    'date_label' => $g->start_at?->copy()->timezone('Asia/Jakarta')->translatedFormat('j M Y') ?? ($dayNum === 0 ? 'H-1' : 'Hari '.$dayNum),
                    'location_post' => $g->location_post,
                    'pic_name' => $g->pic_name,
                    'pic_phone' => $g->pic_phone,
                    'start_time' => $g->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '08:00',
                    'end_time' => $g->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '09:00',
                    'status' => $effectiveStatus,
                    'description' => $g->description,
                ];
            })
            ->values()
            ->all();

        return view('admin-it.jadwal', [
            'activeEvent' => $event,
            'competitions' => $competitions,
            'generalSchedules' => $generalSchedules,
            'generalCategories' => EventSchedule::CATEGORIES,
            'dayThemes' => [
                0 => 'Kedatangan, Administrasi & Masuk Camp',
                1 => 'Pembukaan, Teknik & Tapak Kemah',
                2 => 'Penjelajahan, Navigasi & Malam Pentas Seni',
                3 => 'Survival, Kreativitas & Api Unggun',
                4 => 'Ketangkasan, Bakti & Upacara Penutupan',
            ],
        ]);
    }

    public function simpanJadwalUmum(Request $request)
    {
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

        $schedule = $this->jadwalLombaService->simpanJadwalUmum($event, $validated, Auth::user(), 'admin_tambah_jadwal_umum', Auth::user()->name);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal umum '.$schedule->code.' berhasil ditambahkan.');
    }

    public function perbaruiJadwalUmum(Request $request, EventSchedule $eventSchedule)
    {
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

        $this->jadwalLombaService->perbaruiJadwalUmum($this->activeEvent(), $eventSchedule, $validated, Auth::user(), 'admin_ubah_jadwal_umum', Auth::user()->name);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal umum '.$eventSchedule->code.' berhasil diperbarui.');
    }

    public function hapusJadwalUmum(EventSchedule $eventSchedule)
    {
        $result = $this->jadwalLombaService->hapusJadwalUmum($eventSchedule, Auth::user(), 'admin_hapus_jadwal_umum', Auth::user()->name);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal umum '.$result['label'].' berhasil dihapus.');
    }
}
