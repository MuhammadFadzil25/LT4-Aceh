<?php

namespace App\Http\Controllers\DewanJuri;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Perlombaan\PenilaianJuriService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DashboardJuriController extends Controller
{
    public function __construct(
        private readonly PenilaianJuriService $penilaianJuriService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        return view('juri.dashboard', $this->penilaianJuriService->buildDashboardData(Auth::user(), $this->activeEvent()));
    }

    public function pilihSkema(Request $request)
    {
        $assignment = $this->penilaianJuriService->resolveAssignment(
            Auth::user(),
            $this->activeEvent(),
            $request->input('lomba', $request->query('lomba')),
            $request->filled('competition_id') ? (int) $request->input('competition_id') : null
        );

        if (! $assignment || ! $assignment->competition) {
            abort(403, 'Anda belum ditugaskan pada mata lomba aktif.');
        }

        $validated = $request->validate([
            'scoring_scheme' => ['required', Rule::in(['skema_1_langsung', 'skema_2_pasca_lomba'])],
        ]);

        $label = $this->penilaianJuriService->pilihSkema($assignment, $validated['scoring_scheme'], Auth::user());

        return back()->with('success', 'Metode penilaian aktif diubah ke '.$label.'.');
    }

    public function konfirmasiKesiapan(Request $request)
    {
        $assignment = $this->penilaianJuriService->resolveAssignment(
            Auth::user(),
            $this->activeEvent(),
            $request->input('lomba', $request->query('lomba')),
            $request->filled('competition_id') ? (int) $request->input('competition_id') : null
        );

        if (! $assignment || ! $assignment->competition) {
            abort(403, 'Anda belum ditugaskan pada mata lomba aktif.');
        }

        $this->penilaianJuriService->konfirmasiKesiapan($assignment, Auth::user());

        return back()->with('success', 'Kehadiran di Pos '.$assignment->competition->location_post.' dan Pakta Integritas berhasil dikonfirmasi.');
    }
}
