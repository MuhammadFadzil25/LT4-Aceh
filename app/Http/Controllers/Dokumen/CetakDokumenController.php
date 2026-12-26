<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Team;
use App\Services\Dokumen\CetakDokumenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CetakDokumenController extends Controller
{
    public function __construct(
        private readonly CetakDokumenService $cetakDokumenService,
    ) {}

    private function authorizeTeam(Team $team): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $role = $user->effectiveRole();
        if (in_array($role, ['admin_it', 'kwarda', 'panitia', 'kwarda_panitia'], true)) {
            return;
        }

        if ($role === 'kwarcab' && (int) $user->kwarcab_id === (int) $team->kwarcab_id) {
            return;
        }

        abort(403, 'Anda tidak berwenang mencetak dokumen regu ini.');
    }

    private function authorizeJudgeOrStaffForCompetition(Competition $competition): string
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $role = $user->effectiveRole();
        $isAssignedJudge = $role === 'juri' && $competition->judgeAssignments()->where('user_id', $user->id)->exists();
        if (! in_array($role, ['admin_it', 'kwarda', 'panitia', 'kwarda_panitia'], true) && ! $isAssignedJudge) {
            abort(403, 'Anda tidak berwenang mengakses form penilaian mata lomba ini.');
        }

        return $role;
    }

    public function bukti(Team $team)
    {
        $this->authorizeTeam($team);

        return view('cetak.bukti-pendaftaran', $this->cetakDokumenService->dataBukti($team));
    }

    public function idcard(Team $team)
    {
        $this->authorizeTeam($team);

        return view('cetak.id-card', $this->cetakDokumenService->dataIdCard($team));
    }

    public function beritaAcara(Competition $competition)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $role = $user->effectiveRole();
        $isAssignedJudge = $role === 'juri' && $competition->judgeAssignments()->where('user_id', $user->id)->exists();
        if ($role === 'juri') {
            if (! $isAssignedJudge || $competition->status !== 'selesai') {
                abort(403, 'Berita Acara panel baru dapat diakses setelah seluruh Dewan Juri menyelesaikan penilaian.');
            }
        } elseif (in_array($role, ['kwarda', 'panitia', 'kwarda_panitia'], true)) {
            if (! $user->hasKwardaPermission('lihat_penilaian_juri') && ! $user->hasKwardaPermission('kelola_operasional')) {
                abort(403, 'Anda tidak berwenang mencetak Berita Acara mata lomba ini.');
            }
        } elseif ($role !== 'admin_it') {
            abort(403, 'Anda tidak berwenang mencetak Berita Acara mata lomba ini.');
        }

        return view('cetak.berita-acara', $this->cetakDokumenService->dataBeritaAcara($competition));
    }

    public function piagam(Team $team)
    {
        $this->authorizeTeam($team);

        return view('cetak.piagam', $this->cetakDokumenService->dataPiagam($team));
    }

    public function formJuri(Request $request, Competition $competition)
    {
        $role = $this->authorizeJudgeOrStaffForCompetition($competition);
        $competition->load(['event', 'rubricCriteria', 'judgeAssignments.user']);
        $schema = $request->query('skema') === 'kartu' ? 'kartu' : 'rekap';

        return view('cetak.form-juri', [
            'competition' => $competition,
            'event' => $competition->event,
            'criteria' => $competition->rubricCriteria->sortBy('sort_order')->values(),
            'teamsByGender' => $this->cetakDokumenService->anonymousCompetitionTeams($competition),
            'schema' => $schema,
            'assignment' => $role === 'juri' ? $competition->judgeAssignments->firstWhere('user_id', Auth::id()) : null,
            'isCommitteeMode' => in_array($role, ['admin_it', 'kwarda', 'panitia', 'kwarda_panitia'], true),
            'qrGrid' => $this->cetakDokumenService->makeQrGrid('FORM-JURI|'.$competition->id.'|'.$competition->code.'|'.$schema),
            'verificationCode' => strtoupper(substr(hash('sha1', 'LT4-FORM-'.$competition->id.'-'.$competition->code), 0, 10)),
        ]);
    }

    public function formJuriPdf(Competition $competition)
    {
        $this->authorizeJudgeOrStaffForCompetition($competition);
        $pdfBinary = $this->cetakDokumenService->generateFormJuriPdf($competition);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Blanko-Form-Penilaian-'.$competition->code.'.pdf"',
        ]);
    }

    public function rekapJuri(Request $request, Competition $competition)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $role = $user->effectiveRole();
        $competition->load(['event', 'rubricCriteria', 'judgeAssignments.user']);

        if ($role === 'juri') {
            $assignment = $competition->judgeAssignments->firstWhere('user_id', $user->id);
            if (! $assignment) {
                abort(403, 'Anda tidak ditugaskan pada mata lomba ini.');
            }
        } elseif ($role === 'admin_it' || (in_array($role, ['kwarda', 'panitia', 'kwarda_panitia'], true) && $user->hasKwardaPermission('lihat_penilaian_juri'))) {
            $requestedId = (int) $request->query('assignment_id');
            $assignment = $requestedId
                ? $competition->judgeAssignments->firstWhere('id', $requestedId)
                : $competition->judgeAssignments->sortBy('judge_index')->first();
            if (! $assignment) {
                abort(404, 'Penugasan juri belum tersedia.');
            }
        } else {
            abort(403, 'Anda tidak berwenang melihat salinan penilaian juri.');
        }

        return view('cetak.rekap-juri', $this->cetakDokumenService->dataRekapJuri($competition, $assignment));
    }
}
