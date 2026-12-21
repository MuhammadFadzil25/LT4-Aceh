<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Competition;
use App\Models\CompetitionCheckin;
use App\Models\ContingentLeader;
use App\Models\Document;
use App\Models\EditionDocument;
use App\Models\Event;
use App\Models\JudgeAssignment;
use App\Models\Kwarcab;
use App\Models\KwardaNotification;
use App\Models\NewsPost;
use App\Models\OfficialResult;
use App\Models\Participant;
use App\Models\RegistrationAppeal;
use App\Models\RegistrationTemplate;
use App\Models\RubricCriterion;
use App\Models\Score;
use App\Models\ScoreItem;
use App\Models\ScoreProtest;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Models\User;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\SinkronisasiStatusService;
use App\Services\Administrasi\SyaratBerkasService;
use App\Services\Dokumen\PembuatPdfService;
use App\Services\Perlombaan\PapanSkorService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Event::where('slug', 'lt4-aceh-2027')->exists()) {
            return;
        }

        $pdfGen = app(PembuatPdfService::class);
        $identitasService = app(IdentitasKontingenService::class);
        $syncService = app(SinkronisasiStatusService::class);

        $event = Event::create([
            'slug' => 'lt4-aceh-2027',
            'name' => 'Lomba Tingkat Regu Pramuka Penggalang IV (LT-IV) Aceh',
            'short_name' => 'LT4',
            'tagline' => 'Tangguh, Berkarakter, dan Berprestasi di Seulawah Scout Camp, Pidie, Aceh',
            'location' => 'Seulawah Scout Camp, Pidie, Aceh',
            'start_date' => Carbon::create(2027, 4, 4, 8, 0, 0, 'Asia/Jakarta'),
            'end_date' => Carbon::create(2027, 4, 8, 17, 0, 0, 'Asia/Jakarta'),
            'registration_open_at' => now()->subDays(30),
            'registration_close_at' => Carbon::create(2027, 3, 25, 23, 59, 59, 'Asia/Jakarta'),
            'age_cutoff_date' => Carbon::create(2027, 4, 4),
            'min_age_years' => 11,
            'max_age_years' => 15,
            'flyer_path' => 'images/flyer/flyer-lt4-aceh.jpg',
            'guidebook_url' => '#pendaftaran',
            'status' => 'aktif',
            'is_active' => true,
        ]);

        // Arsip multi-event (LT5 Aceh)
        Event::create([
            'slug' => 'lt5-aceh-rencana',
            'name' => 'Persiapan Kontingen LT-V Kwarda Aceh',
            'short_name' => 'LT5',
            'tagline' => 'Edisi lanjutan bagi Regu Berprestasi Tinggi hasil LT-IV Aceh',
            'location' => 'Kontingen Daerah Aceh',
            'start_date' => Carbon::create(2027, 8, 14, 8, 0, 0, 'Asia/Jakarta'),
            'end_date' => Carbon::create(2027, 8, 20, 17, 0, 0, 'Asia/Jakarta'),
            'registration_open_at' => Carbon::create(2027, 6, 1, 8, 0, 0, 'Asia/Jakarta'),
            'registration_close_at' => Carbon::create(2027, 7, 31, 23, 59, 59, 'Asia/Jakarta'),
            'age_cutoff_date' => Carbon::create(2027, 8, 14),
            'min_age_years' => 11,
            'max_age_years' => 15,
            'status' => 'mendatang',
            'is_active' => false,
        ]);

        // Users Operasional Utama
        $password = Hash::make('password');

        $adminIt = User::create([
            'name' => 'Fazil (Admin IT LT4)',
            'email' => 'admin@lt4aceh.id',
            'password' => $password,
            'role' => 'admin_it',
            'phone' => '0811-6800-001',
            'identity_number' => 'NTA-0100-IT-001',
            'position' => 'Koordinator Sistem & Infrastruktur IT',
            'unit_name' => 'Kwartir Daerah Gerakan Pramuka Aceh',
            'is_active' => true,
            'permissions' => array_keys(User::KWARDA_PERMISSIONS),
        ]);

        $verifikatorOnline = User::create([
            'name' => 'Hendra Wijaya, S.Pd',
            'email' => 'panitia@lt4aceh.id',
            'password' => $password,
            'role' => 'kwarda_panitia',
            'phone' => '0811-6800-002',
            'identity_number' => 'NTA-0100-KW-002',
            'position' => 'Tim Verifikasi Berkas Online',
            'unit_name' => 'Kwartir Daerah Gerakan Pramuka Aceh',
            'committee_type' => 'kwarda_panitia',
            'is_active' => true,
            'permissions' => ['kelola_administrasi', 'kelola_pendaftaran', 'kelola_publikasi'],
        ]);

        $petugasLapangan = User::create([
            'name' => 'Cut Rizka Amelia, S.Pd',
            'email' => 'lapangan@lt4aceh.id',
            'password' => $password,
            'role' => 'kwarda_panitia',
            'phone' => '0811-6800-003',
            'identity_number' => 'NTA-0100-KW-003',
            'position' => 'Tim Daftar Ulang Lapangan (Hari-H Saree)',
            'unit_name' => 'Kwartir Daerah Gerakan Pramuka Aceh',
            'committee_type' => 'panitia',
            'is_active' => true,
            'permissions' => ['kelola_administrasi', 'kelola_operasional'],
        ]);

        User::create([
            'name' => 'Drs. Muhammad Yunus',
            'email' => 'koordinator@lt4aceh.id',
            'password' => $password,
            'role' => 'kwarda_panitia',
            'phone' => '0811-6800-004',
            'identity_number' => 'NTA-0100-KW-004',
            'position' => 'Koordinator Bidang Lomba, Juri & Jadwal',
            'unit_name' => 'Kwartir Daerah Gerakan Pramuka Aceh',
            'committee_type' => 'kwarda',
            'is_active' => true,
            'permissions' => ['kelola_lomba', 'kelola_juri', 'kelola_jadwal', 'kelola_operasional', 'lihat_penilaian_juri'],
        ]);

        // Template Pendaftaran Resmi (Real PDF files)
        $templateDefs = [
            [
                'title' => 'Petunjuk Teknis (Juknis) LT-IV Kwarda Aceh 2027',
                'category' => 'juknis',
                'description' => 'Panduan lengkap syarat peserta Penggalang (11–15 thn), tata tertib 32 lomba, dan skema daftar ulang Saree.',
                'file' => 'templates/juknis-lt4-aceh-2027.pdf',
                'filename' => 'Juknis-Resmi-LT4-Aceh-2027.pdf',
                'required' => true,
            ],
            [
                'title' => 'Form Kesediaan & Surat Mandat Resmi Kwarcab',
                'category' => 'kontingen',
                'description' => 'Formulir pernyataan kesediaan kontingen dan surat pengantar resmi dari Ketua/Sekretaris Kwarcab.',
                'file' => 'templates/form-kesediaan-mandat-kwarcab.pdf',
                'filename' => 'Form-Kesediaan-Mandat-Kwarcab.pdf',
                'required' => true,
            ],
            [
                'title' => 'Template SK Juara LT-III & Surat Tugas Sekolah',
                'category' => 'regu',
                'description' => 'Format pengesahan regu pemenang LT-III dan surat tugas resmi dari Kepala Sekolah / Kamabigus.',
                'file' => 'templates/template-surat-tugas-regu.pdf',
                'filename' => 'Template-Surat-Tugas-Regu-Sekolah.pdf',
                'required' => true,
            ],
            [
                'title' => 'Form Biodata & Surat Tugas Pembina Pendamping (Bindamping)',
                'category' => 'bindamping',
                'description' => 'Biodata Pembina Pendamping Putra/Putri dilampiri fotokopi KTA, ijazah KMD/KML, BPJS, dan surat sehat.',
                'file' => 'templates/form-bindamping-lt4.pdf',
                'filename' => 'Form-Biodata-Bindamping-LT4.pdf',
                'required' => true,
            ],
            [
                'title' => 'Surat Izin Orang Tua / Wali Peserta Bermaterai',
                'category' => 'peserta',
                'description' => 'Diisi dan ditandatangani oleh orang tua/wali setiap peserta (8 Inti + 2 Cadangan) di atas materai Rp10.000.',
                'file' => 'templates/surat-izin-orang-tua-lt4.pdf',
                'filename' => 'Surat-Izin-Orang-Tua-Wali-LT4.pdf',
                'required' => true,
            ],
            [
                'title' => 'Blanko Surat Keterangan Sehat Dokter & Biodata Siswa',
                'category' => 'peserta',
                'description' => 'Format keterangan berbadan sehat dari Puskesmas/Dokter serta ringkasan identitas NISN & BPJS siswa.',
                'file' => 'templates/blanko-kesehatan-biodata-peserta.pdf',
                'filename' => 'Blanko-Sehat-Biodata-Peserta-LT4.pdf',
                'required' => true,
            ],
        ];

        foreach ($templateDefs as $tIdx => $tpl) {
            $fileMeta = $pdfGen->ensureFile($tpl['file'], $tpl['title'], [
                'Kategori: '.strtoupper($tpl['category']),
                'Keterangan: '.$tpl['description'],
                '',
                'Dokumen ini diterbitkan resmi oleh Panitia Pelaksana LT-IV Kwarda Aceh.',
                'Silakan unduh, cetak, lengkapi tanda tangan & stempel basah, lalu pindai ke format PDF/JPG (maks 2 MB).',
                'Unggah berkas melalui portal resmi Kwarcab masing-masing sebelum batas akhir pendaftaran.',
            ], 'public');

            RegistrationTemplate::create([
                'event_id' => $event->id,
                'title' => $tpl['title'],
                'category' => $tpl['category'],
                'description' => $tpl['description'],
                'file_path' => $fileMeta['path'],
                'original_filename' => $tpl['filename'],
                'file_size_bytes' => $fileMeta['size'],
                'is_required' => $tpl['required'],
                'sort_order' => $tIdx + 1,
                'is_active' => true,
                'uploaded_by' => $verifikatorOnline->id,
            ]);
        }

        // Pre-generate real sample PDF files per document type so every document row opens a real PDF in modal & download
        $pdfCatalog = [];
        $allDocDefs = array_merge(
            SyaratBerkasService::KONTINGEN_DOCS,
            SyaratBerkasService::REGU_DOCS,
            SyaratBerkasService::BINDAMPING_DOCS,
            SyaratBerkasService::PINKONCAB_DOCS,
            SyaratBerkasService::PARTICIPANT_DOCS,
        );
        foreach ($allDocDefs as $docType => $docLabel) {
            $pdfCatalog[$docType] = $pdfGen->ensureFile(
                'dokumen/standar/'.$docType.'.pdf',
                'BERKAS ADMINISTRASI: '.$docLabel,
                [
                    'Jenis Dokumen: '.$docLabel.' ('.$docType.')',
                    'Status Arsip: Terarsip di Sistem Administrasi LT-IV Kwarda Aceh',
                    'Lokasi Kegiatan: Seulawah Scout Camp, Pidie, Aceh',
                    '',
                    'Lembar verifikasi resmi untuk pemeriksaan Tahap Berkas Online dan Daftar Ulang Fisik Hari-H.',
                    'Pastikan dokumen fisik asli dibawa ke meja daftar ulang Posko Utama Saree.',
                ]
            );
        }

        $kwarcabList = [
            ['code' => '0101', 'name' => 'Kota Banda Aceh', 'region_type' => 'kota', 'pic' => 'Tgk. M. Ridwan, S.Pd', 'full' => true, 'putra' => 'Rajawali Seulawah', 'putri' => 'Cut Nyak Dhien', 'school_pa' => 'SMPN 1 Banda Aceh', 'school_pi' => 'MTsN 1 Model Banda Aceh'],
            ['code' => '0102', 'name' => 'Kab. Aceh Besar', 'region_type' => 'kabupaten', 'pic' => 'Salma Hayatun, S.Pd', 'full' => true, 'putra' => 'Harimau Seulawah', 'putri' => 'Malahayati', 'school_pa' => 'SMPN 1 Darul Imarah', 'school_pi' => 'SMPN 2 Ingin Jaya'],
            ['code' => '0103', 'name' => 'Kota Sabang', 'region_type' => 'kota', 'pic' => 'Irwan Syahputra', 'full' => false, 'putra' => 'Elang Weh', 'putri' => 'Teratai Sabang', 'school_pa' => 'SMPN 1 Sabang', 'school_pi' => 'SMPN 2 Sabang'],
            ['code' => '0104', 'name' => 'Kab. Pidie', 'region_type' => 'kabupaten', 'pic' => 'Munawir Khalil, M.Pd', 'full' => false, 'putra' => 'Garuda Sigli', 'putri' => 'Kenanga Pidie', 'school_pa' => 'SMPN 1 Sigli', 'school_pi' => 'MTsN 1 Pidie'],
            ['code' => '0105', 'name' => 'Kab. Pidie Jaya', 'region_type' => 'kabupaten', 'pic' => 'Zulfa Azizah, S.Pd', 'full' => false, 'putra' => 'Singa Meureudu', 'putri' => 'Seruni Pijay', 'school_pa' => 'SMPN 1 Meureudu', 'school_pi' => 'SMPN 2 Bandar Baru'],
            ['code' => '0106', 'name' => 'Kab. Bireuen', 'region_type' => 'kabupaten', 'pic' => 'Fadliansyah, S.Pd', 'full' => false, 'putra' => 'Elang Jeumpa', 'putri' => 'Bunga Jeumpa', 'school_pa' => 'SMPN 1 Bireuen', 'school_pi' => 'MTsN 5 Bireuen'],
            ['code' => '0107', 'name' => 'Kota Lhokseumawe', 'region_type' => 'kota', 'pic' => 'Nurlaila Sari, M.Pd', 'full' => false, 'putra' => 'Samudera Pasai', 'putri' => 'Nahrisyah', 'school_pa' => 'SMPN 1 Lhokseumawe', 'school_pi' => 'MTsN 1 Lhokseumawe'],
            ['code' => '0108', 'name' => 'Kab. Aceh Utara', 'region_type' => 'kabupaten', 'pic' => 'Teuku Zamzami', 'full' => false, 'putra' => 'Banteng Pase', 'putri' => 'Anggrek Pase', 'school_pa' => 'SMPN 1 Lhoksukon', 'school_pi' => 'SMPN 1 Syamtalira Bayu'],
            ['code' => '0109', 'name' => 'Kab. Aceh Timur', 'region_type' => 'kabupaten', 'pic' => 'Rahmatullah, S.Pd', 'full' => false, 'putra' => 'Kijang Peureulak', 'putri' => 'Cempaka Idi', 'school_pa' => 'SMPN 1 Idi', 'school_pi' => 'MTsN 1 Aceh Timur'],
            ['code' => '0110', 'name' => 'Kota Langsa', 'region_type' => 'kota', 'pic' => 'Dedi Kurniawan, S.Pd', 'full' => false, 'putra' => 'Tunas Langsa', 'putri' => 'Melati Langsa', 'school_pa' => 'SMPN 1 Langsa', 'school_pi' => 'SMPN 3 Langsa'],
            ['code' => '0111', 'name' => 'Kab. Aceh Tamiang', 'region_type' => 'kabupaten', 'pic' => 'Rina Mauliza, S.Pd', 'full' => false, 'putra' => 'Harimau Tamiang', 'putri' => 'Dahlia Muda Sedia', 'school_pa' => 'SMPN 1 Karang Baru', 'school_pi' => 'SMPN 1 Kuala Simpang'],
            ['code' => '0112', 'name' => 'Kab. Bener Meriah', 'region_type' => 'kabupaten', 'pic' => 'Armansyah Putra', 'full' => false, 'putra' => 'Rajawali Gayo', 'putri' => 'Edelweis Burni', 'school_pa' => 'SMPN 1 Bukit', 'school_pi' => 'MTsN 1 Bener Meriah'],
            ['code' => '0113', 'name' => 'Kab. Aceh Tengah', 'region_type' => 'kabupaten', 'pic' => 'M. Sabirin Gayo, M.Pd', 'full' => false, 'putra' => 'Elang Lut Tawar', 'putri' => 'Sengeda Putri', 'school_pa' => 'SMPN 1 Takengon', 'school_pi' => 'SMPN 4 Takengon'],
            ['code' => '0114', 'name' => 'Kab. Gayo Lues', 'region_type' => 'kabupaten', 'pic' => 'Junaidi Aman', 'full' => false, 'putra' => 'Macan Leuser', 'putri' => 'Serai Wangi', 'school_pa' => 'SMPN 1 Blangkejeren', 'school_pi' => 'SMPN 2 Blangkejeren'],
            ['code' => '0115', 'name' => 'Kab. Aceh Tenggara', 'region_type' => 'kabupaten', 'pic' => 'Syarifuddin Desky', 'full' => false, 'putra' => 'Elang Alas', 'putri' => 'Mawar Kutacane', 'school_pa' => 'SMPN 1 Kutacane', 'school_pi' => 'MTsN 1 Aceh Tenggara'],
            ['code' => '0116', 'name' => 'Kab. Aceh Jaya', 'region_type' => 'kabupaten', 'pic' => 'Safrijal, S.Pd', 'full' => false, 'putra' => 'Badak Calang', 'putri' => 'Seulanga Jaya', 'school_pa' => 'SMPN 1 Calang', 'school_pi' => 'SMPN 1 Krueng Sabee'],
            ['code' => '0117', 'name' => 'Kab. Aceh Barat', 'region_type' => 'kabupaten', 'pic' => 'Cut Dewi Ratna', 'full' => false, 'putra' => 'Singa Meulaboh', 'putri' => 'Flamboyan Johan', 'school_pa' => 'SMPN 1 Meulaboh', 'school_pi' => 'SMPN 3 Meulaboh'],
            ['code' => '0118', 'name' => 'Kab. Nagan Raya', 'region_type' => 'kabupaten', 'pic' => 'Agus Salim, S.Pd', 'full' => false, 'putra' => 'Garuda Seunagan', 'putri' => 'Teratai Nagan', 'school_pa' => 'SMPN 1 Suka Makmue', 'school_pi' => 'MTsN 1 Nagan Raya'],
            ['code' => '0119', 'name' => 'Kab. Aceh Barat Daya', 'region_type' => 'kabupaten', 'pic' => 'Yusrizal, M.Pd', 'full' => false, 'putra' => 'Kijang Blangpidie', 'putri' => 'Kemuning Abdya', 'school_pa' => 'SMPN 1 Blangpidie', 'school_pi' => 'SMPN 1 Susoh'],
            ['code' => '0120', 'name' => 'Kab. Aceh Selatan', 'region_type' => 'kabupaten', 'pic' => 'Hafizah Nur, S.Pd', 'full' => false, 'putra' => 'Naga Tapaktuan', 'putri' => 'Pala Tapaktuan', 'school_pa' => 'SMPN 1 Tapaktuan', 'school_pi' => 'MTsN 1 Aceh Selatan'],
            ['code' => '0121', 'name' => 'Kota Subulussalam', 'region_type' => 'kota', 'pic' => 'Bambang Hermanto', 'full' => false, 'putra' => 'Elang Sada Kata', 'putri' => 'Anggrek Subulussalam', 'school_pa' => 'SMPN 1 Simpang Kiri', 'school_pi' => 'SMPN 1 Rundeng'],
            ['code' => '0122', 'name' => 'Kab. Aceh Singkil', 'region_type' => 'kabupaten', 'pic' => 'Hasanuddin Bancin', 'full' => false, 'putra' => 'Camar Banyak', 'putri' => 'Mutiara Singkil', 'school_pa' => 'SMPN 1 Singkil', 'school_pi' => 'MTsN 1 Aceh Singkil'],
            ['code' => '0123', 'name' => 'Kab. Simeulue', 'region_type' => 'kabupaten', 'pic' => 'Hasbiallahu, S.Pd', 'full' => false, 'putra' => 'Albatros Sinabang', 'putri' => 'Cendana Simeulue', 'school_pa' => 'SMPN 1 Simeulue Timur', 'school_pi' => 'SMPN 2 Simeulue Timur'],
        ];

        $kwarcabs = [];
        $teamsByCode = [];
        $showcaseCodes = ['0101', '0102', '0104', '0106', '0107', '0110', '0113', '0117'];

        foreach ($kwarcabList as $idx => $item) {
            $kwarcab = Kwarcab::create([
                'code' => $item['code'],
                'name' => $item['name'],
                'region_type' => $item['region_type'],
                'is_dummy_showcase' => $item['full'],
                'contact_person' => $item['pic'],
                'contact_phone' => '0812-6000-'.str_pad((string) ($idx + 10), 4, '0', STR_PAD_LEFT),
            ]);
            $kwarcabs[$item['code']] = $kwarcab;

            // Dokumen Level Kontingen Kwarcab (2 berkas)
            foreach (SyaratBerkasService::KONTINGEN_DOCS as $docType => $docLabel) {
                $fileInfo = $pdfCatalog[$docType];
                Document::create([
                    'documentable_type' => Kwarcab::class,
                    'documentable_id' => $kwarcab->id,
                    'doc_type' => $docType,
                    'doc_label' => $docLabel,
                    'file_path' => $item['full'] ? $fileInfo['path'] : null,
                    'original_filename' => $item['full'] ? $docType.'-'.$item['code'].'.pdf' : null,
                    'mime_type' => $item['full'] ? $fileInfo['mime'] : null,
                    'file_size_bytes' => $item['full'] ? $fileInfo['size'] : null,
                    'uploaded_at' => $item['full'] ? now()->subDays(6) : null,
                    'stage1_status' => $item['full'] ? 'valid' : 'menunggu',
                    'verified_by' => $item['full'] ? $verifikatorOnline->id : null,
                    'verified_at' => $item['full'] ? now()->subHours(5) : null,
                    'stage2_status' => ($item['full'] && $item['code'] === '0101') ? 'sesuai_fisik' : 'belum_cek',
                    'stage2_verified_by' => ($item['full'] && $item['code'] === '0101') ? $petugasLapangan->id : null,
                    'stage2_verified_at' => ($item['full'] && $item['code'] === '0101') ? now()->subHours(2) : null,
                ]);
            }

            $orderNo = $idx + 1;
            $status = match (true) {
                $item['code'] === '0101' => 'tahap_2_sah',
                $item['code'] === '0102' => 'tahap_1_revisi',
                in_array($item['code'], $showcaseCodes, true) => 'tahap_1_sah',
                $idx % 3 === 0 => 'terkunci',
                default => 'draft',
            };

            $isFresh = $item['code'] === '0105';

            foreach (['putra', 'putri'] as $gender) {
                $prefix = $gender === 'putra' ? 'PA' : 'PI';
                $secretCode = $prefix.'-'.str_pad((string) ($orderNo + 10), 3, '0', STR_PAD_LEFT);
                $hasAdminNumbers = in_array($status, ['tahap_1_sah', 'tahap_2_sah', 'tahap_1_revisi'], true);

                $team = Team::create([
                    'event_id' => $event->id,
                    'kwarcab_id' => $kwarcab->id,
                    'gender' => $gender,
                    'code' => $secretCode,
                    'name' => $isFresh ? '' : ($gender === 'putra' ? $item['putra'] : $item['putri']),
                    'school_name' => $isFresh ? null : ($gender === 'putra' ? $item['school_pa'] : $item['school_pi']),
                    'order_number' => $hasAdminNumbers ? $orderNo : null,
                    'participant_number_prefix' => $hasAdminNumbers ? 'LT4-'.$prefix.'-'.str_pad((string) $orderNo, 2, '0', STR_PAD_LEFT) : null,
                    'camp_plot' => $hasAdminNumbers ? 'Kapling '.$prefix.'-'.chr(65 + intdiv($idx, 8)).str_pad((string) (($idx % 8) + 1), 2, '0', STR_PAD_LEFT) : null,
                    'simt_number' => $hasAdminNumbers ? 'SIMT-2027/'.$prefix.'/'.str_pad((string) $orderNo, 3, '0', STR_PAD_LEFT) : null,
                    'simp_number' => ($item['code'] === '0101') ? 'SIMP-2027/'.$prefix.'/'.str_pad((string) $orderNo, 3, '0', STR_PAD_LEFT) : null,
                    'registration_status' => $status,
                    'locked_at' => $status !== 'draft' ? now()->subDays(12) : null,
                ]);
                $teamsByCode[$item['code'].'_'.$gender] = $team;

                // Dokumen Level Regu (2 berkas)
                foreach (SyaratBerkasService::REGU_DOCS as $docType => $docLabel) {
                    $fileInfo = $pdfCatalog[$docType];
                    Document::create([
                        'documentable_type' => Team::class,
                        'documentable_id' => $team->id,
                        'doc_type' => $docType,
                        'doc_label' => $docLabel,
                        'file_path' => $item['full'] ? $fileInfo['path'] : null,
                        'original_filename' => $item['full'] ? $docType.'-'.$secretCode.'.pdf' : null,
                        'mime_type' => $item['full'] ? $fileInfo['mime'] : null,
                        'file_size_bytes' => $item['full'] ? $fileInfo['size'] : null,
                        'uploaded_at' => $item['full'] ? now()->subDays(6) : null,
                        'stage1_status' => $item['full'] ? 'valid' : 'menunggu',
                        'verified_by' => $item['full'] ? $verifikatorOnline->id : null,
                        'verified_at' => $item['full'] ? now()->subHours(5) : null,
                        'stage2_status' => ($item['code'] === '0101') ? 'sesuai_fisik' : 'belum_cek',
                        'stage2_verified_by' => ($item['code'] === '0101') ? $petugasLapangan->id : null,
                        'stage2_verified_at' => ($item['code'] === '0101') ? now()->subHours(2) : null,
                    ]);
                }

                // Data lengkap Pembina Pendamping + Pinkoncab + 8 peserta (6 Inti PINRU + 2 Cadangan) untuk kontingen utama
                if ($item['full']) {
                    $advisorName = $gender === 'putra'
                        ? ($item['code'] === '0101' ? 'M. Iqbal Maulana, S.Pd' : 'Dedi Gunawan, S.Pd')
                        : ($item['code'] === '0101' ? 'Cut Fitriani, S.Pd' : 'Yuliana Sari, S.Pd');

                    $advisor = TeamAdvisor::create([
                        'team_id' => $team->id,
                        'full_name' => $advisorName,
                        'nta_number' => 'NTA-'.$item['code'].'-BP-'.($gender === 'putra' ? '01' : '02'),
                        'phone' => '0813-6200-'.str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT).($gender === 'putra' ? '01' : '02'),
                        'school_name' => $team->school_name,
                        'qualification' => $gender === 'putra' ? 'KML' : 'KMD',
                        'bpjs_number' => '000908'.$item['code'].($gender === 'putra' ? '101' : '202'),
                        'photo_path' => $gender === 'putra' ? 'images/avatars/pramuka-putra.svg' : 'images/avatars/pramuka-putri.svg',
                        'stage1_status' => 'sah',
                        'stage2_status' => $item['code'] === '0101' ? 'sah_fisik' : 'belum_daftar_ulang',
                    ]);

                    foreach (SyaratBerkasService::BINDAMPING_DOCS as $docType => $docLabel) {
                        $fileInfo = $pdfCatalog[$docType];
                        Document::create([
                            'documentable_type' => TeamAdvisor::class,
                            'documentable_id' => $advisor->id,
                            'doc_type' => $docType,
                            'doc_label' => $docLabel,
                            'file_path' => $fileInfo['path'],
                            'original_filename' => $docType.'-'.$secretCode.'.pdf',
                            'mime_type' => $fileInfo['mime'],
                            'file_size_bytes' => $fileInfo['size'],
                            'uploaded_at' => now()->subDays(5),
                            'stage1_status' => 'valid',
                            'verified_by' => $verifikatorOnline->id,
                            'verified_at' => now()->subHours(4),
                            'stage2_status' => ($item['code'] === '0101') ? 'sesuai_fisik' : 'belum_cek',
                            'stage2_verified_by' => ($item['code'] === '0101') ? $petugasLapangan->id : null,
                            'stage2_verified_at' => ($item['code'] === '0101') ? now()->subHours(2) : null,
                        ]);
                    }

                    $pinkName = $gender === 'putra'
                        ? ($item['code'] === '0101' ? 'T. Iskandar Muda, M.Pd' : 'Faisal Akbar, S.Pd')
                        : ($item['code'] === '0101' ? 'Nurlaila Sari, M.Pd' : 'Rina Marlina, S.Pd');

                    $pinkoncab = ContingentLeader::create([
                        'event_id' => $event->id,
                        'kwarcab_id' => $kwarcab->id,
                        'gender' => $gender,
                        'full_name' => $pinkName,
                        'nta_number' => 'NTA-'.$item['code'].'-PK-'.($gender === 'putra' ? '01' : '02'),
                        'phone' => '0812-6500-'.str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT).($gender === 'putra' ? '01' : '02'),
                        'bpjs_number' => '000909'.$item['code'].($gender === 'putra' ? '101' : '202'),
                        'photo_path' => $gender === 'putra' ? 'images/avatars/pramuka-putra.svg' : 'images/avatars/pramuka-putri.svg',
                        'stage1_status' => 'sah',
                        'stage2_status' => $item['code'] === '0101' ? 'sah_fisik' : 'belum_daftar_ulang',
                    ]);

                    foreach (SyaratBerkasService::PINKONCAB_DOCS as $docType => $docLabel) {
                        $fileInfo = $pdfCatalog[$docType];
                        Document::create([
                            'documentable_type' => ContingentLeader::class,
                            'documentable_id' => $pinkoncab->id,
                            'doc_type' => $docType,
                            'doc_label' => $docLabel,
                            'file_path' => $fileInfo['path'],
                            'original_filename' => $docType.'-'.$secretCode.'.pdf',
                            'mime_type' => $fileInfo['mime'],
                            'file_size_bytes' => $fileInfo['size'],
                            'uploaded_at' => now()->subDays(5),
                            'stage1_status' => 'valid',
                            'verified_by' => $verifikatorOnline->id,
                            'verified_at' => now()->subHours(4),
                            'stage2_status' => ($item['code'] === '0101') ? 'sesuai_fisik' : 'belum_cek',
                            'stage2_verified_by' => ($item['code'] === '0101') ? $petugasLapangan->id : null,
                            'stage2_verified_at' => ($item['code'] === '0101') ? now()->subHours(2) : null,
                        ]);
                    }

                    $shortArea = $identitasService->cleanRegionName($item['name']);
                    $genderTitle = $gender === 'putra' ? 'Putra' : 'Putri';
                    for ($slot = 1; $slot <= 8; $slot++) {
                        $isCadangan = $slot > 6;
                        $slotLabel = $isCadangan
                            ? $shortArea.' '.$genderTitle.' Cadangan '.($slot - 6)
                            : $shortArea.' '.$genderTitle.' '.$slot.($slot === 1 ? ' (PINRU)' : '');

                        $isRejectedSample = ($item['code'] === '0102' && $gender === 'putra' && $slot === 4);
                        $isPendingFieldSample = ($item['code'] === '0101' && $gender === 'putra' && $slot === 2);
                        $nisnUnique = '013'.str_pad((string) (($idx + 1) * 10000 + ($gender === 'putra' ? 100 : 200) + $slot), 7, '0', STR_PAD_LEFT);
                        $bpjsUnique = '000208'.str_pad((string) (($idx + 1) * 10000 + ($gender === 'putra' ? 300 : 400) + $slot), 7, '0', STR_PAD_LEFT);

                        $p = Participant::create([
                            'team_id' => $team->id,
                            'slot_number' => $slot,
                            'slot_type' => $isCadangan ? 'cadangan' : 'inti',
                            'is_pinru' => $slot === 1,
                            'slot_label' => $slotLabel,
                            'participant_number' => $team->participant_number_prefix.'-'.str_pad((string) $slot, 2, '0', STR_PAD_LEFT),
                            'full_name' => $this->sampleParticipantName($gender, $idx, $slot),
                            'birth_date' => Carbon::create(2013, ($slot % 12) + 1, min(28, $slot + 5)),
                            'nisn' => $nisnUnique,
                            'bpjs_number' => $bpjsUnique,
                            'photo_path' => $gender === 'putra' ? 'images/avatars/pramuka-putra.svg' : 'images/avatars/pramuka-putri.svg',
                            'kta_number' => 'KTA-'.$item['code'].'-'.$prefix.'-'.str_pad((string) $slot, 2, '0', STR_PAD_LEFT),
                            'sku_level' => $slot <= 4 ? 'Terap' : 'Rakit',
                            'stage1_status' => $isRejectedSample ? 'ditolak' : 'sah',
                            'stage2_status' => ($item['code'] === '0101' && ! $isPendingFieldSample) ? 'sah_fisik' : 'belum_daftar_ulang',
                        ]);

                        foreach (SyaratBerkasService::PARTICIPANT_DOCS as $docType => $docLabel) {
                            $fileInfo = $pdfCatalog[$docType];
                            $docRejected = $isRejectedSample && $docType === 'akta_lahir';
                            $docStage2Valid = ($item['code'] === '0101' && ! $isPendingFieldSample && ! $isCadangan) || ($item['code'] === '0101' && $gender === 'putri');

                            Document::create([
                                'documentable_type' => Participant::class,
                                'documentable_id' => $p->id,
                                'doc_type' => $docType,
                                'doc_label' => $docLabel,
                                'file_path' => $fileInfo['path'],
                                'original_filename' => $docType.'-'.$p->participant_number.'.pdf',
                                'mime_type' => $fileInfo['mime'],
                                'file_size_bytes' => $fileInfo['size'],
                                'uploaded_at' => now()->subDays(4),
                                'stage1_status' => $docRejected ? 'tolak' : 'valid',
                                'stage1_note' => $docRejected ? 'Scan Akta Kelahiran kurang terbaca, unggah ulang PDF jelas atau ganti dengan Cadangan.' : null,
                                'verified_by' => $verifikatorOnline->id,
                                'verified_at' => now()->subHours(4),
                                'stage2_status' => $docStage2Valid ? 'sesuai_fisik' : 'belum_cek',
                                'stage2_verified_by' => $docStage2Valid ? $petugasLapangan->id : null,
                                'stage2_verified_at' => $docStage2Valid ? now()->subHours(2) : null,
                            ]);
                        }
                    }
                }
            }
        }

        $bandaAcehUser = User::create([
            'name' => 'Tgk. M. Ridwan, S.Pd',
            'email' => 'bandaaceh@lt4aceh.id',
            'password' => $password,
            'role' => 'kwarcab',
            'kwarcab_id' => $kwarcabs['0101']->id,
            'phone' => '0812-6000-0010',
            'identity_number' => 'NTA-0101-KW-001',
            'position' => 'Sekretaris Kontingen Kwarcab Banda Aceh',
            'unit_name' => 'Kwarcab Banda Aceh',
            'is_active' => true,
        ]);

        $acehBesarUser = User::create([
            'name' => 'Salma Hayatun, S.Pd',
            'email' => 'acehbesar@lt4aceh.id',
            'password' => $password,
            'role' => 'kwarcab',
            'kwarcab_id' => $kwarcabs['0102']->id,
            'phone' => '0812-6000-0011',
            'identity_number' => 'NTA-0102-KW-001',
            'position' => 'Sekretaris Kontingen Kwarcab Aceh Besar',
            'unit_name' => 'Kwarcab Aceh Besar',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Zulfa Azizah, S.Pd',
            'email' => 'pidiejaya@lt4aceh.id',
            'password' => $password,
            'role' => 'kwarcab',
            'kwarcab_id' => $kwarcabs['0105']->id,
            'phone' => '0812-6000-0014',
            'identity_number' => 'NTA-0105-KW-001',
            'position' => 'Sekretaris Kontingen Kwarcab Pidie Jaya',
            'unit_name' => 'Kwarcab Pidie Jaya',
            'is_active' => true,
        ]);

        // Tandai serah terima Kit Peserta pada Banda Aceh Putri (sudah selesai penuh di Saree)
        if (isset($teamsByCode['0101_putri'])) {
            $teamsByCode['0101_putri']->update([
                'kit_received_at' => now()->subHour(),
                'kit_handed_by' => $petugasLapangan->id,
                'kit_receiver_name' => 'Cut Fitriani, S.Pd (Bindamping Putri)',
                'kit_items' => array_keys(SyaratBerkasService::KIT_ITEMS),
            ]);
        }

        // Contoh sanggahan resmi dari Aceh Besar untuk demo alur sanggahan Kwarda <-> Kwarcab
        if (isset($teamsByCode['0102_putra'])) {
            RegistrationAppeal::create([
                'event_id' => $event->id,
                'team_id' => $teamsByCode['0102_putra']->id,
                'participant_id' => $teamsByCode['0102_putra']->participants()->where('slot_number', 4)->value('id'),
                'requested_by' => $acehBesarUser->id,
                'reason' => 'Mohon izin membuka kunci revisi untuk memperbarui scan Akta Kelahiran atau menukar dengan Cadangan 1.',
                'status' => 'menunggu',
            ]);
        }

        $judges = [];
        $judgeNames = [
            1 => 'Ahmad Syauqi, S.Pd',
            2 => 'Razief Fadhlullah, M.T',
            3 => 'Daniel Hakim, S.Kom',
            4 => 'Cut Arfana Dewi, S.Pd',
            5 => 'Teuku Munawar, M.Pd',
        ];
        foreach ($judgeNames as $idx => $jName) {
            $judges[$idx] = User::create([
                'name' => $jName,
                'email' => 'juri'.$idx.'@lt4aceh.id',
                'password' => $password,
                'role' => 'juri',
                'phone' => '0813-7000-000'.$idx,
                'identity_number' => 'NTA-0100-JR-00'.$idx,
                'position' => 'Dewan Juri',
                'unit_name' => 'Tim Penilai Kwarda Aceh',
                'is_active' => true,
            ]);
        }

        // Buat 3 juri cadangan / standby (belum ditugaskan ke lomba manapun)
        foreach ([
            ['name' => 'Drs. Bustamam Rasyid', 'email' => 'standby1@lt4aceh.id', 'nta' => 'NTA-0100-JR-201'],
            ['name' => 'Nurul Huda, S.Pd', 'email' => 'standby2@lt4aceh.id', 'nta' => 'NTA-0100-JR-202'],
            ['name' => 'Fauzan Azima, M.Pd', 'email' => 'standby3@lt4aceh.id', 'nta' => 'NTA-0100-JR-203'],
        ] as $sbIdx => $sb) {
            User::create([
                'name' => $sb['name'],
                'email' => $sb['email'],
                'password' => $password,
                'role' => 'juri',
                'phone' => '0813-7100-000'.($sbIdx + 1),
                'identity_number' => $sb['nta'],
                'position' => 'Dewan Juri Cadangan',
                'unit_name' => 'Tim Penilai Kwarda Aceh',
                'is_active' => true,
            ]);
        }

        $nextGeneratedJudgeNumber = 6;
        $judgeFirstNames = ['Teuku', 'Cut', 'Muhammad', 'Siti', 'Rizki', 'Nadia', 'Fajar', 'Aulia', 'Hendra', 'Dewi', 'Zaki', 'Putri'];
        $judgeLastNames = ['Maulana', 'Safitri', 'Hakim', 'Ningsih', 'Ramadhan', 'Azizah', 'Pratama', 'Rahma', 'Saputra', 'Khairani'];

        // 32 Mata Lomba LT-IV Aceh (8 lomba/hari x 4 hari)
        $competitionDefs = [
            // Hari 1
            ['day' => 1, 'code' => 'L01', 'name' => 'Morse & Semaphore', 'cat' => 'Pengetahuan & Teknik', 'post' => 'Lapangan Utama A', 'start' => '08:30', 'end' => '10:30', 'win' => 60, 'jc' => 3, 'status' => 'selesai', 'feat' => true],
            ['day' => 1, 'code' => 'L02', 'name' => 'Pionering Menara Pandang', 'cat' => 'Keterampilan & Ketangkasan', 'post' => 'Zona Hutan Pinus 1', 'start' => '09:00', 'end' => '11:30', 'win' => 60, 'jc' => 5, 'status' => 'selesai', 'feat' => true],
            ['day' => 1, 'code' => 'L03', 'name' => 'PBB Bertongkat & Variasi', 'cat' => 'Giat Umum', 'post' => 'Lapangan Upacara Saree', 'start' => '10:30', 'end' => '12:30', 'win' => 45, 'jc' => 3, 'status' => 'selesai', 'feat' => true],
            ['day' => 1, 'code' => 'L04', 'name' => 'Tapak Kemah & Administrasi Regu', 'cat' => 'Giat Umum', 'post' => 'Kapling Tenda Pa/Pi', 'start' => '13:30', 'end' => '15:00', 'win' => 60, 'jc' => 3, 'status' => 'selesai', 'feat' => false],
            ['day' => 1, 'code' => 'L05', 'name' => 'Memasak Rimba & Gizi Seimbang', 'cat' => 'Survival & Bakti', 'post' => 'Area Dapur Alam', 'start' => '14:00', 'end' => '15:30', 'win' => 60, 'jc' => 3, 'status' => 'input_nilai', 'feat' => true],
            ['day' => 1, 'code' => 'L06', 'name' => 'Sandi, Isyarat & Kode Rahasia', 'cat' => 'Pengetahuan & Teknik', 'post' => 'Pendopo Seulawah', 'start' => '15:30', 'end' => '17:00', 'win' => 30, 'jc' => 3, 'status' => 'eskalasi_telat', 'feat' => true],
            ['day' => 1, 'code' => 'L07', 'name' => 'Pidato Bela Negara & Wawasan Kebangsaan', 'cat' => 'Seni & Budaya', 'post' => 'Aula Balai Pertanian', 'start' => '19:30', 'end' => '21:30', 'win' => 45, 'jc' => 3, 'status' => 'selesai', 'feat' => false],
            ['day' => 1, 'code' => 'L08', 'name' => 'Kultum & Hafalan Ayat Pendek', 'cat' => 'Giat Umum', 'post' => 'Mushalla Utama Buper', 'start' => '20:00', 'end' => '22:00', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            // Hari 2
            ['day' => 2, 'code' => 'L09', 'name' => 'Penjelajahan & Navigasi Kompas', 'cat' => 'Survival & Bakti', 'post' => 'Jalur Kaki Seulawah', 'start' => '07:30', 'end' => '11:30', 'win' => 60, 'jc' => 5, 'status' => 'berlangsung', 'feat' => true],
            ['day' => 2, 'code' => 'L10', 'name' => 'P3K / Pertolongan Pertama Gawat Darurat', 'cat' => 'Survival & Bakti', 'post' => 'Pos Medis Lapangan', 'start' => '08:30', 'end' => '10:30', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 2, 'code' => 'L11', 'name' => 'Menaksir Tinggi & Lebar Sungai', 'cat' => 'Pengetahuan & Teknik', 'post' => 'Lembah Pinus Selatan', 'start' => '09:00', 'end' => '11:00', 'win' => 30, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 2, 'code' => 'L12', 'name' => 'Peta Pita & Peta Perjalanan', 'cat' => 'Pengetahuan & Teknik', 'post' => 'Pos 2 Jalur Jelajah', 'start' => '10:00', 'end' => '12:00', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 2, 'code' => 'L13', 'name' => 'Panorama Sketsa Gunung Seulawah', 'cat' => 'Seni & Budaya', 'post' => 'Bukit Pandang Saree', 'start' => '13:30', 'end' => '15:00', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 2, 'code' => 'L14', 'name' => 'Simpul, Ikatan & Konstruksi Darurat', 'cat' => 'Keterampilan & Ketangkasan', 'post' => 'Zona Hutan Pinus 2', 'start' => '14:00', 'end' => '16:00', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 2, 'code' => 'L15', 'name' => 'Cerdas Cermat Kepramukaan & Aceh', 'cat' => 'Pengetahuan & Teknik', 'post' => 'Aula Balai Pertanian', 'start' => '16:00', 'end' => '17:30', 'win' => 30, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 2, 'code' => 'L16', 'name' => 'Pentas Seni Budaya Aceh (Tari/Musik)', 'cat' => 'Seni & Budaya', 'post' => 'Panggung Api Unggun', 'start' => '20:00', 'end' => '22:30', 'win' => 60, 'jc' => 5, 'status' => 'terjadwal', 'feat' => true],
            // Hari 3
            ['day' => 3, 'code' => 'L17', 'name' => 'Halang Rintang & Ketangkasan Regu', 'cat' => 'Keterampilan & Ketangkasan', 'post' => 'Arena Outbound Saree', 'start' => '08:00', 'end' => '10:30', 'win' => 60, 'jc' => 4, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 3, 'code' => 'L18', 'name' => 'Packing & Manajemen Ransel Survival', 'cat' => 'Survival & Bakti', 'post' => 'Lapangan Utama B', 'start' => '08:30', 'end' => '10:00', 'win' => 30, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 3, 'code' => 'L19', 'name' => 'Bivak Alam & Penjernihan Air', 'cat' => 'Survival & Bakti', 'post' => 'Zona Hutan Pinus 3', 'start' => '10:00', 'end' => '12:00', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 3, 'code' => 'L20', 'name' => 'Hasta Karya Daur Ulang Lingkungan', 'cat' => 'Keterampilan & Ketangkasan', 'post' => 'Pendopo Kreatif', 'start' => '13:30', 'end' => '15:30', 'win' => 60, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 3, 'code' => 'L21', 'name' => 'Desain Poster Kampanye Lingkungan', 'cat' => 'Seni & Budaya', 'post' => 'Pendopo Seulawah', 'start' => '14:00', 'end' => '16:00', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 3, 'code' => 'L22', 'name' => 'Jurnalistik Kemah & Reportase Video', 'cat' => 'Pengetahuan & Teknik', 'post' => 'Media Center Posko', 'start' => '15:00', 'end' => '17:00', 'win' => 60, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 3, 'code' => 'L23', 'name' => 'Kaligrafi & Tulisan Arab Melayu (Jawoe)', 'cat' => 'Seni & Budaya', 'post' => 'Aula Balai Pertanian', 'start' => '16:00', 'end' => '17:30', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 3, 'code' => 'L24', 'name' => 'Api Unggun & Yel-Yel Kontingen', 'cat' => 'Giat Umum', 'post' => 'Lapangan Upacara Saree', 'start' => '20:00', 'end' => '22:00', 'win' => 45, 'jc' => 4, 'status' => 'terjadwal', 'feat' => false],
            // Hari 4
            ['day' => 4, 'code' => 'L25', 'name' => 'Tarik Tambang Persahabatan (Putra/Putri)', 'cat' => 'Keterampilan & Ketangkasan', 'post' => 'Lapangan Utama A', 'start' => '08:00', 'end' => '10:00', 'win' => 30, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 4, 'code' => 'L26', 'name' => 'Estafet Tandu Darurat', 'cat' => 'Survival & Bakti', 'post' => 'Pos Medis Lapangan', 'start' => '08:30', 'end' => '10:30', 'win' => 30, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 4, 'code' => 'L27', 'name' => 'Bakti Sosial & Kebersihan Tapak', 'cat' => 'Survival & Bakti', 'post' => 'Seluruh Zona Buper', 'start' => '10:00', 'end' => '11:30', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 4, 'code' => 'L28', 'name' => 'Penilaian Kedisiplinan & Apel Harian', 'cat' => 'Giat Umum', 'post' => 'Lapangan Upacara Saree', 'start' => '11:00', 'end' => '12:00', 'win' => 30, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 4, 'code' => 'L29', 'name' => 'Pengenalan Teknologi Tepat Guna', 'cat' => 'Pengetahuan & Teknik', 'post' => 'Pendopo Kreatif', 'start' => '13:30', 'end' => '15:00', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 4, 'code' => 'L30', 'name' => 'Manajemen Resiko & Mitigasi Bencana', 'cat' => 'Survival & Bakti', 'post' => 'Aula Balai Pertanian', 'start' => '14:00', 'end' => '15:30', 'win' => 45, 'jc' => 3, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 4, 'code' => 'L31', 'name' => 'Kebersamaan Regu & Karnaval Budaya', 'cat' => 'Seni & Budaya', 'post' => 'Boulevard Seulawah Scout Camp, Pidie', 'start' => '15:30', 'end' => '17:00', 'win' => 45, 'jc' => 5, 'status' => 'terjadwal', 'feat' => false],
            ['day' => 4, 'code' => 'L32', 'name' => 'Evaluasi Regu Berprestasi & Penutupan', 'cat' => 'Giat Umum', 'post' => 'Lapangan Upacara Saree', 'start' => '19:30', 'end' => '21:30', 'win' => 30, 'jc' => 5, 'status' => 'terjadwal', 'feat' => false],
        ];

        $picPool = [
            ['name' => 'Teuku Fadhil, S.Pd', 'phone' => '0812-6901-0101'],
            ['name' => 'Nurhaliza Putri, M.Pd', 'phone' => '0812-6901-0102'],
            ['name' => 'Azharuddin, S.Or', 'phone' => '0812-6901-0103'],
            ['name' => 'Cut Miftahul Jannah, S.Pd', 'phone' => '0812-6901-0104'],
            ['name' => 'Muammar Kadafi, S.Pd', 'phone' => '0812-6901-0105'],
            ['name' => 'Siti Aisyah, M.Ag', 'phone' => '0812-6901-0106'],
            ['name' => 'Rizki Ramadhan, S.Pd', 'phone' => '0812-6901-0107'],
            ['name' => 'Zulfikar Alamsyah, S.T', 'phone' => '0812-6901-0108'],
        ];

        $competitions = [];
        foreach ($competitionDefs as $idx => $def) {
            $dayDate = Carbon::create(2027, 4, 3 + $def['day'], 0, 0, 0, 'Asia/Jakarta');
            [$sh, $sm] = explode(':', $def['start']);
            [$eh, $em] = explode(':', $def['end']);
            $pic = $picPool[$idx % count($picPool)];

            $comp = Competition::create([
                'event_id' => $event->id,
                'code' => $def['code'],
                'name' => $def['name'],
                'slug' => Str::slug($def['code'].'-'.$def['name']),
                'day_number' => $def['day'],
                'category' => $def['cat'],
                'location_post' => $def['post'],
                'pic_name' => $pic['name'],
                'pic_phone' => $pic['phone'],
                'start_at' => $dayDate->copy()->setTime((int) $sh, (int) $sm),
                'end_at' => $dayDate->copy()->setTime((int) $eh, (int) $em),
                'scoring_window_minutes' => $def['win'],
                'min_judges' => 3,
                'max_judges' => 5,
                'assigned_judges_count' => $def['jc'],
                'status' => $def['status'],
                'description' => 'Mata lomba resmi LT-IV Aceh kategori Regu Putra & Regu Putri untuk menguji '.strtolower($def['cat']).' peserta di lapangan.',
                'instructions' => 'Setiap regu mengirimkan perwakilan sesuai ketentuan juknis, membawa perlengkapan standar pribadi/regu, hadir 15 menit sebelum lomba dimulai di '.$def['post'].'. Dewan juri menilai menggunakan Kode Regu tanpa melihat asal Kwarcab.',
                'required_docs' => ['ID Card Peserta Resmi', 'Kartu Tanda Regu / Nomor Urut', 'Perlengkapan Teknis Lomba Sesuai Juknis'],
                'is_featured' => $def['feat'],
            ]);
            $competitions[$def['code']] = $comp;

            // Buat 3-4 indikator rubrik dengan standar minimal & maksimal anti-bias
            $criteriaTemplates = [
                ['name' => 'Ketepatan Teknik & Prosedur', 'desc' => 'Kesesuaian pelaksanaan dengan standar teknis kepramukaan', 'min' => 60, 'max' => 100, 'weight' => 0.40],
                ['name' => 'Kecepatan & Ketuntasan Waktu', 'desc' => 'Efisiensi penyelesaian tugas dalam alokasi waktu lomba', 'min' => 55, 'max' => 100, 'weight' => 0.25],
                ['name' => 'Kerapian, Kekompakan & Kerja Sama', 'desc' => 'Koordinasi antar anggota regu dan pemimpin regu (PINRU)', 'min' => 60, 'max' => 100, 'weight' => 0.20],
                ['name' => 'Disiplin & Kelengkapan Atribut', 'desc' => 'Kepatuhan aturan pos, keselamatan kerja, dan seragam', 'min' => 65, 'max' => 100, 'weight' => 0.15],
            ];

            foreach ($criteriaTemplates as $sIdx => $crit) {
                RubricCriterion::create([
                    'competition_id' => $comp->id,
                    'name' => $crit['name'],
                    'description' => $crit['desc'],
                    'min_score' => $crit['min'],
                    'max_score' => $crit['max'],
                    'weight' => $crit['weight'],
                    'sort_order' => $sIdx + 1,
                ]);
            }

            // Satu dewan juri dapat ditugaskan pada beberapa cabang lomba (juri1 demo multi-lomba: L01 selesai, L09 dibuka, L14 belum mulai)
            for ($j = 1; $j <= $def['jc']; $j++) {
                if ($def['code'] === 'L01' && isset($judges[$j])) {
                    $judgeUser = $judges[$j];
                } elseif (in_array($def['code'], ['L09', 'L14'], true) && $j === 1 && isset($judges[1])) {
                    $judgeUser = $judges[1];
                } elseif ($def['code'] === 'L02' && $j <= 2 && isset($judges[$j + 3])) {
                    $judgeUser = $judges[$j + 3];
                } else {
                    $gNum = $nextGeneratedJudgeNumber++;
                    $fName = $judgeFirstNames[$gNum % count($judgeFirstNames)];
                    $lName = $judgeLastNames[($gNum * 3) % count($judgeLastNames)];
                    $isMemasakLead = $def['code'] === 'L05' && $j === 3;
                    $email = $isMemasakLead
                        ? 'juri.memasak@lt4aceh.id'
                        : 'juri'.$gNum.'@lt4aceh.id';
                    $displayName = $isMemasakLead
                        ? 'Cut Nadia Safitri, S.Pd'
                        : $fName.' '.$lName.', S.Pd';
                    $judgeUser = User::create([
                        'name' => $displayName,
                        'email' => $email,
                        'password' => $password,
                        'role' => 'juri',
                        'phone' => '0813-7000-'.str_pad((string) $gNum, 4, '0', STR_PAD_LEFT),
                        'identity_number' => 'NTA-0100-JR-'.str_pad((string) $gNum, 3, '0', STR_PAD_LEFT),
                        'position' => 'Dewan Juri',
                        'unit_name' => 'Tim Penilai Kwarda Aceh',
                        'is_active' => true,
                    ]);
                }

                JudgeAssignment::create([
                    'competition_id' => $comp->id,
                    'user_id' => $judgeUser->id,
                    'judge_index' => $j,
                    'initial_label' => 'Juri '.$j,
                ]);
            }
        }

        // Seed skor realistis untuk 6 lomba utama (Putra & Putri dari 8 Kwarcab showcase)
        $scoringComps = [
            'L01' => 'complete', // Morse & Semaphore (3 juri selesai -> Nilai Umum tampil!)
            'L02' => 'complete', // Pionering Menara Pandang (5 juri selesai -> Nilai Umum tampil!)
            'L03' => 'complete', // PBB Bertongkat (3 juri selesai -> Nilai Umum tampil!)
            'L04' => 'complete', // Tapak Kemah (3 juri selesai)
            'L05' => 'partial',  // Memasak Rimba (2/3 juri input -> Nilai Umum ditahan!)
            'L06' => 'late',     // Sandi & Isyarat (Juri 3 telat melewati 30 menit -> terkunci eskalasi!)
        ];

        foreach ($scoringComps as $compCode => $mode) {
            $comp = $competitions[$compCode];
            $criteria = $comp->rubricCriteria()->get();
            $assignments = $comp->judgeAssignments()->get();

            foreach ($showcaseCodes as $kIdx => $kwCode) {
                foreach (['putra', 'putri'] as $gIdx => $gender) {
                    $team = $teamsByCode[$kwCode.'_'.$gender];

                    foreach ($assignments as $aIdx => $assignment) {
                        $judgeNum = $assignment->judge_index;

                        // Untuk mode partial: Juri 3 belum menginput (tidak dibuat record submitted)
                        if ($mode === 'partial' && $judgeNum === 3) {
                            continue;
                        }

                        // Untuk mode late: Juri 3 terkunci telat pada sebagian regu
                        if ($mode === 'late' && $judgeNum === 3) {
                            Score::create([
                                'competition_id' => $comp->id,
                                'team_id' => $team->id,
                                'judge_assignment_id' => $assignment->id,
                                'raw_total' => null,
                                'weighted_total' => null,
                                'status' => 'locked_late',
                                'notes' => 'Form otomatis terkunci karena melewati batas jendela 30 menit pasca-lomba. Menunggu tindak lanjut Tim Kwarda & Admin IT.',
                            ]);

                            continue;
                        }

                        // Hitung nilai mentah realistis dalam rentang standar [min_score, max_score]
                        // Beri variasi natural agar Banda Aceh & Aceh Besar bersaing ketat di papan atas
                        $baseFactor = match ($kIdx) {
                            0 => 91.5, // Banda Aceh
                            1 => 90.0, // Aceh Besar
                            2 => 87.5, // Pidie
                            3 => 86.2, // Bireuen
                            4 => 88.4, // Lhokseumawe
                            5 => 84.5, // Langsa
                            6 => 85.8, // Aceh Tengah
                            default => 83.4, // Aceh Barat
                        };
                        $seedOffset = (($judgeNum * 1.3) - 2.0) + ($gIdx === 1 ? 0.6 : 0) + ((crc32($compCode.$kwCode) % 5) - 2) * 0.7;

                        $weightedSum = 0;
                        $rawSum = 0;
                        $itemPayloads = [];

                        foreach ($criteria as $cIdx => $crit) {
                            $val = round(min($crit->max_score, max($crit->min_score, $baseFactor + $seedOffset + (($cIdx % 2 === 0) ? 1.5 : -1.2))), 1);
                            $rawSum += $val;
                            $weightedSum += $val * $crit->weight;
                            $itemPayloads[] = ['crit' => $crit, 'val' => $val];
                        }

                        $score = Score::create([
                            'competition_id' => $comp->id,
                            'team_id' => $team->id,
                            'judge_assignment_id' => $assignment->id,
                            'raw_total' => round($rawSum / max(1, $criteria->count()), 2),
                            'weighted_total' => round($weightedSum, 2),
                            'form_photo_path' => 'images/flyer/flyer-lt4-aceh.jpg',
                            'notes' => 'Penilaian mengacu standar indikator minimal-maksimal pada Kode Regu '.$team->code.'.',
                            'status' => 'submitted',
                            'submitted_at' => $comp->end_at->copy()->addMinutes(12 + $judgeNum * 4),
                        ]);

                        foreach ($itemPayloads as $ip) {
                            ScoreItem::create([
                                'score_id' => $score->id,
                                'rubric_criteria_id' => $ip['crit']->id,
                                'raw_value' => $ip['val'],
                            ]);
                        }
                    }
                }
            }
        }

        // Berita & Dokumentasi Lomba (terhubung ke mata lomba)
        $newsData = [
            [
                'comp' => 'L01',
                'cat' => 'Liputan Lomba',
                'title' => 'Ketelitian Tinggi di Lomba Morse & Semaphore, 8 Regu Tembus Nilai Di Atas 88',
                'excerpt' => 'Bertempat di Lapangan Utama A Seulawah Scout Camp, Pidie, Aceh, perlombaan Morse dan Semaphore berlangsung ketat dengan sistem penilaian kode regu anti-bias.',
                'content' => 'Sebanyak 23 kontingen Putra dan Putri mengikuti babak pengiriman dan penerimaan sandi Morse serta isyarat Semaphore. Dewan juri menilai menggunakan kode regu tanpa mengetahui asal kabupaten untuk menjamin objektivitas penuh. Setelah seluruh 3 juri menginput nilai mentah dan mengunggah foto formulir penilaian dalam jendela 60 menit, papan peringkat langsung memperbarui Nilai Umum secara real-time.',
                'image' => 'images/hero/saree-1.jpg',
                'hours_ago' => 3,
            ],
            [
                'comp' => 'L02',
                'cat' => 'Dokumentasi Pionering',
                'title' => 'Menara Pandang Bambu Karya Penggalang Uji Kekuatan Ikatan di Zona Pinus',
                'excerpt' => 'Lima dewan juri memeriksa detail simpul pangkal, ikatan palang, dan kekokohan struktur menara pandang setinggi 4 meter.',
                'content' => 'Lomba Pionering Menara Pandang menguji keterampilan teknik kepramukaan dan kerja sama 8 anggota inti yang dipimpin PINRU. Seluruh 5 juri telah menyelesaikan input nilai mentah sesuai standar minimal 60 poin per indikator serta melampirkan dokumentasi foto lembar penilaian fisik melalui perangkat mobile di Posko Saree.',
                'image' => 'images/hero/saree-2.jpg',
                'hours_ago' => 6,
            ],
            [
                'comp' => 'L05',
                'cat' => 'Info Penilaian',
                'title' => 'Lomba Memasak Rimba Memasuki Jendela Input Nilai 60 Menit',
                'excerpt' => 'Dewan juri sedang merampungkan input indikator cita rasa, higienitas, dan gizi seimbang. Nilai umum akan tampil otomatis setelah juri ke-3 selesai.',
                'content' => 'Sesuai SOP anti-manipulasi LT4 Aceh, jendela waktu input nilai Lomba Memasak Rimba dibuka selama 60 menit tepat setelah perlombaan berakhir pada pukul 15.30 WIB. Saat ini 2 dari 3 juri telah mengirim nilai mentah; publik dapat memantau status progres secara langsung sementara Nilai Umum menunggu kelengkapan 100%.',
                'image' => 'images/hero/saree-3.jpg',
                'hours_ago' => 1,
            ],
            [
                'comp' => null,
                'cat' => 'Pengumuman Panitia',
                'title' => 'Kesiapan Posko Starlink & Verifikasi Fisik Tahap 2 di Seulawah Scout Camp, Pidie, Aceh',
                'excerpt' => 'Tim Kwarda Aceh menyiapkan posko dukungan jaringan Starlink untuk memperlancar daftar ulang tahap 2 dan input nilai juri di lapangan.',
                'content' => 'Seluruh kontingen Kwarcab yang telah dinyatakan lolos Verifikasi Tahap 1 diharapkan membawa berkas asli serta menunjukkan Nomor Urut dan SIM-T pada meja daftar ulang di Posko Utama Saree. Apabila ada pergantian peserta darurat pada hari-H berdasarkan surat resmi Kwarcab ke Kwarda, perubahan akan diproses melalui Admin IT dan diverifikasi ulang oleh tim administrasi.',
                'image' => 'images/hero/saree-1.jpg',
                'hours_ago' => 12,
            ],
        ];

        foreach ($newsData as $nIdx => $n) {
            NewsPost::create([
                'event_id' => $event->id,
                'competition_id' => $n['comp'] ? $competitions[$n['comp']]->id : null,
                'author_id' => $verifikatorOnline->id,
                'title' => $n['title'],
                'slug' => Str::slug($n['title']).'-'.($nIdx + 1),
                'category' => $n['cat'],
                'excerpt' => $n['excerpt'],
                'content' => $n['content'],
                'image_path' => $n['image'],
                'published_at' => now()->subHours($n['hours_ago']),
            ]);
        }

        // Seed Activity Logs (Admin IT) dengan status 'berhasil' & 'error'
        $l01Judge1Id = $competitions['L01']->judgeAssignments()->where('judge_index', 1)->value('user_id') ?? $judges[1]->id;
        $l05Judge1Id = $competitions['L05']->judgeAssignments()->where('judge_index', 1)->value('user_id') ?? $judges[1]->id;
        $l06Judge3Id = $competitions['L06']->judgeAssignments()->where('judge_index', 3)->value('user_id') ?? $judges[3]->id;

        ActivityLog::create([
            'user_id' => $l01Judge1Id,
            'role' => 'juri',
            'action' => 'juri_submit_nilai',
            'status' => 'berhasil',
            'subject_type' => Competition::class,
            'subject_id' => $competitions['L01']->id,
            'description' => 'Juri 1 menyelesaikan input nilai mentah & unggah foto form Lomba Morse & Semaphore dalam jendela waktu 60 menit.',
            'meta' => ['competition_code' => 'L01', 'judge_initial' => 'Juri 1'],
        ]);

        ActivityLog::create([
            'user_id' => $l06Judge3Id,
            'role' => 'juri',
            'action' => 'juri_telat_input',
            'status' => 'error',
            'subject_type' => Competition::class,
            'subject_id' => $competitions['L06']->id,
            'description' => 'Juri 3 melewati batas jendela input 30 menit pada Lomba Sandi, Isyarat & Kode Rahasia. Form terkunci otomatis & dieskalasi ke Admin IT.',
            'meta' => ['competition_code' => 'L06', 'judge_initial' => 'Juri 3', 'window_minutes' => 30],
        ]);

        ActivityLog::create([
            'user_id' => $verifikatorOnline->id,
            'role' => 'kwarda_panitia',
            'action' => 'validasi_dokumen_ditolak',
            'status' => 'error',
            'subject_type' => Team::class,
            'subject_id' => $teamsByCode['0102_putra']->id,
            'description' => 'Hendra Wijaya, S.Pd menandai Akta Kelahiran slot 4 Kwarcab Aceh Besar Putra sebagai Ditolak (scan kurang terbaca).',
            'meta' => ['team_code' => 'PA-012', 'doc_type' => 'akta_lahir'],
        ]);

        ActivityLog::create([
            'user_id' => $verifikatorOnline->id,
            'role' => 'kwarda_panitia',
            'action' => 'administrasi_regu',
            'status' => 'berhasil',
            'subject_type' => Team::class,
            'subject_id' => $teamsByCode['0101_putra']->id,
            'description' => 'Hendra Wijaya, S.Pd menyelesaikan verifikasi berkas online Kwarcab Banda Aceh Putra dan menerbitkan Nomor Urut 01, Kapling PA-A01, dan SIM-T.',
            'meta' => ['team_code' => 'PA-011', 'camp_plot' => 'Kapling PA-A01'],
        ]);

        ActivityLog::create([
            'user_id' => $petugasLapangan->id,
            'role' => 'kwarda_panitia',
            'action' => 'serah_terima_kit',
            'status' => 'berhasil',
            'subject_type' => Team::class,
            'subject_id' => $teamsByCode['0101_putri']->id,
            'description' => 'Cut Rizka Amelia, S.Pd menyelesaikan Daftar Ulang Lapangan Hari-H & Serah Terima Kit Peserta untuk Kwarcab Banda Aceh Putri di Posko Saree.',
            'meta' => ['team_code' => 'PI-011'],
        ]);

        ActivityLog::create([
            'user_id' => $adminIt->id,
            'role' => 'admin_it',
            'action' => 'ganti_peserta_hari_h',
            'status' => 'berhasil',
            'subject_type' => Team::class,
            'subject_id' => $teamsByCode['0102_putra']->id,
            'description' => 'Admin IT memantau penggantian peserta Hari-H dan antrean perbaikan berkas Kwarcab Aceh Besar.',
            'meta' => ['letter_number' => '042/KWC-AB/IV/2027', 'team_code' => 'PA-012'],
        ]);

        // Seed Notifikasi Masuk untuk Dashboard Kwarda (dipicu oleh update Kwarcab & Dewan Juri)
        $bandaAdmUrl = route('kwarda.administrasi.kwarcab', ['kwarcab' => $kwarcabs['0101']->id, 'tab' => 'putra'], false);
        $acehBesarAdmUrl = route('kwarda.administrasi.kwarcab', ['kwarcab' => $kwarcabs['0102']->id, 'tab' => 'putra'], false);
        $pendaftaranUrl = route('kwarda.pendaftaran.index', [], false);
        $operasionalUrl = route('kwarda.monitoring.index', ['tab' => 'lomba'], false);
        $protesUrl = route('kwarda.monitoring.index', ['tab' => 'protes'], false);

        foreach ([
            [
                'category' => 'administrasi',
                'title' => 'Pembaruan Berkas Kwarcab Aceh Besar',
                'message' => 'Kwarcab Aceh Besar mengunggah ulang berkas Akta Kelahiran peserta inti pada Regu Putra dan menunggu verifikasi ulang.',
                'target_url' => $acehBesarAdmUrl,
                'actor' => $acehBesarUser,
                'role' => 'kwarcab',
                'read' => false,
                'minutes_ago' => 14,
            ],
            [
                'category' => 'sanggahan',
                'title' => 'Pengajuan Sanggahan Revisi · Aceh Besar',
                'message' => 'Kwarcab Aceh Besar mengajukan permohonan buka kunci revisi untuk memperbarui scan Akta Kelahiran / promosi cadangan.',
                'target_url' => $pendaftaranUrl,
                'actor' => $acehBesarUser,
                'role' => 'kwarcab',
                'read' => false,
                'minutes_ago' => 28,
            ],
            [
                'category' => 'penilaian',
                'title' => 'Input Nilai L05 Memasak Rimba (2/3 Juri)',
                'message' => 'Juri 1 dan Juri 2 telah mengunci final nilai mentah pada Lomba Memasak Rimba & Gizi Seimbang. Menunggu Juri 3.',
                'target_url' => $operasionalUrl,
                'actor' => User::find($l05Judge1Id),
                'role' => 'juri',
                'read' => false,
                'minutes_ago' => 42,
            ],
            [
                'category' => 'protes',
                'title' => 'Pengajuan Protes Nilai L02 Pionering',
                'message' => 'Kwarcab Aceh Besar mengajukan peninjauan ulang waktu penyelesaian simpul palang pada pos Pionering L02.',
                'target_url' => $protesUrl,
                'actor' => $acehBesarUser,
                'role' => 'kwarcab',
                'read' => false,
                'minutes_ago' => 55,
            ],
            [
                'category' => 'administrasi',
                'title' => 'Pengiriman & Penguncian Regu Banda Aceh',
                'message' => 'Kwarcab Banda Aceh mengirimkan kelengkapan berkas Regu Putra & Putri untuk pemeriksaan Hari-H di Posko Saree.',
                'target_url' => $bandaAdmUrl,
                'actor' => $bandaAcehUser,
                'role' => 'kwarcab',
                'read' => true,
                'minutes_ago' => 110,
            ],
            [
                'category' => 'penilaian',
                'title' => 'Finalisasi Nilai L01 Morse & Semaphore',
                'message' => 'Seluruh 3 Dewan Juri L01 telah mengunci nilai dan melampirkan foto form fisik penilaian.',
                'target_url' => $operasionalUrl,
                'actor' => User::find($l01Judge1Id),
                'role' => 'juri',
                'read' => true,
                'minutes_ago' => 180,
            ],
        ] as $nSeed) {
            $notif = KwardaNotification::create([
                'category' => $nSeed['category'],
                'title' => $nSeed['title'],
                'message' => $nSeed['message'],
                'target_url' => $nSeed['target_url'],
                'actor_user_id' => $nSeed['actor']?->id,
                'actor_name' => $nSeed['actor']?->name ?? 'Sistem LT4 Aceh',
                'actor_role' => $nSeed['role'],
                'is_read' => $nSeed['read'],
            ]);
            $notif->timestamps = false;
            $notif->created_at = now()->subMinutes($nSeed['minutes_ago']);
            $notif->updated_at = now()->subMinutes($nSeed['minutes_ago']);
            $notif->save();
        }

        // Sinkronkan status peserta, bindamping, dan regu secara konsisten
        foreach (Team::with(['participants.documents', 'advisor.documents', 'documents', 'kwarcab.documents'])->get() as $seededTeam) {
            if ($seededTeam->advisor) {
                $syncService->syncAdvisor($seededTeam->advisor);
            }
            foreach ($seededTeam->participants as $seededParticipant) {
                $syncService->syncParticipant($seededParticipant);
            }
            $syncService->syncTeam($seededTeam);
        }

        // Seed Check-In Pos Lomba (Anti-Joki) & Contoh Protes Nilai Dewan Hakim
        if (isset($teamsByCode['0101_putra']) && isset($competitions['L01'])) {
            $pinruBanda = $teamsByCode['0101_putra']->participants()->where('slot_number', 1)->first();
            if ($pinruBanda) {
                CompetitionCheckin::create([
                    'competition_id' => $competitions['L01']->id,
                    'team_id' => $teamsByCode['0101_putra']->id,
                    'participant_id' => $pinruBanda->id,
                    'checked_in_by' => $petugasLapangan->id,
                    'checked_in_at' => now()->subHours(3),
                    'status' => 'hadir',
                    'note' => 'PINRU hadir tepat waktu dengan perlengkapan Morse lengkap.',
                ]);
            }
        }

        if (isset($teamsByCode['0102_putra']) && isset($competitions['L02'])) {
            ScoreProtest::create([
                'event_id' => $event->id,
                'competition_id' => $competitions['L02']->id,
                'team_id' => $teamsByCode['0102_putra']->id,
                'submitted_by' => $acehBesarUser->id,
                'reason' => 'Mohon peninjauan ulang waktu penyelesaian simpul palang pada pos Pionering L02.',
                'status' => 'menunggu',
            ]);
        }

        // Seed Dokumen Keputusan Edisi & Hasil Resmi Awal (L01 Selesai) untuk Halaman /arsip
        $doc1Path = 'edisi/dokumen/sk-panitia-dewan-juri-lt4-2027.pdf';
        $doc2Path = 'edisi/dokumen/juknis-aturan-klasemen-lt4-2027.pdf';
        $pdfGen->ensureFile($doc1Path, 'SK PANITIA & DEWAN JURI LT-IV ACEH', [
            'Nomor: SK-01/KWARDA-ACEH/2027',
            'Penetapan Panitia Pelaksana, Dewan Hakim & Dewan Juri LT-IV Kwarda Aceh',
            'Lokasi: Seulawah Scout Camp, Pidie, Aceh (4-7 April 2027)',
        ], 'public');
        $pdfGen->ensureFile($doc2Path, 'JUKNIS & ATURAN KLASEMEN RESMI LT-IV', [
            'Sistem Poin Wimpel: Emas 3 Poin, Perak 2 Poin, Perunggu 1 Poin',
            'Peringkat Seri Bersama (Shared Rank) sesuai Keputusan Dewan Hakim',
            'Syarat Sah Regu Inti 8 Peserta & 2 Cadangan Penggalang Aceh',
        ], 'public');

        EditionDocument::create([
            'event_id' => $event->id,
            'title' => 'SK Penetapan Panitia & Dewan Juri LT-IV Aceh',
            'category' => 'keputusan',
            'document_number' => 'SK-01/KWARDA-ACEH/2027',
            'description' => 'Surat Keputusan resmi Kwarda Gerakan Pramuka Aceh terkait susunan Panitia Pelaksana, Dewan Hakim, dan penugasan Dewan Juri 32 Mata Lomba.',
            'file_path' => $doc1Path,
            'published_by' => $adminIt->id,
            'published_at' => now()->subDays(2),
        ]);

        EditionDocument::create([
            'event_id' => $event->id,
            'title' => 'Juknis & Aturan Klasemen Resmi LT-IV Aceh',
            'category' => 'hasil_final',
            'document_number' => 'JUKNIS-LT4/2027',
            'description' => 'Pedoman teknis perlombaan, tata cara penyelesaian seri peringkat, diskualifikasi, dan pengesahan hasil resmi regu.',
            'file_path' => $doc2Path,
            'published_by' => $adminIt->id,
            'published_at' => now()->subDay(),
        ]);

        if (isset($competitions['L01'])) {
            $papanSkor = app(PapanSkorService::class);
            $builtL01 = collect($papanSkor->buildForEvent($event, true))->firstWhere('id', $competitions['L01']->id);
            if ($builtL01) {
                $teamCodes = Team::where('event_id', $event->id)->pluck('code', 'id');
                foreach (['putra', 'putri'] as $gKey) {
                    foreach ($builtL01['standings'][$gKey] ?? [] as $row) {
                        if ($row['rank'] === null || $row['public_final_score'] === null || $row['is_disqualified']) {
                            continue;
                        }
                        $tCode = $teamCodes[$row['team_id']] ?? ('T'.$row['team_id']);
                        OfficialResult::create([
                            'event_id' => $event->id,
                            'competition_id' => $competitions['L01']->id,
                            'team_id' => $row['team_id'],
                            'gender' => $gKey,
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
                            'verification_code' => strtoupper('LT4-RES-2027-L01-'.$tCode),
                            'published_by' => $adminIt->id,
                            'published_at' => now()->subHours(2),
                        ]);
                    }
                }
            }
        }

        $this->call(EventScheduleSeeder::class);
    }

    private function sampleParticipantName(string $gender, int $kwIdx, int $slot): string
    {
        $male = ['Muhammad Farhan', 'Teuku Alifiansyah', 'Rizki Ramadhan', 'Hafiz Al-Munawar', 'Zulfikar Pratama', 'Naufal Hakim', 'M. Rayhan Aulia', 'Fadhlurrahman', 'Ilham Maulana', 'Bintang Syahputra'];
        $female = ['Cut Putri Nabila', 'Siti Rahmawati', 'Nayla Az-Zahra', 'Pocut Meutia Sari', 'Aisyah Humaira', 'Fathiya Khairunnisa', 'Raisya Salsabila', 'Dinda Safitri', 'Khansa Maulida', 'Zahra Aulia'];
        $pool = $gender === 'putra' ? $male : $female;

        return $pool[($slot - 1 + $kwIdx) % count($pool)];
    }
}
