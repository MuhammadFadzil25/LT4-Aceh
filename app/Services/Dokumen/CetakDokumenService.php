<?php

namespace App\Services\Dokumen;

use App\Models\Competition;
use App\Models\JudgeAssignment;
use App\Models\Score;
use App\Models\Team;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Support\Collection;

class CetakDokumenService
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly PapanSkorService $papanSkorService,
        private readonly PembuatPdfService $pembuatPdfService,
    ) {}

    /**
     * @return array<int, array<int, bool>>
     */
    public function makeQrGrid(string $seedText): array
    {
        $hash = hash('sha256', $seedText);
        $size = 9;
        $grid = [];

        for ($r = 0; $r < $size; $r++) {
            $row = [];
            for ($c = 0; $c < $size; $c++) {
                $isFinder = ($r < 3 && $c < 3) || ($r < 3 && $c >= $size - 3) || ($r >= $size - 3 && $c < 3);
                if ($isFinder) {
                    $row[] = true;
                } else {
                    $idx = ($r * $size + $c) % strlen($hash);
                    $row[] = hexdec($hash[$idx]) >= 7;
                }
            }
            $grid[] = $row;
        }

        return $grid;
    }

    /**
     * @return array<string, mixed>
     */
    public function dataBukti(Team $team): array
    {
        $team->load(['event', 'kwarcab', 'advisor.documents', 'participants.documents']);
        $cleanName = $this->identitasKontingenService->cleanRegionName($team->kwarcab?->name);

        return [
            'team' => $team,
            'event' => $team->event,
            'kwarcabTitle' => 'Kwarcab '.$cleanName,
            'cleanName' => $cleanName,
            'participants' => $team->participants->where('stage1_status', '!=', 'diganti_cadangan')->values(),
            'qrGrid' => $this->makeQrGrid('BUKTI|'.$team->id.'|'.$team->code.'|'.($team->order_number ?? '0')),
            'verificationCode' => strtoupper(substr(hash('sha1', 'LT4-BUKTI-'.$team->id.'-'.$team->code), 0, 10)),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function dataBeritaAcara(Competition $competition): array
    {
        $competition->load(['event', 'judgeAssignments.user']);
        $allComps = $this->papanSkorService->buildForEvent($competition->event, false);

        return [
            'competition' => $competition,
            'compData' => collect($allComps)->firstWhere('id', $competition->id),
            'event' => $competition->event,
            'judges' => $competition->judgeAssignments->sortBy('judge_index')->values(),
            'qrGrid' => $this->makeQrGrid('BA|'.$competition->id.'|'.$competition->code),
            'verificationCode' => strtoupper(substr(hash('sha1', 'LT4-BA-'.$competition->id.'-'.$competition->code), 0, 10)),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function dataPiagam(Team $team): array
    {
        $team->load(['event', 'kwarcab', 'advisor', 'participants']);
        $cleanName = $this->identitasKontingenService->cleanRegionName($team->kwarcab?->name);
        $overall = $this->papanSkorService->buildOverallStandings($team->event, true);
        $overallEntry = collect($overall['standings'][$team->gender] ?? [])->firstWhere('team_id', $team->id);

        $competitions = $this->papanSkorService->buildForEvent($team->event, true);
        $achievements = [];
        foreach ($competitions as $c) {
            $row = collect($c['standings'][$team->gender] ?? [])->firstWhere('team_id', $team->id);
            if ($row && in_array($row['rank'], [1, 2, 3], true)) {
                $achievements[] = 'Juara '.$row['rank'].' · '.$c['name'];
            }
        }

        $recipients = collect();
        if ($team->advisor) {
            $recipients->push([
                'name' => $team->advisor->full_name,
                'role' => 'Pembina Pendamping Regu '.ucfirst($team->gender),
                'number' => $team->advisor->nta_number ?: $team->code.'-BP',
            ]);
        }

        foreach ($team->participants->where('stage1_status', '!=', 'diganti_cadangan') as $p) {
            $recipients->push([
                'name' => $p->full_name,
                'role' => $p->is_pinru ? 'Pimpinan Regu (PINRU) · '.$team->name : 'Anggota Regu · '.$team->name,
                'number' => $p->participant_number ?: $team->code.'-'.$p->slot_number,
            ]);
        }

        return [
            'team' => $team,
            'event' => $team->event,
            'kwarcabTitle' => 'Kwarcab '.$cleanName,
            'overallEntry' => $overallEntry,
            'achievements' => $achievements,
            'recipients' => $recipients,
            'qrGrid' => $this->makeQrGrid('PIAGAM|'.$team->id.'|'.$team->code),
            'verificationCode' => strtoupper(substr(hash('sha1', 'LT4-PIAGAM-'.$team->id.'-'.$team->code), 0, 10)),
        ];
    }

    /**
     * @return array{putra: Collection, putri: Collection}
     */
    public function anonymousCompetitionTeams(Competition $competition): array
    {
        $teams = Team::where('event_id', $competition->event_id)
            ->where(function ($q) {
                $q->whereNotNull('order_number')
                    ->orWhereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah', 'terkunci', 'tahap_1_revisi'])
                    ->orWhereHas('kwarcab', fn ($kq) => $kq->where('is_dummy_showcase', true));
            })
            ->orderBy('code')
            ->get(['id', 'code', 'gender']);

        return [
            'putra' => $teams->where('gender', 'putra')->values(),
            'putri' => $teams->where('gender', 'putri')->values(),
        ];
    }

    public function generateFormJuriPdf(Competition $competition): string
    {
        $competition->load(['event', 'rubricCriteria']);
        $criteria = $competition->rubricCriteria->sortBy('sort_order')->values();
        $teamsByGender = $this->anonymousCompetitionTeams($competition);

        $lines = [
            'BLANKO FORM PENILAIAN DEWAN JURI (SISTEM ANTI-BIAS KODE REGU)',
            'Mata Lomba : '.$competition->code.' - '.$competition->name,
            'Pelaksanaan: Hari '.$competition->day_number.' | Pos: '.$competition->location_post.' | PIC: '.($competition->pic_name ?: 'Tim Lomba'),
            'Waktu      : '.($competition->start_at?->format('H:i') ?? '-').' - '.($competition->end_at?->format('H:i') ?? '-').' WIB | Jendela Input: '.$competition->scoring_window_minutes.' Menit',
            '',
            'A. INDIKATOR RUBRIK PENILAIAN ('.$criteria->count().' INDIKATOR):',
        ];

        foreach ($criteria as $idx => $c) {
            $lines[] = sprintf(
                '   %d. %s | Rentang: %d-%d | Bobot: %d%%',
                $idx + 1,
                $c->name,
                (int) $c->min_score,
                (int) $c->max_score,
                (int) round((float) $c->weight * 100)
            );
        }

        $lines[] = '';
        $lines[] = 'B. DAFTAR KODE REGU PUTRA ('.$teamsByGender['putra']->count().' Regu):';
        $lines[] = '   '.($teamsByGender['putra']->pluck('code')->implode(' | ') ?: 'Belum ada regu terverifikasi');
        $lines[] = '';
        $lines[] = 'C. DAFTAR KODE REGU PUTRI ('.$teamsByGender['putri']->count().' Regu):';
        $lines[] = '   '.($teamsByGender['putri']->pluck('code')->implode(' | ') ?: 'Belum ada regu terverifikasi');
        $lines[] = '';
        $lines[] = 'ATURAN: Dilarang menulis identitas sekolah/kabupaten pada lembar fisik.';
        $lines[] = 'TTD Dewan Juri: ________________________    PIC Lomba: ________________________';

        return $this->pembuatPdfService->generate(
            'FORM PENILAIAN JURI '.$competition->code.' - '.strtoupper($competition->name),
            $lines
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function dataRekapJuri(Competition $competition, JudgeAssignment $assignment): array
    {
        $criteria = $competition->rubricCriteria->sortBy('sort_order')->values();
        $teamsByGender = $this->anonymousCompetitionTeams($competition);
        $scoresByTeam = Score::with('items')
            ->where('competition_id', $competition->id)
            ->where('judge_assignment_id', $assignment->id)
            ->get()
            ->keyBy('team_id');

        return [
            'competition' => $competition,
            'event' => $competition->event,
            'assignment' => $assignment,
            'criteria' => $criteria,
            'teamsByGender' => $teamsByGender,
            'scoresByTeam' => $scoresByTeam,
            'qrGrid' => $this->makeQrGrid('REKAP-JURI|'.$competition->id.'|'.$assignment->id),
            'verificationCode' => strtoupper(substr(hash('sha1', 'LT4-RJ-'.$competition->id.'-'.$assignment->id), 0, 10)),
        ];
    }
}
