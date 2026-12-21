# Daftar Role, Fungsi & Fitur Sistem LT4 Aceh

Dokumen ringkas seluruh peran (*role*), fungsi utama, serta daftar fitur yang akan dibangun pada sistem **LT4 Aceh** (platform resmi perlombaan Pramuka Penggalang tingkat daerah yang disiapkan berkelanjutan untuk LT4, LT5, dan kegiatan lomba berikutnya).

---

## 0. Akses Publik / Landing Page

**Fungsi:**
Menjadi pusat informasi perlombaan sekaligus papan skor (*live scoreboard*) resmi bagi peserta, pembina, orang tua, dan masyarakat—dirancang berbeda 180° dari web berita Pramuka biasa (fokus ke lomba, data, rubrik, dan transparansi hasil).

**Fitur:**
- **Hero Responsif Bumi Perkemahan Saree:** Tampilan responsif (HP, tablet, desktop) dengan informasi status kegiatan dan ringkasan angka (`23 Kwarcab • 46 Regu • 32+ Mata Lomba`).
- **Halaman / Etalase Flyer Utama:** Menampilkan flyer resmi LT4 Aceh lengkap dengan tombol perbesar (*zoom*), unduh, dan bagikan.
- **Informasi Pendaftaran, Guide Book & Alur Pendaftaran:** Panduan lengkap syarat, alur dua tahap, dan daftar template dokumen agar delegasi mudah mempersiapkan diri.
- **Katalog 32+ Lomba, Rubrik & Indikator Penilaian:** Navigasi rapi per hari (`Hari 1–4`) dan sub-tab `Putra` / `Putri`, menampilkan dokumen wajib, instruksi teknis, indikator penilaian, serta standar rentang nilai minimal–maksimal per lomba.
- **Informasi Jadwal Lomba (Selalu Update):** Jadwal harian, lokasi pos, dan status otomatis (terjadwal, berlangsung, masuk jendela input nilai, atau selesai).
- **Live Scoreboard & Perankingan + Mode TV Posko:**
  - Menampilkan skor per mata lomba dengan inisial juri (`Juri 1`, `Juri 2`, `Juri 3`, dst.) tanpa membocorkan nama juri ke publik.
  - **Nilai Umum & Peringkat baru muncul otomatis setelah semua juri pada lomba tersebut selesai menginput.**
  - Tersedia tampilan layar lebar (**Mode TV Posko**) untuk dipasang di TV/proyektor posko Saree.
- **Berita & Dokumentasi Lomba:** Liputan dan foto dokumentasi kegiatan yang bisa dihubungkan langsung ke masing-masing mata lomba.
- **Direktori 23 Kontingen Kwarcab:** Daftar 23 Kwarcab se-Aceh beserta status kesiapan kontingen.

---

## 1. Role: Kwarcab (23 Akun Cabang)

**Fungsi:**
Mengelola dan mendaftarkan data kontingen resmi kabupaten/kota (**Regu Putra** dan **Regu Putri**) secara mutlak (tanpa masa sanggah), serta memantau kelengkapan berkas hingga mendapatkan perlengkapan administrasi pasca-verifikasi. *(Untuk dummy awal: Kota Banda Aceh & Kab. Aceh Besar).*

**Fitur:**
- **Dashboard Panduan & Template Dokumen:** Informasi lengkap alur pendaftaran dan unduh template dokumen standar (mengacu format Jambore/LT4).
- **Input Peserta Per Orang (8 Inti + 2 Cadangan):**
  - Struktur slot tetap dimulai dari **PINRU** (`<Kwarcab> Putra 1` s.d. `8` sebagai Tim Inti, plus `Cadangan 1` dan `Cadangan 2`).
  - Dibuat sangat sederhana dan ramah pengguna senior/gaptek (bisa dicicil/simpan sementara per peserta).
