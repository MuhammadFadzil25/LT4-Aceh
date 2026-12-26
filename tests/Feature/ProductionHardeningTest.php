<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Models\Kwarcab;
use App\Models\KwardaNotification;
use App\Models\NewsPost;
use App\Models\OfficialResult;
use App\Models\Participant;
use App\Models\RegistrationTemplate;
use App\Models\Score;
use App\Models\ScoreItem;
use App\Models\ScoreRevision;
use App\Models\Team;
use App\Models\User;
use App\Services\Perlombaan\PapanSkorService;
use Database\Seeders\ProductionSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        $this->seed();
    }

    public function test_private_document_stored_on_local_disk_and_enforces_role_isolation(): void
    {
        $bandaUser = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $acehBesarUser = User::where('email', 'acehbesar@lt4aceh.id')->firstOrFail();
        $kwardaUser = User::where('email', 'koordinator@lt4aceh.id')->firstOrFail();

        $team = Team::where('kwarcab_id', $bandaUser->kwarcab_id)->where('gender', 'putra')->firstOrFail();
        $participant = $team->participants()->orderBy('slot_number')->firstOrFail();
        $doc = $participant->documents()->firstOrFail();

        Storage::disk('local')->put($doc->file_path, '%PDF-1.4 test private bytes');

        // Guest tidak boleh mengakses dokumen privat
        $this->get(route('dokumen.lihat', $doc))->assertRedirect(route('login'));

        // Kontingen lain (Aceh Besar) ditolak 403
        $this->actingAs($acehBesarUser)
            ->get(route('dokumen.lihat', $doc))
            ->assertStatus(403);

        // Kontingen pemilik & Panitia Kwarda diizinkan 200
        $this->actingAs($bandaUser)
            ->get(route('dokumen.lihat', $doc))
            ->assertStatus(200);

        $this->actingAs($kwardaUser)
            ->get(route('dokumen.unduh', $doc))
            ->assertStatus(200);
    }

    public function test_login_hides_demo_accounts_when_disabled_and_enforces_must_change_password(): void
    {
        config(['app.show_demo_accounts' => false]);

        $this->get(route('login'))
            ->assertStatus(200)
            ->assertDontSee('Login Cepat Demo');

        $user = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $user->update(['must_change_password' => true]);

        // Terkunci di halaman /profil?tab=sandi sampai sandi diperbarui
        $this->actingAs($user)
            ->get(route('kwarcab.dashboard'))
            ->assertRedirect(route('profile.edit', ['tab' => 'sandi']));

        // Tidak boleh memakai sandi default 'password'
        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertSessionHasErrors('password');

        // Ganti dengan sandi kuat membuka akses kembali
        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'PramukaAceh2027!',
                'password_confirmation' => 'PramukaAceh2027!',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertFalse((bool) $user->fresh()->must_change_password);
        $this->assertTrue(Hash::check('PramukaAceh2027!', $user->fresh()->password));

        $this->actingAs($user->fresh())
            ->get(route('kwarcab.dashboard'))
            ->assertStatus(200);
    }

    public function test_server_enforces_scoring_deadline_and_records_score_revision_on_extend_and_override(): void
    {
        $comp = Competition::with(['judgeAssignments.user', 'rubricCriteria'])
            ->where('code', 'L02')
            ->firstOrFail();

        // Set batas akhir input nilai sudah terlewat 2 jam yang lalu
        $comp->update([
            'status' => 'input_nilai',
            'start_at' => now()->subHours(4),
            'end_at' => now()->subHours(3),
            'scoring_window_minutes' => 45,
            'extended_until' => null,
        ]);

        $assignment = $comp->judgeAssignments()->firstOrFail();
        $judgeUser = $assignment->user;
        $team = Team::where('event_id', $comp->event_id)->whereNotNull('order_number')->firstOrFail();

        // Pastikan belum ada skor submitted sebelumnya untuk kombinasi lomba/tim/juri ini
        Score::where('competition_id', $comp->id)
            ->where('team_id', $team->id)
            ->where('judge_assignment_id', $assignment->id)
            ->delete();

        $scoresInput = [];
        foreach ($comp->rubricCriteria as $crit) {
            $scoresInput[$crit->id] = (float) $crit->min_score + 5;
        }

        // Juri mengirim lewat tenggat -> ditolak & otomatis dikunci (locked_late)
        $this->actingAs($judgeUser)
            ->post(route('juri.nilai.save', $team), [
                'scores' => $scoresInput,
                'notes' => 'Submit lewat batas',
                'action_mode' => 'submit',
            ])
            ->assertRedirect();

        $lockedScore = Score::where('competition_id', $comp->id)
            ->where('team_id', $team->id)
            ->where('judge_assignment_id', $assignment->id)
            ->firstOrFail();
        $this->assertSame('locked_late', $lockedScore->status);
        $this->assertSame('eskalasi_telat', $comp->fresh()->status);

        // Admin IT memperpanjang jendela input -> membuka kunci + mencatat ScoreRevision
        $admin = User::where('role', 'admin_it')->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.lomba.extend', $comp), [
                'minutes' => 30,
                'reason' => 'Gangguan jaringan di pos L02',
            ])
            ->assertRedirect(route('admin.nilai.index'));

        $this->assertSame('draft', $lockedScore->fresh()->status);
        $this->assertDatabaseHas('score_revisions', [
            'competition_id' => $comp->id,
            'changed_by' => $admin->id,
            'action_type' => 'extend_unlock',
        ]);

        // Admin IT melakukan override nilai + lampiran bukti privat -> tercatat di ScoreRevision
        $evidence = UploadedFile::fake()->create('berita-acara.pdf', 120, 'application/pdf');
        $this->actingAs($admin)
            ->post(route('admin.nilai.override'), [
                'competition_id' => $comp->id,
                'team_id' => $team->id,
                'judge_assignment_id' => $assignment->id,
                'reason' => 'Input resmi sesuai berita acara juri L02',
                'evidence' => $evidence,
                'scores' => $scoresInput,
            ])
            ->assertRedirect(route('admin.nilai.index'));

        $this->assertSame('overridden', $lockedScore->fresh()->status);
        $revision = ScoreRevision::where('competition_id', $comp->id)
            ->where('team_id', $team->id)
            ->where('action_type', 'override')
            ->firstOrFail();
        $this->assertNotNull($revision->evidence_path);
        Storage::disk('local')->assertExists($revision->evidence_path);
    }

    public function test_shared_rank_tie_rules_never_break_ties_by_order_number(): void
    {
        $event = Event::where('is_active', true)->firstOrFail();
        $comp = Competition::with(['judgeAssignments', 'rubricCriteria'])->where('code', 'L03')->firstOrFail();
        $teams = Team::where('event_id', $event->id)
            ->where('gender', 'putra')
            ->whereNotNull('order_number')
            ->orderBy('order_number')
            ->take(3)
            ->get();

        $this->assertCount(3, $teams);

        $criteria = $comp->rubricCriteria;
        $assignments = $comp->judgeAssignments;

        Score::where('competition_id', $comp->id)->delete();

        foreach ($teams as $idx => $team) {
            // Tim 0 dan Tim 1 diberi nilai persis sama (90), Tim 2 diberi 80
            $targetScore = $idx < 2 ? 90.0 : 80.0;
            foreach ($assignments as $ja) {
                $score = Score::updateOrCreate(
                    [
                        'competition_id' => $comp->id,
                        'team_id' => $team->id,
                        'judge_assignment_id' => $ja->id,
                    ],
                    [
                        'raw_total' => $targetScore,
                        'weighted_total' => $targetScore,
                        'status' => 'submitted',
                        'submitted_at' => now(),
                    ]
                );
                foreach ($criteria as $crit) {
                    ScoreItem::updateOrCreate(
                        ['score_id' => $score->id, 'rubric_criteria_id' => $crit->id],
                        ['raw_value' => $targetScore]
                    );
                }
            }
        }

        $service = app(PapanSkorService::class);
        $service->invalidateCache($event->id);
        $built = collect($service->buildForEvent($event, true))->firstWhere('id', $comp->id);
        $byTeam = collect($built['standings']['putra'])->keyBy('team_id');

        $row0 = $byTeam[$teams[0]->id];
        $row1 = $byTeam[$teams[1]->id];
        $row2 = $byTeam[$teams[2]->id];

        $this->assertSame(1, $row0['rank']);
        $this->assertTrue((bool) $row0['is_tied']);
        $this->assertSame(1, $row1['rank']);
        $this->assertTrue((bool) $row1['is_tied']);
        $this->assertSame(3, $row2['rank']);
        $this->assertFalse((bool) $row2['is_tied']);
    }

    public function test_database_partial_unique_index_prevents_duplicate_active_slot_and_allows_soft_deleted_reuse(): void
    {
        $team = Team::whereHas('participants')->firstOrFail();
        $activeSlot1 = $team->participants()->where('slot_number', 1)->firstOrFail();

        try {
            Participant::create([
                'team_id' => $team->id,
                'slot_number' => 1,
                'slot_type' => 'pinru',
                'is_pinru' => true,
                'slot_label' => 'PINRU Duplikat',
                'participant_number' => 'DUP-'.uniqid(),
                'full_name' => 'Peserta Duplikat',
                'birth_date' => '2013-05-01',
                'stage1_status' => 'draft',
                'stage2_status' => 'belum',
            ]);
            $this->fail('Constraint unik parsial seharusnya menolak slot ganda aktif.');
        } catch (QueryException $e) {
            $this->assertTrue(true);
        }

        // Soft delete peserta lama lalu buat ulang pada slot yang sama harus berhasil
        $activeSlot1->delete();

        $replacement = Participant::create([
            'team_id' => $team->id,
            'slot_number' => 1,
            'slot_type' => 'pinru',
            'is_pinru' => true,
            'slot_label' => 'PINRU Pengganti',
            'participant_number' => 'NEW-'.uniqid(),
            'full_name' => 'Peserta Pengganti Sah',
            'birth_date' => '2013-05-01',
            'stage1_status' => 'draft',
            'stage2_status' => 'belum',
        ]);

        $this->assertNotNull($replacement->id);
    }

    public function test_live_score_feed_disables_cache_and_supports_delta_version_check(): void
    {
        $first = $this->getJson('/live-score/feed');
        $first->assertStatus(200)
            ->assertJsonStructure(['changed', 'version', 'updated_at', 'competitions'])
            ->assertJson(['changed' => true]);

        $cacheControl = (string) $first->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);

        $version = $first->json('version');
        $second = $this->getJson('/live-score/feed?since='.urlencode($version));
        $second->assertStatus(200)
            ->assertExactJson([
                'changed' => false,
                'version' => $version,
                'updated_at' => $second->json('updated_at'),
            ]);
    }

    public function test_public_archive_admin_publish_official_results_and_kwarda_operational_update(): void
    {
        $admin = User::where('role', 'admin_it')->firstOrFail();
        $event = Event::where('is_active', true)->firstOrFail();

        // Admin IT menerbitkan snapshot hasil resmi & dokumen keputusan
        $this->actingAs($admin)
            ->post(route('admin.event.publish_results', $event))
            ->assertRedirect(route('admin.event.index'));

        $this->assertGreaterThan(0, OfficialResult::where('event_id', $event->id)->count());

        $pdf = UploadedFile::fake()->create('sk-resmi.pdf', 150, 'application/pdf');
        $this->actingAs($admin)
            ->post(route('admin.event.documents.store', $event), [
                'title' => 'SK Penetapan Pemenang LT-IV Aceh',
                'category' => 'keputusan',
                'document_number' => 'SK-99/LT4/2027',
                'description' => 'Keputusan resmi panitia.',
                'file' => $pdf,
            ])
            ->assertRedirect(route('admin.event.index'));

        $this->assertDatabaseHas('edition_documents', [
            'event_id' => $event->id,
            'document_number' => 'SK-99/LT4/2027',
        ]);

        // Halaman publik /arsip sudah dihapus dari landing page
        $this->get('/arsip')->assertNotFound();
        $this->get('/')->assertStatus(200)
            ->assertDontSee('href="'.url('/arsip').'"', false)
            ->assertDontSee('>Arsip Edisi<', false);

        // Verifikasi kode prestasi resmi
        $official = OfficialResult::where('event_id', $event->id)->firstOrFail();
        $this->get(route('verifikasi.qr', $official->verification_code))
            ->assertStatus(200)
            ->assertSee('Piagam &amp; Hasil Resmi Terverifikasi', false)
            ->assertSee($official->verification_code);

        // Kwarda memperbarui status kedatangan, blok tenda, kontak darurat & kesehatan regu
        $kwarda = User::where('email', 'koordinator@lt4aceh.id')->firstOrFail();
        $team = Team::where('event_id', $event->id)->firstOrFail();

        $this->actingAs($kwarda)
            ->patch(route('kwarda.monitoring.team_ops', $team), [
                'arrival_status' => 'tiba_posko',
                'camp_plot' => 'Kapling PA-B12',
                'accommodation_block' => 'Sektor Seulawah Barat',
                'emergency_contact_name' => 'Pembina Siaga Darurat',
                'emergency_contact_phone' => '0812-3456-7890',
                'health_notes' => 'Tidak ada alergi, kondisi prima.',
            ])
            ->assertRedirect(route('kwarda.monitoring.index', ['tab' => 'operasional']));

        $team->refresh();
        $this->assertSame('tiba_posko', $team->arrival_status);
        $this->assertSame('Sektor Seulawah Barat', $team->accommodation_block);
        $this->assertNotNull($team->arrived_at);
    }

    public function test_judge_score_updates_live_score_and_kwarda_feed_immediately_and_admin_can_hide_final_day(): void
    {
        $event = Event::where('is_active', true)->firstOrFail();
        $admin = User::where('role', 'admin_it')->firstOrFail();
        $kwardaHakim = User::where('email', 'koordinator@lt4aceh.id')->firstOrFail();

        $day4Comp = Competition::with(['rubricCriteria', 'judgeAssignments.user'])
            ->where('event_id', $event->id)
            ->where('day_number', 4)
            ->firstOrFail();

        $day4Comp->update([
            'status' => 'input_nilai',
            'extended_until' => now()->addMinutes(45),
        ]);

        $assignment = $day4Comp->judgeAssignments->firstOrFail();
        $judgeUser = $assignment->user;
        $team = Team::where('event_id', $event->id)->where('gender', 'putra')->whereNotNull('order_number')->orderBy('order_number')->firstOrFail();

        $beforeFeed = $this->getJson('/live-score/feed')->assertOk();
        $beforeVersion = $beforeFeed->json('version');

        $scoresPayload = [];
        foreach ($day4Comp->rubricCriteria as $crit) {
            $scoresPayload[$crit->id] = (float) $crit->max_score - 1;
        }

        // Dewan juri menginput & mengunci nilai
        $this->actingAs($judgeUser)
            ->post(route('juri.nilai.save', $team), [
                'competition_id' => $day4Comp->id,
                'mode' => 'submit',
                'scores' => $scoresPayload,
                'signature_data' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII=',
            ])
            ->assertRedirect();

        // /live-score/feed langsung berubah & mengembalikan overall
        $afterFeed = $this->getJson('/live-score/feed?since='.urlencode($beforeVersion))->assertOk();
        $afterFeed->assertJson(['changed' => true])
            ->assertJsonStructure(['changed', 'version', 'updated_at', 'competitions', 'overall']);
        $this->assertNotSame($beforeVersion, $afterFeed->json('version'));

        $pubComp = collect($afterFeed->json('competitions'))->firstWhere('id', $day4Comp->id);
        $this->assertNull($pubComp['judges'][0]['name']);

        // /kwarda/penilaian-juri/feed menampilkan nama asli Dewan Juri
        $kwardaFeed = $this->actingAs($kwardaHakim)
            ->getJson(route('kwarda.penilaian.feed'))
            ->assertOk()
            ->assertJson(['changed' => true]);
        $intComp = collect($kwardaFeed->json('competitions'))->firstWhere('id', $day4Comp->id);
        $this->assertSame($judgeUser->name, $intComp['judges'][0]['name']);

        // Admin IT menutup seluruh lomba Hari 4 untuk Malam Penutupan
        $this->actingAs($admin)
            ->post(route('admin.lomba.embargo_day'), [
                'day_number' => 4,
                'action' => 'tutup',
            ])
            ->assertRedirect(route('admin.nilai.index'));

        $hiddenDay4Count = Competition::where('event_id', $event->id)->where('day_number', 4)->where('is_embargoed', false)->count();
        $this->assertSame(0, $hiddenDay4Count);

        $embargoFeed = $this->getJson('/live-score/feed')->assertOk();
        $embargoComp = collect($embargoFeed->json('competitions'))->firstWhere('id', $day4Comp->id);
        $this->assertTrue($embargoComp['is_embargoed']);

        $putraRows = $embargoComp['standings']['putra'];
        $orderNumbers = array_map(fn ($r) => $r['order_number'] ?? 999, $putraRows);
        $sortedOrders = $orderNumbers;
        sort($sortedOrders);
        $this->assertSame($sortedOrders, $orderNumbers);

        foreach ($putraRows as $row) {
            $this->assertNull($row['public_final_score']);
            $this->assertNull($row['rank']);
            foreach ($row['judge_cells'] as $cell) {
                $this->assertSame([], $cell['items']);
                if (in_array($cell['status'], ['submitted', 'overridden'], true)) {
                    $this->assertSame('Dirahasiakan', $cell['display']);
                }
            }
        }

        // Admin IT membuka kembali seluruh lomba Hari 4
        $this->actingAs($admin)
            ->post(route('admin.lomba.embargo_day'), [
                'day_number' => 4,
                'action' => 'buka',
            ])
            ->assertRedirect(route('admin.nilai.index'));

        $reopenedFeed = $this->getJson('/live-score/feed')->assertOk();
        $reopenedComp = collect($reopenedFeed->json('competitions'))->firstWhere('id', $day4Comp->id);
        $this->assertFalse($reopenedComp['is_embargoed']);
    }

    public function test_public_notices_can_be_toggled_by_admin_and_auto_show_when_content_is_empty(): void
    {
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();
        $event = Event::where('is_active', true)->firstOrFail();

        // 1. Admin IT mengaktifkan pemberitahuan pada Perlombaan, Jadwal, dan Berita
        $this->actingAs($admin)
            ->post(route('admin.event.notices.update', $event), [
                'notices' => [
                    'perlombaan' => [
                        'enabled' => '1',
                        'title' => 'Lomba Sedang Disinkronkan',
                        'message' => 'Data mata lomba sedang diperbaiki, silakan cek berkala.',
                    ],
                    'jadwal' => [
                        'enabled' => '1',
                        'title' => 'Penjadwalan Sedang Diperbaiki',
                        'message' => 'Jadwal lomba LT-4 sedang diperbaiki, cek secara berkala.',
                    ],
                    'berita' => [
                        'enabled' => '1',
                        'title' => 'Berita Sedang Disiapkan',
                        'message' => 'Tim publikasi sedang memperbarui berita resmi.',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.event.index'));

        $this->get('/perlombaan')
            ->assertOk()
            ->assertSee('Lomba Sedang Disinkronkan')
            ->assertSee('Data mata lomba sedang diperbaiki, silakan cek berkala.');

        $this->get('/jadwal')
            ->assertOk()
            ->assertSee('Penjadwalan Sedang Diperbaiki')
            ->assertSee('Jadwal lomba LT-4 sedang diperbaiki, cek secara berkala.');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Sedang Disiapkan')
            ->assertSee('Tim publikasi sedang memperbarui berita resmi.');

        // 2. Admin IT menonaktifkan kembali seluruh pemberitahuan saat data terisi
        $this->actingAs($admin)
            ->post(route('admin.event.notices.update', $event), [
                'notices' => [
                    'perlombaan' => ['enabled' => '0'],
                    'jadwal' => ['enabled' => '0'],
                    'berita' => ['enabled' => '0'],
                ],
            ])
            ->assertRedirect(route('admin.event.index'));

        $this->get('/perlombaan')->assertOk()->assertDontSee('Lomba Sedang Disinkronkan');
        $this->get('/jadwal')->assertOk()->assertDontSee('Penjadwalan Sedang Diperbaiki');
        $this->get('/berita')->assertOk()->assertDontSee('Berita Sedang Disiapkan');

        // 3. Saat data berita kosong, pemberitahuan otomatis tampil tanpa toggle manual
        NewsPost::where('event_id', $event->id)->delete();

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Belum Ada Berita Dipublikasikan')
            ->assertSee('Cek berkala untuk pembaruan resmi');
    }

    public function test_document_rejection_sends_notification_to_kwarcab_dashboard(): void
    {
        $kwardaUser = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();
        $bandaUser = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();

        $team = Team::where('kwarcab_id', $bandaUser->kwarcab_id)->where('gender', 'putra')->firstOrFail();
        $participant = $team->participants()->orderBy('slot_number')->firstOrFail();
        $doc = $participant->documents()->firstOrFail();

        $doc->update(['stage1_status' => 'menunggu']);

        $note = 'Scan akta tidak terbaca jelas';

        $this->actingAs($kwardaUser)
            ->post(route('kwarda.administrasi.document.verify', $doc), [
                'stage' => 'berkas',
                'decision' => 'tolak',
                'note' => $note,
            ])
            ->assertRedirect();

        $notif = KwardaNotification::where('target_role', 'kwarcab')
            ->where('kwarcab_id', $bandaUser->kwarcab_id)
            ->where('message', 'like', '%'.$note.'%')
            ->latest('id')
            ->first();

        $this->assertNotNull($notif);
        $this->assertFalse(KwardaNotification::untukKwarda()->where('id', $notif->id)->exists());

        $this->actingAs($bandaUser)
            ->get(route('kwarcab.dashboard'))
            ->assertOk()
            ->assertSee($note);

        $this->actingAs($bandaUser)
            ->post(route('kwarcab.notifikasi.baca_semua'))
            ->assertRedirect();

        $this->assertSame(
            0,
            KwardaNotification::untukKwarcab($bandaUser->kwarcab_id)->where('is_read', false)->count()
        );
    }

    public function test_juri_multi_lomba_time_window_peer_status_and_data_regu(): void
    {
        $juri1 = User::where('email', 'juri1@lt4aceh.id')->firstOrFail();
        $l01 = Competition::with('rubricCriteria')->where('code', 'L01')->firstOrFail();
        $l09 = Competition::where('code', 'L09')->firstOrFail();
        $l14 = Competition::with('rubricCriteria')->where('code', 'L14')->firstOrFail();
        $team = Team::where('code', 'PA-011')->firstOrFail();

        // 1. Multi-lomba tampil di dashboard & sidebar juri1
        $this->actingAs($juri1)
            ->get(route('juri.dashboard'))
            ->assertOk()
            ->assertSee('L01')
            ->assertSee('L09')
            ->assertSee('L14')
            ->assertSee('Data Regu')
            ->assertDontSee('Unduh Form PDF')
            ->assertDontSee('Cetak Salinan Nilai')
            ->assertDontSee('2 Skema Penilaian Dewan Juri');

        // 2. L14 (terjadwal di masa depan) ditolak dengan pesan belum mulai & tidak mengunci sebagai locked_late
        $scoresL14 = [];
        foreach ($l14->rubricCriteria as $c) {
            $scoresL14[$c->id] = (float) $c->min_score + 5;
        }
        $this->actingAs($juri1)
            ->post(route('juri.nilai.save', $team), [
                'competition_id' => $l14->id,
                'lomba' => 'L14',
                'mode' => 'draft',
                'scores' => $scoresL14,
            ])
            ->assertRedirect()
            ->assertSessionHas('error', fn ($msg) => str_contains((string) $msg, 'Belum Masuk Proses Input Nilai'));

        $this->assertDatabaseMissing('scores', [
            'competition_id' => $l14->id,
            'team_id' => $team->id,
            'status' => 'locked_late',
        ]);

        // 3. L01 (selesai) ditolak karena input nilai sudah selesai
        $scoresL01 = [];
        foreach ($l01->rubricCriteria as $c) {
            $scoresL01[$c->id] = (float) $c->min_score + 5;
        }
        $this->actingAs($juri1)
            ->post(route('juri.nilai.save', $team), [
                'competition_id' => $l01->id,
                'lomba' => 'L01',
                'mode' => 'draft',
                'scores' => $scoresL01,
            ])
            ->assertRedirect();

        // 4. Status feed L09 menampilkan inisial juri & status berkas asli tanpa membocorkan nilai juri lain
        $feedResponse = $this->actingAs($juri1)
            ->getJson(route('juri.penilaian.status', ['lomba' => $l09->code]))
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure([
                'ok',
                'updated_at',
                'window_info' => ['state', 'can_input', 'badge_label'],
                'panel_judges' => [['initial', 'is_me', 'submitted_count', 'total_teams', 'official_sheet_uploaded']],
                'teams_by_gender' => ['putra', 'putri'],
            ]);

        $putraFirst = $feedResponse->json('teams_by_gender.putra.0');
        foreach ($putraFirst['peer_statuses'] as $ps) {
            if (! $ps['is_me']) {
                $this->assertNull($ps['weighted_total']);
            }
        }

        // 5. Halaman Data Regu tampil Putra/Putri dengan nama daerah (Banda Aceh Putra) tanpa nama sekolah/regu
        $this->actingAs($juri1)
            ->get(route('juri.regu'))
            ->assertOk()
            ->assertSee('Data Regu Peserta')
            ->assertSee('Banda Aceh Putra')
            ->assertDontSee('SMPN 1 Banda Aceh')
            ->assertDontSee('Rajawali Seulawah');

        // 5b. Login sebagai juri langsung mengarah ke halaman lomba aktif + flag welcome modal
        $this->post('/logout');
        $this->post('/login', [
            'email' => 'juri1@lt4aceh.id',
            'password' => 'password',
        ])
            ->assertRedirect(route('juri.penilaian', ['lomba' => 'L09']))
            ->assertSessionHas('juri_welcome_modal', true);

        // 5c. Halaman L01 menampilkan nama lomba, Juri 1 (bukan J1), Input Nilai Sudah Selesai, dan Banda Aceh Putra
        $this->actingAs($juri1)
            ->get(route('juri.penilaian', ['lomba' => 'L01']))
            ->assertOk()
            ->assertSee('Morse &amp; Semaphore', false)
            ->assertSee('Juri 1')
            ->assertSee('Input Nilai Sudah Selesai')
            ->assertSee('Banda Aceh Putra')
            ->assertDontSee('Inisial Anda pada panel');

        // 6. Upload foto berkas langsung dari tabel (inline) pada L09 berhasil & disimpan privat; L14 ditolak 423
        $photo = UploadedFile::fake()->image('lembar-nilai-l09.jpg', 640, 480);
        $uploadRes = $this->actingAs($juri1)
            ->postJson(route('juri.nilai.foto', $team), [
                'competition_id' => $l09->id,
                'lomba' => 'L09',
                'form_photo' => $photo,
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure(['ok', 'team_id', 'photo_url', 'message']);

        $this->assertNotEmpty($uploadRes->json('photo_url'));

        $storedPhoto = Score::where('competition_id', $l09->id)
            ->where('team_id', $team->id)
            ->firstOrFail();
        $this->assertNotNull($storedPhoto->form_photo_path);
        Storage::disk('local')->assertExists($storedPhoto->form_photo_path);

        $this->actingAs($juri1)
            ->postJson(route('juri.nilai.foto', $team), [
                'competition_id' => $l14->id,
                'lomba' => 'L14',
                'form_photo' => UploadedFile::fake()->image('lembar-nilai-l14.jpg', 640, 480),
            ])
            ->assertStatus(423);

        // 7. Pastikan 2 akun demo juri bernama bersih (3 lomba & 1 lomba)
        $juriMemasak = User::where('email', 'juri.memasak@lt4aceh.id')->firstOrFail();
        $this->assertSame('Ahmad Syauqi, S.Pd', $juri1->name);
        $this->assertSame(3, $juri1->judgeAssignments()->count());
        $this->assertSame('Cut Nadia Safitri, S.Pd', $juriMemasak->name);
        $this->assertSame(1, $juriMemasak->judgeAssignments()->count());
    }

    public function test_beranda_uses_clean_design_system_dynamic_timeline_and_handles_empty_production_data(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('Studio Twibbon LT-IV Aceh 2027')
            ->assertSee('Pemberian Nomor Kapling')
            ->assertSee('12 Feb – 18 Feb')
            ->assertSee('3 Apr')
            ->assertSee('4 Apr')
            ->assertDontSee('12 Feb n-')
            ->assertDontSee('pelrombaan')
            ->assertDontSee('Contoh Pratinjau')
            ->assertDontSee('Jadwal Resmi</p>', false)
            ->assertDontSee('Lokasi Kegiatan</p>', false)
            ->assertDontSee('Poster Resmi</p>', false)
            ->assertDontSee('Kabar Lapangan</p>', false)
            ->assertDontSee('Penyelenggara &amp; Sponsor', false);

        $event = Event::where('is_active', true)->firstOrFail();

        NewsPost::where('event_id', $event->id)->delete();
        EventSchedule::where('event_id', $event->id)->forceDelete();
        Competition::where('event_id', $event->id)->forceDelete();
        app(PapanSkorService::class)->invalidateCache($event->id);

        $this->get('/')
            ->assertOk()
            ->assertSee('Jadwal Resmi Belum Dipublikasikan')
            ->assertSee('Belum Ada Berita Dipublikasikan');
    }

    public function test_production_seeder_creates_clean_baseline_without_dummy_data(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach ([
            'score_items',
            'scores',
            'score_revisions',
            'score_protests',
            'competition_checkins',
            'judge_assignments',
            'rubric_criteria',
            'competitions',
            'event_schedules',
            'news_posts',
            'documents',
            'participants',
            'team_advisors',
            'contingent_leaders',
            'official_results',
            'edition_documents',
            'registration_appeals',
            'teams',
            'kwarcabs',
            'users',
            'events',
        ] as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->delete();
            }
        }
        Schema::enableForeignKeyConstraints();

        $this->seed(ProductionSeeder::class);
        $this->seed(ProductionSeeder::class);

        $this->assertSame(1, Event::count());
        $this->assertSame(23, Kwarcab::count());
        $this->assertSame(46, Team::count());
        $this->assertSame(0, Participant::count());
        $this->assertSame(0, NewsPost::count());
        $this->assertSame(0, Competition::count());
        $this->assertSame(0, Score::count());
        $this->assertSame(1, User::count());
        $this->assertTrue((bool) User::where('email', 'admin@lt4aceh.id')->firstOrFail()->must_change_password);
    }

    public function test_perlombaan_uses_clean_design_system_and_handles_empty_production_data(): void
    {
        $this->get('/perlombaan')
            ->assertOk()
            ->assertSee('Daftar Lomba')
            ->assertSee('Juknis Lomba')
            ->assertSee('L01')
            ->assertSee('Morse')
            ->assertSee('Unduh Juknis Lomba')
            ->assertSee('Unduh Rubrik Penilaian')
            ->assertSee('Kategori Lomba')
            ->assertDontSee('Menit Jendela Nilai')
            ->assertDontSee('activeComp.scoring_window_minutes')
            ->assertDontSee('Kode Rahasia Juri')
            ->assertDontSee('Struktur Kompetisi')
            ->assertDontSee('Katalog Resmi')
            ->assertDontSee('Transparansi &amp; Integritas', false)
            ->assertDontSee('Agenda Harian')
            ->assertDontSee('Kontingen Kwarcab')
            ->assertDontSee('h-[2.5px] w-7');

        $l01 = Competition::where('code', 'L01')->firstOrFail();

        $this->get(route('perlombaan.juknis', $l01))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->get(route('perlombaan.rubrik', $l01))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $event = Event::where('is_active', true)->firstOrFail();
        Competition::where('event_id', $event->id)->forceDelete();
        app(PapanSkorService::class)->invalidateCache($event->id);

        $this->get('/perlombaan')
            ->assertOk()
            ->assertSee('Daftar Perlombaan Belum Dipublikasikan')
            ->assertDontSee('Semua (0)')
            ->assertDontSee('Hari 1 (0)');
    }

    public function test_pendaftaran_uses_clean_design_system_real_window_state_and_empty_templates(): void
    {
        $this->get('/pendaftaran')
            ->assertOk()
            ->assertSee('Pendaftaran LT-IV Aceh')
            ->assertSee('6 Inti (PINRU) + 2 Cadangan')
            ->assertSee('Surat Tugas Pimpinan Kontingen')
            ->assertSeeInOrder(['Dokumen Wajib &amp; Template Resmi', 'Standar Kelengkapan Berkas'], false)
            ->assertDontSee('rgba(255, 255, 255, 0.98)')
            ->assertDontSee('Syarat Dasar')
            ->assertDontSee('Tahapan Resmi')
            ->assertDontSee('Standar Jambore')
            ->assertDontSee('Berkas Unduhan')
            ->assertDontSee('Tanya Jawab')
            ->assertDontSee('h-[2.5px] w-7');

        $event = Event::where('is_active', true)->firstOrFail();
        $event->update([
            'registration_open_at' => now()->subDays(10),
            'registration_close_at' => now()->subDay(),
        ]);

        RegistrationTemplate::where('event_id', $event->id)->forceDelete();

        $this->get('/pendaftaran')
            ->assertOk()
            ->assertSee('Pendaftaran Ditutup')
            ->assertSee('Template &amp; Dokumen Pendaftaran Belum Dipublikasikan', false);
    }

    public function test_subpages_have_no_hero_buttons_and_jadwal_berita_match_design_system(): void
    {
        $this->get('/perlombaan')
            ->assertOk()
            ->assertDontSee('rgba(255, 255, 255, 0.98)')
            ->assertDontSee('Bagikan Katalog')
            ->assertDontSee('Buka Live Score');

        $this->get('/pendaftaran')
            ->assertOk()
            ->assertDontSee('rgba(255, 255, 255, 0.98)')
            ->assertDontSee('Masuk Portal Kwarcab')
            ->assertDontSee('Unduh Template')
            ->assertDontSee('Pertanyaan Umum Pembina');

        $this->get('/jadwal')
            ->assertOk()
            ->assertSee('Jadwal Perlombaan')
            ->assertSee('Ringkasan Program')
            ->assertDontSee('rgba(255, 255, 255, 0.98)')
            ->assertDontSee('Buka Live Score')
            ->assertDontSee('Katalog Lomba')
            ->assertDontSee('Ikhtisar Pelaksanaan')
            ->assertDontSee('Aturan Penilaian Server')
            ->assertDontSee('Jendela Penilaian 30–60 Menit');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita &amp; Dokumentasi', false)
            ->assertDontSee('rgba(255, 255, 255, 0.98)')
            ->assertDontSee('Flyer Publikasi')
            ->assertDontSee('flyerModalOpen')
            ->assertDontSee('Unduh Flyer Resmi')
            ->assertDontSee('Media Center Resmi')
            ->assertDontSee('Kabar Lapangan')
            ->assertDontSee('Media Kit Resmi');

        $event = Event::where('is_active', true)->firstOrFail();
        EventSchedule::where('event_id', $event->id)->forceDelete();
        Competition::where('event_id', $event->id)->forceDelete();
        NewsPost::where('event_id', $event->id)->delete();
        app(PapanSkorService::class)->invalidateCache($event->id);

        $this->get('/jadwal')
            ->assertOk()
            ->assertSee('Jadwal Resmi Belum Dipublikasikan');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Belum Ada Berita Dipublikasikan');

        $this->get('/tv-mode')
            ->assertOk()
            ->assertSee('Live Score &amp; Penilaian Belum Dimulai', false);
    }

    public function test_preview_password_gate_protects_site_when_configured_and_unlocks_with_valid_key(): void
    {
        config(['app.preview_password' => 'PreviewLT4!2027']);

        $this->get('/')
            ->assertRedirect(route('pratinjau.form'));

        $this->get('/login')
            ->assertRedirect(route('pratinjau.form'));

        $this->getJson('/live-score/feed')
            ->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Akses pratinjau memerlukan kata sandi.',
            ]);

        $this->get(route('pratinjau.form'))
            ->assertOk()
            ->assertSee('Akses Pratinjau LT-IV Aceh');

        $this->post(route('pratinjau.verify'), ['access_key' => 'salah-banget'])
            ->assertSessionHasErrors('access_key');

        $this->post(route('pratinjau.verify'), ['access_key' => 'PreviewLT4!2027'])
            ->assertRedirect('/login');

        $this->get('/')
            ->assertOk()
            ->assertSee('Lomba Tingkat IV');

        config(['app.preview_password' => 'GantiKeyBaru2027']);

        $this->get('/')
            ->assertRedirect(route('pratinjau.form'));
    }
}
