# Blueprint Arsitektur & Sistem Informasi LT4 Aceh

**Versi Dokumen:** 1.0 (Baseline Pra-Dummy & Produksi)  
**Target Acara:** Lomba Tingkat Regu Pramuka Penggalang IV (LT-IV) — Bumi Perkemahan Saree, Aceh Besar (±4 April 2027)  
**Visi Sistem:** Platform kompetisi Pramuka Penggalang tingkat daerah yang **180° berbeda dari web Pramuka biasa**—mengubah portal statis berbasis berita menjadi **Live Competition Hub** yang transparan, anti-bias, ramah pengguna senior/gaptek, dan siap digunakan berkelanjutan untuk LT-IV, LT-V, serta kegiatan Kwarda Aceh berikutnya.

---

## 1. Pilar Pembeda & Aturan Bisnis Kunci

1. **Multi-Event Platform:** Mendukung lebih dari satu kegiatan (`LT-IV Aceh 2027`, arsip/edisi LT-V atau kegiatan berikutnya) dengan pemilih edisi aktif di tingkat sistem.
2. **Pendaftaran Mutlak (23 Kwarcab, Tanpa Masa Sanggah):**
   - Pendaftaran dilakukan oleh **23 akun Kwarcab** (Kota Banda Aceh & Kab. Aceh Besar menjadi kontingen dummy lengkap pertama).
   - Tiap Kwarcab mendaftarkan **Regu Putra** dan **Regu Putri**.
   - Struktur peserta tiap regu bersifat tetap: **8 Inti** (dimulai dari Slot 1 **PINRU**, misal `Banda Aceh Putra 1` s.d. `8`) + **2 Cadangan** (`Cadangan 1` & `Cadangan 2`).
   - Tidak ada pendaftaran peserta per mata lomba—semua **32+ mata lomba** (6–8 lomba/hari selama 4 hari) otomatis mewakili Regu Putra/Putri.
   - Jika peserta inti gugur pada **Verifikasi Tahap 1**, Kwarcab memilih pengganti dari 2 cadangan yang sudah didaftarkan. Jika yang gugur lebih dari 2 orang, regu tetap berjalan dengan sisa peserta sah (tanpa pendaftaran susulan).
3. **Verifikasi 2 Tahap per Dokumen (Ramah Pengguna Gaptek):**
   - **Tahap 1 (Seleksi Berkas Online):** Pemeriksaan side-by-side antara biodata + cek sistem (umur & kesesuaian nama pada BPJS/Akta/Kartu Pelajar) dengan preview berkas, tombol besar `Valid` / `Tolak`, dan catatan revisi per dokumen.
   - **Penerbitan Administrasi Pasca-Verifikasi (Pola Jambore/LT):** Setelah Tahap 1 sah dan pendaftaran ditutup, panitia menerbitkan **Nomor Urut / Kode Regu**, **Nomor Peserta**, **Lokasi Tenda / Kapling**, **SIM-T / SIM-P (Surat Izin Masuk Perkemahan)**, **ID Card**, dan checklist **Kit Peserta**.
   - **Tahap 2 (Validasi Fisik Hari-H):** Saat peserta tiba di Saree, panitia mencocokkan dokumen asli fisik dengan berkas unggahan Tahap 1 menggunakan checklist per dokumen yang sama.
4. **Penggantian Peserta Hari-H via Admin IT:**
   - Satu-satunya jalur pergantian peserta setelah pendaftaran dikunci adalah melalui **Admin IT** berdasarkan **surat resmi dari Kwarcab ke Kwarda**.
   - Peserta pengganti yang dimasukkan Admin IT otomatis masuk kembali ke antrean **Verifikasi Tahap 2 (Hari-H)** agar keabsahan berkas fisiknya tetap tervalidasi.
5. **Penilaian Anti-Bias & Jendela Waktu Ketat (30–60 Menit):**
   - Setiap lomba memiliki **3–5 Dewan Juri** yang hanya melihat mata lomba tugasnya dan menilai berdasarkan **Kode Regu** (bukan nama sekolah/kabupaten).
   - Juri **tidak bisa melihat nilai juri lain** (baik nilai asli maupun dummy; nilai per juri hanya terlihat di internal Kwarda, Panitia, dan Admin IT).
   - Juri menginput **nilai mentah per indikator** yang dibatasi oleh **standar rentang minimal–maksimal** per lomba serta mengunggah **foto/scan Form Penilaian** langsung dari kamera browser HP.
   - Begitu jadwal lomba selesai, sistem otomatis membuka **jendela input nilai selama 30–60 menit**. Jika melewati batas waktu, form **otomatis terkunci**, tercatat sebagai **`juri_telat_input`** di **Log Aktivitas** untuk dipantau tim Kwarda, dan dieskalasi ke **Admin IT**.
   - Pada **Landing Page**, juri ditampilkan dengan inisial **`Juri 1`, `Juri 2`, `Juri 3`, dst.**, dan **Nilai Umum & Peringkat baru muncul secara live setelah SEMUA juri pada lomba tersebut selesai menginput**.