- **Cek Syarat Otomatis oleh Sistem:** Peringatan otomatis kesesuaian umur terhadap tanggal batas dan kesesuaian nama antara form input dengan dokumen (BPJS, Akta, Kartu Pelajar, dll).
- **Kunci Pendaftaran Mutlak & Pemilihan Cadangan:** Jika ada peserta tim inti yang ditolak di verifikasi berkas Tahap 1, Kwarcab memilih pengganti dari **2 Cadangan** yang sudah didaftarkan; jika yang gugur lebih dari 2 orang, regu tetap berjalan dengan sisa peserta yang sah.
- **Akses Perlengkapan Pasca-Verifikasi:** Setelah berkas disetujui dan pendaftaran ditutup, Kwarcab dapat melihat dan mengunduh/mencetak **Nomor Urut / Kode Regu**, **Nomor Peserta**, **Lokasi Tenda / Kapling**, **SIM-T / SIM-P** (Surat Izin Masuk Perkemahan), **ID Card**, serta jadwal daftar ulang.

---

## 2. Role: Kwarda / Panitia (Administrasi & Lomba)

**Fungsi:**
Menjalankan seluruh operasional administrasi pendaftaran (verifikasi 2 tahap yang mudah bagi pengguna gaptek), menerbitkan kelengkapan tapak/peserta pasca-verifikasi, serta mengelola 32+ mata lomba, jadwal, flyer, berita, dan laporan hasil lomba.

**Fitur:**
- **Verifikasi 2 Tahap per Dokumen (Ramah Pengguna Gaptek):**
  - **Tahap 1 (Seleksi Berkas Online):** Layar belah (*side-by-side*) menampilkan data peserta di satu sisi dan dokumen unggahan langsung di sisi lain, lengkap dengan tombol checklist **`Valid`** / **`Tolak`** + catatan revisi per dokumen.
  - **Tahap 2 (Validasi Hari-H di Lokasi):** Checklist perbandingan langsung antara **dokumen asli fisik** yang dibawa peserta dengan **dokumen yang di-upload di Tahap 1**.
- **Penerbitan Administrasi Pasca-Verifikasi (Pola Jambore/LT):** Memberikan dan mengelola **Nomor Urut**, **Nomor Peserta**, **Lokasi Tenda (Kapling Pa/Pi)**, **SIM-T / SIM-P**, serta checklist serah-terima **Kit Peserta** saat daftar ulang.
- **Manajemen Form & Template Dokumen:** Upload dan kelola template pendaftaran serta template hari-H (surat pernyataan orang tua, surat sehat, mandat, dll) untuk tampil di Landing Page dan Dashboard Kwarcab.
- **Manajemen Perlombaan (32+ Lomba):** Mengatur daftar lomba per hari (6+ lomba/hari), kategori Putra/Putri, indikator rubrik, standar rentang nilai minimal–maksimal tiap indikator, serta jumlah dan penugasan **3–5 Juri** per lomba.
- **Manajemen Jadwal & Jendela Input Nilai:** Mengatur jadwal tiap lomba; sistem otomatis membuka waktu input nilai **30–60 menit** setelah jam lomba berakhir.
- **Manajemen Berita, Dokumentasi & Flyer Utama:** Input berita/dokumentasi per lomba dan unggah flyer utama ke Landing Page.
- **Monitoring & Laporan Hasil per Mata Lomba:** Memantau progres verifikasi Kwarcab, progres input juri, serta export **Laporan Hasil / Berita Acara PDF & Excel** per mata lomba.

---

## 3. Role: Dewan Juri

**Fungsi:**
Melakukan penilaian objektif dan bebas bias pada mata lomba yang ditugaskan sesuai jendela waktu yang ditetapkan, dengan dukungan penuh perangkat mobile (browser HP/tablet) dan penyimpanan bukti form penilaian.

