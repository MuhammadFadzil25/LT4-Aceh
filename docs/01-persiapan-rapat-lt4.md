# Dokumen Persiapan Rapat & Konsep Awal Sistem Perlombaan Penggalang — Kwarda Aceh

**Tujuan Dokumen:** Pegangan diskusi (brainstorming) bersama pihak Kwarda Aceh untuk memvalidasi aturan bisnis, menyepakati mekanisme pendaftaran serta penilaian, dan merumuskan cakupan fitur sebelum masuk ke tahap desain database (*ERD*), pemilihan *tech stack*, dan pengembangan.

---

## Ringkasan Arah Konsep (5 Pilar Utama)

1. **Admin IT sebagai Pusat Kendali Lapangan (*Full CRUD + Override + Audit Log*)**
   - Karena Admin IT berada langsung di lokasi lomba untuk menangani kendala teknis juri, panitia, maupun kontingen, dashboard Admin IT harus memiliki kendali penuh (*Create, Read, Update, Delete*) atas seluruh master data dan transaksi.
   - Setiap aksi darurat di lapangan (misalnya *unlock* nilai juri, input nilai darurat atas nama juri, penggantian peserta mendadak) wajib tercatat otomatis dalam **Audit Log** demi akuntabilitas.

2. **Model Akun Delegasi: Sekolah sebagai Operator, Kwarcab sebagai Pembimbing/Monitor**
   - **Dashboard Sekolah/Regu (Wajib Ada):** Pendaftaran dilimpahkan ke sekolah masing-masing. Karena proses administrasi butuh **pengisian parsial** (simpan *draft* bertahap) dan **revisi parsial** (perbaikan berkas/peserta tertentu saja), setiap sekolah/regu membutuhkan akun dan dashboard tersendiri.
   - **Akun Di-generate Resmi (Bukan Registrasi Bebas Publik):** Mengingat delegasi adalah perwakilan resmi tiap Kwarcab yang sudah pasti ikut (misal ±23 Kwarcab × 2 regu = ±46 sekolah/regu), Admin IT/Panitia menerbitkan akun resmi lalu mendistribusikannya melalui Kwarcab agar data bersih dari akun palsu atau duplikasi.
   - **Dashboard Kwarcab (Opsional, *Read-Only Monitoring*):** Akun tingkat kabupaten/kota agar Kwarcab dapat membimbing sekolah binaannya serta memantau sekolah mana yang belum melengkapi data atau masih berstatus revisi.

3. **Validasi NISN — Realitas Teknis & 3 Opsi Solusi**
   - Secara teknis, portal NISN Kemendikbudristek (Dapodik) maupun EMIS Kemenag (untuk siswa MTs) **tidak menyediakan API publik terbuka**—keduanya dilindungi *CAPTCHA* dan ketentuan perlindungan data pribadi siswa (UU PDP). Oleh karena itu, sinkronisasi otomatis *real-time* langsung ke server kementerian tanpa kerja sama resmi tidak memungkinkan secara stabil/legal.
   - **3 Opsi yang Perlu Divalidasi Bersama Kwarda Aceh:**
     - **Opsi A (Paling Realistis & Cepat):** Validasi format NISN wajib 10 digit + cek anti-duplikasi di sistem (1 NISN tidak bisa didaftarkan di dua sekolah/regu) + wajib unggah bukti pendukung (Kartu Pelajar / Surat Keterangan Kepala Sekolah / *screenshot* hasil cek laman NISN resmi) + tombol tautan bantu di dashboard Panitia untuk pengecekan manual jika ada keraguan.
     - **Opsi B (Jalur Resmi Kelembagaan):** Kwarda Aceh bersurat resmi ke Dinas Pendidikan Aceh dan Kanwil Kemenag Aceh (mengingat peserta bisa berasal dari SMP maupun MTs) untuk meminta akses/verifikasi data peserta atau integrasi resmi.
     - **Opsi C (*Hybrid* Master Sekolah NPSN):** Menggunakan daftar NPSN/nama sekolah standar agar penamaan sekolah seragam tanpa salah ketik, digabung dengan Opsi A untuk verifikasi siswa.

