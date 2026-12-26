<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\Score;
use App\Models\ScoreRevision;
use App\Models\Team;
use App\Services\Perlombaan\EskalasiNilaiService;
use App\Services\Perlombaan\ManajemenLombaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EskalasiNilaiController extends Controller
{
    public function __construct(
        private readonly ManajemenLombaService $manajemenLombaService,
        private readonly EskalasiNilaiService $eskalasiNilaiService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $event = $this->activeEvent();
        $competitions = $this->manajemenLombaService->mappedCompetitions($event);

        $lockedScores = Score::with(['competition.rubricCriteria', 'team.kwarcab', 'judgeAssignment.user'])
            ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
            ->where('status', 'locked_late')
            ->get();

        $lateCompetitions = Competition::where('event_id', $event->id)
            ->whereIn('status', ['input_nilai', 'terkunci_telat'])
            ->orderBy('day_number')
            ->orderBy('code')
            ->get();

        $revisions = ScoreRevision::with(['competition', 'team', 'judgeAssignment.user', 'changedBy'])
            ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
            ->latest()
            ->limit(50)
            ->get();

        $teams = Team::with('kwarcab')
            ->where('event_id', $event->id)
            ->orderBy('gender')
            ->orderBy('code')
            ->get();

        $daySummaries = collect([1, 2, 3, 4])->map(function (int $day) use ($competitions) {
            $dayComps = collect($competitions)->where('day_number', $day);
            $hiddenCount = $dayComps->where('is_embargoed', true)->count();

            return [
                'day_number' => $day,
                'total' => $dayComps->count(),
                'hidden' => $hiddenCount,
                'visible' => max(0, $dayComps->count() - $hiddenCount),
                'all_hidden' => $dayComps->count() > 0 && $hiddenCount === $dayComps->count(),
            ];
        })->all();

        return view('admin-it.nilai', [
            'activeEvent' => $event,
            'allCompetitions' => $competitions,
            'competitions' => $competitions,
            'daySummaries' => $daySummaries,
            'lockedScores' => $lockedScores,
            'lateCompetitions' => $lateCompetitions,
            'revisions' => $revisions,
            'teams' => $teams,
        ]);
    }

    public function ubahEmbargo(Request $request, Competition $competition)
    {
        $newState = $this->eskalasiNilaiService->ubahEmbargo($competition, Auth::user());
        $targetRoute = match ($request->input('redirect_to')) {
            'nilai' => 'admin.nilai.index',
            'jadwal' => 'admin.jadwal.index',
            default => 'admin.dashboard',
        };

        return redirect()->route($targetRoute)->with('success', $newState
            ? 'Live Score '.$competition->code.' ditutup untuk Malam Penutupan.'
            : 'Live Score '.$competition->code.' kembali ditayangkan ke publik.');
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

        return redirect()->route('admin.nilai.index')->with('success', 'Jendela input '.$competition->code.' diperpanjang '.((int) $validated['minutes']).' menit.');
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

        return redirect()->route('admin.nilai.index')
            ->with('success', 'Nilai '.$result['assignment']->initial_label.' pada '.$comp->code.' ('.$result['team']->code.') berhasil diperbarui Admin IT.');
    }
}
