<?php

namespace App\Http\Controllers\Kwarda;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\ScoreRevision;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Request;

class PenilaianKwardaController extends Controller
{
    public function __construct(private readonly PapanSkorService $papanSkorService) {}

    public function index(Request $request)
    {
        $this->pastikanHakAksesKwarda('lihat_penilaian_juri');

        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $competitions = $this->papanSkorService->buildForEvent($event, false);

        $selectedDay = max(1, min(4, (int) $request->query('hari', 1)));
        $selectedCompCode = $request->query('lomba');

        if ($selectedCompCode) {
            $matched = collect($competitions)->firstWhere('code', $selectedCompCode);
            if ($matched) {
                $selectedDay = (int) $matched['day_number'];
            }
        }

        $initialGender = $request->query('gender') === 'putri' ? 'putri' : 'putra';

        $revisions = ScoreRevision::with(['competition', 'team.kwarcab', 'judgeAssignment.user', 'changedBy'])
            ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
            ->latest()
            ->limit(60)
            ->get();

        return view('kwarda.penilaian', [
            'activeEvent' => $event,
            'competitions' => $competitions,
            'selectedDay' => $selectedDay,
            'selectedCompCode' => $selectedCompCode,
            'initialGender' => $initialGender,
            'revisions' => $revisions,
            'scoreVersion' => $this->papanSkorService->scoreboardVersion($event),
            'updatedAt' => now('Asia/Jakarta')->format('H:i:s').' WIB',
        ]);
    }

    public function feed(Request $request)
    {
        $this->pastikanHakAksesKwarda('lihat_penilaian_juri');

        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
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
            'competitions' => $this->papanSkorService->buildForEvent($event, false),
        ], 200, $headers);
    }
}
