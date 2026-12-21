<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\OfficialResult;
use App\Models\Participant;
use App\Models\Team;

class VerifikasiQrController extends Controller
{
    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(string $code)
    {
        $activeEvent = $this->activeEvent();
        $cleanCode = strtoupper(trim($code));

        $officialResult = OfficialResult::with(['event', 'competition', 'team.kwarcab', 'team.advisor'])
            ->whereRaw('UPPER(verification_code) = ?', [$cleanCode])
            ->first();

        $team = $officialResult?->team;

        if (! $team) {
            $team = Team::with(['kwarcab', 'advisor'])
                ->where('event_id', $activeEvent->id)
                ->where(function ($q) use ($cleanCode) {
                    $q->whereRaw('UPPER(code) = ?', [$cleanCode])
                        ->orWhereRaw('UPPER(simt_number) = ?', [$cleanCode])
                        ->orWhereRaw('UPPER(simp_number) = ?', [$cleanCode]);
                })
                ->first();
        }

        $participant = null;
        if (! $team) {
            $participant = Participant::with(['team.kwarcab', 'team.advisor'])
                ->whereHas('team', fn ($q) => $q->where('event_id', $activeEvent->id))
                ->whereRaw('UPPER(participant_number) = ?', [$cleanCode])
                ->first();
            $team = $participant?->team;
        }

        $competition = null;
        if (! $team && ! $officialResult) {
            $competition = Competition::where('event_id', $activeEvent->id)
                ->whereRaw('UPPER(code) = ?', [$cleanCode])
                ->first();
        }

        $achievements = $team
            ? OfficialResult::with(['event', 'competition'])
                ->where('team_id', $team->id)
                ->orderByRaw('CASE WHEN competition_id IS NULL THEN 0 ELSE 1 END')
                ->orderBy('rank')
                ->get()
            : collect();

        return view('cetak.verifikasi', [
            'activeEvent' => $officialResult?->event ?? $activeEvent,
            'code' => $cleanCode,
            'team' => $team,
            'participant' => $participant,
            'competition' => $competition,
            'officialResult' => $officialResult,
            'achievements' => $achievements,
        ]);
    }
}
