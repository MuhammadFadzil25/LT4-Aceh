@extends('layouts.dashboard')

@section('title', 'Operasional Hari-H · Kwarda')
@section('page-heading', 'Operasional Hari-H (4–7 April)')

@section('content')
@php
    $canManageOps = auth()->user()?->hasKwardaPermission('kelola_operasional') ?? false;
@endphp
<div x-data="kwardaOperasionalManager()" class="space-y-6">

    {{-- SESSION 1: HEADER + TAB OPERASIONAL HARI-H DI DALAM BOX --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)]">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="activity" class="h-3.5 w-3.5"></i>
                    <span>Operasional Hari-H Seulawah Scout Camp, Pidie · {{ $activeEvent->short_name ?? 'LT4' }}</span>
                </span>
                <h2 class="mt-2 font-display text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Pantauan 32 Lomba, Absensi Pos &amp; Dewan Hakim
                </h2>
                <p class="mt-1 text-xs font-medium text-amber-100/85">
                    Digunakan khusus saat hari pelaksanaan lomba (4–7 April 2027) untuk cek kehadiran anti-joki di pos, penahanan skor upacara penutupan (embargo), putusan protes nilai, dan cetak Berita Acara resmi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('panitia.monitoring.result_book') }}" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                    Unduh Rekapan
                </a>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex flex-wrap rounded-2xl border border-white/15 bg-black/25 p-1">
                <button type="button" @click="tab = 'lomba'" class="rounded-xl px-4 py-2 text-xs font-bold transition" :class="tab === 'lomba' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Pantauan 32 Lomba ({{ count($competitions) }})
                </button>
                <button type="button" @click="tab = 'checkin'" class="rounded-xl px-4 py-2 text-xs font-bold transition" :class="tab === 'checkin' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Absensi / QR Pos ({{ $checkins->count() }})
                </button>
                <button type="button" @click="tab = 'protes'" class="rounded-xl px-4 py-2 text-xs font-bold transition" :class="tab === 'protes' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Protes &amp; Klasemen ({{ $protests->where('status', 'menunggu')->count() }})
                </button>
                <button type="button" @click="tab = 'operasional'" class="rounded-xl px-4 py-2 text-xs font-bold transition" :class="tab === 'operasional' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Kedatangan, Kesehatan &amp; Pos ({{ $teams->count() }})
                </button>
            </div>

            <div class="flex flex-wrap gap-3 text-xs font-bold text-amber-100">
                <span>Selesai: <strong class="text-white">{{ $overall['completed_count'] }}/{{ $overall['total_count'] }}</strong></span>
                <span>Embargo: <strong class="text-[#FCD34D]">{{ $overall['embargo_count'] }}</strong></span>
                <span>Protes Menunggu: <strong class="text-red-300">{{ $protests->where('status', 'menunggu')->count() }}</strong></span>
            </div>
        </div>
    </section>

    {{-- TAB 1: PANTAUAN 32 LOMBA + EMBARGO + BERITA ACARA --}}
    <section x-show="tab === 'lomba'" class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-[#FAF8F5] text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3.5">Mata Lomba &amp; Pos</th>
                        <th class="px-4 py-3.5">Hari / Waktu</th>
                        <th class="px-4 py-3.5">Status Penilaian</th>
                        <th class="px-4 py-3.5">Hadir Pos</th>
                        <th class="px-4 py-3.5">Publikasi</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    @foreach ($competitions as $comp)
                        @php
                            $stBadge = match ($comp['status']) {
                                'selesai' => 'bg-emerald-50 text-[#15803D]',
                                'input_nilai' => 'bg-amber-50 text-[#B45309]',
                                'eskalasi_telat' => 'bg-red-50 text-red-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-[#1E293B]">{{ $comp['code'] }} · {{ $comp['name'] }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $comp['location_post'] }} · {{ count($comp['judges']) }} Juri</p>
                            </td>
                            <td class="px-4 py-4 font-semibold tabular-nums text-slate-600">
                                Hari {{ $comp['day_number'] }} · {{ $comp['start_time'] }}–{{ $comp['end_time'] }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $stBadge }}">
                                    {{ strtoupper(str_replace('_', ' ', $comp['status'])) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 font-bold text-[#4A2C1D]">
                                {{ $comp['checkins_count'] }} scan
                            </td>
                            <td class="px-4 py-4">
                                @if ($canManageOps)
                                    <form method="POST" action="{{ route('panitia.monitoring.embargo', $comp['id']) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: '{{ $comp['is_embargoed'] ? 'Buka Embargo Publik?' : 'Aktifkan Embargo Skor?' }}', text: '{{ $comp['is_embargoed'] ? 'Peringkat dan nilai akan kembali tayang di publik.' : 'Nilai sementara disembunyikan dari publik hingga upacara penutupan.' }}' })">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex rounded-full px-3 py-1 text-[11px] font-bold {{ $comp['is_embargoed'] ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' }}">
                                            {{ $comp['is_embargoed'] ? 'Ditahan (Embargo)' : 'Tayang Publik' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex rounded-full px-3 py-1 text-[11px] font-bold {{ $comp['is_embargoed'] ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-[#15803D]' }}">
                                        {{ $comp['is_embargoed'] ? 'Ditahan (Embargo)' : 'Tayang Publik' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ route('cetak.form_juri', ['competition' => $comp['id'], 'skema' => 'rekap']) }}" target="_blank" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]">
                                        Form Juri
                                    </a>
                                    <a href="{{ route('cetak.berita_acara', $comp['id']) }}" target="_blank" class="inline-flex h-8 items-center rounded-full bg-[#4A2C1D] px-3.5 text-[11px] font-bold text-white hover:bg-[#3B2114]">
                                        Berita Acara
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- TAB 2: ABSENSI / SCAN QR POS LOMBA (ANTI-JOKI + KAMERA + ANTREAN OFFLINE) --}}
    <div x-show="tab === 'checkin'" x-cloak class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs lg:col-span-5">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-[#4A2C1D]">Check-In Pos Lomba (Anti-Joki)</h3>
                    <p class="mt-1 text-xs text-slate-500">Pindai QR Kamera atau ketik Nomor Peserta / Kode Regu. Mendukung antrean offline bila sinyal di pos terputus.</p>
                </div>
                <span class="shrink-0 inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[10px] font-bold" :class="isOnline ? 'bg-emerald-50 text-[#15803D]' : 'bg-red-50 text-red-700'">
                    <span class="h-1.5 w-1.5 rounded-full" :class="isOnline ? 'bg-emerald-500' : 'bg-red-500'"></span>
                    <span x-text="isOnline ? 'Online' : 'Offline'"></span>
                </span>
            </div>

            @if ($canManageOps)
                <div class="mt-4 space-y-3 rounded-2xl border border-black/[0.08] bg-[#FCFBF9] p-3.5 text-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-bold text-[#4A2C1D]">Pemindai QR Kamera Perangkat</span>
                        <div class="flex items-center gap-2">
                            <button type="button" x-show="!scannerActive" @click="startQrScanner()" class="inline-flex h-8 items-center gap-1.5 rounded-full bg-[#4A2C1D] px-3.5 text-[11px] font-bold text-white hover:bg-[#3B2114]">
                                <i data-lucide="qr-code" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                                <span>Buka Kamera QR</span>
                            </button>
                            <button type="button" x-show="scannerActive" x-cloak @click="stopQrScanner()" class="inline-flex h-8 items-center rounded-full bg-red-600 px-3.5 text-[11px] font-bold text-white">
                                Tutup Kamera
                            </button>
                        </div>
                    </div>
                    <p x-show="scannerNotice" x-cloak class="text-[11px] font-semibold text-amber-700" x-text="scannerNotice"></p>
                    <div x-show="scannerActive" x-cloak class="overflow-hidden rounded-xl border border-black/15 bg-black">
                        <video x-ref="qrVideo" class="h-48 w-full object-cover" autoplay muted playsinline></video>
                    </div>
                </div>

                <form method="POST" action="{{ route('panitia.monitoring.checkin') }}" @submit.prevent="submitCheckin($event)" class="mt-4 space-y-3.5 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700">Pilih Mata Lomba</label>
                        <select name="competition_id" x-model="checkinForm.competition_id" required class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            @foreach ($competitions as $comp)
                                <option value="{{ $comp['id'] }}">{{ $comp['code'] }} — {{ $comp['name'] }} ({{ $comp['location_post'] }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Nomor Peserta / Kode QR / Kode Regu</label>
                        <input type="text" name="qr_or_code" x-model="checkinForm.qr_or_code" required placeholder="mis. LT4-PA-01-01 atau PA-011" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B] uppercase">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Catatan Pos (Opsional)</label>
                        <input type="text" name="note" x-model="checkinForm.note" placeholder="mis. Perlengkapan regu lengkap" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="submit" class="inline-flex h-10 flex-1 items-center justify-center rounded-full bg-[#4A2C1D] px-4 font-bold text-white hover:bg-[#3B2114]">
                            Verifikasi &amp; Catat Kehadiran
                        </button>
                        <button type="button" @click="queueCurrentCheckin()" class="inline-flex h-10 items-center justify-center rounded-full border border-black/15 bg-white px-4 font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]">
                            Simpan Antrean Offline
                        </button>
                    </div>
                </form>

                <template x-if="offlineCheckins.length > 0">
                    <div class="mt-4 rounded-2xl border border-amber-300 bg-amber-50/70 p-4 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-bold text-amber-900" x-text="'Antrean Offline (' + offlineCheckins.length + ' data menunggu)'"></p>
                            <button type="button" @click="syncOfflineCheckins()" :disabled="syncingCheckins" class="rounded-full bg-[#4A2C1D] px-3.5 py-1.5 text-[11px] font-bold text-white disabled:opacity-60" x-text="syncingCheckins ? 'Menyinkronkan...' : 'Sinkronkan Antrean'"></button>
                        </div>
                        <div class="mt-2 max-h-36 space-y-1.5 overflow-y-auto">
                            <template x-for="(item, idx) in offlineCheckins" :key="item.client_id">
                                <div class="flex items-center justify-between rounded-xl bg-white px-3 py-2 text-[11px] ring-1 ring-black/[0.06]">
                                    <div>
                                        <span class="font-bold text-[#4A2C1D]" x-text="item.qr_or_code"></span>
                                        <span class="text-slate-500" x-text="' · Lomba #' + item.competition_id"></span>
                                        <p x-show="item.last_error" class="text-[10px] font-semibold text-red-600" x-text="item.last_error"></p>
                                    </div>
                                    <button type="button" @click="removeQueuedCheckin(idx)" class="text-[10px] font-bold text-red-600 hover:underline">Hapus</button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            @else
                <p class="mt-4 rounded-2xl border border-dashed border-black/15 bg-[#FAF8F5] p-4 text-xs font-semibold text-slate-500">
                    Akun Anda hanya memiliki akses melihat riwayat check-in. Input absensi pos dikelola petugas Operasional Hari-H.
                </p>
            @endif
        </section>

        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs lg:col-span-7">
            <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                <h3 class="text-base font-bold text-[#4A2C1D]">Riwayat Check-In Pos Terbaru</h3>
            </div>
            <div class="divide-y divide-black/[0.05]">
                @forelse ($checkins as $ci)
                    <div class="flex items-center justify-between gap-3 px-6 py-3.5 text-xs">
                        <div>
                            <p class="text-sm font-bold text-[#1E293B]">
                                {{ $ci->participant?->full_name ?? 'Regu ' . $ci->team?->name }}
                                <span class="ml-1 rounded-md bg-[#FAF8F5] px-2 py-0.5 text-[10px] font-bold text-[#4A2C1D]">{{ $ci->team?->code }}</span>
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500">
                                {{ $ci->competition?->code }} · {{ $ci->competition?->name }} · Petugas: {{ $ci->officer?->name }}
                            </p>
                        </div>
                        <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold tabular-nums text-[#15803D]">
                            {{ $ci->checked_in_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-xs text-slate-400">Belum ada check-in pos tercatat.</div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- TAB 3: PROTES NILAI DEWAN HAKIM & KLASEMEN MEDALI --}}
    <div x-show="tab === 'protes'" x-cloak class="space-y-6">
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                <h3 class="text-base font-bold text-[#4A2C1D]">Antrean Protes / Banding Nilai (Dewan Hakim)</h3>
            </div>
            <div class="divide-y divide-black/[0.05]">
                @forelse ($protests as $pr)
                    <div class="flex flex-col justify-between gap-4 px-6 py-4 text-xs sm:flex-row sm:items-center">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-[#4A2C1D]">
                                    {{ $pr->competition?->code }} · {{ $pr->team?->kwarcab?->displayTitle() }} ({{ ucfirst($pr->team?->gender ?? '-') }})
                                </span>
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $pr->status === 'diterima' ? 'bg-emerald-50 text-[#15803D]' : ($pr->status === 'ditolak' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-[#B45309]') }}">
                                    {{ strtoupper($pr->status) }}
                                </span>
                            </div>
                            <p class="mt-1 font-semibold text-[#1E293B]">{{ $pr->reason }}</p>
                            @if ($pr->evidence_path)
                                <a href="{{ route('dokumen.bukti.protes', $pr) }}" target="_blank" class="mt-1 inline-flex rounded-full border border-black/15 bg-[#FAF8F5] px-3 py-0.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#F5EFE9]">Lihat Lampiran Bukti Protes</a>
                            @endif
                            @if ($pr->resolution_note)
                                <p class="mt-0.5 text-[11px] text-slate-500">Putusan Dewan Hakim: {{ $pr->resolution_note }} ({{ $pr->resolver?->name }})</p>
                            @endif
                        </div>

                        @if ($canManageOps && $pr->status === 'menunggu')
                            <div class="flex shrink-0 items-center gap-2">
                                <form method="POST" action="{{ route('panitia.monitoring.protes.resolve', $pr) }}" @submit.prevent="lt4RejectPrompt($event, 'resolution_note', { title: 'Terima Protes Nilai?', text: 'Tuliskan dasar putusan Dewan Hakim & tindak lanjut nilai...', confirmText: 'Terima Protes' })">
                                    @csrf
                                    <input type="hidden" name="decision" value="diterima">
                                    <input type="hidden" name="resolution_note" value="">
                                    <button type="submit" class="rounded-full bg-[#15803D] px-4 py-2 font-bold text-white">Terima</button>
                                </form>
                                <form method="POST" action="{{ route('panitia.monitoring.protes.resolve', $pr) }}" @submit.prevent="lt4RejectPrompt($event, 'resolution_note', { title: 'Tolak Protes Nilai?', placeholder: 'Tuliskan alasan resmi Dewan Hakim...' })">
                                    @csrf
                                    <input type="hidden" name="decision" value="ditolak">
                                    <input type="hidden" name="resolution_note" value="">
                                    <button type="submit" class="rounded-full border border-red-200 bg-white px-4 py-2 font-bold text-red-600 hover:bg-red-50">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-xs text-slate-400">Belum ada pengajuan protes nilai dari Kwarcab.</div>
                @endforelse
            </div>
        </section>

        {{-- RINGKASAN KLASEMEN MEDALI INTERNAL --}}
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                <h3 class="text-base font-bold text-[#4A2C1D]">Klasemen Sementara Perolehan Medali / Wimpel</h3>
                <div class="inline-flex rounded-xl border border-black/10 bg-white p-1 text-xs">
                    <button type="button" @click="medalGender = 'putra'" class="rounded-lg px-3 py-1 font-bold" :class="medalGender === 'putra' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Putra</button>
                    <button type="button" @click="medalGender = 'putri'" class="rounded-lg px-3 py-1 font-bold" :class="medalGender === 'putri' ? 'bg-[#D97706] text-white' : 'text-slate-600'">Putri</button>
                </div>
            </div>

            @foreach (['putra', 'putri'] as $mg)
                <div x-show="medalGender === '{{ $mg }}'" @if($mg === 'putri') x-cloak @endif class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                            <tr>
                                <th class="px-6 py-3">Peringkat</th>
                                <th class="px-4 py-3">Kontingen &amp; Regu</th>
                                <th class="px-4 py-3 text-center">Emas (J1)</th>
                                <th class="px-4 py-3 text-center">Perak (J2)</th>
                                <th class="px-4 py-3 text-center">Perunggu (J3)</th>
                                <th class="px-4 py-3 text-center">Poin</th>
                                <th class="px-6 py-3 text-right">Rata-Rata</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/[0.05]">
                            @foreach ($overall['standings'][$mg] as $mRow)
                                <tr class="hover:bg-[#FAF8F5]/60">
                                    <td class="px-6 py-3.5 text-sm font-bold tabular-nums text-[#4A2C1D]">#{{ $mRow['rank'] }}</td>
                                    <td class="px-4 py-3.5">
                                        <p class="text-sm font-bold text-[#1E293B]">{{ $mRow['display_name'] }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $mRow['team_name'] }} · {{ $mRow['predicate'] }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 text-center font-bold tabular-nums text-amber-600">{{ $mRow['gold'] }}</td>
                                    <td class="px-4 py-3.5 text-center font-bold tabular-nums text-slate-600">{{ $mRow['silver'] }}</td>
                                    <td class="px-4 py-3.5 text-center font-bold tabular-nums text-amber-800">{{ $mRow['bronze'] }}</td>
                                    <td class="px-4 py-3.5 text-center font-bold tabular-nums text-[#4A2C1D]">{{ $mRow['points'] }}</td>
                                    <td class="px-6 py-3.5 text-right font-bold tabular-nums">{{ number_format($mRow['average_score'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </section>
    </div>

    {{-- TAB 4: KEDATANGAN, KONTAK DARURAT, KESEHATAN & PENUGASAN POS PETUGAS --}}
    <div x-show="tab === 'operasional'" x-cloak class="space-y-6">
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
            <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-base font-bold text-[#4A2C1D]">Kedatangan Kontingen, Kontak Darurat &amp; Kesehatan ({{ $teams->count() }} Regu)</h3>
                    <p class="text-xs text-slate-500">Pemantauan kedatangan regu di Seulawah Scout Camp Pidie, blok tenda/kapling, kontak darurat 24 jam, dan catatan medis/alergi peserta.</p>
                </div>
                <input type="text" x-model="opsSearch" placeholder="Cari Kwarcab / Kode / Blok..." class="h-9 w-56 rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B]">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                        <tr>
                            <th class="px-6 py-3">Kontingen &amp; Regu</th>
                            <th class="px-4 py-3">Status Kedatangan</th>
                            <th class="px-4 py-3">Kapling / Blok Akomodasi</th>
                            <th class="px-4 py-3">Kontak Darurat &amp; Catatan Kesehatan</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        @foreach ($teams as $t)
                            @php
                                $arrMap = [
                                    'belum_tiba' => ['label' => 'Belum Tiba', 'cls' => 'bg-slate-100 text-slate-600'],
                                    'dalam_perjalanan' => ['label' => 'Dalam Perjalanan', 'cls' => 'bg-amber-50 text-[#B45309]'],
                                    'tiba_posko' => ['label' => 'Tiba di Posko', 'cls' => 'bg-sky-50 text-sky-700'],
                                    'siap_lomba' => ['label' => 'Siap Lomba', 'cls' => 'bg-emerald-50 text-[#15803D]'],
                                ];
                                $arr = $arrMap[$t->arrival_status ?? 'belum_tiba'] ?? $arrMap['belum_tiba'];
                                $kwLabel = $t->kwarcab?->displayTitle() ?? 'Kwarcab';
                                $tPayload = [
                                    'id' => $t->id,
                                    'title' => $kwLabel . ' (' . $t->code . ' · ' . ucfirst($t->gender) . ')',
                                    'arrival_status' => $t->arrival_status ?: 'belum_tiba',
                                    'accommodation_block' => $t->accommodation_block ?? '',
                                    'camp_plot' => $t->camp_plot ?? '',
                                    'emergency_contact_name' => $t->emergency_contact_name ?? ($t->advisor?->full_name ?? ''),
                                    'emergency_contact_phone' => $t->emergency_contact_phone ?? ($t->advisor?->phone ?? ''),
                                    'health_notes' => $t->health_notes ?? '',
                                ];
                            @endphp
                            <tr x-show="matchesOpsSearch(@json(strtolower($kwLabel . ' ' . $t->code . ' ' . ($t->accommodation_block ?? '') . ' ' . ($t->camp_plot ?? ''))))" class="hover:bg-[#FAF8F5]/60">
                                <td class="px-6 py-3.5">
                                    <p class="text-sm font-bold text-[#1E293B]">{{ $kwLabel }} ({{ ucfirst($t->gender) }})</p>
                                    <p class="text-[11px] text-slate-500">{{ $t->code }} &middot; {{ $t->school_name ?: 'Sekolah belum diisi' }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $arr['cls'] }}">{{ $arr['label'] }}</span>
                                    @if ($t->arrived_at)
                                        <p class="mt-0.5 text-[10px] text-slate-400">Tiba: {{ $t->arrived_at->timezone('Asia/Jakarta')->format('d/m H:i') }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-slate-700">
                                    <p>{{ $t->camp_plot ?: 'Kapling belum ditetapkan' }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $t->accommodation_block ?: 'Blok belum diatur' }}</p>
                                </td>
                                <td class="max-w-xs px-4 py-3.5 text-[11px] text-slate-600">
                                    <p class="font-bold text-[#4A2C1D]">{{ $t->emergency_contact_name ?: ($t->advisor?->full_name ?: 'Belum diisi') }} {{ $t->emergency_contact_phone ? '· ' . $t->emergency_contact_phone : '' }}</p>
                                    <p class="mt-0.5">{{ $t->health_notes ?: 'Tidak ada catatan kesehatan/alergi khusus.' }}</p>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    @if ($canManageOps || auth()->user()?->hasKwardaPermission('kelola_administrasi'))
                                        <button type="button" @click="openOpsModal({{ Js::from($tPayload) }})" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">
                                            Atur Kedatangan
                                        </button>
                                    @else
                                        <span class="text-[11px] text-slate-400">Lihat Saja</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- PENUGASAN POS PETUGAS HARI-H --}}
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                <h3 class="text-base font-bold text-[#4A2C1D]">Penugasan Pos Petugas &amp; Panitia Hari-H ({{ $officers->count() }})</h3>
                <p class="text-xs text-slate-500">Daftar pos lapangan petugas Kwarda &amp; Admin IT (dikelola melalui Manajemen Akun Admin IT).</p>
            </div>
            <div class="grid grid-cols-1 gap-3 p-6 sm:grid-cols-2 lg:grid-cols-3 text-xs">
                @foreach ($officers as $off)
                    <div class="rounded-2xl border border-black/[0.08] bg-[#FCFBF9] p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-bold text-[#1E293B]">{{ $off->name }}</p>
                            <span class="rounded-full bg-[#F5EFE9] px-2.5 py-0.5 text-[10px] font-bold text-[#4A2C1D]">{{ $off->role === 'admin_it' ? 'Admin IT' : 'Kwarda' }}</span>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-500">{{ $off->position ?: 'Panitia Pelaksana LT-IV' }}</p>
                        <p class="mt-2 font-bold text-[#4A2C1D]">Pos: {{ $off->assigned_post ?: 'Posko Utama Pidie' }}</p>
                        @if ($off->phone)
                            <p class="mt-0.5 text-[11px] text-slate-500">Kontak: {{ $off->phone }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- MODAL KELOLA KEDATANGAN, KESEHATAN & AKOMODASI REGU --}}
    <div x-show="opsModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="opsModalOpen = false">
        <template x-if="opsForm">
            <div @click.outside="opsModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]">Operasional Kedatangan &amp; Kesehatan Hari-H</p>
                        <h3 class="text-base font-bold" x-text="opsForm.title"></h3>
                    </div>
                    <button type="button" @click="opsModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
                </div>
                <form method="POST" :action="'/panitia/monitoring/regu/' + opsForm.id + '/operasional'" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Data Kedatangan?', text: 'Status kedatangan, blok tenda, dan catatan medis regu akan diperbarui.' })" class="space-y-3.5 p-6 text-xs">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block font-bold text-slate-700">Status Kedatangan</label>
                            <select name="arrival_status" x-model="opsForm.arrival_status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <option value="belum_tiba">Belum Tiba</option>
                                <option value="dalam_perjalanan">Dalam Perjalanan</option>
                                <option value="tiba_posko">Tiba di Posko</option>
                                <option value="siap_lomba">Siap Lomba</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">Nomor Kapling Tenda</label>
                            <input name="camp_plot" x-model="opsForm.camp_plot" placeholder="mis. Kapling PA-A01" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-slate-700">Blok Perkemahan / Akomodasi</label>
                            <input name="accommodation_block" x-model="opsForm.accommodation_block" placeholder="mis. Sub-Kemah Seulawah Putra Sektor B" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">Nama Kontak Darurat</label>
                            <input name="emergency_contact_name" x-model="opsForm.emergency_contact_name" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">No. HP Darurat</label>
                            <input name="emergency_contact_phone" x-model="opsForm.emergency_contact_phone" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Catatan Kesehatan / Alergi Khusus</label>
                        <textarea name="health_notes" x-model="opsForm.health_notes" rows="2" class="mt-1 w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-3 font-semibold text-[#1E293B]"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="opsModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                        <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Operasional</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function kwardaOperasionalManager() {
        const storageKey = 'lt4_offline_checkins_v1';
        let savedQueue = [];
        try {
            savedQueue = JSON.parse(localStorage.getItem(storageKey) || '[]');
            if (!Array.isArray(savedQueue)) savedQueue = [];
        } catch (e) {
            savedQueue = [];
        }

        return {
            tab: @json($activeTab),
            medalGender: 'putra',
            isOnline: navigator.onLine,
            scannerActive: false,
            scannerNotice: '',
            qrStream: null,
            qrRaf: null,
            syncingCheckins: false,
            offlineCheckins: savedQueue,
            checkinForm: {
                competition_id: @json($competitions[0]['id'] ?? ''),
                qr_or_code: '',
                note: '',
            },
            opsSearch: '',
            opsModalOpen: false,
            opsForm: null,

            init() {
                window.addEventListener('online', () => { this.isOnline = true; });
                window.addEventListener('offline', () => { this.isOnline = false; });
            },

            saveQueue() {
                try {
                    localStorage.setItem(storageKey, JSON.stringify(this.offlineCheckins));
                } catch (e) {}
            },

            matchesOpsSearch(haystack) {
                const q = this.opsSearch.trim().toLowerCase();
                return !q || haystack.includes(q);
            },

            openOpsModal(payload) {
                this.opsForm = { ...payload };
                this.opsModalOpen = true;
            },

            async startQrScanner() {
                this.scannerNotice = '';
                if (!('BarcodeDetector' in window) || !navigator.mediaDevices?.getUserMedia) {
                    this.scannerNotice = 'Browser belum mendukung BarcodeDetector kamera. Silakan ketik kode QR/Peserta secara manual atau gunakan scanner USB.';
                    return;
                }
                try {
                    this.qrStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                    this.scannerActive = true;
                    this.$nextTick(() => {
                        if (this.$refs.qrVideo) {
                            this.$refs.qrVideo.srcObject = this.qrStream;
                            this.scanQrFrame(new BarcodeDetector({ formats: ['qr_code'] }));
                        }
                    });
                } catch (e) {
                    this.scannerNotice = 'Izin kamera tidak tersedia. Masukkan kode secara manual di kolom bawah.';
                }
            },

            async scanQrFrame(detector) {
                if (!this.scannerActive || !this.$refs.qrVideo) return;
                try {
                    if (this.$refs.qrVideo.readyState >= 2) {
                        const codes = await detector.detect(this.$refs.qrVideo);
                        if (codes.length > 0 && codes[0].rawValue) {
                            const raw = String(codes[0].rawValue).trim();
                            const seg = raw.includes('/verifikasi/') ? raw.split('/verifikasi/').pop() : raw;
                            this.checkinForm.qr_or_code = seg.toUpperCase();
                            this.stopQrScanner();
                            window.Lt4Toast?.fire({ icon: 'success', title: 'QR terbaca: ' + this.checkinForm.qr_or_code });
                            return;
                        }
                    }
                } catch (e) {}
                this.qrRaf = requestAnimationFrame(() => this.scanQrFrame(detector));
            },

            stopQrScanner() {
                this.scannerActive = false;
                if (this.qrRaf) cancelAnimationFrame(this.qrRaf);
                if (this.qrStream) {
                    this.qrStream.getTracks().forEach((t) => t.stop());
                    this.qrStream = null;
                }
            },

            queueCurrentCheckin() {
                if (!this.checkinForm.competition_id || !this.checkinForm.qr_or_code.trim()) {
                    window.Lt4Toast?.fire({ icon: 'warning', title: 'Pilih lomba dan isi kode peserta/regu.' });
                    return;
                }
                this.offlineCheckins.push({
                    client_id: 'ci-' + Date.now() + '-' + Math.random().toString(36).slice(2, 6),
                    competition_id: this.checkinForm.competition_id,
                    qr_or_code: this.checkinForm.qr_or_code.trim().toUpperCase(),
                    note: this.checkinForm.note.trim(),
                    last_error: '',
                });
                this.saveQueue();
                this.checkinForm.qr_or_code = '';
                this.checkinForm.note = '';
                window.Lt4Toast?.fire({ icon: 'success', title: 'Check-in disimpan ke antrean offline.' });
            },

            removeQueuedCheckin(idx) {
                this.offlineCheckins.splice(idx, 1);
                this.saveQueue();
            },

            async submitCheckin(e) {
                if (!this.isOnline) {
                    this.queueCurrentCheckin();
                    return;
                }
                window.lt4ConfirmSubmit(e, { title: 'Catat Kehadiran Pos?', text: 'Sistem akan memverifikasi keabsahan peserta di arena lomba.' });
            },

            async syncOfflineCheckins() {
                if (!this.offlineCheckins.length || this.syncingCheckins) return;
                this.syncingCheckins = true;
                const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
                const remaining = [];
                let synced = 0;

                for (const item of this.offlineCheckins) {
                    try {
                        const resp = await fetch('{{ route('panitia.monitoring.checkin') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token,
                            },
                            body: JSON.stringify({
                                competition_id: item.competition_id,
                                qr_or_code: item.qr_or_code,
                                note: item.note,
                            }),
                        });
                        const data = await resp.json().catch(() => ({}));
                        if (resp.ok && data.ok) {
                            synced++;
                        } else {
                            remaining.push({ ...item, last_error: data.message || 'Gagal sinkronisasi' });
                        }
                    } catch (err) {
                        remaining.push({ ...item, last_error: 'Koneksi masih terputus' });
                    }
                }

                this.offlineCheckins = remaining;
                this.saveQueue();
                this.syncingCheckins = false;
                if (synced > 0) {
                    window.Lt4Toast?.fire({ icon: 'success', title: synced + ' check-in offline tersinkron.' });
                    if (remaining.length === 0) window.location.reload();
                } else if (remaining.length > 0) {
                    window.Lt4Toast?.fire({ icon: 'error', title: 'Ada antrean gagal sinkron; periksa pesan di daftar antrean.' });
                }
            }
        };
    }
</script>
@endpush
