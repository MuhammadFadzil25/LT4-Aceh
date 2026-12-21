<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Competition;
use App\Models\Document;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Models\User;
use App\Services\Perlombaan\JadwalLombaService;
use Carbon\Carbon;
use Database\Seeders\EventScheduleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardKwardaTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_shows_each_submitted_kwarcab_once_and_excludes_drafts(): void
    {
        $panitia = User::factory()->create(['role' => 'kwarda_panitia', 'is_active' => true, 'must_change_password' => false]);
        $event = Event::create([
            'slug' => 'lt4', 'name' => 'LT IV', 'location' => 'Aceh',
            'start_date' => '2027-01-01', 'end_date' => '2027-01-04',
            'age_cutoff_date' => '2027-01-01', 'is_active' => true,
        ]);
        $kwarcab = Kwarcab::create(['code' => 'BA', 'name' => 'Kota Banda Aceh']);
        $draft = Kwarcab::create(['code' => 'AB', 'name' => 'Kab. Aceh Besar']);

        foreach ([
            [$kwarcab, 'putra', 'terkunci', '2026-12-18 08:00:00'],
            [$kwarcab, 'putri', 'tahap_1_sah', '2026-12-19 08:00:00'],
            [$draft, 'putra', 'draft', null],
        ] as $index => [$region, $gender, $status, $lockedAt]) {
            Team::create([
                'event_id' => $event->id, 'kwarcab_id' => $region->id,
                'gender' => $gender, 'code' => 'R'.$index, 'name' => 'Regu '.$index,
                'registration_status' => $status, 'locked_at' => $lockedAt,
            ]);
        }

        ActivityLog::create([
            'user_id' => $panitia->id, 'role' => 'kwarda_panitia',
            'action' => 'hapus_berita', 'description' => 'Menghapus berita kegiatan.',
        ]);

        $this->actingAs($panitia)->get(route('kwarda.dashboard.aktivitas'))
            ->assertOk()
            ->assertJsonCount(1, 'registrations')
            ->assertJsonPath('registrations.0.name', 'Kwarcab Banda Aceh')
            ->assertJsonPath('registrations.0.status', 'Sudah submit')
            ->assertJsonPath('activities.0.name', $panitia->name)
            ->assertJsonPath('activities.0.role', 'Panitia')
            ->assertJsonPath('activities.0.activity', 'Menghapus berita kegiatan.');
        $this->actingAs($panitia)->get(route('kwarda.dashboard'))->assertOk()
            ->assertSee('Nama Kwarcab')
            ->assertSee('Aktivitas Kegiatan')
            ->assertDontSee('Progres Lomba 4 Hari')
            ->assertDontSee('Pintasan Operasional')
            ->assertDontSee('Alur tahapan pelaksanaan dari persiapan hingga penetapan juara.')
            ->assertDontSee('Atur Jadwal')
            ->assertDontSee('>Pantau<', false)
            ->assertDontSee('Berjalan/Sisa')
            ->assertDontSee('Batas nilai:')
            ->assertDontSee('judges_dots')
            ->assertSee('Menunggu Proses Input Nilai')
            ->assertSee('Verifikasi')
            ->assertSee('Mode Lihat');
    }

    public function test_older_activities_can_be_loaded(): void
    {
        $panitia = User::factory()->create(['role' => 'kwarda_panitia', 'is_active' => true, 'must_change_password' => false]);
        Event::create([
            'slug' => 'lt4', 'name' => 'LT IV', 'location' => 'Aceh',
            'start_date' => '2027-01-01', 'end_date' => '2027-01-04',
            'age_cutoff_date' => '2027-01-01', 'is_active' => true,
        ]);
        for ($index = 1; $index <= 51; $index++) {
            ActivityLog::create(['action' => 'kegiatan', 'description' => 'Aktivitas '.$index]);
        }

        $this->actingAs($panitia)->getJson(route('kwarda.dashboard.aktivitas'))
            ->assertOk()->assertJsonCount(50, 'activities')->assertJsonPath('hasMore', true);

        $this->actingAs($panitia)->getJson(route('kwarda.dashboard.aktivitas', ['before' => 2]))
            ->assertOk()->assertJsonCount(1, 'activities')->assertJsonPath('hasMore', false);
    }

    public function test_successful_business_actions_are_recorded_once(): void
    {
        $panitia = User::factory()->create(['role' => 'kwarda_panitia', 'is_active' => true, 'must_change_password' => false]);
        Route::middleware(['web', 'auth'])->delete('/test-kegiatan', fn () => redirect('/'))
            ->name('kwarda.berita.destroy');

        $this->actingAs($panitia)->delete('/test-kegiatan')->assertRedirect('/');
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $panitia->id, 'role' => 'kwarda_panitia',
            'action' => 'kwarda_berita_destroy', 'description' => 'Menghapus berita',
        ]);
        $this->assertDatabaseCount('activity_logs', 1);
    }

    public function test_jambore_general_schedules_visible_across_dashboards_and_public_pages(): void
    {
        $panitia = User::factory()->create([
            'role' => 'kwarda_panitia',
            'is_active' => true,
            'must_change_password' => false,
            'permissions' => ['kelola_administrasi'],
        ]);

        Event::create([
            'slug' => 'lt4-aceh-2027',
            'name' => 'Lomba Tingkat IV Aceh',
            'location' => 'Seulawah Scout Camp, Pidie, Aceh',
            'start_date' => '2027-04-04 08:00:00',
            'end_date' => '2027-04-08 17:00:00',
            'age_cutoff_date' => '2027-04-04',
            'is_active' => true,
        ]);

        $this->seed(EventScheduleSeeder::class);

        $this->assertDatabaseCount('event_schedules', 29);

        foreach (['/kwarda/dashboard', '/kwarda/jadwal', '/jadwal', '/'] as $url) {
            $response = $url === '/' || $url === '/jadwal'
                ? $this->get($url)
                : $this->actingAs($panitia)->get($url);

            $response->assertOk()
                ->assertSee('H-1')
                ->assertSee('Masuk Camp')
                ->assertSee('Upacara Pembukaan')
                ->assertSee('Malam Pentas Seni')
                ->assertSee('Upacara Penutupan');
        }
    }

    public function test_kwarda_and_admin_it_crud_general_schedules_with_permissions(): void
    {
        $event = Event::create([
            'slug' => 'lt4-aceh-2027',
            'name' => 'Lomba Tingkat IV Aceh',
            'location' => 'Seulawah Scout Camp, Pidie, Aceh',
            'start_date' => '2027-04-04 08:00:00',
            'end_date' => '2027-04-08 17:00:00',
            'age_cutoff_date' => '2027-04-04',
            'is_active' => true,
        ]);

        $unauthorized = User::factory()->create([
            'role' => 'kwarda_panitia',
            'is_active' => true,
            'must_change_password' => false,
            'permissions' => ['kelola_administrasi'],
        ]);

        $authorized = User::factory()->create([
            'role' => 'kwarda_panitia',
            'is_active' => true,
            'must_change_password' => false,
            'permissions' => ['kelola_jadwal'],
        ]);

        $admin = User::factory()->create([
            'role' => 'admin_it',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $payload = [
            'title' => 'Briefing Kedatangan Regu H-1',
            'day_number' => 0,
            'category' => 'Administrasi',
            'location_post' => 'Posko Utama Saree',
            'pic_name' => 'Cut Rizka',
            'pic_phone' => '0811-0000-111',
            'start_time' => '09:00',
            'end_time' => '10:30',
            'status' => 'terjadwal',
        ];

        $this->actingAs($unauthorized)->post(route('kwarda.jadwal.umum.store'), $payload)->assertStatus(403);

        $this->actingAs($authorized)->post(route('kwarda.jadwal.umum.store'), $payload)
            ->assertRedirect(route('kwarda.jadwal.index', ['hari' => 0]));

        $schedule = EventSchedule::where('event_id', $event->id)->firstOrFail();
        $this->assertSame('U01', $schedule->code);

        $this->actingAs($unauthorized)->patch(route('kwarda.jadwal.umum.update', $schedule), array_merge($payload, ['title' => 'Ubah Ditolak']))
            ->assertStatus(403);

        $this->actingAs($authorized)->patch(route('kwarda.jadwal.umum.update', $schedule), array_merge($payload, [
            'title' => 'Briefing Kedatangan Diperbarui',
            'status' => 'selesai',
        ]))->assertRedirect(route('kwarda.jadwal.index', ['hari' => 0]));

        $this->assertDatabaseHas('event_schedules', [
            'id' => $schedule->id,
            'title' => 'Briefing Kedatangan Diperbarui',
            'status' => 'selesai',
        ]);

        $this->actingAs($unauthorized)->delete(route('kwarda.jadwal.umum.destroy', $schedule))->assertStatus(403);
        $this->actingAs($authorized)->delete(route('kwarda.jadwal.umum.destroy', $schedule))
            ->assertRedirect(route('kwarda.jadwal.index', ['hari' => 0]));
        $this->assertSoftDeleted('event_schedules', ['id' => $schedule->id]);

        // Admin IT CRUD
        $this->actingAs($admin)->post(route('admin.jadwal.umum.store'), array_merge($payload, [
            'title' => 'Malam Pentas Seni Admin',
            'day_number' => 2,
            'category' => 'Pentas Seni',
        ]))->assertRedirect(route('admin.jadwal.index'));

        $adminSchedule = EventSchedule::where('title', 'Malam Pentas Seni Admin')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.jadwal.umum.update', $adminSchedule), array_merge($payload, [
            'title' => 'Malam Pentas Seni Final',
            'day_number' => 2,
            'category' => 'Pentas Seni',
            'status' => 'berlangsung',
        ]))->assertRedirect(route('admin.jadwal.index'));

        $this->assertDatabaseHas('event_schedules', [
            'id' => $adminSchedule->id,
            'title' => 'Malam Pentas Seni Final',
            'status' => 'berlangsung',
        ]);

        $this->actingAs($admin)->delete(route('admin.jadwal.umum.destroy', $adminSchedule))
            ->assertRedirect(route('admin.jadwal.index'));
        $this->assertSoftDeleted('event_schedules', ['id' => $adminSchedule->id]);
    }

    public function test_rundown_auto_status_wib_kwarcab_readonly_and_permissions(): void
    {
        $event = Event::create([
            'slug' => 'lt4-aceh-2027',
            'name' => 'Lomba Tingkat IV Aceh',
            'location' => 'Seulawah Scout Camp, Pidie, Aceh',
            'start_date' => '2027-04-04 08:00:00',
            'end_date' => '2027-04-08 17:00:00',
            'age_cutoff_date' => '2027-04-04',
            'is_active' => true,
        ]);

        $service = app(JadwalLombaService::class);
        $compStart = Carbon::create(2027, 4, 4, 8, 0, 0, 'Asia/Jakarta');
        $compEnd = Carbon::create(2027, 4, 4, 10, 0, 0, 'Asia/Jakarta');

        $this->assertSame('terjadwal', $service->resolveEffectiveStatus('terjadwal', $compStart, $compEnd, 'lomba', Carbon::create(2027, 4, 4, 7, 30, 0, 'Asia/Jakarta')));
        $this->assertSame('berlangsung', $service->resolveEffectiveStatus('terjadwal', $compStart, $compEnd, 'lomba', Carbon::create(2027, 4, 4, 9, 0, 0, 'Asia/Jakarta')));
        $this->assertSame('input_nilai', $service->resolveEffectiveStatus('terjadwal', $compStart, $compEnd, 'lomba', Carbon::create(2027, 4, 4, 10, 15, 0, 'Asia/Jakarta')));
        $this->assertSame('selesai', $service->resolveEffectiveStatus('selesai', $compStart, $compEnd, 'lomba', Carbon::create(2027, 4, 4, 10, 15, 0, 'Asia/Jakarta')));

        $this->assertSame('berlangsung', $service->resolveEffectiveStatus('terjadwal', $compStart, $compEnd, 'umum', Carbon::create(2027, 4, 4, 9, 0, 0, 'Asia/Jakarta')));
        $this->assertSame('selesai', $service->resolveEffectiveStatus('terjadwal', $compStart, $compEnd, 'umum', Carbon::create(2027, 4, 4, 10, 5, 0, 'Asia/Jakarta')));

        Competition::create([
            'event_id' => $event->id,
            'code' => 'L01',
            'name' => 'Morse',
            'slug' => 'l01-morse',
            'day_number' => 1,
            'category' => 'Pengetahuan & Teknik',
            'location_post' => 'Lapangan Utama',
            'start_at' => $compStart,
            'end_at' => $compEnd,
            'scoring_window_minutes' => 45,
            'status' => 'terjadwal',
        ]);

        $kw = Kwarcab::create(['code' => '0101', 'name' => 'Kota Banda Aceh']);
        $kwarcabUser = User::factory()->create(['role' => 'kwarcab', 'kwarcab_id' => $kw->id, 'is_active' => true, 'must_change_password' => false]);
        Team::create(['event_id' => $event->id, 'kwarcab_id' => $kw->id, 'gender' => 'putra', 'code' => 'PA-01', 'name' => 'Elang']);

        $this->actingAs($kwarcabUser)->get(route('kwarcab.dashboard'))
            ->assertOk()
            ->assertSee('Rundown LT-IV')
            ->assertSee('Hanya Lihat')
            ->assertDontSee('>Kelola<', false);

        $jadwalPic = User::factory()->create([
            'role' => 'kwarda_panitia',
            'committee_type' => 'kwarda',
            'is_active' => true,
            'must_change_password' => false,
            'permissions' => ['kelola_jadwal'],
        ]);

        $this->actingAs($jadwalPic)->get(route('kwarda.dashboard'))
            ->assertOk()
            ->assertSee('Semua Jadwal')
            ->assertSee('Kelola');
    }

    public function test_administrasi_statuses_committee_badges_and_admin_only_registration_window(): void
    {
        $event = Event::create([
            'slug' => 'lt4-aceh-2027',
            'name' => 'Lomba Tingkat IV Aceh',
            'location' => 'Seulawah Scout Camp, Pidie, Aceh',
            'start_date' => '2027-04-04 08:00:00',
            'end_date' => '2027-04-08 17:00:00',
            'age_cutoff_date' => '2027-04-04',
            'is_active' => true,
        ]);

        $kw = Kwarcab::create(['code' => '0101', 'name' => 'Kota Banda Aceh']);
        Team::create([
            'event_id' => $event->id,
            'kwarcab_id' => $kw->id,
            'gender' => 'putra',
            'code' => 'PA-01',
            'name' => 'Elang',
            'registration_status' => 'tahap_1_sah',
            'locked_at' => now(),
            'camp_plot' => 'Kapling PA-01',
        ]);

        $kwarda = User::factory()->create([
            'role' => 'kwarda_panitia',
            'committee_type' => 'kwarda',
            'is_active' => true,
            'must_change_password' => false,
            'permissions' => ['kelola_pendaftaran', 'kelola_administrasi'],
        ]);
        User::factory()->create([
            'role' => 'kwarda_panitia',
            'committee_type' => 'panitia',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        User::factory()->create([
            'role' => 'kwarda_panitia',
            'committee_type' => 'kwarda_panitia',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($kwarda)->get(route('kwarda.administrasi'))
            ->assertOk()
            ->assertSee('Sudah Submit')
            ->assertSee('Lolos Administrasi')
            ->assertSee('Kapling &amp; Kit', false)
            ->assertSee('Kapling PA-01')
            ->assertDontSee('Gagal Verifikasi');

        $this->actingAs($kwarda)->get(route('kwarda.petugas.index'))
            ->assertOk()
            ->assertSee('Kwarda')
            ->assertSee('Panitia')
            ->assertSee('Kwarda &amp; Panitia', false);

        // Jadwal buka/tutup pendaftaran hanya boleh diubah Admin IT
        $this->actingAs($kwarda)->put(route('kwarda.pendaftaran.jadwal'), [
            'registration_open_at' => '2027-01-01T08:00',
            'registration_close_at' => '2027-03-01T23:59',
            'min_age_years' => 11,
            'max_age_years' => 15,
        ])->assertStatus(403);
    }

    public function test_administrasi_kwarcab_modals_and_bindamping_auto_reopen(): void
    {
        Storage::fake('local');

        $event = Event::create([
            'slug' => 'lt4-aceh-2027',
            'name' => 'Lomba Tingkat IV Aceh',
            'location' => 'Seulawah Scout Camp, Pidie, Aceh',
            'start_date' => '2027-04-04 08:00:00',
            'end_date' => '2027-04-08 17:00:00',
            'age_cutoff_date' => '2027-04-04',
            'is_active' => true,
        ]);

        $kw = Kwarcab::create(['code' => '0101', 'name' => 'Kota Banda Aceh']);
        $team = Team::create([
            'event_id' => $event->id,
            'kwarcab_id' => $kw->id,
            'gender' => 'putra',
            'code' => 'PA-01',
            'name' => 'Elang',
            'registration_status' => 'terkunci',
            'locked_at' => now(),
        ]);

        $advisor = TeamAdvisor::create([
            'team_id' => $team->id,
            'full_name' => 'Pembina Putra Uji',
            'nta_number' => 'NTA-001',
            'qualification' => 'KML',
            'phone' => '0812-1111-2222',
        ]);

        $participant = Participant::create([
            'team_id' => $team->id,
            'slot_number' => 1,
            'slot_type' => 'inti',
            'slot_label' => 'Banda Aceh Putra 1',
            'is_pinru' => true,
            'full_name' => 'Muhammad Uji',
            'birth_date' => '2013-05-10',
            'nisn' => '1234567890',
            'bpjs_number' => '1234567890123',
        ]);

        Storage::disk('local')->put('docs/advisor-kta.pdf', '%PDF-1.4 test');
        Storage::disk('local')->put('docs/student-akta.pdf', '%PDF-1.4 test');

        $advisorDoc = Document::create([
            'documentable_type' => TeamAdvisor::class,
            'documentable_id' => $advisor->id,
            'doc_type' => 'kta_bindamping',
            'doc_label' => 'KTA Pramuka Bindamping',
            'file_path' => 'docs/advisor-kta.pdf',
            'original_filename' => 'advisor-kta.pdf',
            'stage1_status' => 'menunggu',
            'stage2_status' => 'belum_cek',
        ]);

        Document::create([
            'documentable_type' => Participant::class,
            'documentable_id' => $participant->id,
            'doc_type' => 'akta_lahir',
            'doc_label' => 'Akta Kelahiran / Kartu Keluarga',
            'file_path' => 'docs/student-akta.pdf',
            'original_filename' => 'student-akta.pdf',
            'stage1_status' => 'menunggu',
            'stage2_status' => 'belum_cek',
        ]);

        $kwarda = User::factory()->create([
            'role' => 'kwarda_panitia',
            'committee_type' => 'kwarda',
            'is_active' => true,
            'must_change_password' => false,
            'permissions' => ['kelola_administrasi'],
        ]);

        $this->actingAs($kwarda)->get(route('kwarda.administrasi.kwarcab', $kw))
            ->assertOk()
            ->assertSee('Identitas & Berkas Bindamping', false)
            ->assertSee('Identitas Siswa', false)
            ->assertSee('Sahkan Semua Berkas')
            ->assertSee('Sebelumnya')
            ->assertSee('Berikutnya')
            ->assertSee('Dokumen Pendamping Pelengkap Regu');

        $this->actingAs($kwarda)->post(route('kwarda.administrasi.document.verify', $advisorDoc), [
            'stage' => 'berkas',
            'decision' => 'valid',
            'tab' => 'putra',
        ])->assertRedirect(route('kwarda.administrasi.kwarcab', [
            'kwarcab' => $kw->id,
            'tab' => 'putra',
            'dokumen' => 'bindamping',
        ]));

        $this->assertDatabaseHas('documents', [
            'id' => $advisorDoc->id,
            'stage1_status' => 'valid',
        ]);
    }
}