4. **Independensi Dewan Juri & Anti-Bias**
   - Saat menginput nilai, Juri A **tidak dapat melihat** nilai yang diinput oleh Juri B maupun Juri C sebelum seluruh penilaian disahkan/selesai.
   - Nilai yang sudah di-*Submit Final* otomatis terkunci (*locked*). Jika ada salah ketik di lapangan, perubahan hanya bisa dilakukan melalui mekanisme *unlock* oleh Admin IT dengan alasan tercatat.
   - Tersedia opsi *Blind Scoring* (juri hanya melihat **Nomor Undian/Nomor Regu** saat menilai, bukan nama sekolah/kabupaten).

5. **Web App Ringan & Tahan Sinyal Lemah (*Offline-First PWA*)**
   - Berbasis **Web App (browser HP/laptop)** tanpa perlu mengunduh aplikasi Play Store/App Store.
   - Dashboard Dewan Juri dirancang **Mobile-First + Offline-First**: input nilai tersimpan otomatis di memori browser HP (*IndexedDB*) sehingga jika sinyal di hutan terputus, nilai tidak hilang dan otomatis tersinkronisasi (*auto-sync*) saat sinyal kembali.
   - *Landing Page* publik dibuat super ringan (*low-bandwidth*) agar tetap cepat diakses di jaringan yang tidak stabil.

---

## Bagian 1 — Daftar Pernyataan & Asumsi yang Harus Divalidasi ke Kwarda Aceh

Gunakan tabel ceklis berikut saat rapat untuk memastikan seluruh asumsi bisnis sudah disepakati sebelum sistem dibangun.

### A. Delegasi, Akun & Pendaftaran

