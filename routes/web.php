<?php

use App\Http\Controllers\AdminIT\ArsipAdminController;
use App\Http\Controllers\AdminIT\DashboardAdminController;
use App\Http\Controllers\AdminIT\EskalasiNilaiController;
use App\Http\Controllers\AdminIT\JadwalAdminController;
use App\Http\Controllers\AdminIT\KendaliPesertaController;
use App\Http\Controllers\AdminIT\LogAktivitasAdminController;
use App\Http\Controllers\AdminIT\LombaAdminController;
use App\Http\Controllers\AdminIT\ManajemenAkunController;
use App\Http\Controllers\AdminIT\ManajemenFormController;
use App\Http\Controllers\AdminIT\PendaftaranAdminController;
use App\Http\Controllers\AdminIT\PublikasiAdminController;
use App\Http\Controllers\Auth\AksesPratinjauController;
use App\Http\Controllers\Auth\AutentikasiController;
use App\Http\Controllers\Auth\ProfilController;
use App\Http\Controllers\DewanJuri\DashboardJuriController;
use App\Http\Controllers\DewanJuri\DataReguJuriController;
use App\Http\Controllers\DewanJuri\PenilaianJuriController;
use App\Http\Controllers\DewanJuri\RubrikJuriController;
use App\Http\Controllers\Dokumen\AksesDokumenController;
use App\Http\Controllers\Dokumen\CetakDokumenController;
use App\Http\Controllers\Kwarcab\BerkasKwarcabController;
use App\Http\Controllers\Kwarcab\BindampingKwarcabController;
use App\Http\Controllers\Kwarcab\DashboardKwarcabController;
use App\Http\Controllers\Kwarcab\DataKwarcabController;
use App\Http\Controllers\Kwarcab\LombaKwarcabController;
use App\Http\Controllers\Kwarcab\PendaftaranReguController;
use App\Http\Controllers\Kwarcab\PesertaKwarcabController;
use App\Http\Controllers\Kwarcab\PinkoncabKwarcabController;
use App\Http\Controllers\Kwarcab\TemplateKwarcabController;
use App\Http\Controllers\Kwarda\DashboardKwardaController;
use App\Http\Controllers\Kwarda\ManajemenPendaftaranController;
use App\Http\Controllers\Kwarda\PenilaianKwardaController;
use App\Http\Controllers\Kwarda\PetugasKwardaController;
use App\Http\Controllers\Kwarda\PublikasiKwardaController;
use App\Http\Controllers\Panitia\AdministrasiPanitiaController;
use App\Http\Controllers\Panitia\DashboardPanitiaController;
use App\Http\Controllers\Panitia\ManajemenJadwalPanitiaController;
use App\Http\Controllers\Panitia\ManajemenLombaPanitiaController;
use App\Http\Controllers\Panitia\OperasionalHariHPanitiaController;
use App\Http\Controllers\Panitia\VerifikasiKwarcabPanitiaController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\BeritaController;
use App\Http\Controllers\Publik\JadwalController;
use App\Http\Controllers\Publik\LiveSkorController;
use App\Http\Controllers\Publik\PendaftaranController;
use App\Http\Controllers\Publik\PerlombaanController;
use App\Http\Controllers\Publik\SeoPublikController;
use App\Http\Controllers\Publik\VerifikasiQrController;
use Illuminate\Support\Facades\Route;

// Gerbang Kata Sandi Pratinjau (aktif hanya bila APP_PREVIEW_PASSWORD diisi)
Route::get('/akses-pratinjau', [AksesPratinjauController::class, 'show'])->name('pratinjau.form');
Route::post('/akses-pratinjau', [AksesPratinjauController::class, 'verify'])->middleware('throttle:10,1')->name('pratinjau.verify');

