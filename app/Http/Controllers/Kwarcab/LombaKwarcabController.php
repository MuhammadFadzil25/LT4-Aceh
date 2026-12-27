<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionCheckin;
use App\Models\Event;
use App\Models\ScoreProtest;
use App\Models\Team;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\PendaftaranReguService;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Notifikasi\NotifikasiSistemService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LombaKwarcabController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly PendaftaranReguService $pendaftaranReguService,
        private readonly PapanSkorService $papanSkorService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $ctx = $this->pendaftaranReguService->muatKonteksKwarcab(Auth::user(), $this->activeEvent());
        $event = $ctx['event'];
        $teams = $ctx['teams'];

        $competitions = Competition::with('rubricCriteria')
            ->where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('code')
            ->get();

        $publicComps = $this->papanSkorService->buildForEvent($event, true);

        $buildTeamResults = function (?Team $team) use ($publicComps): array {
            if (! $team) {
                return ['results' => [], 'protests' => collect(), 'checkins_count' => 0];
            }

            $results = [];
            foreach ($publicComps as $c) {
                $row = collect($c['standings'][$team->gender] ?? [])->firstWhere('team_id', $team->id);
                if ($row && $row['all_judges_submitted'] && $row['public_final_score'] !== null) {
                    $results[] = [
                        'comp_id' => $c['id'],
                        'code' => $c['code'],
                        'name' => $c['name'],
                        'rank' => $row['rank'],
                        'score' => $row['public_final_score'],
                        'is_disqualified' => $row['is_disqualified'],
                    ];
                }
            }

            return [
                'results' => $results,
                'protests' => ScoreProtest::with(['competition', 'resolver'])->where('team_id', $team->id)->latest()->get(),
                'checkins_count' => CompetitionCheckin::where('team_id', $team->id)->where('status', 'hadir')->count(),
            ];
        };

        return view('kwarcab.lomba', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'competitions' => $competitions,
            'putraTeam' => $teams->get('putra'),
            'putriTeam' => $teams->get('putri'),
            'putraResults' => $buildTeamResults($teams->get('putra')),
            'putriResults' => $buildTeamResults($teams->get('putri')),
        ]);
    }

    public function ajukanProtes(Request $request, Team $team)
    {
        $user = Auth::user();
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);

        if ($team->kwarcab_id !== $kwarcab->id) {
            abort(403);
        }

        $validated = $request->validate([
            'competition_id' => ['required', 'integer', Rule::exists('competitions', 'id')],
            'reason' => ['required', 'string', 'min:10', 'max:500'],
            'evidence' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $evidencePath = $request->hasFile('evidence')
            ? $request->file('evidence')->store('protes/kwarcab-'.$kwarcab->code, 'local')
            : null;

        $protest = ScoreProtest::create([
            'event_id' => $event->id,
            'competition_id' => $validated['competition_id'],
            'team_id' => $team->id,
            'submitted_by' => $user->id,
            'reason' => $validated['reason'],
            'evidence_path' => $evidencePath,
            'status' => 'menunggu',
        ]);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' mengajukan protes hasil penilaian Regu '.ucfirst($team->gender).'.';

        $this->logAktivitasService->catatLog('kwarcab_ajukan_protes', $msg, 'berhasil', ScoreProtest::class, $protest->id, actor: $user);
        $this->notifikasiSistemService->kirimKeKwarda(
            'protes',
            'Protes Nilai Dewan Hakim · '.$kwTitle,
            $msg.' Alasan: '.$validated['reason'],
            route('panitia.monitoring.index', ['tab' => 'protes'], false),
            $user
        );

        return redirect()
            ->route('kwarcab.lomba')
            ->with('success', 'Protes nilai resmi berhasil dikirim ke Dewan Hakim Kwarda.');
    }
}
