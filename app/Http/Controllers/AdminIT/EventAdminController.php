<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\EditionDocument;
use App\Models\Event;
use App\Models\OfficialResult;
use App\Models\Team;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventAdminController extends Controller
{
    public function __construct(
        private readonly LogAktivitasService $notifikasiService,
        private readonly PapanSkorService $papanSkorService,
    ) {}

    public function index()
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $events = Event::with(['editionDocuments.publisher'])
            ->withCount(['officialResults', 'editionDocuments'])
            ->orderByDesc('is_active')
            ->orderBy('id')
            ->get();

        return view('admin-it.event', [
            'activeEvent' => $activeEvent,
            'events' => $events,
        ]);
    }

    public function simpanEvent(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'short_name' => ['required', 'string', 'max:30'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:180'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'min_age_years' => ['required', 'integer', 'min:9', 'max:14'],
            'max_age_years' => ['required', 'integer', 'min:12', 'max:17', 'gte:min_age_years'],
            'guidebook_url' => ['nullable', 'string', 'max:255'],
            'flyer' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', Rule::in(['mendatang', 'aktif', 'selesai'])],
        ]);

        $flyerPath = 'images/flyer/flyer-lt4-aceh.jpg';
        if ($request->hasFile('flyer')) {
            $stored = $request->file('flyer')->store('flyer', 'public');
            $flyerPath = 'storage/'.$stored;
        }

        $event = Event::create([
            'slug' => Str::slug($validated['short_name'].'-'.$validated['name']).'-'.Str::lower(Str::random(4)),
            'name' => $validated['name'],
            'short_name' => $validated['short_name'],
            'tagline' => ($validated['tagline'] ?? null) ?: null,
            'location' => $validated['location'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'registration_open_at' => now(),
            'registration_close_at' => $validated['start_date'],
            'age_cutoff_date' => $validated['start_date'],
            'min_age_years' => $validated['min_age_years'],
            'max_age_years' => $validated['max_age_years'],
            'flyer_path' => $flyerPath,
            'guidebook_url' => ($validated['guidebook_url'] ?? null) ?: '#pendaftaran',
            'status' => $validated['status'],
            'is_active' => false,
        ]);

        $this->notifikasiService->catatLog(
            'admin_tambah_event',
            Auth::user()->name.' menambahkan event baru: '.$event->name.'.',
            'berhasil',
            Event::class,
            $event->id
        );

        return redirect()->route('admin.event.index')->with('success', 'Event "'.$event->name.'" berhasil dibuat.');
    }

    public function perbaruiEvent(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'short_name' => ['required', 'string', 'max:30'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:180'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'min_age_years' => ['required', 'integer', 'min:9', 'max:14'],
            'max_age_years' => ['required', 'integer', 'min:12', 'max:17', 'gte:min_age_years'],
            'guidebook_url' => ['nullable', 'string', 'max:255'],
            'flyer' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', Rule::in(['mendatang', 'aktif', 'selesai'])],
        ]);

        $flyerPath = $event->flyer_path ?: 'images/flyer/flyer-lt4-aceh.jpg';
        if ($request->hasFile('flyer')) {
            $stored = $request->file('flyer')->store('flyer', 'public');
            $flyerPath = 'storage/'.$stored;
        }

        $event->update([
            'name' => $validated['name'],
            'short_name' => $validated['short_name'],
            'tagline' => $validated['tagline'] ?? $event->tagline,
            'location' => $validated['location'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'min_age_years' => $validated['min_age_years'],
            'max_age_years' => $validated['max_age_years'],
            'guidebook_url' => ($validated['guidebook_url'] ?? null) ?: ($event->guidebook_url ?: '#pendaftaran'),
            'flyer_path' => $flyerPath,
            'status' => $validated['status'],
        ]);

        $this->notifikasiService->catatLog(
            'admin_ubah_event',
            Auth::user()->name.' memperbarui detail event: '.$event->name.'.',
            'berhasil',
            Event::class,
            $event->id
        );

        return redirect()->route('admin.event.index')->with('success', 'Data event "'.$event->name.'" diperbarui.');
    }

    public function aktifkanEvent(Event $event)
    {
        Event::query()->update(['is_active' => false]);
        $event->update(['is_active' => true, 'status' => 'aktif']);

        $this->notifikasiService->catatLog(
            'admin_ganti_event',
            Auth::user()->name.' mengaktifkan event utama: '.$event->name.'.',
            'berhasil',
            Event::class,
            $event->id
        );

        return redirect()->route('admin.event.index')
            ->with('success', 'Event aktif dialihkan ke: '.$event->name);
    }

    public function hapusEvent(Event $event)
    {
        if ($event->is_active) {
            return back()->with('error', 'Tidak dapat mengarsipkan event yang sedang aktif.');
        }

        $name = $event->name;
        $event->delete();

        $this->notifikasiService->catatLog(
            'admin_arsip_event',
            Auth::user()->name.' mengarsipkan event (soft delete): '.$name.'.',
            'berhasil',
            Event::class,
            $event->id
        );

        return redirect()->route('admin.event.index')->with('success', 'Event "'.$name.'" dipindahkan ke Arsip / Sampah.');
    }

    public function terbitkanHasilResmi(Event $event)
    {
        $this->papanSkorService->invalidateCache($event->id);
        $competitions = $this->papanSkorService->buildForEvent($event, true);
        $overall = $this->papanSkorService->buildOverallStandings($event, true);
        $teamCodes = Team::where('event_id', $event->id)->pluck('code', 'id');
        $year = $event->start_date?->format('Y') ?? now()->format('Y');
        $publishedAt = now();
        $savedCount = 0;

        foreach ($competitions as $comp) {
            if ($comp['is_embargoed']) {
                continue;
            }
            foreach (['putra', 'putri'] as $gender) {
                foreach ($comp['standings'][$gender] as $row) {
                    if ($row['rank'] === null || $row['public_final_score'] === null || $row['is_disqualified']) {
                        continue;
                    }
                    $tCode = $teamCodes[$row['team_id']] ?? ('T'.$row['team_id']);
                    $vCode = strtoupper('LT4-RES-'.$year.'-'.$comp['code'].'-'.$tCode);

                    OfficialResult::updateOrCreate(
                        [
                            'event_id' => $event->id,
                            'competition_id' => $comp['id'],
                            'team_id' => $row['team_id'],
                            'gender' => $gender,
                        ],
                        [
                            'rank' => (int) $row['rank'],
                            'is_tied' => (bool) ($row['is_tied'] ?? false),
                            'final_score' => (float) $row['public_final_score'],
                            'gold_count' => $row['rank'] === 1 ? 1 : 0,
                            'silver_count' => $row['rank'] === 2 ? 1 : 0,
                            'bronze_count' => $row['rank'] === 3 ? 1 : 0,
                            'points' => match ((int) $row['rank']) {
                                1 => 3, 2 => 2, 3 => 1, default => 0
                            },
                            'predicate' => $row['rank'] <= 3 ? ('Juara '.$row['rank']) : 'Peserta Finalis',
                            'verification_code' => $vCode,
                            'published_by' => Auth::id(),
                            'published_at' => $publishedAt,
                        ]
                    );
                    $savedCount++;
                }
            }
        }

        foreach (['putra', 'putri'] as $gender) {
            foreach ($overall['standings'][$gender] as $entry) {
                if (($entry['completed_competitions'] ?? 0) < 1) {
                    continue;
                }
                $tCode = $teamCodes[$entry['team_id']] ?? ('T'.$entry['team_id']);
                $vCode = strtoupper('LT4-RES-'.$year.'-UMUM-'.$tCode);

                OfficialResult::updateOrCreate(
                    [
                        'event_id' => $event->id,
                        'competition_id' => null,
                        'team_id' => $entry['team_id'],
                        'gender' => $gender,
                    ],
                    [
                        'rank' => (int) $entry['rank'],
                        'is_tied' => (bool) ($entry['is_tied'] ?? false),
                        'final_score' => (float) $entry['average_score'],
                        'gold_count' => (int) $entry['gold'],
                        'silver_count' => (int) $entry['silver'],
                        'bronze_count' => (int) $entry['bronze'],
                        'points' => (int) $entry['points'],
                        'predicate' => $entry['predicate'] ?? 'Peserta Aktif',
                        'verification_code' => $vCode,
                        'published_by' => Auth::id(),
                        'published_at' => $publishedAt,
                    ]
                );
                $savedCount++;
            }
        }

        $this->notifikasiService->catatLog(
            'admin_terbitkan_hasil_resmi',
            Auth::user()->name.' menerbitkan '.$savedCount.' arsip hasil resmi ('.$event->short_name.') ke halaman Arsip & Verifikasi Prestasi.',
            'berhasil',
            Event::class,
            $event->id
        );

        return redirect()->route('admin.event.index')
            ->with('success', $savedCount.' catatan hasil resmi & prestasi untuk "'.$event->name.'" berhasil diterbitkan.');
    }

    public function simpanDokumenKeputusan(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(['hasil_final', 'berita_acara', 'jadwal', 'keputusan', 'sertifikat'])],
            'document_number' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $path = $request->file('file')->store('edisi/dokumen/'.$event->id, 'public');

        $doc = EditionDocument::create([
            'event_id' => $event->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'document_number' => ($validated['document_number'] ?? null) ?: null,
            'description' => ($validated['description'] ?? null) ?: null,
            'file_path' => $path,
            'published_by' => Auth::id(),
            'published_at' => now(),
        ]);

        $this->notifikasiService->catatLog(
            'admin_tambah_dokumen_edisi',
            Auth::user()->name.' mengunggah dokumen keputusan resmi "'.$doc->title.'" pada edisi '.$event->short_name.'.',
            'berhasil',
            EditionDocument::class,
            $doc->id
        );

        return redirect()->route('admin.event.index')
            ->with('success', 'Dokumen keputusan "'.$doc->title.'" diterbitkan ke Arsip Edisi.');
    }

    public function hapusDokumenKeputusan(EditionDocument $document)
    {
        $title = $document->title;
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        $this->notifikasiService->catatLog(
            'admin_hapus_dokumen_edisi',
            Auth::user()->name.' menghapus dokumen keputusan "'.$title.'" dari Arsip Edisi.',
            'berhasil',
            EditionDocument::class,
            $document->id
        );

        return redirect()->route('admin.event.index')
            ->with('success', 'Dokumen keputusan "'.$title.'" dihapus.');
    }

    public function simpanPemberitahuanPublik(Request $request, Event $event)
    {
        $validated = $request->validate([
            'notices' => ['required', 'array'],
            'notices.perlombaan.enabled' => ['nullable', 'boolean'],
            'notices.perlombaan.title' => ['nullable', 'string', 'max:140'],
            'notices.perlombaan.message' => ['nullable', 'string', 'max:500'],
            'notices.jadwal.enabled' => ['nullable', 'boolean'],
            'notices.jadwal.title' => ['nullable', 'string', 'max:140'],
            'notices.jadwal.message' => ['nullable', 'string', 'max:500'],
            'notices.berita.enabled' => ['nullable', 'boolean'],
            'notices.berita.title' => ['nullable', 'string', 'max:140'],
            'notices.berita.message' => ['nullable', 'string', 'max:500'],
        ]);

        $defaults = Event::defaultPublicNotices();
        $payload = [];
        $activeLabels = [];

        foreach ($defaults as $key => $default) {
            $input = $validated['notices'][$key] ?? [];
            $enabled = (bool) ($input['enabled'] ?? false);
            $title = trim((string) ($input['title'] ?? ''));
            $message = trim((string) ($input['message'] ?? ''));

            $payload[$key] = [
                'enabled' => $enabled,
                'title' => $title !== '' ? $title : $default['title'],
                'message' => $message !== '' ? $message : $default['message'],
            ];

            if ($enabled) {
                $activeLabels[] = $default['label'];
            }
        }

        $event->update(['public_notices' => $payload]);

        $summary = empty($activeLabels)
            ? 'menonaktifkan seluruh banner pemberitahuan publik'
            : 'mengaktifkan banner pemberitahuan publik pada: '.implode(', ', $activeLabels);

        $this->notifikasiService->catatLog(
            'admin_ubah_pemberitahuan_publik',
            Auth::user()->name.' '.$summary.' ('.$event->short_name.').',
            'berhasil',
            Event::class,
            $event->id
        );

        return redirect()->route('admin.event.index')
            ->with('success', 'Pemberitahuan halaman publik (Perlombaan, Jadwal, Berita) berhasil diperbarui.');
    }
}