| No | Kode | Pernyataan / Asumsi yang Divalidasi | Dampak ke Sistem | Validasi Rapat |
| :-: | :-: | :--- | :--- | :--- |
| 1 | **P1** | Peserta lomba adalah perwakilan resmi dari tiap Kwarcab (Kabupaten/Kota), terdiri atas kategori Regu Putra dan Regu Putri tingkat SMP/MTs (Penggalang). | Struktur kontingen dikelompokkan per `Kwarcab → Sekolah/Gudep → Regu (Pa/Pi)`. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 2 | **P2** | Pengisian data pendaftaran dilakukan langsung oleh pihak Sekolah/Pembina Regu, sementara Kwarcab berperan membimbing dan memantau kelengkapan. | Sekolah mendapat akun operator untuk input & revisi; Kwarcab dapat diberi akun *monitoring read-only*. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 3 | **P3** | Akun sekolah/delegasi dibuat (*generate*) di awal oleh Admin IT/Panitia (bukan pendaftaran akun bebas oleh publik) dan diserahkan melalui Kwarcab. | Menghindari akun fiktif/spam serta memastikan nama Kwarcab dan kuota regu per kabupaten terkendali. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 4 | **P4** | Sekolah dapat melakukan **pengisian parsial** (simpan *draft* bertahap) dan **revisi parsial** (memperbaiki hanya siswa atau dokumen yang ditolak/kurang tanpa mengulang dari awal). | Status verifikasi dibuat hingga level per-peserta dan per-dokumen, bukan hanya status lulus/gagal satu regu penuh. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 5 | **P5** | Sistem menghitung batas usia otomatis dari tanggal lahir terhadap *tanggal cut-off* resmi Kwarda, namun keputusan akhir tetap melalui verifikasi dokumen oleh Panitia. | Siswa yang melewati batas usia langsung ditandai **Tidak Memenuhi Syarat (TMS)** saat input, dan panitia mencocokkan tanggal lahir dengan scan Akta/KK. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 6 | **P6** | Validasi NISN dilakukan dengan cek format 10 digit, anti-duplikasi lintas regu, serta verifikasi dokumen bukti (Kartu Pelajar/Surat Keterangan/*screenshot* cek NISN), bukan *auto-scraping* portal pemerintah. | Sistem tetap cepat, legal, dan stabil untuk siswa SMP (Kemendikbud) maupun MTs (Kemenag) tanpa ketergantungan server luar. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 7 | **P7** | Tersedia jalur pendaftaran manual oleh Panitia/Admin IT bagi sekolah atau kontingen yang terkendala perangkat atau internet. | Data pendaftar manual masuk ke database yang sama dengan pendaftar *online* sehingga terpusat. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |

### B. Penilaian, Dewan Juri & Perankingan

| No | Kode | Pernyataan / Asumsi yang Divalidasi | Dampak ke Sistem | Validasi Rapat |
| :-: | :-: | :--- | :--- | :--- |
| 8 | **P8** | Penilaian antar juri bersifat independen: satu juri tidak dapat melihat nilai juri lain selama proses penilaian berlangsung. | Mencegah bias nilai antar anggota dewan juri pada mata lomba yang sama. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 9 | **P9** | Juri hanya menginput **nilai mentah** per indikator rubrik (plus nilai tambahan/penalti dan catatan bila ada); seluruh penjumlahan, pembobotan, dan perankingan dihitung sistem. | Menghindari kesalahan hitung manual dan memastikan rumus konsisten di semua lomba. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 10 | **P10** | Nilai yang sudah di-*Submit Final* oleh juri akan terkunci. Revisi hanya bisa dilakukan melalui permintaan *unlock* ke Admin IT dan tercatat di Audit Log. | Menjaga integritas hasil lomba dan menyediakan jejak audit jika terjadi protes kontingen. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 11 | **P11** | Di tabel publik/monitoring, juri yang belum menginput ditampilkan sebagai **`Belum Input`** (bukan angka `0`), disertai indikator progres kelengkapan juri per lomba. | Peserta tidak salah paham mengira nilainya nol saat satu juri belum mengirim nilai. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 12 | **P12** | Admin IT memiliki wewenang penuh (*override*) di lapangan untuk koreksi data, input nilai darurat atas nama juri yang HP-nya bermasalah, dan pengelolaan jadwal/akun. | Operasional hari-H tidak terhambat kendala perangkat atau akses akun di hutan/lokasi lomba. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |

### C. Akses Publik & Operasional Lapangan

| No | Kode | Pernyataan / Asumsi yang Divalidasi | Dampak ke Sistem | Validasi Rapat |
| :-: | :-: | :--- | :--- | :--- |
| 13 | **P13** | Seluruh pengguna (publik, pembina, juri, panitia, Kwarda) mengakses sistem melalui **browser (Web App)** tanpa instalasi aplikasi Android/iOS. | Mudah dibuka dari perangkat apa saja dan hemat kuota/memori pengguna di lokasi perkemahan. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |
| 14 | **P14** | *Landing Page* publik menampilkan klasemen/perankingan, status input juri, detail rincian nilai per juri, daftar kontingen, serta jadwal kegiatan yang dapat difilter. | Transparansi penuh bagi peserta, pembina, dan orang tua/masyarakat tanpa harus bertanya ke posko panitia. | `[ ] Setuju` `[ ] Ubah` <br> Catatan: ................ |

---

## Bagian 2 — Daftar Pertanyaan Kunci untuk Rapat Besok

### A. Struktur Lomba & Kontingen
1. Apa nama resmi kegiatan ini (apakah **Lomba Tingkat IV / LT-IV Kwarda Aceh** atau nama lain), dan kapan jadwal pelaksanaan pendaftaran serta hari-H lombanya?
2. Berapa total Kwarcab (Kabupaten/Kota) yang berpartisipasi? Apakah tepat 23 kabupaten/kota, dengan kuota **1 Regu Putra dan 1 Regu Putri per Kwarcab** (atau boleh lebih dari 1 sekolah per kategori)?
3. Berapa jumlah anggota resmi dalam 1 regu (misalnya 8 orang: Pinru, Wapinru, 6 anggota) dan apakah diperbolehkan mendaftarkan peserta cadangan?
4. Apakah seluruh mata lomba bersifat **beregu**, atau ada mata lomba **perorangan/pasangan** (misalnya lomba tertentu hanya diikuti 2 orang perwakilan regu)?
5. Apakah ada perhitungan **Juara Umum / Regu Berprestasi (Tinggi, Baik, Cukup)** dari akumulasi seluruh mata lomba, atau hanya juara per masing-masing mata lomba?

### B. Pendaftaran, Syarat & Verifikasi
6. Bolehkah kami mendapatkan **draf formulir pendaftaran resmi** dan daftar seluruh dokumen wajib yang ditentukan Kwarda (misalnya Surat Mandat Kwarcab, Surat Tugas Sekolah, Akta Kelahiran/KK, Kartu Pelajar/NISN, Surat Keterangan Sehat, Pas Foto, KTA Pramuka/NTA)?
7. Berapa batas usia maksimal peserta dan **tanggal patokan (*cut-off date*)** perhitungannya?
8. Apakah peserta berasal dari **SMP saja** atau juga **MTs (Kemenag)**? *(Penting untuk penentuan validasi NISN dan daftar sekolah).*
9. Jika ada peserta yang tidak lolos verifikasi atau sakit menjelang hari-H, sampai kapan batas akhir **revisi parsial / pergantian peserta** diperbolehkan?
10. Apakah pengurus **Kwarcab (tingkat Kabupaten/Kota)** juga memerlukan akun dashboard khusus untuk memantau progres kelengkapan sekolah di wilayahnya?

### C. Mekanisme Penilaian & Transparansi
11. Boleh kami minta **Petunjuk Teknis (Juknis) dan contoh lembar/rubrik penilaian** untuk setiap mata lomba?
12. Bagaimana tipe penilaian masing-masing mata lomba? *(Penting karena tidak semua lomba berupa skor 0–100)*:
    - Rubrik skor per indikator (contoh: PBB, Pionering, Tapak Kemah, Semaphore/Morse).
    - Berbasis waktu tercepat atau jumlah benar (contoh: Halang Rintang, Lintas Alam, Tes Tulis).
    - Sistem gugur / bagan pertandingan (jika ada lomba seperti Tarik Tambang).
13. Untuk lomba dengan lebih dari 1 juri (misal 3 juri), apakah nilai akhirnya menggunakan **Rata-rata** atau **Total Penjumlahan**, dan apakah antar indikator/lomba memiliki **bobot persentase** yang berbeda?
14. Jika terjadi **nilai akhir seri (sama persis)** antar dua regu, apa aturan penentu peringkat (*tie-breaker*) yang dipakai Kwarda?
15. Apakah juri memiliki kolom **nilai tambahan / pengurangan (penalti)** seperti keterlambatan, pelanggaran aturan, atau kekompakan, beserta kolom catatan deskriptif?
16. Apakah juri menilai menggunakan **Nomor Undian Regu (*Blind Scoring*)** atau langsung melihat nama Sekolah/Kabupaten?
17. **Kebijakan Tampil di *Landing Page*:**
    - Apakah nilai langsung muncul ke publik begitu 1 juri menginput (dengan label **"Sementara"** sebelum semua juri selesai), **ATAU** ranking sebuah regu baru ditampilkan ke publik setelah **seluruh juri pada lomba tersebut selesai menginput** (atau setelah disetujui Kwarda/Panitia)?
    - Apakah **catatan/komentar deskriptif juri** juga boleh dilihat publik di *Landing Page*, atau hanya angka per juri?

### D. Kondisi Lapangan, Jadwal & Output Cetak
18. Bagaimana gambaran sinyal seluler di lokasi bumi perkemahan? Apakah panitia berencana menyediakan **Wi-Fi/Starlink di posko utama** atau di tiap pos lomba?
19. Dokumen cetak apa saja yang perlu dihasilkan otomatis oleh sistem (misalnya: **ID Card Peserta/Pembina dengan QR Code**, Lembar Verifikasi, Daftar Hadir Pos Lomba, **Berita Acara Penilaian per Lomba**, dan **Lampiran SK Juara**)?
20. Apakah pihak Kwarda sudah memiliki **domain resmi** (misalnya subdomain di bawah situs Kwarda Aceh) dan preferensi lokasi *hosting*, atau diserahkan ke tim IT untuk menyiapkan?

---

## Bagian 3 — Daftar Fitur Lengkap per Role (Scope Perancangan)

### 1. Landing Page Publik *(Peserta, Pembina, Orang Tua, Masyarakat)*
- **Live Leaderboard / Perankingan:**
  - Filter berdasarkan **Mata Lomba**, **Kategori (Putra / Putri)**, **Kabupaten/Kwarcab**, dan pencarian **Nama Sekolah/Regu**.
  - Status kejelasan data: badge **`Final (3/3 Juri)`** atau **`Sementara (2/3 Juri — Menunggu: Juri X)`**.
  - Sel juri yang belum mengisi menampilkan **`Belum Input`** (bukan `0`).
- **Detail Rincian Nilai (Modal / Halaman Detail):**
  - Menampilkan daftar juri yang bertugas pada lomba tersebut (misal Juri Ahmad, Juri Daniel, Juri Arfana).
  - Rincian nilai mentah per indikator rubrik dari masing-masing juri, nilai penalti/tambahan (jika ada), catatan juri (sesuai kebijakan Kwarda), serta nilai akhir gabungan.
- **Klasemen Umum / Akumulasi Kontingen:** *(Jika disepakati ada Juara Umum / Regu Berprestasi).*
- **Jadwal Kegiatan & Lokasi Pos Lomba:** Daftar kegiatan per hari/jam, status jadwal (`Terjadwal`, `Berlangsung`, `Selesai`, `Ditunda`), dan filter kategori.
- **Papan Pengumuman Resmi:** Informasi perubahan jadwal mendadak (misal akibat cuaca di lokasi perkemahan).
- **Direktori Kontingen:** Daftar Kabupaten/Kwarcab dan sekolah/regu peserta resmi.

### 2. Dashboard Admin IT — Pusat Kendali Lapangan *(Full CRUD & Override)*
- **Full CRUD Master Data:**
  - Kelola Kwarcab (23 Kab/Kota), Sekolah/Gudep, Regu/Kontingen, Peserta & Dokumen.
  - Kelola Mata Lomba, Jenis Penilaian (rubrik/waktu/turnamen), Indikator Rubrik, Bobot, Penalti, dan Rumus Akhir.
  - Kelola Pengaturan Sistem: tanggal *cut-off* batas usia, kuota anggota regu, mode publikasi nilai (*live* vs *approved*), dan status buka/tutup pendaftaran.
- **Manajemen Akun & Akses:**
  - *Generate* akun Sekolah/Regu secara massal (*batch*), *export* daftar username/password awal untuk dibagikan ke Kwarcab.
  - Kelola akun Juri, Panitia, Kwarda, dan Kwarcab; fitur *reset password* cepat di lapangan.
  - Penugasan Juri ke Mata Lomba tertentu (beserta hak akses kategori Pa/Pi).
- **Kendali Darurat Lapangan (*Override*):**
  - **Input Nilai Darurat:** Menginput atau mengedit nilai mentah atas nama juri jika perangkat juri mati/bermasalah di lapangan.
  - **Unlock / Relock Nilai:** Membuka kunci nilai juri yang sudah *Submit Final* apabila ada kekeliruan yang disepakati Dewan Juri/Panitia.
  - **Override Pendaftaran & Penggantian Peserta Hari-H:** Mengubah data siswa, mengganti peserta sakit, atau meluluskan berkas secara manual dengan catatan khusus.
  - **Kontrol Publikasi (*Freeze / Publish*):** Menahan sementara penayangan hasil lomba tertentu jika sedang ada sengketa/protes, lalu merilis kembali setelah selesai.
- **Audit Log & Keamanan Data:**
  - Rekaman lengkap: *Siapa, Kapan, Mengubah Apa, Nilai Lama → Nilai Baru, dan Alasan Perubahan*.
  - Fitur *Backup / Export* seluruh database ke Excel/CSV/JSON secara berkala saat acara berlangsung.

### 3. Dashboard Kwarda Aceh *(Eksekutif / Pimpinan)*
- **Ringkasan Eksekutif (*Read-Only*):**
  - Peta/tabel progres pendaftaran seluruh Kwarcab (sudah daftar, masih *draft*, perlu revisi, terverifikasi lengkap).
  - Progres penilaian seluruh mata lomba (berapa lomba selesai 100%, berapa yang masih menunggu juri).
- **Pengesahan & Publikasi Hasil:**
  - Meninjau rekap pemenang sebelum disahkan sebagai hasil resmi (*Final Approved*).
- **Laporan & Cetak Resmi:**
  - Export **Berita Acara Hasil Lomba** per mata lomba (siap tanda tangan pimpinan & ketua dewan juri) dan **Rekap Lampiran SK Juara** (PDF/Excel).

### 4. Dashboard Panitia *(Kesekretariatan & Bidang Kegiatan)*
- **Verifikasi Berkas Pendaftaran (*Side-by-Side Review*):**
  - Melihat data isian siswa di kiri dan *preview* dokumen (Akta/KK/Kartu Pelajar/Foto) di kanan.
  - Memberikan status per-item: **`Terverifikasi`**, **`Perlu Revisi`** (wajib isi catatan alasan, misal *"Foto Akta buram"*), atau **`TMS`** (Tidak Memenuhi Syarat).
- **Input Pendaftaran Manual:**
  - Form pendaftaran yang identik dengan milik sekolah untuk membantu kontingen yang menyerahkan berkas fisik atau via WhatsApp.
- **Administrasi Hari-H:**
  - Pengundian / input **Nomor Undian Regu** (untuk keperluan *blind scoring*).
  - Cetak **ID Card Peserta & Pembina** (dengan QR Code/Nomor Regu) serta Daftar Hadir.
  - Manajemen Jadwal Kegiatan (ubah jam/lokasi/status berlangsung) dan pencatatan **Absensi Regu di Pos Lomba**.
  - Publikasi Pengumuman Lapangan.

### 5. Dashboard Dewan Juri *(Mobile-First & Offline-Ready)*
- **Tampilan Fokus Tugas:** Hanya melihat daftar mata lomba dan regu yang ditugaskan kepada dirinya.
- **Independensi Antar Juri:** Tidak melihat skor juri lain selama proses penilaian berlangsung.
- **Daftar Regu & Status:** Filter cepat regu yang `Belum Dinilai`, `Draft Lokal`, `Menunggu Sinkronisasi`, atau `Final Terkunci`.
- **Form Input Nilai Mentah:**
  - Input angka per indikator sesuai rentang rubrik (validasi otomatis agar tidak melebihi skor maksimal).
  - Kolom Nilai Tambahan / Penalti (jika diatur di rubrik) dan Catatan/Deskripsi Penilaian.
- **Dukungan Offline (*PWA + IndexedDB*):**
  - Setiap ketikan langsung tersimpan otomatis di memori perangkat (*auto-save*).
  - Indikator status koneksi yang jelas (`Online`, `Offline — Tersimpan Lokal`, `Tersinkronisasi`).
  - Tombol **Sinkronkan Semua Nilai** saat juri kembali ke area bersinyal/posko Wi-Fi.
  - Tombol **Submit Final** untuk mengunci nilai agar masuk ke rekap resmi.

### 6. Dashboard Delegasi — Sekolah/Regu *(+ Opsional Dashboard Kwarcab)*
- **Pengisian Parsial (*Save Draft*):** Operator sekolah dapat mengisi data regu dan mencicil input anggota satu per satu, menyimpan *draft*, dan melanjutkan di lain waktu sebelum batas waktu berakhir.
- **Validasi Dini Otomatis:**
  - Kalkulasi usia langsung saat memilih Tanggal Lahir (peringatan instan jika melewati *cut-off*).
  - Cek format 10 digit NISN dan deteksi jika NISN sudah terpakai di regu lain.
- **Upload Dokumen Hemat Kuota:** Kompresi gambar otomatis di browser sebelum dikirim agar unggahan foto/scan tetap ringan.
- **Alur Revisi Parsial:**
  - Notifikasi jelas item mana yang ditandai merah (**Perlu Revisi**) beserta pesan dari Panitia.
  - Sekolah hanya memperbaiki data/dokumen yang diminta (atau mengganti 1 anggota yang TMS) tanpa perlu mengulang data anggota lain yang sudah **`Terverifikasi`**.
- **Unduh Kartu / Bukti Pendaftaran:** Mencetak tanda bukti lolos verifikasi setelah seluruh regu dinyatakan lengkap.
- **Dashboard Kwarcab (Opsional):** Tampilan rekap status sekolah-sekolah dari kabupaten/kota terkait (berapa regu sudah lengkap, siapa yang masih ada status revisi) untuk memudahkan pendampingan oleh pengurus Kwarcab.

---

## Bagian 4 — Gambaran Rancangan Sistem & Arsitektur Awal

### 1. Alur Pendaftaran, Pengisian Parsial & Revisi Parsial

```mermaid
flowchart LR
    A["Admin IT Generate Akun Sekolah"] --> B["Kwarcab Distribusi & Bimbing Sekolah"]
    B --> C["Sekolah Login & Isi Data Regu"]
    C --> D["Tambah Anggota & Upload Dokumen (Draft Parsial)"]
    D --> E{"Validasi Awal Sistem (Usia & Format NISN)"}
    E -- "Lewat Batas Usia / Duplikat" --> F["Tandai Peringatan / TMS di Layar Sekolah"]
    F --> D
    E -- "Lolos Cek Awal" --> G["Sekolah Kirim untuk Verifikasi"]
    G --> H["Panitia Cek Data vs Dokumen"]
    H -- "Ada Item Kurang / Buram" --> I["Status Revisi Parsial per Siswa/Dokumen"]
    I --> D
    H -- "Semua Lengkap & Sah" --> J["Regu Terverifikasi & Dapat Nomor Undian"]
```

### 2. Alur Penilaian Multi-Juri (*Offline-First*) hingga Leaderboard Publik

```mermaid
flowchart TD
    J1["Juri A, B, C Buka Dashboard Mobile (Hanya Lomba Tugasnya)"] --> J2["Input Nilai Mentah per Indikator + Catatan"]
    J2 --> J3{"Koneksi Internet Tersedia?"}
    J3 -- "Tidak / Putus di Hutan" --> J4["Auto-Save ke IndexedDB Browser HP"]
    J4 --> J5["Auto-Sync Saat Sinyal Kembali / di Posko Wi-Fi"]
    J3 -- "Ya" --> J6["Kirim ke Server"]
    J5 --> J6
    J6 --> J7["Juri Klik Submit Final -> Nilai Terkunci"]
    J7 -. "Salah Ketik / Kendala Lapangan" .-> ADM["Admin IT Unlock / Override + Catat Audit Log"]
    ADM --> J7
    J7 --> K["Sistem Hitung Gabungan Multi-Juri & Peringkat"]
    K --> L["Tampilkan Progres Juri & Ranking di Landing Page Publik"]
```

### 3. Daftar Entitas Data Inti (*High-Level Database Schema*)

| Nama Tabel / Entitas | Fungsi Utama | Relasi & Keterangan Kunci |
| :--- | :--- | :--- |
| `users` | Akun seluruh aktor | Role (`admin_it`, `kwarda`, `panitia`, `juri`, `sekolah`, `kwarcab`), status aktif. |
| `kwarcabs` | Master 23 Kabupaten/Kota | Kode & nama Kwarcab Aceh. |
| `schools` | Master Sekolah / Gudep | Terhubung ke `kwarcabs`, NPSN, jenjang (SMP/MTs), akun operator sekolah. |
| `teams` | Regu kontingen lomba | Terhubung ke `schools`, kategori (`putra`/`putri`), nama regu, nomor undian, status verifikasi regu. |
| `participants` | Data individu anggota regu | Terhubung ke `teams`, nama, jenis kelamin, tanggal lahir, NISN, jabatan (Pinru/Wapinru/Anggota/Cadangan), status kelolosan & catatan revisi. |
| `documents` | Berkas unggahan regu & peserta | Jenis dokumen, path file, status verifikasi per file (`pending`/`valid`/`revisi`/`tms`), alasan revisi. |
| `competitions` | Master mata lomba | Nama lomba, tipe skor (`rubrik`/`waktu`/`turnamen`), jumlah juri wajib, rumus gabungan (`rata-rata`/`total`), aturan seri. |
| `rubric_criteria` | Indikator penilaian per lomba | Terhubung ke `competitions`, nama indikator, skor min/maks, bobot indikator. |
| `judge_assignments` | Penugasan juri ke lomba | Menghubungkan `users` (juri) ke `competitions` (dan kategori Pa/Pi jika dipisah). |
| `scores` | Header penilaian per regu oleh 1 juri | Terhubung ke `competitions`, `teams`, `judge` (`users`), status (`draft`/`submitted`/`overridden`), total nilai juri, penalti, catatan. |
| `score_items` | Detail nilai mentah per indikator | Terhubung ke `scores` dan `rubric_criteria`, menyimpan angka mentah asli dari juri. |
| `schedules` | Jadwal kegiatan & pos lomba | Hari/tanggal, jam mulai–selesai, lokasi pos, deskripsi, status (`terjadwal`/`berlangsung`/`selesai`/`ditunda`). |
| `announcements` | Papan pengumuman resmi | Judul, isi, tingkat prioritas, waktu tayang di Landing Page. |
| `audit_logs` | Jejak audit keamanan & perubahan | ID aktor, aksi (`unlock_score`, `override_score`, `edit_participant`, dll), data sebelum & sesudah (JSON), alasan, timestamp. |

### 4. Strategi Teknis Lapangan & Rilis Bertahap
- **Ketahanan Sinyal Lemah:**
  - *Client-side image compression* saat upload berkas pendaftaran (mengecilkan foto 5 MB menjadi ~200–300 KB sebelum dikirim).
  - *PWA Service Worker + IndexedDB* untuk form input Dewan Juri agar aman dari *blank spot* sinyal.
  - *Response caching* untuk halaman publik *Leaderboard* dan *Jadwal* agar akses serentak ratusan/ribuan perangkat tidak membebani server maupun kuota pengguna.
- **Pembagian 2 Fase Pengembangan (Disarankan):**
  - **Fase 1 (Prioritas Awal — Harus Siap Jauh Sebelum Hari-H):** Modul Master Kontingen, Generate Akun Sekolah/Kwarcab, Pendaftaran Online & Manual, Pengisian & Revisi Parsial, Verifikasi Panitia, serta Dashboard Admin IT (CRUD Pendaftaran).
  - **Fase 2 (Menjelang Hari-H):** Modul Master Lomba & Rubrik, Penugasan Juri, Dashboard Juri *Offline-First*, Mesin Hitung & Perankingan Multi-Juri, Jadwal & Pengumuman, Landing Page *Live Leaderboard*, Cetak Berita Acara/SK, serta Audit Log Penilaian.
