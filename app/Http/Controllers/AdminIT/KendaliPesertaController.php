<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Services\AdminIT\PusatKendaliService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KendaliPesertaController extends Controller
{
    public function __construct(
        private readonly PusatKendaliService $pusatKendaliService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $event = $this->activeEvent();

        $teams = Team::with('kwarcab')
            ->withCount(['participants' => fn ($q) => $q->where('stage1_status', '!=', 'diganti_cadangan')])
            ->where('event_id', $event->id)
            ->orderBy('kwarcab_id')
            ->orderBy('gender')
            ->get()
            ->map(fn (Team $t) => [
                'id' => $t->id,
                'code' => $t->code,
                'name' => $t->name,
                'gender' => $t->gender,
                'kwarcab_id' => $t->kwarcab_id,
                'kwarcab_title' => $t->kwarcab?->displayTitle() ?? '-',
                'school_name' => $t->school_name,
                'school_gudep_number' => $t->school_gudep_number,
                'order_number' => $t->order_number,
                'camp_plot' => $t->camp_plot,
                'registration_status' => $t->registration_status,
                'participants_count' => (int) $t->participants_count,
            ])->values()->all();

        $participants = Participant::with(['team.kwarcab'])
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->orderBy('team_id')
            ->orderBy('slot_number')
            ->get()
            ->map(fn (Participant $p) => [
                'id' => $p->id,
                'team_id' => $p->team_id,
                'team_code' => $p->team?->code ?? '-',
                'kwarcab_id' => $p->team?->kwarcab_id,
                'kwarcab_title' => $p->team?->kwarcab?->displayTitle() ?? '-',
                'gender' => $p->team?->gender ?? 'putra',
                'slot_number' => $p->slot_number,
                'slot_label' => $p->slot_label,
                'full_name' => $p->full_name,
                'birth_date' => $p->birth_date?->format('Y-m-d'),
                'birth_date_label' => $p->birth_date?->translatedFormat('d M Y') ?? '-',
                'nisn' => $p->nisn,
                'bpjs_number' => $p->bpjs_number,
                'kta_number' => $p->kta_number,
                'sku_level' => $p->sku_level ?? 'Rakit',
                'stage1_status' => $p->stage1_status,
                'stage2_status' => $p->stage2_status,
            ])->values()->all();

        return view('admin-it.peserta', [
            'activeEvent' => $event,
            'teams' => $teams,
            'participants' => $participants,
            'kwarcabs' => Kwarcab::orderBy('code')->get(['id', 'code', 'name']),
        ]);
    }

    public function simpanPeserta(Request $request)
    {
        $validated = $request->validate([
            'team_id' => ['required', 'integer', Rule::exists('teams', 'id')],
            'slot_number' => ['required', 'integer', 'min:1', 'max:8'],
            'full_name' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date'],
            'nisn' => ['required', 'digits:10'],
            'bpjs_number' => ['required', 'digits:13'],
            'kta_number' => ['nullable', 'string', 'max:40'],
            'sku_level' => ['nullable', Rule::in(['Ramu', 'Rakit', 'Terap'])],
        ]);

        $result = $this->pusatKendaliService->simpanPeserta($this->activeEvent(), $validated, Auth::user());
        if (! $result['ok']) {
            return back()->with('error', $result['error'])->withInput();
        }

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta "'.$result['participant']->full_name.'" berhasil ditambahkan.');
    }

    public function perbaruiPeserta(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date'],
            'nisn' => ['required', 'digits:10'],
            'bpjs_number' => ['required', 'digits:13'],
            'kta_number' => ['nullable', 'string', 'max:40'],
            'sku_level' => ['nullable', Rule::in(['Ramu', 'Rakit', 'Terap'])],
            'stage1_status' => ['required', Rule::in(['menunggu', 'sah', 'ditolak'])],
            'stage2_status' => ['required', Rule::in(['belum_daftar_ulang', 'sah_fisik', 'tidak_sesuai'])],
        ]);

        $this->pusatKendaliService->perbaruiPeserta($participant, $validated, Auth::user());

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Data peserta "'.$participant->full_name.'" berhasil diperbarui.');
    }

    public function perbaruiRegu(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'school_name' => ['nullable', 'string', 'max:150'],
            'order_number' => ['nullable', 'integer', 'min:1', 'max:99'],
            'camp_plot' => ['nullable', 'string', 'max:64'],
            'registration_status' => ['required', Rule::in(['draft', 'terkunci', 'tahap_1_revisi', 'tahap_1_sah', 'tahap_2_sah'])],
        ]);

        $this->pusatKendaliService->perbaruiRegu($team, $validated, Auth::user());

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Data regu '.$team->code.' diperbarui.');
    }

    public function hapusPeserta(Participant $participant)
    {
        $name = $this->pusatKendaliService->hapusPeserta($participant, Auth::user());

        return back()->with('success', 'Peserta "'.$name.'" dipindahkan ke Arsip / Sampah oleh Admin IT.');
    }

    public function gantiPesertaDarurat(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'replacement_letter_number' => ['required', 'string', 'max:100'],
            'full_name' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date'],
            'nisn' => ['required', 'digits:10'],
            'bpjs_number' => ['required', 'digits:13'],
            'kta_number' => ['nullable', 'string', 'max:40'],
        ]);

        $result = $this->pusatKendaliService->gantiPesertaDarurat($participant, $validated, Auth::user());
        if (! $result['ok']) {
            return back()->with('error', $result['error'])->withInput();
        }

        return back()->with('success', 'Penggantian Hari-H untuk '.$validated['full_name'].' berhasil diproses dan dikirim ke antrean Validasi Lapangan.');
    }
}