---

## 2. Arsitektur 4 Role + Akses Publik

| Aktor | Fokus Tanggung Jawab | Fitur Inti |
| :--- | :--- | :--- |
| **Publik / Landing Page** | Transparansi & informasi acara | Hero Bumi Perkemahan Saree HD (slider + countdown), Flyer Utama, Guide Book & Alur Pendaftaran, Katalog 32 Lomba & Rubrik, Jadwal Harian & Jendela Nilai, Live Scoreboard (`Juri 1..N` → Nilai Umum saat lengkap), Mode TV Posko, Berita & Dokumentasi per Lomba, Direktori 23 Kwarcab. |
| **Kwarcab** *(23 Akun)* | Pendaftaran kontingen kabupaten/kota | Panduan & template Jambore/LT4, input bertahap 8 Inti (mulai PINRU) + 2 Cadangan Pa/Pi, cek umur & nama otomatis, pilih cadangan jika ada yang gugur Tahap 1, akses/cetak Nomor Urut, Nomor Peserta, Lokasi Tenda/Kapling, SIM-T/SIM-P & ID Card. |
| **Kwarda / Panitia** | Verifikasi 2 tahap & manajemen lomba | Verifikasi Tahap 1 & Tahap 2 per dokumen (side-by-side), penerbitan Nomor Urut/Kapling/SIM-T/Kit Peserta, manajemen template, manajemen 32 lomba + rubrik standar min–max + 3–5 juri, manajemen jadwal & jendela waktu, input berita/dokumentasi & flyer, pantau log keterlambatan juri, cetak Laporan Hasil PDF/Excel. |
| **Dewan Juri** | Penilaian objektif & bebas bias | Login terhubung ke lomba tugasnya, kode regu anti-bias, input nilai mentah sesuai standar min–max, upload/foto Form Penilaian via kamera browser, countdown jendela 30–60 menit + auto-lock, panduan rubrik & jadwal pos, offline-first PWA. |
| **Admin IT** | Pusat kendali, eskalasi & audit | Akses seluruh dashboard + *Role Switcher*, Full CRUD semua modul & multi-event, input nilai seperti dashboard juri untuk eskalasi keterlambatan/kendala lapangan, penggantian peserta resmi Hari-H (surat Kwarcab → Kwarda), buka/tutup kunci sensitif, dan **Full Activity Log** semua role. |

---

## 3. Alur Bisnis Utama

### A. Alur Pendaftaran Mutlak, Verifikasi 2 Tahap & Penggantian Hari-H

```mermaid
flowchart LR
    A["23 Akun Kwarcab Login"] --> B["Input Regu Pa/Pi: 8 Inti (PINRU) + 2 Cadangan"]
    B --> C["Cek Otomatis Sistem: Usia & Nama Dokumen"]
    C --> D["Kirim Pendaftaran (Mutlak Terkunci)"]
    D --> E["Panitia Verifikasi Tahap 1 (Per Dokumen)"]
    E -- "Ada Inti Gugur" --> F["Kwarcab Pilih dari 2 Cadangan"]
    F --> E
    E -- "Lolos Tahap 1 & Tutup Daftar" --> G["Terbit Nomor Urut, Nomor Peserta, Kapling Tenda & SIM-T"]
    G --> H["Hari-H di Saree: Verifikasi Tahap 2 (Fisik Asli vs Upload)"]
    H -- "Surat Resmi Kwarcab -> Kwarda" --> I["Admin IT Ganti Peserta Hari-H"]
    I --> H
    H -- "Sah" --> J["Regu Siap Tampil di 32+ Mata Lomba"]
```

### B. Alur Penilaian Anti-Bias, Jendela Waktu 30–60 Menit & Live Scoreboard

```mermaid
flowchart TD
    S1["Jadwal Lomba Berakhir (Contoh: 15.30 WIB)"] --> S2["Jendela Input Nilai Terbuka Otomatis (30-60 Menit)"]
    S2 --> S3["Juri 1..5 Input Nilai Mentah (Standar Min-Max) + Foto Form"]
    S3 --> S4{"Submit Sebelum Waktu Habis?"}
    S4 -- "Ya (Tepat Waktu)" --> S5["Catat Log 'juri_submit_nilai' & Kunci Nilai Juri"]
    S4 -- "Tidak (Melewati 30-60 Menit)" --> S6["Form Terkunci Otomatis & Catat Log 'juri_telat_input'"]
    S6 --> S7["Dipantau Tim Kwarda -> Eskalasi & Input/Unlock via Admin IT"]
    S7 --> S5
    S5 --> S8{"Semua Juri Lomba Sudah Input?"}
    S8 -- "Belum Lengkap (mis. 2/3)" --> S9["Landing Page Tampilkan 'Menunggu Juri' (Nilai Umum Ditahan)"]
    S8 -- "Lengkap 100%" --> S10["Nilai Umum & Peringkat Tampil Live (Inisial Juri 1..N)"]
```