// Halaman Publik (6 Halaman Utama: Beranda, Perlombaan, Pendaftaran, Jadwal, Berita, Live Skor + Verifikasi QR)
Route::get('/', [BerandaController::class, 'index'])->name('landing');
Route::get('/perlombaan', [PerlombaanController::class, 'index'])->name('perlombaan');
Route::get('/perlombaan/{competition}/juknis', [PerlombaanController::class, 'unduhJuknis'])->middleware('throttle:60,1')->name('perlombaan.juknis');
Route::get('/perlombaan/{competition}/rubrik', [PerlombaanController::class, 'unduhRubrik'])->middleware('throttle:60,1')->name('perlombaan.rubrik');
Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran');
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/klasemen', [LiveSkorController::class, 'klasemen'])->name('klasemen');
Route::get('/sitemap.xml', [SeoPublikController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/llms.txt', [SeoPublikController::class, 'llms'])->name('seo.llms');
Route::get('/verifikasi/{code}', [VerifikasiQrController::class, 'index'])->middleware('throttle:60,1')->name('verifikasi.qr');
Route::get('/template-pendaftaran/{template}/unduh', [AksesDokumenController::class, 'unduhTemplate'])->name('template.unduh');

// Live Score Khusus
Route::get('/tv-mode', [LiveSkorController::class, 'index'])->name('tv-mode');
Route::get('/live-score', [LiveSkorController::class, 'index'])->name('live-score');
Route::get('/live-score/feed', [LiveSkorController::class, 'feed'])->middleware('throttle:120,1')->name('live-score.feed');

// Autentikasi
Route::get('/login', [AutentikasiController::class, 'tampilkanLogin'])->name('login');
Route::post('/login', [AutentikasiController::class, 'login'])->name('login.post');
Route::post('/logout', [AutentikasiController::class, 'logout'])->middleware('auth')->name('logout');

// Rute Bersama Terautentikasi
Route::middleware(['auth', 'password.changed'])->group(function () {
    Route::get('/dashboard', [AutentikasiController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/switch-role', [AutentikasiController::class, 'gantiPeran'])->name('dashboard.switch-role');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfilController::class, 'perbarui'])->name('profile.update');
    Route::put('/profil/password', [ProfilController::class, 'perbaruiSandi'])->name('profile.password');

    Route::get('/dokumen/{document}/lihat', [AksesDokumenController::class, 'lihat'])->name('dokumen.lihat');
    Route::get('/dokumen/{document}/unduh', [AksesDokumenController::class, 'unduh'])->name('dokumen.unduh');
    Route::get('/dokumen/foto/peserta/{participant}', [AksesDokumenController::class, 'fotoPeserta'])->name('dokumen.foto.peserta');
    Route::get('/dokumen/foto/bindamping/{advisor}', [AksesDokumenController::class, 'fotoBindamping'])->name('dokumen.foto.bindamping');
    Route::get('/dokumen/foto/pinkoncab/{leader}', [AksesDokumenController::class, 'fotoPinkoncab'])->name('dokumen.foto.pinkoncab');
    Route::get('/dokumen/skor/{score}/foto', [AksesDokumenController::class, 'fotoSkor'])->name('dokumen.foto.skor');
    Route::get('/dokumen/juri/{assignment}/berkas-asli', [AksesDokumenController::class, 'berkasAsliJuri'])->name('dokumen.juri.berkas_asli');
    Route::get('/dokumen/protes/{protest}/bukti', [AksesDokumenController::class, 'buktiProtes'])->name('dokumen.bukti.protes');
    Route::get('/dokumen/revisi/{revision}', [AksesDokumenController::class, 'buktiRevisi'])->name('dokumen.bukti.revisi');

    Route::get('/cetak/regu/{team}/bukti', [CetakDokumenController::class, 'bukti'])->name('cetak.bukti');
    Route::get('/cetak/regu/{team}/piagam', [CetakDokumenController::class, 'piagam'])->name('cetak.piagam');
    Route::get('/cetak/lomba/{competition}/berita-acara', [CetakDokumenController::class, 'beritaAcara'])->name('cetak.berita_acara');
    Route::get('/cetak/lomba/{competition}/form-juri', [CetakDokumenController::class, 'formJuri'])->name('cetak.form_juri');
    Route::get('/cetak/lomba/{competition}/form-juri-pdf', [CetakDokumenController::class, 'formJuriPdf'])->name('cetak.form_juri_pdf');
    Route::get('/cetak/lomba/{competition}/rekap-juri', [CetakDokumenController::class, 'rekapJuri'])->name('cetak.rekap_juri');
});

// Role Kwarda (Koordinasi & Pengawasan: Pendaftaran, Penilaian Juri, Kwarda & Panitia, Publikasi)
Route::middleware(['auth', 'password.changed', 'role:kwarda,kwarda_panitia'])
    ->prefix('kwarda')
    ->name('kwarda.')
    ->group(function () {
        Route::get('/dashboard', [DashboardKwardaController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/aktivitas', [DashboardKwardaController::class, 'aktivitas'])->name('dashboard.aktivitas');
        Route::post('/notifikasi/baca-semua', [DashboardKwardaController::class, 'tandaiSemuaDibaca'])->name('notifikasi.baca_semua');

        Route::get('/pendaftaran', [ManajemenPendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::put('/pendaftaran/jadwal', [ManajemenPendaftaranController::class, 'perbaruiJadwal'])->name('pendaftaran.jadwal');
        Route::post('/pendaftaran/template', [ManajemenPendaftaranController::class, 'simpanTemplate'])->name('pendaftaran.template.store');
        Route::patch('/pendaftaran/template/{template}/toggle', [ManajemenPendaftaranController::class, 'ubahStatusTemplate'])->name('pendaftaran.template.toggle');
        Route::delete('/pendaftaran/template/{template}', [ManajemenPendaftaranController::class, 'hapusTemplate'])->name('pendaftaran.template.destroy');
        Route::post('/pendaftaran/sanggahan/{appeal}', [ManajemenPendaftaranController::class, 'putuskanSanggahan'])->name('pendaftaran.sanggahan.resolve');

        Route::get('/petugas', [PetugasKwardaController::class, 'index'])->name('petugas.index');
        Route::get('/penilaian-juri', [PenilaianKwardaController::class, 'index'])->name('penilaian.index');
        Route::get('/penilaian-juri/feed', [PenilaianKwardaController::class, 'feed'])->name('penilaian.feed');

        Route::get('/publikasi', [PublikasiKwardaController::class, 'index'])->name('publikasi.index');
        Route::post('/publikasi/flyer', [PublikasiKwardaController::class, 'perbaruiFlyer'])->name('publikasi.flyer');
        Route::post('/publikasi/berita', [PublikasiKwardaController::class, 'simpan'])->name('publikasi.store');
        Route::put('/publikasi/berita/{newsPost}', [PublikasiKwardaController::class, 'perbarui'])->name('publikasi.update');
        Route::delete('/publikasi/berita/{newsPost}', [PublikasiKwardaController::class, 'hapus'])->name('publikasi.destroy');
    });

// Administrasi & Verifikasi Bersama (Panitia & Admin IT)
Route::middleware(['auth', 'password.changed', 'role:panitia,admin_it'])
    ->prefix('panitia')
    ->name('panitia.')
    ->group(function () {
        Route::get('/administrasi', [AdministrasiPanitiaController::class, 'index'])->name('administrasi');
        Route::get('/administrasi/export', [AdministrasiPanitiaController::class, 'eksporCsv'])->name('administrasi.export');

        Route::get('/administrasi/kwarcab/{kwarcab}', [VerifikasiKwarcabPanitiaController::class, 'index'])->name('administrasi.kwarcab');
        Route::get('/administrasi/regu/{team}', [VerifikasiKwarcabPanitiaController::class, 'tampilkanRegu'])->name('administrasi.team');
        Route::post('/administrasi/regu/{team}/tetapkan', [VerifikasiKwarcabPanitiaController::class, 'tetapkanAdministrasiRegu'])->name('administrasi.team.assign');
        Route::post('/administrasi/peserta/{participant}/verifikasi', [VerifikasiKwarcabPanitiaController::class, 'verifikasiPeserta'])->name('administrasi.participant.verify');
        Route::post('/administrasi/peserta/{participant}/checklist', [VerifikasiKwarcabPanitiaController::class, 'simpanChecklistPeserta'])->name('administrasi.participant.checklist');
        Route::post('/administrasi/peserta/{participant}/validasi-lapangan-semua', [VerifikasiKwarcabPanitiaController::class, 'verifikasiLapanganSemua'])->name('administrasi.participant.bulk_field');
        Route::post('/administrasi/dokumen/{document}/verifikasi', [VerifikasiKwarcabPanitiaController::class, 'verifikasiDokumen'])->name('administrasi.document.verify');
    });

// Role Panitia (Teknis & Lapangan: Lomba, Jadwal, Juri, Operasional Hari-H)
Route::middleware(['auth', 'password.changed', 'role:panitia'])
    ->prefix('panitia')
    ->name('panitia.')
    ->group(function () {
        Route::get('/dashboard', [DashboardPanitiaController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/aktivitas', [DashboardPanitiaController::class, 'aktivitas'])->name('dashboard.aktivitas');
        Route::post('/notifikasi/baca-semua', [DashboardPanitiaController::class, 'tandaiSemuaDibaca'])->name('notifikasi.baca_semua');

        Route::get('/monitoring', [OperasionalHariHPanitiaController::class, 'index'])->name('monitoring.index');
        Route::patch('/monitoring/lomba/{competition}/embargo', [OperasionalHariHPanitiaController::class, 'ubahEmbargo'])->name('monitoring.embargo');
        Route::post('/monitoring/checkin', [OperasionalHariHPanitiaController::class, 'simpanCheckin'])->name('monitoring.checkin');
        Route::post('/monitoring/protes/{protest}', [OperasionalHariHPanitiaController::class, 'putuskanProtes'])->name('monitoring.protes.resolve');
        Route::patch('/monitoring/regu/{team}/operasional', [OperasionalHariHPanitiaController::class, 'simpanOperasionalRegu'])->name('monitoring.team_ops');
        Route::get('/monitoring/result-book', [OperasionalHariHPanitiaController::class, 'eksporResultBookCsv'])->name('monitoring.result_book');

        Route::get('/lomba', [ManajemenLombaPanitiaController::class, 'index'])->name('lomba.index');
        Route::post('/lomba', [ManajemenLombaPanitiaController::class, 'simpan'])->name('lomba.store');
        Route::put('/lomba/{competition}', [ManajemenLombaPanitiaController::class, 'perbarui'])->name('lomba.update');
        Route::delete('/lomba/{competition}', [ManajemenLombaPanitiaController::class, 'hapus'])->name('lomba.destroy');
        Route::post('/lomba/{competition}/rubrik', [ManajemenLombaPanitiaController::class, 'simpanRubrik'])->name('lomba.rubrik.store');
        Route::put('/lomba/{competition}/rubrik/{criterion}', [ManajemenLombaPanitiaController::class, 'perbaruiRubrik'])->name('lomba.rubrik.update');
        Route::delete('/lomba/{competition}/rubrik/{criterion}', [ManajemenLombaPanitiaController::class, 'hapusRubrik'])->name('lomba.rubrik.destroy');
        Route::post('/lomba/{competition}/juri', [ManajemenLombaPanitiaController::class, 'sinkronJuri'])->name('lomba.juri.sync');

        Route::get('/jadwal', [ManajemenJadwalPanitiaController::class, 'index'])->name('jadwal.index');
        Route::patch('/jadwal/{competition}', [ManajemenJadwalPanitiaController::class, 'perbarui'])->name('jadwal.update');
        Route::post('/jadwal/umum', [ManajemenJadwalPanitiaController::class, 'simpanUmum'])->name('jadwal.umum.store');
        Route::patch('/jadwal/umum/{eventSchedule}', [ManajemenJadwalPanitiaController::class, 'perbaruiUmum'])->name('jadwal.umum.update');
        Route::delete('/jadwal/umum/{eventSchedule}', [ManajemenJadwalPanitiaController::class, 'hapusUmum'])->name('jadwal.umum.destroy');
    });

// Role Admin IT (11 Menu Sidebar Lengkap — 1 Controller per Halaman)
Route::middleware(['auth', 'password.changed', 'role:admin_it'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');
        Route::post('/kunci-pratinjau', [DashboardAdminController::class, 'aturKunciPratinjau'])->name('pratinjau.update');

        Route::get('/akun', [ManajemenAkunController::class, 'index'])->name('akun.index');
        Route::post('/akun/pengguna', [ManajemenAkunController::class, 'simpanPengguna'])->name('akun.pengguna.store');
        Route::put('/akun/{user}', [ManajemenAkunController::class, 'perbaruiPengguna'])->name('akun.update');
        Route::delete('/akun/{user}', [ManajemenAkunController::class, 'hapusPengguna'])->name('akun.destroy');
        Route::post('/akun/kwarcab', [ManajemenAkunController::class, 'simpanAkunKwarcab'])->name('akun.kwarcab.store');
        Route::post('/akun/bidang', [ManajemenAkunController::class, 'simpanBidang'])->name('akun.bidang.store');
        Route::put('/akun/bidang/{division}', [ManajemenAkunController::class, 'perbaruiBidang'])->name('akun.bidang.update');
        Route::delete('/akun/bidang/{division}', [ManajemenAkunController::class, 'hapusBidang'])->name('akun.bidang.destroy');
        Route::post('/akun/{user}/reset-password', [ManajemenAkunController::class, 'resetSandiPengguna'])->name('akun.reset_password');
        Route::patch('/akun/{user}/toggle', [ManajemenAkunController::class, 'ubahStatusAktif'])->name('akun.toggle');

        Route::get('/peserta', [KendaliPesertaController::class, 'index'])->name('peserta.index');
        Route::post('/peserta', [KendaliPesertaController::class, 'simpanPeserta'])->name('peserta.store');
        Route::put('/peserta/{participant}', [KendaliPesertaController::class, 'perbaruiPeserta'])->name('peserta.update');
        Route::delete('/peserta/{participant}', [KendaliPesertaController::class, 'hapusPeserta'])->name('peserta.destroy');
        Route::post('/peserta/{participant}/ganti-darurat', [KendaliPesertaController::class, 'gantiPesertaDarurat'])->name('peserta.ganti');
        Route::put('/regu/{team}', [KendaliPesertaController::class, 'perbaruiRegu'])->name('regu.update');

        Route::get('/pendaftaran', [PendaftaranAdminController::class, 'index'])->name('pendaftaran.index');
        Route::post('/dokumen/{document}/reset', [PendaftaranAdminController::class, 'resetVerifikasiDokumen'])->name('dokumen.reset');
        Route::put('/pendaftaran/jadwal', [PendaftaranAdminController::class, 'perbaruiJadwalPendaftaran'])->name('pendaftaran.jadwal');
        Route::post('/pendaftaran/template', [PendaftaranAdminController::class, 'simpanTemplate'])->name('pendaftaran.template.store');
        Route::put('/pendaftaran/template/{template}', [PendaftaranAdminController::class, 'perbaruiTemplate'])->name('pendaftaran.template.update');
        Route::delete('/pendaftaran/template/{template}', [PendaftaranAdminController::class, 'hapusTemplate'])->name('pendaftaran.template.destroy');

        Route::get('/form-pendaftaran', [ManajemenFormController::class, 'index'])->name('form.index');
        Route::put('/form-pendaftaran/{scope}/fields', [ManajemenFormController::class, 'simpanFields'])
            ->whereIn('scope', ['kwarcab', 'bindamping', 'pinkoncab'])
            ->name('form.fields.update');
        Route::post('/form-pendaftaran/{scope}/dokumen', [ManajemenFormController::class, 'simpanDokumen'])
            ->whereIn('scope', ['kwarcab', 'bindamping', 'pinkoncab'])
            ->name('form.dokumen.store');
        Route::put('/form-pendaftaran/dokumen/{requirement}', [ManajemenFormController::class, 'perbaruiDokumen'])
            ->name('form.dokumen.update');
        Route::delete('/form-pendaftaran/dokumen/{requirement}', [ManajemenFormController::class, 'hapusDokumen'])
            ->name('form.dokumen.destroy');

        Route::get('/lomba', [LombaAdminController::class, 'index'])->name('lomba.index');
        Route::post('/lomba', [LombaAdminController::class, 'simpanLomba'])->name('lomba.store');
        Route::put('/lomba/{competition}', [LombaAdminController::class, 'perbaruiLomba'])->name('lomba.update');
        Route::delete('/lomba/{competition}', [LombaAdminController::class, 'hapusLomba'])->name('lomba.destroy');
        Route::post('/lomba/{competition}/rubrik', [LombaAdminController::class, 'simpanRubrik'])->name('lomba.rubrik.store');
        Route::put('/lomba/{competition}/rubrik/{criterion}', [LombaAdminController::class, 'perbaruiRubrik'])->name('lomba.rubrik.update');
        Route::delete('/lomba/{competition}/rubrik/{criterion}', [LombaAdminController::class, 'hapusRubrik'])->name('lomba.rubrik.destroy');
        Route::post('/lomba/{competition}/juri', [LombaAdminController::class, 'sinkronJuri'])->name('lomba.juri.sync');

        Route::get('/jadwal', [JadwalAdminController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal/umum', [JadwalAdminController::class, 'simpanJadwalUmum'])->name('jadwal.umum.store');
        Route::patch('/jadwal/umum/{eventSchedule}', [JadwalAdminController::class, 'perbaruiJadwalUmum'])->name('jadwal.umum.update');
        Route::delete('/jadwal/umum/{eventSchedule}', [JadwalAdminController::class, 'hapusJadwalUmum'])->name('jadwal.umum.destroy');

        Route::get('/nilai', [EskalasiNilaiController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/feed', [EskalasiNilaiController::class, 'feed'])->name('nilai.feed');
        Route::post('/lomba/live-score-hari', [EskalasiNilaiController::class, 'aturLiveScoreHari'])->name('lomba.embargo_day');
        Route::patch('/lomba/{competition}/embargo', [EskalasiNilaiController::class, 'ubahEmbargo'])->name('lomba.embargo');
        Route::post('/lomba/{competition}/perpanjang', [EskalasiNilaiController::class, 'perpanjangJendela'])->name('lomba.extend');
        Route::post('/nilai/override', [EskalasiNilaiController::class, 'timpaNilai'])->name('nilai.override');

        Route::get('/publikasi', [PublikasiAdminController::class, 'index'])->name('publikasi.index');
        Route::post('/publikasi/flyer', [PublikasiAdminController::class, 'perbaruiFlyer'])->name('publikasi.flyer');
        Route::post('/publikasi', [PublikasiAdminController::class, 'simpanBerita'])->name('publikasi.store');
        Route::put('/publikasi/{newsPost}', [PublikasiAdminController::class, 'perbaruiBerita'])->name('publikasi.update');
        Route::delete('/publikasi/{newsPost}', [PublikasiAdminController::class, 'hapusBerita'])->name('publikasi.destroy');

        Route::get('/log', [LogAktivitasAdminController::class, 'index'])->name('log.index');

        Route::get('/arsip', [ArsipAdminController::class, 'index'])->name('arsip.index');
        Route::post('/arsip/{type}/{id}/pulihkan', [ArsipAdminController::class, 'pulihkan'])->name('arsip.restore');
        Route::delete('/arsip/{type}/{id}/permanen', [ArsipAdminController::class, 'hapusPermanen'])->name('arsip.force_destroy');
    });

// Role Kwarcab (8 Menu Utama — 1 Controller per Halaman + Action Controllers)
Route::middleware(['auth', 'password.changed', 'role:kwarcab'])
    ->prefix('kwarcab')
    ->name('kwarcab.')
    ->group(function () {
        Route::get('/dashboard', [DashboardKwarcabController::class, 'index'])->name('dashboard');
        Route::post('/notifikasi/baca-semua', [DashboardKwarcabController::class, 'tandaiSemuaDibaca'])->name('notifikasi.baca_semua');

        Route::get('/data-kwarcab', [DataKwarcabController::class, 'index'])->name('data.index');
        Route::put('/data-kwarcab', [DataKwarcabController::class, 'simpan'])->name('data.save');
        Route::post('/data-kwarcab/berkas-batch', [BerkasKwarcabController::class, 'unggahBatchKwarcab'])->name('data.berkas.batch');

        Route::get('/bindamping', [BindampingKwarcabController::class, 'index'])->name('bindamping.index');
        Route::post('/bindamping/{team}', [BindampingKwarcabController::class, 'simpan'])->name('bindamping.save');
        Route::post('/bindamping/{team}/berkas-batch', [BerkasKwarcabController::class, 'unggahBatchBindamping'])->name('bindamping.berkas.batch');

        Route::get('/pinkoncab', [PinkoncabKwarcabController::class, 'index'])->name('pinkoncab.index');
        Route::post('/pinkoncab/{gender}', [PinkoncabKwarcabController::class, 'simpan'])
            ->whereIn('gender', ['putra', 'putri'])
            ->name('pinkoncab.save');
        Route::post('/pinkoncab/{gender}/berkas-batch', [BerkasKwarcabController::class, 'unggahBatchPinkoncab'])
            ->whereIn('gender', ['putra', 'putri'])
            ->name('pinkoncab.berkas.batch');

        Route::get('/pendaftaran/{gender}', [PendaftaranReguController::class, 'index'])
            ->whereIn('gender', ['putra', 'putri'])
            ->name('pendaftaran.regu');
        Route::put('/regu/{team}/profil-kwarcab', [PendaftaranReguController::class, 'simpanProfilKwarcab'])->name('profil.save');
        Route::put('/regu/{team}', [PendaftaranReguController::class, 'perbaruiInfoRegu'])->name('regu.update');
        Route::post('/regu/{team}/bindamping', [BindampingKwarcabController::class, 'simpan'])->name('regu.bindamping.save');
        Route::post('/regu/{team}/kirim', [PendaftaranReguController::class, 'kirimRegu'])->name('regu.submit');
        Route::post('/regu/{team}/promosi-cadangan', [PendaftaranReguController::class, 'promosiCadangan'])->name('regu.promosi');

        Route::get('/lomba', [LombaKwarcabController::class, 'index'])->name('lomba');
        Route::post('/regu/{team}/protes', [LombaKwarcabController::class, 'ajukanProtes'])->name('regu.protes');

        Route::get('/template', [TemplateKwarcabController::class, 'index'])->name('template');

        Route::post('/regu/{team}/peserta', [PesertaKwarcabController::class, 'simpan'])->name('peserta.store');
        Route::put('/peserta/{participant}', [PesertaKwarcabController::class, 'perbarui'])->name('peserta.update');
        Route::delete('/peserta/{participant}', [PesertaKwarcabController::class, 'hapus'])->name('peserta.destroy');
        Route::post('/regu/{team}/berkas-batch', [BerkasKwarcabController::class, 'unggahBatchRegu'])->name('regu.berkas.batch');
        Route::post('/peserta/{participant}/berkas-batch', [BerkasKwarcabController::class, 'unggahBatchPeserta'])->name('peserta.berkas.batch');
        Route::post('/dokumen/{document}/unggah', [BerkasKwarcabController::class, 'unggah'])->name('dokumen.upload');
    });

// Role Dewan Juri (Multi-Lomba — 1 Controller per Halaman)
Route::middleware(['auth', 'password.changed', 'role:juri'])
    ->prefix('juri')
    ->name('juri.')
    ->group(function () {
        Route::get('/dashboard', [DashboardJuriController::class, 'index'])->name('dashboard');
        Route::post('/skema', [DashboardJuriController::class, 'pilihSkema'])->name('skema');
        Route::post('/kesiapan-pos', [DashboardJuriController::class, 'konfirmasiKesiapan'])->name('kesiapan');

        Route::get('/penilaian', [PenilaianJuriController::class, 'index'])->name('penilaian');
        Route::get('/penilaian/status', [PenilaianJuriController::class, 'statusFeed'])->name('penilaian.status');
        Route::post('/nilai/{team}', [PenilaianJuriController::class, 'simpanNilai'])->name('nilai.save');
        Route::post('/nilai/{team}/foto', [PenilaianJuriController::class, 'unggahFotoLembar'])->name('nilai.foto');
        Route::post('/berkas-asli', [PenilaianJuriController::class, 'unggahBerkasAsli'])->name('berkas_asli');

        Route::get('/regu', [DataReguJuriController::class, 'index'])->name('regu');
        Route::get('/rubrik', [RubrikJuriController::class, 'index'])->name('rubrik');
    });
