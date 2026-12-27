<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\RubricCriterion;
use App\Services\Perlombaan\ManajemenLombaService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ManajemenLombaPanitiaController extends Controller
{
    public function __construct(
        private readonly ManajemenLombaService $manajemenLombaService,
        private readonly PapanSkorService $papanSkorService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request)
    {
        $event = $this->activeEvent();
        $competitions = $this->manajemenLombaService->mappedCompetitions($event);
        $compCol = collect($competitions);

        $stats = [
            'total_competitions' => $compCol->count(),
            'total_criteria' => $compCol->sum(fn (array $c) => count($c['criteria'])),
            'completed_count' => $compCol->where('status', 'selesai')->count(),
            'late_count' => $compCol->where('status', 'eskalasi_telat')->count(),
        ];

        return view('panitia.lomba', [
            'activeEvent' => $event,
            'competitions' => $competitions,
            'stats' => $stats,
            'judges' => $this->papanSkorService->daftarJuri(),
            'openLombaId' => $request->query('open_lomba') ? (int) $request->query('open_lomba') : null,
        ]);
    }

    public function simpan(Request $request)
    {
        $this->pastikanHakAksesKwarda('kelola_lomba');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'day_number' => ['nullable', 'integer', 'min:1', 'max:4'],
            'category' => ['nullable', 'string', 'max:64'],
            'location_post' => ['nullable', 'string', 'max:120'],
            'pic_name' => ['nullable', 'string', 'max:120'],
            'pic_phone' => ['nullable', 'string', 'max:30'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', Rule::when($request->filled('start_time') && $request->filled('end_time'), ['after:start_time'])],
            'scoring_window_minutes' => ['nullable', 'integer', 'min:15', 'max:180'],
            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
        ]);

        $competition = $this->manajemenLombaService->simpanLomba($this->activeEvent(), $validated, Auth::user());

        return redirect()->route('panitia.lomba.index')->with('success', 'Mata lomba '.$competition->code.' · '.$competition->name.' berhasil ditambahkan.');
    }

    public function perbarui(Request $request, Competition $competition)
    {
        $this->pastikanHakAksesKwarda('kelola_lomba');

        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:24', Rule::unique('competitions', 'code')->ignore($competition->id)],
            'name' => ['required', 'string', 'max:150'],
            'day_number' => ['nullable', 'integer', 'min:1', 'max:4'],
            'category' => ['nullable', 'string', 'max:64'],
            'location_post' => ['nullable', 'string', 'max:120'],
            'pic_name' => ['nullable', 'string', 'max:120'],
            'pic_phone' => ['nullable', 'string', 'max:30'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', Rule::when($request->filled('start_time') && $request->filled('end_time'), ['after:start_time'])],
            'scoring_window_minutes' => ['nullable', 'integer', 'min:15', 'max:180'],
            'status' => ['nullable', Rule::in(['terjadwal', 'berlangsung', 'input_nilai', 'selesai', 'eskalasi_telat'])],
            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
        ]);

        $this->manajemenLombaService->perbaruiLomba($this->activeEvent(), $competition, $validated, Auth::user());

        return redirect()->route('panitia.lomba.index', ['open_lomba' => $competition->id])
            ->with('success', 'Perubahan lomba '.$competition->name.' tersimpan.');
    }

    public function hapus(Competition $competition)
    {
        $this->pastikanHakAksesKwarda('kelola_lomba');

        $title = $this->manajemenLombaService->hapusLomba($competition, Auth::user());

        return redirect()->route('panitia.lomba.index')->with('success', 'Mata lomba '.$title.' berhasil dihapus.');
    }

    public function simpanRubrik(Request $request, Competition $competition)
    {
        $this->pastikanHakAksesKwarda('kelola_lomba');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'min_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_score' => ['required', 'numeric', 'gt:min_score', 'max:100'],
            'weight_percent' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $criterion = $this->manajemenLombaService->simpanRubrik($competition, $validated, Auth::user());

        return redirect()->route('panitia.lomba.index', ['open_lomba' => $competition->id])
            ->with('success', 'Indikator rubrik "'.$criterion->name.'" ditambahkan.');
    }

    public function perbaruiRubrik(Request $request, Competition $competition, RubricCriterion $criterion)
    {
        $this->pastikanHakAksesKwarda('kelola_lomba');

        if ($criterion->competition_id !== $competition->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'min_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_score' => ['required', 'numeric', 'gt:min_score', 'max:100'],
            'weight_percent' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $this->manajemenLombaService->perbaruiRubrik($competition, $criterion, $validated, Auth::user());

        return redirect()->route('panitia.lomba.index', ['open_lomba' => $competition->id])
            ->with('success', 'Indikator "'.$validated['name'].'" diperbarui.');
    }

    public function hapusRubrik(Competition $competition, RubricCriterion $criterion)
    {
        $this->pastikanHakAksesKwarda('kelola_lomba');

        if ($criterion->competition_id !== $competition->id) {
            abort(404);
        }

        $name = $this->manajemenLombaService->hapusRubrik($competition, $criterion, Auth::user());

        return redirect()->route('panitia.lomba.index', ['open_lomba' => $competition->id])
            ->with('success', 'Indikator "'.$name.'" dihapus.');
    }

    public function sinkronJuri(Request $request, Competition $competition)
    {
        $this->pastikanHakAksesKwarda('kelola_juri', 'kelola_lomba');

        $filteredIds = array_values(array_filter(
            (array) $request->input('judge_user_ids', []),
            fn ($v) => $v !== null && $v !== ''
        ));
        $request->merge(['judge_user_ids' => $filteredIds]);

        $validated = $request->validate([
            'judge_user_ids' => ['nullable', 'array', 'max:5'],
            'judge_user_ids.*' => ['required', 'integer', 'distinct', Rule::exists('users', 'id')->where('role', 'juri')],
        ], [
            'judge_user_ids.max' => 'Maksimal 5 dewan juri per mata lomba.',
            'judge_user_ids.*.distinct' => 'Setiap kursi juri harus diisi oleh orang yang berbeda.',
        ]);

        $result = $this->manajemenLombaService->sinkronJuri($competition, $validated['judge_user_ids'] ?? [], Auth::user());
        if (! $result['ok']) {
            return back()->with('error', $result['error']);
        }

        return redirect()->route('panitia.lomba.index', ['open_lomba' => $competition->id])
            ->with('success', 'Penugasan '.$result['count'].' Dewan Juri pada '.$competition->code.' berhasil diperbarui.');
    }
}
