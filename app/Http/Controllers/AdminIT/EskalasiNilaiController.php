<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\Score;
use App\Models\ScoreRevision;
use App\Services\Perlombaan\EskalasiNilaiService;
use App\Services\Perlombaan\JadwalLombaService;
use App\Services\Perlombaan\ManajemenLombaService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EskalasiNilaiController extends Controller
{
    public function __construct(
        private readonly ManajemenLombaService $manajemenLombaService,
        private readonly EskalasiNilaiService $eskalasiNilaiService,
        private readonly PapanSkorService $papanSkorService,
        private readonly JadwalLombaService $jadwalLombaService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildLiveCompetitions(Event $event): array
    {
        $nowWib = now('Asia/Jakarta');
        $raw = $this->papanSkorService->buildForEvent($event, false);

        return collect($raw)->map(function (array $comp) use ($nowWib): array {
            $effectiveStatus = $comp['effective_status'] ?? $this->jadwalLombaService->resolveEffectiveStatus(
                $comp['status'] ?? 'terjadwal',
                null,
                null,
                'lomba',
                $nowWib
            );

            $putraRows = $comp['standings']['putra'] ?? [];
            $putriRows = $comp['standings']['putri'] ?? [];
            $allRows = array_merge($putraRows, $putriRows);
            $judgesCount = count($comp['judges'] ?? []);

            $totalTeamsExpected = count($allRows);
            $totalCellsExpected = $totalTeamsExpected * $judgesCount;
            $completedCells = 0;
            $draftCells = 0;
            $lockedCells = 0;
            $anomalyCount = 0;

            foreach ($allRows as $row) {
                if (! empty($row['has_anomaly'])) {
                    $anomalyCount++;
                }
                foreach (($row['judge_cells'] ?? []) as $cell) {
                    $st = $cell['status'] ?? 'pending';
                    if (in_array($st, ['submitted', 'overridden'], true)) {
                        $completedCells++;
                    } elseif ($st === 'draft') {
                        $draftCells++;
                    } elseif ($st === 'locked_late') {
                        $lockedCells++;
                    }
                }
            }

            $completionPercent = $totalCellsExpected > 0
                ? (int) min(100, round(($completedCells / $totalCellsExpected) * 100))
                : 0;

            $comp['effective_status'] = $effectiveStatus;
            $comp['is_running_now'] = in_array($effectiveStatus, ['berlangsung', 'input_nilai'], true);
            $comp['total_teams_expected'] = $totalTeamsExpected;
            $comp['total_cells_expected'] = $totalCellsExpected;
            $comp['completed_cells'] = $completedCells;
            $comp['draft_cells'] = $draftCells;
            $comp['locked_cells'] = $lockedCells;
            $comp['completion_percent'] = $completionPercent;
            $comp['ready_to_publish'] = $totalCellsExpected > 0 && $completedCells === $totalCellsExpected;
            $comp['anomaly_count'] = $anomalyCount;

            return $comp;
        })->values()->all();
    }

    public function index(Request $request)
    {
        $event = $this->activeEvent();
        $liveCompetitions = $this->buildLiveCompetitions($event);
        $competitions = $this->manajemenLombaService->mappedCompetitions($event);

        $lockedScores = Score::with(['competition.rubricCriteria', 'team.kwarcab', 'judgeAssignment.user'])
            ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
            ->where('status', 'locked_late')
            ->get();

        $lateCompetitions = Competition::where('event_id', $event->id)
            ->where(function ($q) {
                $q->whereIn('status', ['input_nilai', 'eskalasi_telat', 'terkunci_telat'])
                    ->orWhere(function ($sub) {
                        $sub->whereNotNull('end_at')
                            ->where('end_at', '<=', now('Asia/Jakarta'))
                            ->where('status', '!=', 'selesai');
                    });
            })
            ->orderBy('day_number')
            ->orderBy('code')
            ->get();

        $revisions = ScoreRevision::with(['competition', 'team', 'judgeAssignment.user', 'changedBy'])
            ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
            ->latest()
            ->limit(60)
            ->get();

        return view('admin-it.nilai', [
            'activeEvent' => $event,
            'liveCompetitions' => $liveCompetitions,
            'allCompetitions' => $competitions,
            'selectedCompCode' => $request->query('lomba'),
            'initialGender' => $request->query('gender') === 'putri' ? 'putri' : 'putra',
            'scoreVersion' => $this->papanSkorService->scoreboardVersion($event),
            'updatedAt' => now('Asia/Jakarta')->format('H:i:s').' WIB',
            'lockedScores' => $lockedScores,
            'lateCompetitions' => $lateCompetitions,
            'revisions' => $revisions,
        ]);
    }

    public function feed(Request $request)
    {
        $event = $this->activeEvent();
        $version = $this->papanSkorService->scoreboardVersion($event);
        $since = (string) $request->query('since', '');
        $headers = [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ];

        if ($since !== '' && hash_equals($version, $since)) {
            return response()->json([
                'changed' => false,
                'version' => $version,
                'updated_at' => now('Asia/Jakarta')->format('H:i:s').' WIB',
            ], 200, $headers);
        }

        return response()->json([
            'changed' => true,
            'version' => $version,
            'updated_at' => now('Asia/Jakarta')->format('H:i:s').' WIB',
            'competitions' => $this->buildLiveCompetitions($event),
        ], 200, $headers);
    }

    public function ubahEmbargo(Request $request, Competition $competition)
    {
        $newState = $this->eskalasiNilaiService->ubahEmbargo($competition, Auth::user());
        $redirectTo = $request->input('redirect_to');

        if ($redirectTo === 'nilai') {
            $params = array_filter([
                'lomba' => $request->input('lomba') ?: $competition->code,
                'gender' => $request->input('gender'),
            ]);

            return redirect()->route('admin.nilai.index', $params)->with('success', $newState
                ? 'Live Score '.$competition->code.' disembunyikan dari publik.'
                : 'Live Score '.$competition->code.' berhasil ditayangkan ke publik.');
        }

        $targetRoute = $redirectTo === 'jadwal' ? 'admin.jadwal.index' : 'admin.dashboard';

        return redirect()->route($targetRoute)->with('success', $newState
            ? 'Live Score '.$competition->code.' disembunyikan dari publik.'
            : 'Live Score '.$competition->code.' berhasil ditayangkan ke publik.');
    }

    public function aturLiveScoreHari(Request $request)
    {
        $validated = $request->validate([
            'day_number' => ['required', 'integer', 'min:1', 'max:4'],
            'action' => ['required', Rule::in(['tutup', 'buka'])],
        ]);

        $msg = $this->eskalasiNilaiService->aturLiveScoreHari($this->activeEvent(), (int) $validated['day_number'], $validated['action'], Auth::user());
        $targetRoute = $request->input('redirect_to') === 'nilai' ? 'admin.nilai.index' : 'admin.dashboard';

        return redirect()->route($targetRoute)->with('success', $msg);
    }

    public function perpanjangJendela(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'minutes' => ['required', 'integer', 'min:15', 'max:120'],
            'reason' => ['nullable', 'string', 'max:350'],
        ]);

        $this->eskalasiNilaiService->perpanjangJendela($competition, (int) $validated['minutes'], $validated['reason'] ?? null, Auth::user());

        $params = array_filter([
            'lomba' => $request->input('lomba') ?: $competition->code,
            'gender' => $request->input('gender'),
        ]);

        return redirect()->route('admin.nilai.index', $params)->with('success', 'Jendela input '.$competition->code.' diperpanjang '.((int) $validated['minutes']).' menit.');
    }

    public function timpaNilai(Request $request)
    {
        $comp = Competition::with('rubricCriteria')->findOrFail($request->input('competition_id'));

        $rules = [
            'competition_id' => ['required', 'integer'],
            'team_id' => ['required', 'integer', Rule::exists('teams', 'id')],
            'judge_assignment_id' => ['required', 'integer', Rule::exists('judge_assignments', 'id')],
            'reason' => ['required', 'string', 'min:5', 'max:350'],
            'evidence' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'scores' => ['required', 'array'],
        ];

        foreach ($comp->rubricCriteria as $crit) {
            $rules['scores.'.$crit->id] = ['required', 'numeric', 'min:'.$crit->min_score, 'max:'.$crit->max_score];
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first());
        }

        $result = $this->eskalasiNilaiService->timpaNilai($comp, $validator->validated(), $request->file('evidence'), Auth::user());

        $params = array_filter([
            'lomba' => $request->input('lomba') ?: $comp->code,
            'gender' => $request->input('gender'),
        ]);

        return redirect()->route('admin.nilai.index', $params)
            ->with('success', 'Nilai '.$result['assignment']->initial_label.' pada '.$comp->code.' ('.$result['team']->code.') berhasil diperbarui Admin IT.');
    }
}
