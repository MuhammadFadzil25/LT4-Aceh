<?php

namespace App\Services\Perlombaan;

use App\Models\Competition;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class JadwalLombaService
{
    public const DAY_THEMES = [
        0 => 'Kedatangan, Administrasi & Masuk Camp',
        1 => 'Pembukaan, Teknik & Tapak Kemah',
        2 => 'Penjelajahan, Navigasi & Malam Pentas Seni',
        3 => 'Survival, Kreativitas & Api Unggun',
        4 => 'Ketangkasan, Bakti & Upacara Penutupan',
    ];

    public function resolveEffectiveStatus(
        string $storedStatus,
        ?CarbonInterface $startAt,
        ?CarbonInterface $endAt,
        string $kind = 'umum',
        ?CarbonInterface $now = null,
    ): string {
        $nowWib = ($now ?? now('Asia/Jakarta'))->copy()->timezone('Asia/Jakarta');
        $startWib = $startAt?->copy()->timezone('Asia/Jakarta');
        $endWib = $endAt?->copy()->timezone('Asia/Jakarta');

        if ($kind === 'lomba') {
            if ($storedStatus === 'selesai') {
                return 'selesai';
            }

            if ($endWib && $nowWib->gte($endWib)) {
                return 'input_nilai';
            }

            if ($startWib && $nowWib->gte($startWib)) {
                return 'berlangsung';
            }

            return 'terjadwal';
        }

        if ($endWib && $nowWib->gte($endWib)) {
            return 'selesai';
        }

        if ($startWib && $nowWib->gte($startWib)) {
            return 'berlangsung';
        }

        return 'terjadwal';
    }

    public function susunRundownHarian(Event $event, bool $canManage = false, ?CarbonInterface $now = null): array
    {
        $nowWib = ($now ?? now('Asia/Jakarta'))->copy()->timezone('Asia/Jakarta');
        $todayWib = $nowWib->copy()->startOfDay();
        $eventStart = $event->start_date?->copy()->timezone('Asia/Jakarta')->startOfDay();
        $eventEnd = $event->end_date?->copy()->timezone('Asia/Jakarta')->startOfDay();
        $hMinusOne = $eventStart?->copy()->subDay();
        $isHMinusOne = $hMinusOne && $todayWib->equalTo($hMinusOne);
        $isEventDay = $isHMinusOne || ($eventStart && $eventEnd && $todayWib->between($eventStart, $eventEnd));

        if ($isHMinusOne) {
            $activeAgendaDay = 0;
        } elseif ($eventStart && $eventEnd && $todayWib->between($eventStart, $eventEnd)) {
            $activeAgendaDay = max(0, min(4, (int) $eventStart->diffInDays($todayWib) + 1));
        } else {
            $activeAgendaDay = 0;
        }

        $competitions = Competition::where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('code')
            ->get()
            ->groupBy('day_number');

        $generalSchedules = EventSchedule::where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('day_number');

        $agendaDays = [];
        for ($d = 0; $d <= 4; $d++) {
            $dayComps = $competitions->get($d, collect());
            $dayGenerals = $generalSchedules->get($d, collect());
            $fallbackDate = $eventStart?->copy()->addDays($d - 1);

            $generalItems = $dayGenerals->map(function (EventSchedule $g) use ($d, $canManage, $nowWib) {
                $effectiveStatus = $this->resolveEffectiveStatus($g->status, $g->start_at, $g->end_at, 'umum', $nowWib);
                $manageUrl = $canManage ? route('panitia.jadwal.index', ['hari' => $d, 'edit_umum' => $g->id]) : null;

                return [
                    'kind' => 'umum',
                    'item_key' => 'umum-'.$g->id,
                    'id' => $g->id,
                    'code' => $g->code,
                    'name' => $g->title,
                    'category' => $g->category,
                    'location_post' => $g->location_post ?: '-',
                    'pic_name' => $g->pic_name ?: null,
                    'pic_phone' => $g->pic_phone ?: null,
                    'description' => $g->description ?: null,
                    'scoring_window_minutes' => null,
                    'start_time' => $g->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '--:--',
                    'end_time' => $g->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '--:--',
                    'status' => $effectiveStatus,
                    'stored_status' => $g->status,
                    'is_embargoed' => false,
                    'manage_url' => $manageUrl,
                ];
            })->values();

            $compItems = $dayComps->map(function (Competition $comp) use ($canManage, $nowWib) {
                $effectiveStatus = $this->resolveEffectiveStatus($comp->status, $comp->start_at, $comp->end_at, 'lomba', $nowWib);
                $manageUrl = $canManage ? route('panitia.lomba.index') : null;

                return [
                    'kind' => 'lomba',
                    'item_key' => 'lomba-'.$comp->id,
                    'id' => $comp->id,
                    'code' => $comp->code,
                    'name' => $comp->name,
                    'category' => $comp->category,
                    'location_post' => $comp->location_post ?: '-',
                    'pic_name' => $comp->pic_name ?: null,
                    'pic_phone' => $comp->pic_phone ?: null,
                    'description' => $comp->description ?: null,
                    'scoring_window_minutes' => (int) ($comp->scoring_window_minutes ?? 45),
                    'start_time' => $comp->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '--:--',
                    'end_time' => $comp->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '--:--',
                    'status' => $effectiveStatus,
                    'stored_status' => $comp->status,
                    'is_embargoed' => (bool) $comp->is_embargoed,
                    'manage_url' => $manageUrl,
                ];
            })->values();

            $agendaItems = $generalItems->concat($compItems)
                ->sortBy(fn (array $item) => sprintf('%s-%s-%d-%s', $item['start_time'], $item['end_time'], $item['kind'] === 'umum' ? 0 : 1, $item['code']))
                ->values()
                ->all();

            $itemsCol = collect($agendaItems);
            $dayTotal = $itemsCol->count();
            $dayDone = $itemsCol->where('status', 'selesai')->count();
            $timeSpanStart = $itemsCol->pluck('start_time')->filter(fn ($v) => $v && $v !== '--:--')->min() ?? '08:00';
            $timeSpanEnd = $itemsCol->pluck('end_time')->filter(fn ($v) => $v && $v !== '--:--')->max() ?? '22:00';

            $agendaDays[] = [
                'day_number' => $d,
                'label' => $d === 0 ? 'H-1' : 'Hari '.$d,
                'date_label' => $fallbackDate?->translatedFormat('d M Y') ?? ($d === 0 ? 'H-1' : 'Hari '.$d),
                'full_date' => ($d === 0 ? 'H-1 · ' : '').($fallbackDate?->translatedFormat('l, d M Y') ?? ('Hari '.$d)),
                'theme' => self::DAY_THEMES[$d] ?? 'Rundown Kegiatan LT-IV Aceh',
                'total' => $dayTotal,
                'completed' => $dayDone,
                'percent' => $dayTotal > 0 ? (int) round(($dayDone / $dayTotal) * 100) : 0,
                'time_span' => $timeSpanStart.' – '.$timeSpanEnd.' WIB',
                'items' => $agendaItems,
            ];
        }

        return [
            'agendaDays' => $agendaDays,
            'activeAgendaDay' => $activeAgendaDay,
            'isEventDay' => $isEventDay,
        ];
    }

    public function susunAgendaEmpatHari(Event $event, array $scoreboardData, $generalSchedules = null): array
    {
        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $shortMonths = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        if ($generalSchedules === null) {
            $generalSchedules = EventSchedule::where('event_id', $event->id)
                ->orderBy('day_number')
                ->orderBy('start_at')
                ->orderBy('sort_order')
                ->get();
        }

        $nowWib = now('Asia/Jakarta');
        $groupedComp = collect($scoreboardData)->groupBy('day_number');
        $groupedGeneral = collect($generalSchedules)->groupBy('day_number');
        $baseDate = $event->start_date->copy()->timezone('Asia/Jakarta')->startOfDay();
        $days = [];

        for ($dayNumber = 0; $dayNumber <= 4; $dayNumber++) {
            $date = $baseDate->copy()->addDays($dayNumber - 1);
            $dayName = $dayNames[$date->dayOfWeek] ?? 'Hari';
            $monthName = $monthNames[$date->month] ?? $date->format('F');
            $shortMonth = $shortMonths[$date->month] ?? $date->format('M');

            $generalItems = ($groupedGeneral->get($dayNumber) ?? collect())->map(function (EventSchedule $g) use ($nowWib) {
                $start = $g->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '08:00';
                $end = $g->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '09:00';
                $session = $start < '12:00' ? 'pagi' : ($start < '18:00' ? 'siang' : 'malam');
                $effectiveStatus = $this->resolveEffectiveStatus($g->status, $g->start_at, $g->end_at, 'umum', $nowWib);

                return [
                    'kind' => 'umum',
                    'item_key' => 'umum-'.$g->id,
                    'id' => $g->id,
                    'code' => $g->code,
                    'name' => $g->title,
                    'day_number' => (int) $g->day_number,
                    'category' => $g->category,
                    'location_post' => $g->location_post,
                    'pic_name' => $g->pic_name,
                    'pic_phone' => $g->pic_phone,
                    'description' => $g->description,
                    'start_time' => $start,
                    'end_time' => $end,
                    'window_end_time' => null,
                    'scoring_window_minutes' => null,
                    'assigned_judges_count' => 0,
                    'status' => $effectiveStatus,
                    'session' => $session,
                    'session_label' => ucfirst($session),
                ];
            });

            $compItems = ($groupedComp->get($dayNumber) ?? collect())->map(function ($c) use ($date, $nowWib) {
                $start = $c['start_time'] ?? '08:00';
                $end = $c['end_time'] ?? '10:00';
                $session = $start < '12:00' ? 'pagi' : ($start < '18:00' ? 'siang' : 'malam');

                $startDt = null;
                $endDt = null;
                if (str_contains($start, ':')) {
                    [$sh, $sm] = explode(':', $start);
                    $startDt = Carbon::create($date->year, $date->month, $date->day, (int) $sh, (int) $sm, 0, 'Asia/Jakarta');
                }
                if (str_contains($end, ':')) {
                    [$eh, $em] = explode(':', $end);
                    $endDt = Carbon::create($date->year, $date->month, $date->day, (int) $eh, (int) $em, 0, 'Asia/Jakarta');
                }

                $effectiveStatus = $this->resolveEffectiveStatus($c['status'], $startDt, $endDt, 'lomba', $nowWib);

                return [
                    'kind' => 'lomba',
                    'item_key' => 'lomba-'.($c['id'] ?? $c['code']),
                    'id' => $c['id'] ?? null,
                    'code' => $c['code'],
                    'name' => $c['name'],
                    'day_number' => (int) $c['day_number'],
                    'category' => $c['category'],
                    'location_post' => $c['location_post'],
                    'pic_name' => $c['pic_name'] ?? null,
                    'pic_phone' => $c['pic_phone'] ?? null,
                    'description' => $c['description'] ?? null,
                    'start_time' => $start,
                    'end_time' => $end,
                    'window_end_time' => $c['window_end_time'],
                    'scoring_window_minutes' => $c['scoring_window_minutes'],
                    'assigned_judges_count' => $c['assigned_judges_count'],
                    'status' => $effectiveStatus,
                    'session' => $session,
                    'session_label' => ucfirst($session),
                ];
            });

            $items = $generalItems->concat($compItems)
                ->sortBy(fn (array $item) => sprintf('%s-%s-%d-%s', $item['start_time'], $item['end_time'], $item['kind'] === 'umum' ? 0 : 1, $item['code']))
                ->values();

            $startTime = $items->pluck('start_time')->filter()->min() ?? '08:00';
            $endTime = $items->pluck('end_time')->filter()->max() ?? '22:00';

            $days[] = [
                'day_number' => $dayNumber,
                'day_badge' => $dayNumber === 0 ? 'H-1' : 'Hari 0'.$dayNumber,
                'day_label' => $dayNumber === 0 ? 'H-1' : 'Hari '.$dayNumber,
                'day_name' => $dayName,
                'day_of_month' => str_pad((string) $date->day, 2, '0', STR_PAD_LEFT),
                'short_month_upper' => strtoupper($shortMonth),
                'short_date' => $date->day.' '.$shortMonth.' '.$date->year,
                'full_date' => $dayName.', '.$date->day.' '.$monthName.' '.$date->year,
                'month_year' => $date->day.' '.$monthName.' '.$date->year,
                'date_no_year' => $date->day.' '.$monthName,
                'theme' => self::DAY_THEMES[$dayNumber] ?? 'Agenda LT-IV Aceh',
                'time_range' => $startTime.' – '.$endTime.' WIB',
                'total_count' => $items->count(),
                'competitions_count' => $compItems->count(),
                'general_count' => $generalItems->count(),
                'completed_count' => $items->where('status', 'selesai')->count(),
                'preview_items' => $items->take(4)->map(fn ($c) => [
                    'kind' => $c['kind'],
                    'code' => $c['code'],
                    'name' => $c['name'],
                    'start_time' => $c['start_time'],
                    'status' => $c['status'],
                ])->all(),
                'items' => $items->all(),
                'remaining_count' => max(0, $items->count() - 4),
            ];
        }

        return $days;
    }

    public function rentangTanggal(array $scheduleDays): string
    {
        if (empty($scheduleDays)) {
            return '';
        }

        $byDay = collect($scheduleDays)->keyBy('day_number');
        $h0 = $byDay->get(0);
        $firstMain = $byDay->get(1) ?? $scheduleDays[0];
        $lastMain = $byDay->get(4) ?? $scheduleDays[count($scheduleDays) - 1];

        $mainRange = $firstMain['day_name'].', '.$firstMain['date_no_year'].' — '.$lastMain['full_date'];

        if ($h0) {
            return 'H-1 '.$h0['day_name'].', '.$h0['date_no_year'].' · '.$mainRange;
        }

        return $mainRange;
    }

    public function susunAgendaKwarda(Event $event, $competitions, $generalSchedules = null): array
    {
        $mapped = $competitions->map(function (Competition $c) {
            return [
                'id' => $c->id,
                'code' => $c->code,
                'name' => $c->name,
                'day_number' => $c->day_number,
                'category' => $c->category,
                'location_post' => $c->location_post,
                'pic_name' => $c->pic_name,
                'pic_phone' => $c->pic_phone,
                'start_time' => $c->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '08:00',
                'end_time' => $c->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '10:00',
                'window_end_time' => $c->scoringWindowEndAt()?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '11:00',
                'scoring_window_minutes' => $c->scoring_window_minutes,
                'assigned_judges_count' => $c->assigned_judges_count,
                'status' => $c->status,
            ];
        })->all();

        return $this->susunAgendaEmpatHari($event, $mapped, $generalSchedules);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function perbaruiJadwalLomba(Event $event, Competition $competition, array $validated, User $actor, string $logAction = 'atur_jadwal', string $actorPrefix = 'Tim Kwarda'): void
    {
        $dayDate = $event->start_date->copy()->timezone('Asia/Jakarta')->startOfDay()->addDays($validated['day_number'] - 1);
        [$sh, $sm] = explode(':', $validated['start_time']);
        [$eh, $em] = explode(':', $validated['end_time']);
        $startAt = $dayDate->copy()->setTime((int) $sh, (int) $sm);
        $endAt = $dayDate->copy()->setTime((int) $eh, (int) $em);
        $effectiveStatus = $this->resolveEffectiveStatus($competition->status === 'selesai' ? 'selesai' : 'terjadwal', $startAt, $endAt, 'lomba');

        $competition->update([
            'day_number' => $validated['day_number'],
            'start_at' => $startAt,
            'end_at' => $endAt,
            'scoring_window_minutes' => $validated['scoring_window_minutes'],
            'location_post' => $validated['location_post'],
            'status' => $effectiveStatus,
        ]);

        app(PapanSkorService::class)->invalidateCache($event->id);

        app(LogAktivitasService::class)->catatLog(
            $logAction,
            $actorPrefix.' mengubah jadwal '.$competition->code.' · '.$competition->name.' ke Hari '.$validated['day_number'].' ('.$validated['start_time'].'–'.$validated['end_time'].' WIB).',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function simpanJadwalUmum(Event $event, array $validated, User $actor, string $logAction = 'tambah_jadwal_umum', string $actorPrefix = 'Tim Kwarda'): EventSchedule
    {
        $code = ($validated['code'] ?? null) ?: $this->nextGeneralScheduleCode($event->id);
        $dayDate = $event->start_date->copy()->timezone('Asia/Jakarta')->startOfDay()->addDays($validated['day_number'] - 1);
        [$sh, $sm] = explode(':', $validated['start_time']);
        [$eh, $em] = explode(':', $validated['end_time']);
        $startAt = $dayDate->copy()->setTime((int) $sh, (int) $sm);
        $endAt = $dayDate->copy()->setTime((int) $eh, (int) $em);
        $effectiveStatus = $this->resolveEffectiveStatus('terjadwal', $startAt, $endAt, 'umum');
        $nextSort = (int) EventSchedule::withTrashed()->where('event_id', $event->id)->max('sort_order') + 1;

        $schedule = EventSchedule::create([
            'event_id' => $event->id,
            'code' => strtoupper($code),
            'title' => $validated['title'],
            'day_number' => $validated['day_number'],
            'category' => ($validated['category'] ?? null) ?: 'Umum',
            'location_post' => $validated['location_post'],
            'pic_name' => ($validated['pic_name'] ?? null) ?: null,
            'pic_phone' => ($validated['pic_phone'] ?? null) ?: null,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'status' => $effectiveStatus,
            'description' => ($validated['description'] ?? null) ?: null,
            'sort_order' => $nextSort,
        ]);

        $dayLabel = $validated['day_number'] === 0 ? 'H-1' : 'Hari '.$validated['day_number'];

        app(LogAktivitasService::class)->catatLog(
            $logAction,
            $actorPrefix.' menambahkan jadwal umum '.$schedule->code.' · '.$schedule->title.' pada '.$dayLabel.' ('.$validated['start_time'].'–'.$validated['end_time'].' WIB).',
            'berhasil',
            EventSchedule::class,
            $schedule->id,
            actor: $actor
        );

        return $schedule;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function perbaruiJadwalUmum(Event $event, EventSchedule $eventSchedule, array $validated, User $actor, string $logAction = 'ubah_jadwal_umum', string $actorPrefix = 'Tim Kwarda'): void
    {
        $dayDate = $event->start_date->copy()->timezone('Asia/Jakarta')->startOfDay()->addDays($validated['day_number'] - 1);
        [$sh, $sm] = explode(':', $validated['start_time']);
        [$eh, $em] = explode(':', $validated['end_time']);
        $startAt = $dayDate->copy()->setTime((int) $sh, (int) $sm);
        $endAt = $dayDate->copy()->setTime((int) $eh, (int) $em);
        $effectiveStatus = $this->resolveEffectiveStatus('terjadwal', $startAt, $endAt, 'umum');

        $eventSchedule->update([
            'title' => $validated['title'],
            'day_number' => $validated['day_number'],
            'category' => ($validated['category'] ?? null) ?: ($eventSchedule->category ?: 'Umum'),
            'location_post' => $validated['location_post'],
            'pic_name' => ($validated['pic_name'] ?? null) ?: null,
            'pic_phone' => ($validated['pic_phone'] ?? null) ?: null,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'status' => $effectiveStatus,
            'description' => ($validated['description'] ?? null) ?: null,
        ]);

        $dayLabel = $validated['day_number'] === 0 ? 'H-1' : 'Hari '.$validated['day_number'];

        app(LogAktivitasService::class)->catatLog(
            $logAction,
            $actorPrefix.' memperbarui jadwal umum '.$eventSchedule->code.' · '.$eventSchedule->title.' pada '.$dayLabel.' ('.$validated['start_time'].'–'.$validated['end_time'].' WIB).',
            'berhasil',
            EventSchedule::class,
            $eventSchedule->id,
            actor: $actor
        );
    }

    public function hapusJadwalUmum(EventSchedule $eventSchedule, User $actor, string $logAction = 'hapus_jadwal_umum', string $actorPrefix = 'Tim Kwarda'): array
    {
        $dayNumber = (int) $eventSchedule->day_number;
        $label = $eventSchedule->code.' · '.$eventSchedule->title;
        $id = $eventSchedule->id;

        $eventSchedule->delete();

        app(LogAktivitasService::class)->catatLog(
            $logAction,
            $actorPrefix.' menghapus jadwal umum '.$label.'.',
            'berhasil',
            EventSchedule::class,
            $id,
            actor: $actor
        );

        return ['day_number' => $dayNumber, 'label' => $label];
    }

    public function nextGeneralScheduleCode(int $eventId): string
    {
        $existingCodes = EventSchedule::withTrashed()
            ->where('event_id', $eventId)
            ->pluck('code');

        $maxNum = 0;
        foreach ($existingCodes as $existing) {
            if (preg_match('/^U(\d+)$/i', $existing, $m)) {
                $maxNum = max($maxNum, (int) $m[1]);
            }
        }

        return 'U'.str_pad((string) ($maxNum + 1), 2, '0', STR_PAD_LEFT);
    }
}