---

## 4. Skema Database Relasional (Kompatibel PostgreSQL & SQLite)

| Tabel | Fungsi | Kolom Kunci |
| :--- | :--- | :--- |
| `events` | Master kegiatan multi-event | `slug`, `name`, `tagline`, `location`, `start_date`, `end_date`, `flyer_path`, `guidebook_url`, `is_active` |
| `kwarcabs` | Master 23 Kabupaten/Kota | `code`, `name`, `region_type` (`kota`/`kabupaten`), `is_dummy_showcase` |
| `users` | Akun seluruh role | `name`, `email`, `password`, `role` (`admin_it`/`kwarda_panitia`/`kwarcab`/`juri`), `kwarcab_id`, `phone`, `is_active` |
| `teams` | Regu Putra & Putri | `event_id`, `kwarcab_id`, `gender` (`putra`/`putri`), `code` (kode rahasia juri), `name`, `order_number`, `participant_number_prefix`, `camp_plot`, `simt_number`, `registration_status` |
| `participants` | Anggota regu (8 Inti + 2 Cadangan) | `team_id`, `slot_number` (1–10), `slot_type` (`inti`/`cadangan`), `is_pinru`, `participant_number`, `full_name`, `birth_date`, `nisn`, `stage1_status`, `stage2_status`, `replaced_from_id` |
| `documents` | Berkas per peserta/regu | `documentable_type`, `documentable_id`, `doc_type`, `file_path`, `stage1_status`, `stage1_note`, `stage2_status`, `stage2_note` |
| `competitions` | Master 32+ mata lomba | `event_id`, `code`, `name`, `day_number` (1–4), `category`, `location_post`, `start_at`, `end_at`, `scoring_window_minutes` (30/60), `min_judges` (3), `max_judges` (5), `assigned_judges_count`, `status`, `instructions`, `required_docs` |
| `rubric_criteria` | Indikator mentah & standar nilai | `competition_id`, `name`, `description`, `min_score`, `max_score`, `weight`, `sort_order` |
| `judge_assignments` | Penugasan juri 1..5 per lomba | `competition_id`, `user_id`, `judge_index` (`1..5`), `initial_label` (`Juri 1`..`Juri 5`) |
| `scores` | Nilai juri per regu per lomba | `competition_id`, `team_id`, `judge_assignment_id`, `raw_total`, `weighted_total`, `form_photo_path`, `notes`, `status` (`draft`/`submitted`/`locked_late`/`overridden`), `submitted_at` |
| `score_items` | Rincian nilai mentah indikator | `score_id`, `rubric_criteria_id`, `raw_value` |
| `news_posts` | Berita & dokumentasi lomba | `event_id`, `competition_id` (nullable), `author_id`, `title`, `slug`, `excerpt`, `content`, `image_path`, `published_at` |
| `activity_logs` | Audit trail seluruh role | `user_id`, `role`, `action` (`juri_telat_input`, `juri_submit_nilai`, `verifikasi_tahap_1`, `ganti_peserta_hari_h`, dll), `subject_type`, `subject_id`, `description`, `meta` (JSON), `created_at` |

---

## 5. Sistem Desain & Tech Stack

* **Disiplin Visual (Adaptasi Terstruktur dari `karakter360`, Non-AI Style):**
  - Dominasi latar putih bersih (`#FFFFFF` & `#FAFBFC`) dengan kontras teks tinggi (`#18251B` / `#13222B`) agar nyaman dibaca di layar HP terik lapangan maupun oleh pengguna senior.
  - Tipografi **`Figtree`** (body & UI tabel) + **`Nunito`** (wordmark & judul tegas) + ikon garis **`Lucide`**.
  - Palet **Scout Heritage Aceh:** Cokelat Pramuka (`#4A2C1D` / `#5B3A29`), Emas Tunas Kelapa (`#D97706` / `#F59E0B`), Hijau Final/Sah (`#15803D`), dan Merah Tolak/Eskalasi (`#DC2626`).
  - Sistem **Modal Switch Alur & Validasi** memakai SweetAlert2 ber-brand (`.lt4-swal-*`) dan panel modal terpusat dengan tab/langkah jelas.
* **Tech Stack Produksi & Demo:**
  - **Backend:** Laravel (PHP 8.3+), Eloquent ORM.
  - **Frontend:** Blade SSR + Tailwind CSS v4 + Alpine.js + SweetAlert2 + Lucide + PWA (`manifest.webmanifest` + `sw.js`).
  - **Database:** **PostgreSQL** untuk server produksi; **SQLite** siap pakai untuk demo cepat di `localhost`.