**Fitur:**
- **Dashboard Tugas Terfokus:** Saat login, juri hanya melihat mata lomba yang menjadi tugasnya, lengkap dengan jadwal pos, panduan rubrik/standar nilai, dan rekap progres penilaian pribadi.
- **Independensi Antar Juri:** Tidak dapat melihat nilai yang diinput oleh juri lain pada lomba yang sama.
- **Penilaian Pakai Kode Sekolah (Anti-Bias):** Daftar regu yang dinilai tampil menggunakan **Kode Regu/Sekolah** buatan panitia (bukan nama sekolah atau nama kabupaten).
- **Input Nilai Mentah + Standar Rentang Nilai:** Memasukkan nilai mentah per indikator sesuai batas minimal–maksimal yang ditetapkan agar penilaian tetap objektif.
- **Upload / Foto Form Penilaian via Kamera Browser:** Unggah foto/dokumen lembar penilaian fisik langsung dari kamera HP dengan izin browser sederhana agar seluruh bukti terdokumentasi dan tidak hilang.
- **Jendela Waktu Otomatis (30–60 Menit) & Kunci Otomatis:** Timer hitung mundur berjalan sejak lomba selesai; jika juri tidak menginput hingga waktu habis, form otomatis terkunci dan dikirim ke antrean **Admin IT**.
- **Mode Mobile-First & PWA (Offline-Ready):** Nyaman di HP maupun tablet, menyimpan draft sementara di browser bila sinyal di lapangan sempat terputus.

---

## 4. Role: Admin IT

**Fungsi:**
Pusat kendali teknis dan darurat lapangan dengan akses penuh ke seluruh dashboard, perubahan data sensitif, eskalasi penilaian juri, penggantian peserta resmi hari-H, serta pencatatan seluruh jejak aktivitas sistem.

**Fitur:**
- **Akses Seluruh Dashboard + Role Switcher (Gaya Karakter360):** Dapat masuk memantau dan mengoperasikan tampilan Kwarcab, Panitia/Kwarda, maupun Dewan Juri dengan penanda peran aktif yang jelas.
- **Full CRUD & Multi-Event:** Kendali penuh Create, Read, Update, Delete atas seluruh data (23 Kwarcab, akun semua role, peserta, dokumen, 32+ lomba, rubrik, kode sekolah, jadwal, berita, flyer, serta arsip kegiatan LT4/LT5).
- **Input Nilai seperti Dashboard Dewan Juri & Tangani Eskalasi:** Dapat menginputkan nilai untuk lomba mana pun apabila ada juri yang melewati batas waktu 30–60 menit (terkunci otomatis) atau terkendala perangkat/jaringan di pos lomba.
- **Penggantian Peserta Resmi Hari-H:** Fitur khusus untuk mengganti peserta pada hari-H berdasarkan **surat resmi dari Kwarcab ke Kwarda**; peserta pengganti otomatis masuk kembali ke alur **Verifikasi Hari-H** panitia.
- **Kendali Perubahan Sensitif:** Hanya Admin IT yang dapat membuka kunci nilai final, mengubah batas waktu/parameter sistem, atau mengubah data yang sudah terkunci.
- **Full Activity Log (Log Aktivitas Semua Role):** Mencatat seluruh aktivitas Juri, Panitia, Kwarda, Kwarcab, dan Admin IT secara lengkap (siapa, kapan, aksi apa, dan perubahan datanya) agar aman dan teraudit.

---

## Catatan Teknis & Desain (Pegangan Pembangunan)

- **Kelengkapan Pasca-Verifikasi (Mengacu Pola Jambore / LT):** Nomor Urut / Kode Regu, Nomor Peserta, Lokasi Tenda (Kapling Putra & Putri), SIM-T / SIM-P (Surat Izin Masuk Perkemahan), ID Card, serta Checklist Kit Peserta.
- **Arah Desain Sistem (Belajar dari `karakter360`, Non-AI Style):**
  - Latar dominan putih bersih (`#FFFFFF` / `#FAFBFC`) dengan kontras tinggi agar nyaman dibaca pengguna senior di lapangan.
  - Tipografi `Figtree` (body/UI) + `Nunito` (heading/brand) + ikon garis `Lucide`.
  - **Modal Switch Alur & Validasi** memakai modal bersih bergaya terstruktur (SweetAlert2 & modal panel terpusat dengan langkah bertahap, bukan style AI generik).
  - Banner penanda jelas saat Admin IT melakukan *switch role* agar tidak salah ubah data.
- **Tech Stack:** **Laravel + Blade + Tailwind CSS + Alpine.js + PWA**, Database **PostgreSQL** (dengan opsi **SQLite** untuk demo cepat di `localhost`).
