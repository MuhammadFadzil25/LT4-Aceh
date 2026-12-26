<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionCheckin;
use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\KwardaNotification;
use App\Models\NewsPost;
use App\Models\Participant;
use App\Models\RegistrationAppeal;
use App\Models\RegistrationTemplate;
use App\Models\Score;
use App\Models\ScoreProtest;
use App\Models\Team;
use App\Models\User;
use App\Services\Perlombaan\PapanSkorService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Lt4LandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_and_template_downloads_work_without_dummy_text(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Lomba Tingkat IV')
            ->assertSee('Daftar Sekarang')
            ->assertSee('Buat Twibbon')
            ->assertSee('Studio Twibbon LT-IV Aceh 2027')
            ->assertDontSee('Nama / Regu / Asal Kwarcab')
            ->assertSee('LT-V Nasional')
            ->assertDontSee('Daftar Regu per Kabupaten / Kota')
            ->assertSee('Agenda Pelaksanaan LT-IV Aceh')
            ->assertDontSee('Ringkasan Jadwal 4 Hari')
            ->assertSee('Minggu, 4 April')
            ->assertSee('Rabu, 7 April 2027')
            ->assertSee('4 Tahapan Untuk LT-IV Aceh 2027')
            ->assertSee('Galeri Seulawah Scout Camp')
            ->assertDontSee('from-[#F1F7F3]')
            ->assertDontSee('Flyer Utama')
            ->assertSee('maps.google.com/maps')
            ->assertSee('Seulawah Camp')
            ->assertSee('Kwarda Aceh')
            ->assertSee('seulawah-drone-panorama.jpg')
            ->assertSee('/perlombaan')
            ->assertSee('/pendaftaran')
            ->assertSee('/jadwal')
            ->assertSee('/berita');

        $this->get('/perlombaan')
            ->assertStatus(200)
            ->assertSee('Daftar Lomba')
            ->assertSee('Juknis Lomba')
            ->assertDontSee('Kode Rahasia Juri')
            ->assertSee('L01')
            ->assertSee('Morse');

        $this->get('/pendaftaran')
            ->assertStatus(200)
            ->assertSee('Pendaftaran LT-IV Aceh')
            ->assertSee('Alur Pendaftaran')
            ->assertSee('6 Inti (PINRU) + 2 Cadangan')
            ->assertSeeInOrder(['Dokumen Wajib &amp; Template Resmi', 'Standar Kelengkapan Berkas'], false)
            ->assertSee('Petunjuk Teknis (Juknis) LT-IV Kwarda Aceh 2027')
            ->assertDontSee('Direktori 23 Kabupaten');

        $template = RegistrationTemplate::firstOrFail();
        $this->get('/template-pendaftaran/'.$template->id.'/unduh')
            ->assertStatus(200);

        $this->get('/jadwal')
            ->assertStatus(200)
            ->assertSee('Jadwal Perlombaan')
            ->assertSee('Ringkasan Program')
            ->assertSee('Minggu, 4 April')
            ->assertSee('Rabu, 7 April 2027');

        $this->get('/jadwal?hari=2')
            ->assertStatus(200)
            ->assertSee('Penjelajahan');

        $this->get('/berita')
            ->assertStatus(200)
            ->assertSee('Berita &amp; Dokumentasi', false)
            ->assertDontSee('Flyer Publikasi')
            ->assertDontSee('flyerModalOpen');

        $this->get('/tv-mode')
            ->assertStatus(200)
            ->assertSee('Posko Utama Seulawah Scout Camp, Pidie, Aceh')
            ->assertSee('Ganti Mata Lomba')
            ->assertSee('Regu Putra')
            ->assertSee('Regu Putri')
            ->assertSee('Banda Aceh Putra')
            ->assertSee('Banda Aceh Putri');

        $this->get('/live-score/feed')
            ->assertStatus(200)
            ->assertJsonStructure(['updated_at', 'competitions'])
            ->assertJsonFragment(['display_name' => 'Banda Aceh Putra']);

        $this->get('/klasemen')
            ->assertStatus(200)
            ->assertSee('Klasemen Medali')
            ->assertSee('Banda Aceh Putra');

        $this->get('/verifikasi/PA-011')
            ->assertStatus(200)
            ->assertSee('Dokumen / Identitas Terverifikasi Resmi')
            ->assertSee('Kwarcab Banda Aceh');

        $this->get('/verifikasi/LT4-PA-01-01')
            ->assertStatus(200)
            ->assertSee('Muhammad Farhan');

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('LT4 ACEH')
            ->assertSee('Portal Pengguna Resmi')
            ->assertSee('seulawah-drone-panorama.jpg')
            ->assertSee('admin@lt4aceh.id')
            ->assertSee('lapangan@lt4aceh.id')
            ->assertSee('pidiejaya@lt4aceh.id')
            ->assertDontSee('Dummy Kontingen');

        $this->assertSame(0, Document::where('file_path', 'like', 'dummy/%')->count());
    }

    public function test_login_and_admin_it_role_switcher_work(): void
    {
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Role Switcher Admin IT');

        $this->post('/dashboard/switch-role', ['role' => 'kwarda_panitia'])
            ->assertRedirect('/kwarda/dashboard');

        $this->get('/kwarda/dashboard')
            ->assertStatus(200)
            ->assertSee('Akses Admin IT')
            ->assertSee('Administrasi')
            ->assertSee('Manajemen Pendaftaran')
            ->assertSee('Panitia')
            ->assertSee('Manajemen Juri')
            ->assertSee('Manajemen Jadwal')
            ->assertSee('Kembali ke Admin IT');

        $this->post('/dashboard/switch-role', ['role' => 'kwarcab'])
            ->assertRedirect('/kwarcab/dashboard');

        $this->get('/kwarcab/dashboard')
            ->assertStatus(200)
            ->assertSee('Proses Pendaftaran')
            ->assertSee('Data Kwarcab')
            ->assertSee('Regu Putra')
            ->assertSee('Regu Putri');

        $this->post('/dashboard/switch-role', ['role' => 'juri'])
            ->assertRedirect('/juri/dashboard');

        $this->get('/juri/dashboard')
            ->assertStatus(200)
            ->assertSee('Akses Admin IT')
            ->assertSee('Dewan Juri')
            ->assertSee('Kembali ke Admin IT');

        $this->post('/dashboard/switch-role', ['role' => 'reset'])
            ->assertRedirect('/admin/dashboard');
    }

    public function test_role_middleware_enforces_strict_isolation_and_blocks_inactive_users(): void
    {
        $kwarcab = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $kwarda = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();
        $juri = User::where('email', 'juri1@lt4aceh.id')->firstOrFail();
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();

        $this->actingAs($kwarcab)->get('/kwarcab/dashboard')->assertStatus(200);
        $this->actingAs($kwarcab)->get('/kwarda/dashboard')->assertStatus(403);
        $this->actingAs($kwarcab)->get('/kwarda/administrasi')->assertStatus(403);
        $this->actingAs($kwarcab)->get('/kwarda/pendaftaran')->assertStatus(403);
        $this->actingAs($kwarcab)->get('/kwarda/petugas')->assertStatus(403);
        $this->actingAs($kwarcab)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($kwarcab)->get('/juri/dashboard')->assertStatus(403);

        $this->actingAs($kwarda)->get('/kwarda/dashboard')->assertStatus(200);
        $this->actingAs($kwarda)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($kwarda)->get('/kwarcab/dashboard')->assertStatus(403);
        $this->actingAs($kwarda)->get('/juri/dashboard')->assertStatus(403);

        $this->actingAs($juri)->get('/juri/dashboard')->assertStatus(200);
        $this->actingAs($juri)->get('/kwarda/dashboard')->assertStatus(403);
        $this->actingAs($juri)->get('/kwarcab/dashboard')->assertStatus(403);
        $this->actingAs($juri)->get('/admin/dashboard')->assertStatus(403);

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/kwarda/dashboard')->assertStatus(403);

        // Akun nonaktif tidak dapat masuk
        $inactive = User::create([
            'name' => 'Petugas Nonaktif',
            'email' => 'nonaktif@lt4aceh.id',
            'password' => Hash::make('password'),
            'role' => 'kwarda_panitia',
            'is_active' => false,
        ]);

        $this->post('/login', ['email' => $inactive->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
    }

    public function test_kwarda_two_officer_verification_locks_autosync_kit_export_and_print(): void
    {
        $verifikatorOnline = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();
        $petugasLapangan = User::where('email', 'lapangan@lt4aceh.id')->firstOrFail();

        // Sidebar lengkap Kwarda tanpa Akses Cepat dan memakai Notifikasi Masuk (bukan Log Aktivitas)
        $this->actingAs($verifikatorOnline)
            ->get('/kwarda/dashboard')
            ->assertStatus(200)
            ->assertSee('Administrasi')
            ->assertSee('Manajemen Pendaftaran')
            ->assertSee('Panitia')
            ->assertSee('Manajemen Lomba')
            ->assertSee('Manajemen Juri')
            ->assertSee('Manajemen Jadwal')
            ->assertSee('Operasional Hari-H')
            ->assertSee('Notifikasi Masuk')
            ->assertDontSee('Log Aktivitas Sistem')
            ->assertDontSee('Akses Cepat');

        $bandaAceh = Kwarcab::where('code', '0101')->firstOrFail();
        $this->actingAs($verifikatorOnline)
            ->get('/kwarda/administrasi')
            ->assertStatus(200)
            ->assertSee('Kwarcab Banda Aceh')
            ->assertSee('Kwarcab Aceh Besar')
            ->assertSee('Unduh Rekapan')
            ->assertDontSee('Operator Kota Banda Aceh');

        // Detail Banda Aceh memuat Dokumen Pendukung Kwarcab, Pelengkap Regu & tanpa Jejak Audit Aktivitas
        $this->actingAs($verifikatorOnline)
            ->get('/kwarda/administrasi/kwarcab/'.$bandaAceh->id)
            ->assertStatus(200)
            ->assertSee('Kwarcab Banda Aceh')
            ->assertSee('Dokumen Pendukung Kwarcab')
            ->assertSee('Dokumen Pendamping Pelengkap Regu')
            ->assertSee('Regu Putra')
            ->assertSee('Regu Putri')
            ->assertSee('M. Iqbal Maulana, S.Pd')
            ->assertSee('Muhammad Farhan')
            ->assertSee('Banda Aceh Putra 1')
            ->assertSee('PINRU')
            ->assertSee('Hendra Wijaya, S.Pd')
            ->assertSee('Cut Rizka Amelia, S.Pd')
            ->assertDontSee('Jejak Audit Aktivitas')
            ->assertDontSee('Sekretariat Kwarda Aceh');

        // Aturan Kunci Validasi: dokumen yang sudah Valid tidak boleh ditolak ulang oleh Kwarda
        $team = Team::where('code', 'PA-011')->firstOrFail();
        $slot1 = $team->participants()->where('slot_number', 1)->firstOrFail();
        $validDoc = $slot1->documents()->firstOrFail();

        $this->actingAs($verifikatorOnline)
            ->post('/kwarda/administrasi/dokumen/'.$validDoc->id.'/verifikasi', [
                'stage' => 'berkas',
                'decision' => 'tolak',
                'note' => 'Coba ubah yang sudah sah',
            ])->assertSessionHas('error');

        // Petugas Lapangan Hari-H memvalidasi fisik Slot 2 Banda Aceh Putra yang masih belum_cek -> Auto-Sync Team jadi tahap_2_sah
        $slot2 = $team->participants()->where('slot_number', 2)->firstOrFail();
        $this->actingAs($petugasLapangan)
            ->post('/kwarda/administrasi/peserta/'.$slot2->id.'/validasi-lapangan-semua')
            ->assertRedirect();

        $slot2->refresh();
        $team->refresh();
        $this->assertSame('sah_fisik', $slot2->stage2_status);
        $this->assertSame('tahap_2_sah', $team->registration_status);

        // Dokumen yang sudah sesuai_fisik juga terkunci bagi Kwarda
        $slot2Doc = $slot2->documents()->firstOrFail();
        $this->actingAs($petugasLapangan)
            ->post('/kwarda/administrasi/dokumen/'.$slot2Doc->id.'/verifikasi', [
                'stage' => 'lapangan',
                'decision' => 'tidak_sesuai',
                'note' => 'Coba ubah fisik terkunci',
            ])->assertSessionHas('error');

        // Checklist Serah Terima Kit Hari-H
        $this->actingAs($petugasLapangan)
            ->post('/kwarda/administrasi/regu/'.$team->id.'/kit', [
                'kit_receiver_name' => 'M. Iqbal Maulana, S.Pd',
                'simp_number' => 'SIMP-2027/PA/001',
                'kit_items' => ['id_card', 'scarf', 'kaos'],
            ])->assertRedirect();
        $this->assertNotNull($team->fresh()->kit_received_at);

        // Export CSV & Route Cetak (Bukti, ID Card) & Stream Dokumen PDF
        $this->actingAs($verifikatorOnline)->get('/kwarda/administrasi/export')->assertStatus(200);
        $this->actingAs($verifikatorOnline)->get('/cetak/regu/'.$team->id.'/bukti')->assertStatus(200)->assertSee('TANDA BUKTI PENDAFTARAN');
        $this->actingAs($verifikatorOnline)->get('/cetak/regu/'.$team->id.'/simt')->assertNotFound();
        $this->actingAs($verifikatorOnline)->get('/cetak/regu/'.$team->id.'/idcard')->assertStatus(200)->assertSee('Muhammad Farhan');
        $this->actingAs($verifikatorOnline)->get('/dokumen/'.$validDoc->id.'/lihat')->assertStatus(200);

        // Kwarcab lain dilarang melihat dokumen milik Banda Aceh
        $acehBesarUser = User::where('email', 'acehbesar@lt4aceh.id')->firstOrFail();
        $this->actingAs($acehBesarUser)->get('/dokumen/'.$validDoc->id.'/lihat')->assertStatus(403);

        // Manajemen Pendaftaran, Panitia (Detail Saja) & Direktori Juri (Detail Saja)
        $this->actingAs($verifikatorOnline)->get('/kwarda/pendaftaran')->assertStatus(200)->assertSee('Jadwal Pendaftaran (Otomatis)');
        $this->actingAs($verifikatorOnline)
            ->get('/kwarda/petugas')
            ->assertStatus(200)
            ->assertSee('Cut Rizka Amelia, S.Pd')
            ->assertSee('Detail')
            ->assertDontSee('Tambah Petugas');
        $this->actingAs($verifikatorOnline)
            ->get('/kwarda/juri')
            ->assertStatus(200)
            ->assertSee('Detail')
            ->assertDontSee('Tambah Akun Juri');

        // Hendra (izin Administrasi, Pendaftaran, Publikasi) DITOLAK 403 saat mengubah Lomba atau Jadwal
        $l01 = Competition::where('code', 'L01')->firstOrFail();
        $this->actingAs($verifikatorOnline)->post('/kwarda/lomba', [
            'code' => 'L98',
            'name' => 'Lomba Tanpa Izin',
            'day_number' => 2,
            'location_post' => 'Lapangan Utama',
            'start_time' => '09:00',
            'end_time' => '10:30',
        ])->assertStatus(403);
        $this->actingAs($verifikatorOnline)->patch('/kwarda/jadwal/'.$l01->id, [
            'day_number' => 2,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'scoring_window_minutes' => 45,
            'location_post' => 'Lapangan Utama B',
            'status' => 'selesai',
        ])->assertStatus(403);

        // Koordinator Bidang Lomba (Drs. Muhammad Yunus: izin Lomba, Juri, Jadwal, Operasional) ditolak 403 di Administrasi, tetapi sukses di Lomba + PIC & Jadwal
        $koordinatorLomba = User::where('email', 'koordinator@lt4aceh.id')->firstOrFail();
        $this->actingAs($koordinatorLomba)
            ->post('/kwarda/administrasi/dokumen/'.$slot2Doc->id.'/verifikasi', [
                'stage' => 'berkas',
                'decision' => 'tolak',
            ])->assertStatus(403);

        $this->actingAs($koordinatorLomba)
            ->get('/kwarda/lomba')
            ->assertStatus(200)
            ->assertSee('L01')
            ->assertSee('PIC Lomba')
            ->assertDontSee('Pengetahuan &amp; Teknik', false);

        $this->actingAs($koordinatorLomba)->post('/kwarda/lomba', [
            'code' => 'L99',
            'name' => 'Lomba Navigasi Tambahan',
            'day_number' => 2,
            'location_post' => 'Lapangan Utama',
            'pic_name' => 'Pembina PIC Navigasi',
            'pic_phone' => '0812-6999-8888',
            'start_time' => '09:00',
            'end_time' => '10:30',
            'scoring_window_minutes' => 45,
        ])->assertRedirect('/kwarda/lomba');
        $createdComp = Competition::where('code', 'L99')->firstOrFail();
        $this->assertSame('Pembina PIC Navigasi', $createdComp->pic_name);
        $this->actingAs($koordinatorLomba)->delete('/kwarda/lomba/'.$createdComp->id)->assertRedirect('/kwarda/lomba');
        $this->assertSoftDeleted('competitions', ['id' => $createdComp->id]);

        // Multi-lomba: juri1 dapat ditugaskan ke lebih dari 1 lomba; duplikat di lomba sama tetap ditolak
        $l02 = Competition::where('code', 'L02')->firstOrFail();
        $juriOnL01 = User::where('email', 'juri1@lt4aceh.id')->firstOrFail();
        $standby1 = User::where('email', 'standby1@lt4aceh.id')->firstOrFail();
        $standby2 = User::where('email', 'standby2@lt4aceh.id')->firstOrFail();
        $this->actingAs($koordinatorLomba)->post('/kwarda/lomba/'.$l02->id.'/juri', [
            'judge_user_ids' => [$juriOnL01->id, $juriOnL01->id, $standby1->id],
        ])->assertSessionHasErrors('judge_user_ids.0');
        $this->actingAs($koordinatorLomba)->post('/kwarda/lomba/'.$l02->id.'/juri', [
            'judge_user_ids' => [$juriOnL01->id, $standby1->id, $standby2->id],
        ])->assertRedirect('/kwarda/lomba');
        $this->assertGreaterThanOrEqual(2, $juriOnL01->judgeAssignments()->count());

        $this->actingAs($koordinatorLomba)->patch('/kwarda/jadwal/'.$l01->id, [
            'day_number' => 2,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'scoring_window_minutes' => 45,
            'location_post' => 'Lapangan Utama B',
            'status' => 'selesai',
        ])->assertRedirect('/kwarda/jadwal?hari=2');

        $this->actingAs($verifikatorOnline)->put('/profil', [
            'name' => 'Hendra Wijaya Kwarda',
            'email' => $verifikatorOnline->email,
            'phone' => '0811-6800-999',
            'identity_number' => 'NTA-0100-KW-099',
            'position' => 'Tim Verifikasi Berkas Online',
            'unit_name' => 'Kwartir Daerah Aceh',
        ])->assertRedirect('/profil');
    }

    public function test_kwarcab_validation_upload_lock_reupload_appeal_and_reserve_promotion(): void
    {
        Storage::fake('public');

        // Buat akun Kwarcab Sabang (status masih draft) untuk uji input baru & penguncian
        $sabang = Kwarcab::where('code', '0103')->firstOrFail();
        $sabangUser = User::create([
            'name' => 'Irwan Syahputra',
            'email' => 'sabang@lt4aceh.id',
            'password' => Hash::make('password'),
            'role' => 'kwarcab',
            'kwarcab_id' => $sabang->id,
            'is_active' => true,
        ]);

        $sabangPutra = Team::where('kwarcab_id', $sabang->id)->where('gender', 'putra')->firstOrFail();

        // Uji tolak usia di luar 11-15 thn (misal lahir 2020 -> 7 thn)
        $this->actingAs($sabangUser)->post('/kwarcab/regu/'.$sabangPutra->id.'/peserta', [
            'slot_number' => 1,
            'full_name' => 'Peserta Terlalu Muda',
            'birth_date' => '2020-01-10',
            'nisn' => '0139990001',
            'bpjs_number' => '0009990000001',
        ])->assertSessionHas('error');

        // Uji tolak duplikasi NISN milik peserta Banda Aceh
        $existingParticipant = Participant::firstOrFail();
        $this->actingAs($sabangUser)->post('/kwarcab/regu/'.$sabangPutra->id.'/peserta', [
            'slot_number' => 1,
            'full_name' => 'Peserta NISN Ganda',
            'birth_date' => '2013-06-15',
            'nisn' => $existingParticipant->nisn,
            'bpjs_number' => '0009990000002',
        ])->assertSessionHas('error');

        // Tambah peserta valid + upload nyata dokumen + simpan Bindamping
        $this->actingAs($sabangUser)->post('/kwarcab/regu/'.$sabangPutra->id.'/bindamping', [
            'full_name' => 'Sulaiman, S.Pd',
            'nta_number' => 'NTA-0103-BP-01',
            'phone' => '0812-1111-2222',
            'qualification' => 'KML',
            'bpjs_number' => '0008887776661',
        ])->assertRedirect();

        $this->actingAs($sabangUser)->post('/kwarcab/regu/'.$sabangPutra->id.'/peserta', [
            'slot_number' => 1,
            'full_name' => 'Fikri Ramadhan Sabang',
            'birth_date' => '2013-06-15',
            'nisn' => '0139990011',
            'bpjs_number' => '0009990000011',
            'sku_level' => 'Terap',
        ])->assertRedirect();

        $sabangPinru = $sabangPutra->participants()->where('slot_number', 1)->firstOrFail();
        $doc = $sabangPinru->documents()->where('doc_type', 'akta_lahir')->firstOrFail();

        $this->actingAs($sabangUser)->post('/kwarcab/dokumen/'.$doc->id.'/unggah', [
            'file' => UploadedFile::fake()->create('akta-fikri.pdf', 120, 'application/pdf'),
        ])->assertRedirect();
        $this->assertNotNull($doc->fresh()->file_path);

        // Uji Banda Aceh (status terkunci/sah) tidak boleh ubah info sekolah langsung oleh Kwarcab
        $bandaAcehUser = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $bandaTeam = Team::where('code', 'PA-011')->firstOrFail();
        $this->actingAs($bandaAcehUser)->put('/kwarcab/regu/'.$bandaTeam->id, [
            'school_name' => 'Coba Ubah Sekolah Terkunci',
            'name' => 'Rajawali Seulawah',
        ])->assertSessionHas('error');

        // Uji Aceh Besar: re-upload dokumen ditolak + ajukan sanggahan + Kwarda setujui + promosi Cadangan 2 ke Inti Slot 4
        $acehBesarUser = User::where('email', 'acehbesar@lt4aceh.id')->firstOrFail();
        $verifikatorOnline = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();
        $abTeam = Team::where('code', 'PA-012')->firstOrFail();
        $slot4 = $abTeam->participants()->where('slot_number', 4)->firstOrFail();
        $rejectedDoc = $slot4->documents()->where('doc_type', 'akta_lahir')->firstOrFail();
        $this->assertSame('tolak', $rejectedDoc->stage1_status);

        $this->actingAs($acehBesarUser)->post('/kwarcab/dokumen/'.$rejectedDoc->id.'/unggah', [
            'file' => UploadedFile::fake()->create('akta-perbaikan.pdf', 150, 'application/pdf'),
        ])->assertRedirect();
        $this->assertSame('menunggu', $rejectedDoc->fresh()->stage1_status);

        // Promosi Cadangan 2 (slot 8) menggantikan Inti slot 4
        $reserve2 = $abTeam->participants()->where('slot_number', 8)->firstOrFail();
        $this->actingAs($acehBesarUser)->post('/kwarcab/regu/'.$abTeam->id.'/promosi-cadangan', [
            'target_participant_id' => $slot4->id,
            'reserve_participant_id' => $reserve2->id,
        ])->assertRedirect();

        $this->assertSame(4, $reserve2->fresh()->slot_number);
        $this->assertSame('inti', $reserve2->fresh()->slot_type);
        $this->assertSame('diganti_cadangan', $slot4->fresh()->stage1_status);

        // Kwarda menyetujui sanggahan membuka kunci revisi
        $appeal = RegistrationAppeal::where('team_id', $abTeam->id)->firstOrFail();
        $this->actingAs($verifikatorOnline)->post('/kwarda/pendaftaran/sanggahan/'.$appeal->id, [
            'decision' => 'disetujui',
            'review_note' => 'Izin revisi dibuka 24 jam',
        ])->assertRedirect();
        $this->assertTrue((bool) $abTeam->fresh()->is_unlocked_for_revision);
    }

    public function test_admin_it_override_reset_lock_emergency_replace_and_delete(): void
    {
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();
        $team = Team::where('code', 'PA-011')->firstOrFail();
        $slot1 = $team->participants()->where('slot_number', 1)->firstOrFail();
        $lockedDoc = $slot1->documents()->firstOrFail();

        // Admin IT buka kunci validasi dokumen yang sudah sah
        $this->actingAs($admin)->post('/admin/dokumen/'.$lockedDoc->id.'/reset', [
            'note' => 'Koreksi nama pada akta sesuai surat Kwarcab',
        ])->assertRedirect();
        $this->assertSame('menunggu', $lockedDoc->fresh()->stage1_status);

        // Admin IT proses penggantian peserta darurat Hari-H pada Slot 3
        $slot3 = $team->participants()->where('slot_number', 3)->firstOrFail();
        $this->actingAs($admin)->post('/admin/peserta/'.$slot3->id.'/ganti-darurat', [
            'replacement_letter_number' => '099/KWC-BA/IV/2027',
            'full_name' => 'Teuku Pengganti Hari-H',
            'birth_date' => '2013-08-20',
            'nisn' => '0138887771',
            'bpjs_number' => '0008887776601',
        ])->assertRedirect();

        $slot3->refresh();
        $this->assertTrue((bool) $slot3->is_emergency_replacement);
        $this->assertSame('Teuku Pengganti Hari-H', $slot3->full_name);
        $this->assertSame('belum_daftar_ulang', $slot3->stage2_status);

        // Admin IT arsipkan (soft delete) peserta cadangan
        $slot7 = $team->participants()->where('slot_number', 7)->firstOrFail();
        $this->actingAs($admin)->delete('/admin/peserta/'.$slot7->id)->assertRedirect();
        $this->assertSoftDeleted('participants', ['id' => $slot7->id]);
    }

    public function test_scoreboard_enforces_anti_bias_and_late_lock_rules(): void
    {
        $event = Event::where('is_active', true)->firstOrFail();
        $data = collect(app(PapanSkorService::class)->buildForEvent($event));

        $l01 = $data->firstWhere('code', 'L01');
        $this->assertNotNull($l01);
        $this->assertTrue($l01['standings']['putra'][0]['all_judges_submitted']);
        $this->assertNotNull($l01['standings']['putra'][0]['public_final_score']);
        $this->assertSame('Juri 1', $l01['judges'][0]['label']);
        $this->assertSame('Banda Aceh Putra', $l01['standings']['putra'][0]['display_name']);

        $l05 = $data->firstWhere('code', 'L05');
        $this->assertNotNull($l05);
        $this->assertFalse($l05['standings']['putra'][0]['all_judges_submitted']);
        $this->assertNull($l05['standings']['putra'][0]['public_final_score']);

        $l06 = $data->firstWhere('code', 'L06');
        $this->assertNotNull($l06);
        $this->assertTrue($l06['standings']['putra'][0]['has_late_lock']);
        $this->assertNull($l06['standings']['putra'][0]['public_final_score']);
    }

    public function test_dewan_juri_scoring_anti_bias_lock_and_signature_workflow(): void
    {
        $juriMemasak = User::where('email', 'juri.memasak@lt4aceh.id')->firstOrFail();
        $l05 = Competition::with('rubricCriteria')->where('code', 'L05')->firstOrFail();
        $team = Team::where('code', 'PA-011')->firstOrFail();
        $kwarcabUser = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();

        // Dashboard & halaman lomba juri harus anti-bias: tanpa nama sekolah/Kwarcab
        $this->actingAs($juriMemasak)
            ->get('/juri/dashboard')
            ->assertStatus(200)
            ->assertSee('Jadwal Lomba Tugas Anda')
            ->assertSee('Memasak Rimba')
            ->assertDontSee('SMPN 1 Banda Aceh')
            ->assertDontSee('Rajawali Seulawah');

        $this->actingAs($juriMemasak)
            ->get('/juri/penilaian')
            ->assertStatus(200)
            ->assertSee('Banda Aceh Putra')
            ->assertDontSee('SMPN 1 Banda Aceh')
            ->assertDontSee('Rajawali Seulawah');

        // Role lain tidak boleh mengakses endpoint input nilai juri
        $this->actingAs($kwarcabUser)->post('/juri/nilai/'.$team->id, [])->assertStatus(403);

        $scoresInvalid = [];
        $scoresValid = [];
        foreach ($l05->rubricCriteria as $c) {
            $scoresInvalid[$c->id] = 10; // Di bawah min_score
            $scoresValid[$c->id] = min($c->max_score, max($c->min_score, 88));
        }

        // Tolak nilai di luar rentang min-max rubrik
        $this->actingAs($juriMemasak)->post('/juri/nilai/'.$team->id, [
            'mode' => 'draft',
            'scores' => $scoresInvalid,
        ])->assertSessionHas('error');

        // Simpan draft valid
        $this->actingAs($juriMemasak)->post('/juri/nilai/'.$team->id, [
            'mode' => 'draft',
            'scores' => $scoresValid,
            'notes' => 'Draft penilaian pos memasak',
        ])->assertRedirect();

        $this->assertDatabaseHas('scores', [
            'competition_id' => $l05->id,
            'team_id' => $team->id,
            'status' => 'draft',
        ]);

        // Wajib tanda tangan saat finalisasi
        $this->actingAs($juriMemasak)->post('/juri/nilai/'.$team->id, [
            'mode' => 'submit',
            'scores' => $scoresValid,
        ])->assertSessionHas('error');

        // Finalisasi & kunci dengan tanda tangan digital
        $this->actingAs($juriMemasak)->post('/juri/nilai/'.$team->id, [
            'mode' => 'submit',
            'scores' => $scoresValid,
            'penalty_points' => 2,
            'penalty_reason' => 'Terlambat 3 menit di pos',
            'signature_data' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ])->assertRedirect();

        $this->assertDatabaseHas('scores', [
            'competition_id' => $l05->id,
            'team_id' => $team->id,
            'status' => 'submitted',
            'penalty_points' => 2,
        ]);

        // Tidak boleh ubah ulang setelah dikunci final
        $this->actingAs($juriMemasak)->post('/juri/nilai/'.$team->id, [
            'mode' => 'submit',
            'scores' => $scoresValid,
            'signature_data' => 'data:image/png;base64,ABC',
        ])->assertSessionHas('error');
    }

    public function test_kwarda_command_center_embargo_checkin_protest_and_prints(): void
    {
        $petugasOps = User::where('email', 'lapangan@lt4aceh.id')->firstOrFail();
        $tanpaIzinOps = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();
        $kwarcabUser = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $l01 = Competition::where('code', 'L01')->firstOrFail();

        $this->actingAs($petugasOps)->get('/kwarda/monitoring')->assertStatus(200)->assertSee('Operasional Hari-H');
        $this->actingAs($kwarcabUser)->get('/kwarda/monitoring')->assertStatus(403);
        $this->actingAs($tanpaIzinOps)->patch('/kwarda/monitoring/lomba/'.$l01->id.'/embargo')->assertStatus(403);

        // Embargo L01 -> Nilai Umum publik disembunyikan di /live-score/feed
        $this->actingAs($petugasOps)->patch('/kwarda/monitoring/lomba/'.$l01->id.'/embargo')->assertRedirect();
        $feed = $this->get('/live-score/feed')->assertStatus(200)->json('competitions');
        $l01Feed = collect($feed)->firstWhere('code', 'L01');
        $this->assertTrue($l01Feed['is_embargoed']);
        $this->assertNull($l01Feed['standings']['putra'][0]['public_final_score']);

        // Buka kembali embargo
        $this->actingAs($petugasOps)->patch('/kwarda/monitoring/lomba/'.$l01->id.'/embargo')->assertRedirect();

        // Check-In Pos Lomba (Anti-Joki): Banda Aceh Putra Slot 3 (sah_fisik) diterima; Aceh Besar Slot 4 (ditolak) ditolak!
        $this->actingAs($petugasOps)->post('/kwarda/monitoring/checkin', [
            'competition_id' => $l01->id,
            'qr_or_code' => 'LT4-PA-01-03',
        ])->assertRedirect();

        $this->assertSame(1, CompetitionCheckin::where('competition_id', $l01->id)->where('note', null)->count());

        $this->actingAs($petugasOps)->post('/kwarda/monitoring/checkin', [
            'competition_id' => $l01->id,
            'qr_or_code' => 'LT4-PA-02-04',
        ])->assertSessionHas('error');

        // Kwarcab ajukan protes nilai -> Kwarda selesaikan -> Cetak Berita Acara, Piagam, Result Book
        $team = Team::where('code', 'PA-011')->firstOrFail();
        $this->actingAs($kwarcabUser)->post('/kwarcab/regu/'.$team->id.'/protes', [
            'competition_id' => $l01->id,
            'reason' => 'Mohon klarifikasi pencatatan penalti waktu pada pos Morse.',
        ])->assertRedirect();

        $protest = ScoreProtest::where('team_id', $team->id)->firstOrFail();
        $this->actingAs($petugasOps)->post('/kwarda/monitoring/protes/'.$protest->id, [
            'decision' => 'ditolak',
            'resolution_note' => 'Waktu pos sesuai rekaman posko lapangan.',
        ])->assertRedirect();
        $this->assertSame('ditolak', $protest->fresh()->status);

        $this->actingAs($petugasOps)->get('/cetak/lomba/'.$l01->id.'/berita-acara')->assertStatus(200)->assertSee('BERITA ACARA');
        $this->actingAs($kwarcabUser)->get('/cetak/regu/'.$team->id.'/piagam')->assertStatus(200)->assertSee('PIAGAM PENGHARGAAN');
        $this->actingAs($petugasOps)->get('/kwarda/monitoring/result-book')->assertStatus(200);
    }

    public function test_admin_it_escalation_extend_override_score_and_account_management(): void
    {
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();
        $kwarda = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();
        $l06 = Competition::with(['rubricCriteria', 'judgeAssignments'])->where('code', 'L06')->firstOrFail();
        $team = Team::where('code', 'PA-011')->firstOrFail();
        $assignment = $l06->judgeAssignments->where('judge_index', 3)->firstOrFail();

        // Pastikan bukan admin_it tidak bisa akses endpoint admin
        $this->actingAs($kwarda)->post('/admin/lomba/'.$l06->id.'/perpanjang', ['minutes' => 30])->assertStatus(403);
        $this->actingAs($kwarda)->post('/admin/nilai/override', [])->assertStatus(403);

        // Perpanjang jendela waktu L06
        $this->actingAs($admin)->post('/admin/lomba/'.$l06->id.'/perpanjang', ['minutes' => 45])->assertRedirect();
        $this->assertSame('input_nilai', $l06->fresh()->status);
        $this->assertNotNull($l06->fresh()->extended_until);

        // Input/Override nilai juri oleh Admin IT
        $scores = [];
        foreach ($l06->rubricCriteria as $c) {
            $scores[$c->id] = min($c->max_score, max($c->min_score, 85));
        }

        $this->actingAs($admin)->post('/admin/nilai/override', [
            'competition_id' => $l06->id,
            'team_id' => $team->id,
            'judge_assignment_id' => $assignment->id,
            'scores' => $scores,
            'reason' => 'HP juri di pos L06 kehabisan daya saat hujan.',
        ])->assertRedirect();

        $this->assertDatabaseHas('scores', [
            'competition_id' => $l06->id,
            'team_id' => $team->id,
            'judge_assignment_id' => $assignment->id,
            'status' => 'overridden',
            'overridden_by' => $admin->id,
        ]);

        // Buat akun Kwarcab Sabang via Admin IT, reset sandi & nonaktifkan
        $sabang = Kwarcab::where('code', '0103')->firstOrFail();
        $this->actingAs($admin)->post('/admin/akun/kwarcab', [
            'kwarcab_id' => $sabang->id,
            'name' => 'Irwan Syahputra Sabang',
            'email' => 'sabang.resmi@lt4aceh.id',
        ])->assertRedirect();

        $createdUser = User::where('email', 'sabang.resmi@lt4aceh.id')->firstOrFail();
        $this->actingAs($admin)->post('/admin/akun/'.$createdUser->id.'/reset-password')->assertRedirect();
        $this->actingAs($admin)->patch('/admin/akun/'.$createdUser->id.'/toggle')->assertRedirect();
        $this->assertFalse((bool) $createdUser->fresh()->is_active);
    }

    public function test_admin_it_activity_log_three_tabs_and_error_status_recorded(): void
    {
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();
        $kwarda = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();

        // Trigger log status 'error' ketika verifikator menolak dokumen yang masih menunggu pemeriksaan
        $doc = Document::where('stage1_status', 'menunggu')->firstOrFail();
        $this->actingAs($kwarda)
            ->post('/kwarda/administrasi/dokumen/'.$doc->id.'/verifikasi', [
                'stage' => 'berkas',
                'decision' => 'tolak',
                'note' => 'Dokumen perlu pindai ulang resolusi tinggi.',
            ])->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'validasi_dokumen_ditolak',
            'status' => 'error',
            'subject_id' => $doc->id,
        ]);

        // Admin IT melihat Log Aktivitas dengan 3 tab (Umum, Berhasil, Error) beserta tanggal & jam WIB di /admin/log
        $this->actingAs($admin)
            ->get('/admin/log')
            ->assertStatus(200)
            ->assertSee('Log Aktivitas Sistem (Khusus Admin IT)')
            ->assertSee('Umum (')
            ->assertSee('Berhasil (')
            ->assertSee('Error (')
            ->assertSee('WIB');
    }

    public function test_kwarda_notifications_auto_created_and_isolated_from_activity_logs(): void
    {
        Storage::fake('public');

        $kwarda = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();
        $acehBesarUser = User::where('email', 'acehbesar@lt4aceh.id')->firstOrFail();
        $juriMemasak = User::where('email', 'juri.memasak@lt4aceh.id')->firstOrFail();

        // 1. Kwarcab unggah ulang dokumen ditolak -> otomatis kirim notifikasi administrasi ke Kwarda
        $abTeam = Team::where('code', 'PA-012')->firstOrFail();
        $slot4 = $abTeam->participants()->where('slot_number', 4)->firstOrFail();
        $rejectedDoc = $slot4->documents()->where('doc_type', 'akta_lahir')->firstOrFail();

        $this->actingAs($acehBesarUser)->post('/kwarcab/dokumen/'.$rejectedDoc->id.'/unggah', [
            'file' => UploadedFile::fake()->create('akta-notif.pdf', 110, 'application/pdf'),
        ])->assertRedirect();

        $this->assertDatabaseHas('kwarda_notifications', [
            'category' => 'administrasi',
            'actor_user_id' => $acehBesarUser->id,
        ]);

        // 2. Dewan Juri input nilai final -> otomatis kirim notifikasi penilaian ke Kwarda
        $l05 = Competition::with('rubricCriteria')->where('code', 'L05')->firstOrFail();
        $pa011 = Team::where('code', 'PA-011')->firstOrFail();
        $scoresValid = [];
        foreach ($l05->rubricCriteria as $c) {
            $scoresValid[$c->id] = min($c->max_score, max($c->min_score, 90));
        }

        $this->actingAs($juriMemasak)->post('/juri/nilai/'.$pa011->id, [
            'mode' => 'submit',
            'scores' => $scoresValid,
            'signature_data' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ])->assertRedirect();

        $this->assertDatabaseHas('kwarda_notifications', [
            'category' => 'penilaian',
            'actor_user_id' => $juriMemasak->id,
        ]);

        // 3. Dashboard Kwarda tampilkan Notifikasi Masuk (bukan Log Aktivitas) & bisa tandai dibaca
        $this->actingAs($kwarda)
            ->get('/kwarda/dashboard')
            ->assertStatus(200)
            ->assertSee('Notifikasi Masuk')
            ->assertDontSee('Log Aktivitas Sistem')
            ->assertSee('Tandai Semua Dibaca');

        $this->actingAs($kwarda)
            ->post('/kwarda/notifikasi/baca-semua')
            ->assertRedirect();

        $this->assertSame(0, KwardaNotification::where('is_read', false)->count());
    }

    public function test_juri_three_pages_and_kwarcab_wizard_pages_match_sidebar_structure(): void
    {
        Storage::fake('public');

        $juri = User::where('email', 'juri.memasak@lt4aceh.id')->firstOrFail();
        $kwarcab = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();

        $this->actingAs($juri)->get('/juri/dashboard')->assertStatus(200)->assertSee('Jadwal Lomba Tugas Anda')->assertSee('Data Regu');
        $this->actingAs($juri)->get('/juri/penilaian')->assertStatus(200)->assertSee('Status Panel Juri')->assertSee('Banda Aceh Putra');
        $this->actingAs($juri)->get('/juri/regu')->assertStatus(200)->assertSee('Data Regu Peserta')->assertSee('Banda Aceh Putra');
        $this->actingAs($juri)->get('/juri/rubrik')->assertStatus(200)->assertSee('Standar Rubrik Penilaian');

        // Dashboard Kwarcab tampil simpel & bersih: Hero Kontingen, Proses Pendaftaran, 5 Kartu Progres, tanpa Timeline bawah
        $this->actingAs($kwarcab)
            ->get('/kwarcab/dashboard')
            ->assertStatus(200)
            ->assertSee('Kontingen Banda Aceh')
            ->assertSee('Proses Pendaftaran')
            ->assertSee('Data Kwarcab')
            ->assertSee('Data Bindamping')
            ->assertSee('Data Pinkoncab')
            ->assertSee('Regu Putra')
            ->assertSee('Regu Putri')
            ->assertDontSee('Timeline Pendaftaran LT-IV Aceh')
            ->assertDontSee('Isi Regu & Bindamping');

        $this->actingAs($kwarcab)->get('/kwarcab/data-kwarcab')->assertStatus(200)->assertSee('Data Kwarcab Banda Aceh');
        $this->actingAs($kwarcab)->get('/kwarcab/bindamping')->assertStatus(200)->assertSee('Data Pembina Pendamping');
        $this->actingAs($kwarcab)->get('/kwarcab/pinkoncab')->assertStatus(200)->assertSee('Data Pimpinan Kontingen');

        $this->actingAs($kwarcab)->get('/kwarcab/pendaftaran/putra')
            ->assertStatus(200)
            ->assertSee('Regu Putra Kuartir Cabang Banda Aceh')
            ->assertSee('Nomor Urut')
            ->assertSee('Kapling Tenda')
            ->assertSee('Daftar Peserta Regu Putra')
            ->assertSee('Kelengkapan Berkas')
            ->assertSee('Validasi Berkas')
            ->assertSee('Validasi Lapangan')
            ->assertSee('Detail Berkas')
            ->assertDontSee('Nilai Berkas')
            ->assertDontSee('Mode Pantau Terbuka')
            ->assertDontSee('Data Terkunci')
            ->assertDontSee('Ajukan Sanggahan')
            ->assertDontSee('Catatan Masalah');

        $acehBesar = User::where('email', 'acehbesar@lt4aceh.id')->firstOrFail();
        $this->actingAs($acehBesar)->get('/kwarcab/pendaftaran/putra')
            ->assertStatus(200)
            ->assertSee('Perlu Ganti Cadangan');

        // Tolak hapus peserta pada regu yang sudah disahkan (Banda Aceh)
        $bandaTeam = Team::where('code', 'PA-011')->firstOrFail();
        $bandaSlot1 = $bandaTeam->participants()->where('slot_number', 1)->firstOrFail();
        $this->actingAs($kwarcab)->delete('/kwarcab/peserta/'.$bandaSlot1->id)->assertSessionHas('error');

        $this->actingAs($kwarcab)->get('/kwarcab/pendaftaran/putri')->assertStatus(200)->assertSee('Regu Putri Kuartir Cabang Banda Aceh');
        $this->actingAs($kwarcab)->get('/kwarcab/lomba')->assertStatus(200)->assertSee('Daftar Lomba Diikuti');
        $this->actingAs($kwarcab)->get('/kwarcab/template')->assertStatus(200)->assertSee('Template Pendaftaran');
        $this->actingAs($kwarcab)->get('/profil')
            ->assertStatus(200)
            ->assertSee('Informasi Profil')
            ->assertSee('Keamanan Kata Sandi')
            ->assertDontSee('Profil & Identitas');

        // Route sanggahan Kwarcab sudah dihapus & role lain tidak bisa akses pendaftaran Kwarcab
        $this->actingAs($kwarcab)->get('/kwarcab/sanggahan')->assertStatus(404);
        $this->actingAs($juri)->get('/kwarcab/pendaftaran/putra')->assertStatus(403);
        $this->actingAs($juri)->get('/kwarcab/data-kwarcab')->assertStatus(403);

        // Uji akun Kwarcab baru (Sabang) langsung lihat tabel dan simpan + unggah multi-berkas + hapus draft
        $sabang = Kwarcab::where('code', '0103')->firstOrFail();
        $sabangUser = User::create([
            'name' => 'Operator Uji Wizard Sabang',
            'email' => 'wizard.sabang@lt4aceh.id',
            'password' => bcrypt('password'),
            'role' => 'kwarcab',
            'kwarcab_id' => $sabang->id,
            'is_active' => true,
        ]);
        $sabangPutra = Team::where('kwarcab_id', $sabang->id)->where('gender', 'putra')->firstOrFail();
        $sabangPutra->update(['school_name' => 'SMPN 1 Sabang', 'name' => 'Regu Sabang Putra']);

        $this->actingAs($sabangUser)
            ->get('/kwarcab/pendaftaran/putra')
            ->assertStatus(200)
            ->assertSee('Muncul setelah verifikasi dokumen')
            ->assertSee('Daftar Peserta Regu Putra');

        // Uji simpan biodata siswa + unggah multi-berkas (batch)
        $this->actingAs($sabangUser)->post('/kwarcab/regu/'.$sabangPutra->id.'/peserta', [
            'slot_number' => 2,
            'full_name' => 'Rizky Batch Sabang',
            'birth_date' => '2013-07-10',
            'nisn' => '0137770022',
            'bpjs_number' => '0007770000022',
        ])->assertRedirect();

        $siswa = $sabangPutra->participants()->where('slot_number', 2)->firstOrFail();
        $doc1 = $siswa->documents()->where('doc_type', 'akta_lahir')->firstOrFail();
        $doc2 = $siswa->documents()->where('doc_type', 'kartu_pelajar')->firstOrFail();

        $this->actingAs($sabangUser)->post('/kwarcab/peserta/'.$siswa->id.'/berkas-batch', [
            'files' => [
                $doc1->id => UploadedFile::fake()->create('akta-rizky.pdf', 100, 'application/pdf'),
                $doc2->id => UploadedFile::fake()->create('kartu-rizky.pdf', 100, 'application/pdf'),
            ],
        ])->assertRedirect();

        $this->assertNotNull($doc1->fresh()->file_path);
        $this->assertNotNull($doc2->fresh()->file_path);

        // Berhasil hapus peserta saat regu masih Draft (Sabang)
        $this->actingAs($sabangUser)->delete('/kwarcab/peserta/'.$siswa->id)->assertRedirect();
        $this->assertSoftDeleted('participants', ['id' => $siswa->id]);

        // Uji akun Kwarcab Pidie Jaya (0105) benar-benar kosong dari awal
        $pidieJaya = User::where('email', 'pidiejaya@lt4aceh.id')->firstOrFail();
        $this->actingAs($pidieJaya)->get('/kwarcab/dashboard')->assertStatus(200)->assertSee('Kontingen Pidie Jaya');
        $this->actingAs($pidieJaya)->get('/kwarcab/pendaftaran/putra')
            ->assertStatus(200)
            ->assertSee('Regu Putra Kuartir Cabang Pidie Jaya')
            ->assertSee('Belum diisi')
            ->assertSee('0/8 Org')
            ->assertSee('Muncul setelah verifikasi dokumen');
        $this->actingAs($pidieJaya)->get('/kwarcab/pendaftaran/putri')
            ->assertStatus(200)
            ->assertSee('Regu Putri Kuartir Cabang Pidie Jaya')
            ->assertSee('Belum diisi')
            ->assertSee('0/8 Org')
            ->assertSee('Muncul setelah verifikasi dokumen');

        $this->assertNotNull($admin);
    }

    public function test_admin_it_full_crud_custom_kwarda_permissions_soft_delete_restore_and_force_delete(): void
    {
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();
        $kwarda = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();

        // 1. Seluruh 11 halaman Admin IT berjalan HTTP 200 (dan 403 bagi non-admin)
        foreach ([
            '/admin/dashboard',
            '/admin/log',
            '/admin/event',
            '/admin/akun',
            '/admin/peserta',
            '/admin/pendaftaran',
            '/admin/lomba',
            '/admin/jadwal',
            '/admin/nilai',
            '/admin/publikasi',
            '/admin/arsip',
        ] as $route) {
            $this->actingAs($admin)->get($route)->assertStatus(200);
            $this->actingAs($kwarda)->get($route)->assertStatus(403);
        }

        // Dashboard Admin IT menampilkan sidebar lengkap namun tidak menumpuk form CRUD di dalamnya
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Log Aktivitas')
            ->assertSee('Manajemen Event')
            ->assertSee('Manajemen Akun')
            ->assertSee('Manajemen Peserta')
            ->assertSee('Manajemen Pendaftaran')
            ->assertSee('Manajemen Lomba')
            ->assertSee('Manajemen Jadwal')
            ->assertSee('Eskalasi')
            ->assertSee('Arsip')
            ->assertDontSee('Tambah Event Baru');

        // 2. Admin IT buat akun Kwarda kustom hanya dengan izin 'kelola_jadwal'
        $this->actingAs($admin)->post('/admin/akun/pengguna', [
            'role' => 'kwarda_panitia',
            'name' => 'Petugas Jadwal Kwarda',
            'email' => 'jadwal.kwarda@lt4aceh.id',
            'position' => 'Penanggung Jawab Jadwal',
            'permissions' => ['kelola_jadwal'],
        ])->assertRedirect();

        $customKwarda = User::where('email', 'jadwal.kwarda@lt4aceh.id')->firstOrFail();
        $l01 = Competition::where('code', 'L01')->firstOrFail();

        $this->actingAs($customKwarda)->patch('/kwarda/jadwal/'.$l01->id, [
            'day_number' => 1,
            'start_time' => '08:00',
            'end_time' => '10:00',
            'scoring_window_minutes' => 45,
            'location_post' => 'Arena Utama',
            'status' => 'terjadwal',
        ])->assertRedirect('/kwarda/jadwal?hari=1');

        $this->actingAs($customKwarda)->post('/kwarda/lomba', [
            'code' => 'L97',
            'name' => 'Tidak Punya Izin Lomba',
            'day_number' => 1,
            'location_post' => 'Arena',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ])->assertStatus(403);

        // 3. Admin IT buat akun Dewan Juri baru sekaligus ditugaskan ke lomba L01
        $this->actingAs($admin)->post('/admin/akun/pengguna', [
            'role' => 'juri',
            'name' => 'Juri Tambahan Resmi',
            'email' => 'juri.baru@lt4aceh.id',
            'competition_id' => $l01->id,
        ])->assertRedirect();
        $newJudge = User::where('email', 'juri.baru@lt4aceh.id')->firstOrFail();
        $this->assertTrue($newJudge->judgeAssignments()->where('competition_id', $l01->id)->exists());

        // 4. Soft Delete -> Pulihkan -> Soft Delete -> Hapus Permanen Berita & Peserta
        $this->actingAs($admin)->post('/admin/publikasi', [
            'title' => 'Berita Uji Arsip Admin IT',
            'category' => 'Pengumuman',
            'excerpt' => 'Ringkasan berita uji arsip.',
            'content' => 'Konten berita uji arsip dan pemulihan oleh Admin IT.',
        ])->assertRedirect();

        $news = NewsPost::where('title', 'Berita Uji Arsip Admin IT')->firstOrFail();
        $this->actingAs($admin)->delete('/admin/publikasi/'.$news->id)->assertRedirect();
        $this->assertSoftDeleted('news_posts', ['id' => $news->id]);

        $this->actingAs($admin)->post('/admin/arsip/news/'.$news->id.'/pulihkan')->assertRedirect();
        $this->assertNotSoftDeleted('news_posts', ['id' => $news->id]);

        $this->actingAs($admin)->delete('/admin/publikasi/'.$news->id)->assertRedirect();
        $this->actingAs($admin)->delete('/admin/arsip/news/'.$news->id.'/permanen')->assertRedirect();
        $this->assertDatabaseMissing('news_posts', ['id' => $news->id]);
    }

    public function test_juri_template_downloads_kwarda_named_judges_permission_and_landing_sync(): void
    {
        $juri1 = User::where('email', 'juri1@lt4aceh.id')->firstOrFail();
        $l01 = Competition::where('code', 'L01')->firstOrFail();

        // 1. Dewan Juri: dashboard ringkas (tanpa tombol PDF/Cetak & tanpa 2 Skema), modal pilih lomba, halaman spesifik lomba & jendela waktu
        $this->actingAs($juri1)->get('/juri/dashboard')
            ->assertStatus(200)
            ->assertSee('Input Nilai')
            ->assertSee('Jadwal Lomba Tugas Anda')
            ->assertSee('Data Regu')
            ->assertDontSee('Unduh Form PDF')
            ->assertDontSee('Cetak Salinan Nilai')
            ->assertDontSee('2 Skema Penilaian Dewan Juri');

        $this->actingAs($juri1)->get('/juri/penilaian?lomba=L01')
            ->assertStatus(200)
            ->assertSee('Panduan &amp; Batasan Nilai', false)
            ->assertSee('Pakta Integritas')
            ->assertSee('Unduh Form PDF')
            ->assertSee('Input Nilai Sudah Selesai')
            ->assertDontSee('Sinyal Online');

        $this->actingAs($juri1)->get('/juri/penilaian?lomba=L14')
            ->assertStatus(200)
            ->assertSee('Belum Masuk Proses Input Nilai');

        $this->actingAs($juri1)->get('/juri/rubrik')
            ->assertStatus(200)
            ->assertSee('Simulasi Kalibrasi Pembobotan');

        $this->actingAs($juri1)->get('/cetak/lomba/'.$l01->id.'/form-juri?skema=rekap')
            ->assertStatus(200)
            ->assertSee('LEMBAR FORMULIR PENILAIAN DEWAN JURI')
            ->assertSee('PA-011')
            ->assertDontSee('Kota Banda Aceh')
            ->assertDontSee('SMPN 1 Banda Aceh');

        $this->actingAs($juri1)->get('/cetak/lomba/'.$l01->id.'/form-juri?skema=kartu')
            ->assertStatus(200)
            ->assertSee('Kartu Penilaian Individual');

        $pdfResponse = $this->actingAs($juri1)->get('/cetak/lomba/'.$l01->id.'/form-juri-pdf')
            ->assertStatus(200);
        $this->assertSame('application/pdf', $pdfResponse->headers->get('content-type'));

        $this->actingAs($juri1)->get('/cetak/lomba/'.$l01->id.'/rekap-juri')
            ->assertStatus(200)
            ->assertSee('SALINAN ARSIP PENILAIAN PRIBADI DEWAN JURI');

        $this->actingAs($juri1)->post('/juri/kesiapan-pos')->assertRedirect();

        // 2. Kwarda dengan izin lihat_penilaian_juri melihat Nama Asli Dewan Juri; tanpa izin ditolak 403
        $koordinator = User::where('email', 'koordinator@lt4aceh.id')->firstOrFail();
        $panitia = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();

        $this->actingAs($panitia)->get('/kwarda/penilaian-juri')->assertStatus(403);
        $this->actingAs($panitia)->get('/kwarda/dashboard')
            ->assertStatus(200)
            ->assertDontSee('Penilaian Dewan Juri');

        $this->actingAs($koordinator)->get('/kwarda/dashboard')
            ->assertStatus(200)
            ->assertSee('Penilaian Dewan Juri');

        $this->actingAs($koordinator)->get('/kwarda/penilaian-juri')
            ->assertStatus(200)
            ->assertSee('Ahmad Syauqi, S.Pd')
            ->assertSee('Banda Aceh Putra');

        // Publik /live-score/feed tetap merahasiakan nama asli Dewan Juri
        $this->get('/live-score/feed')
            ->assertStatus(200)
            ->assertDontSee('Ahmad Syauqi, S.Pd');

        // 3. Sinkronisasi Dashboard (Admin IT & Kwarda) -> Landing Page (/, /jadwal)
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();
        $event = Event::where('is_active', true)->firstOrFail();

        $this->actingAs($admin)->put('/admin/event/'.$event->id, [
            'name' => $event->name,
            'short_name' => $event->short_name,
            'tagline' => $event->tagline,
            'location' => 'Arena Terpadu Seulawah Saree Update',
            'start_date' => $event->start_date->format('Y-m-d'),
            'end_date' => $event->end_date->format('Y-m-d'),
            'min_age_years' => 11,
            'max_age_years' => 15,
            'status' => 'aktif',
        ])->assertRedirect();

        $this->actingAs($koordinator)->patch('/kwarda/jadwal/'.$l01->id, [
            'day_number' => 1,
            'start_time' => '09:15',
            'end_time' => '11:15',
            'scoring_window_minutes' => 45,
            'location_post' => 'Pendopo Utama Sinkron',
            'status' => 'terjadwal',
        ])->assertRedirect('/kwarda/jadwal?hari=1');

        $this->get('/')->assertStatus(200)->assertSee('Arena Terpadu Seulawah Saree Update');
        $this->get('/jadwal')
            ->assertStatus(200)
            ->assertSee('Arena Terpadu Seulawah Saree Update')
            ->assertSee('Pendopo Utama Sinkron')
            ->assertSee('09:15');
    }
}
