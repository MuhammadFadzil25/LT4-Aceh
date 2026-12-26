@extends('layouts.dashboard')

@section('title', 'Dashboard Admin IT')
@section('page-heading', 'Pusat Kendali Admin IT')

@section('content')
<div class="space-y-6">

    {{-- SESSION 1: BANNER ADMIN IT + 4 KPI + AKSES CEPAT LOG & ARSIP --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="p-6 sm:p-7">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">
                    {{ $user->name }}
                </h2>
                <p class="mt-1 text-xs font-medium text-amber-100/85">
                    Pusat Kendali Admin IT · {{ $activeEvent?->name }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.log.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                    Buka Log Aktivitas
                </a>
                <a href="{{ route('admin.arsip.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-white/20 bg-white/10 px-4 text-xs font-bold text-white transition hover:bg-white/20">
                    Arsip &amp; Pemulihan ({{ $stats['trashed_count'] ?? 0 }})
                </a>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-2xl border border-white/12 bg-black/20 p-4">
                <p class="text-[11px] font-bold text-amber-100/80">Pengguna Aktif</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-white">{{ $stats['users_count'] ?? 0 }}</p>
            </div>
            <div class="rounded-2xl border border-white/12 bg-black/20 p-4">
                <p class="text-[11px] font-bold text-emerald-200">Regu Terverifikasi</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-white">{{ $stats['verified_teams'] ?? 0 }} / 46</p>
            </div>
            <div class="rounded-2xl border border-white/12 bg-black/20 p-4">
                <p class="text-[11px] font-bold text-[#FCD34D]">Peserta &amp; Lomba</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-white">{{ $stats['participants_count'] ?? 0 }} <span class="text-xs font-semibold text-amber-100/70">/ {{ $stats['competitions_count'] ?? 32 }} Lomba</span></p>
            </div>
            <div class="rounded-2xl border border-white/12 bg-black/20 p-4">
                <p class="text-[11px] font-bold text-red-200">Juri Terkunci / Log Error</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-white">{{ $stats['locked_late_count'] ?? 0 }} <span class="text-xs font-semibold text-red-200/80">/ {{ $stats['logs_error_count'] ?? 0 }} err</span></p>
            </div>
        </div>
        </div>
    </section>

    {{-- KUNCI PRATINJAU SITUS (LOCK PREVIEW) --}}
    <section x-data="{ showPreviewKey: false }" class="rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs">
        <div class="flex flex-col justify-between gap-4 border-b border-[#EFE6DC] pb-4 sm:flex-row sm:items-center">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h3 class="text-base font-bold text-[#4A2C1D]">Kunci Pratinjau Situs (Lock Preview)</h3>
                    @if ($previewLock['enabled'] ?? false)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-0.5 text-[11px] font-bold text-[#B45309] ring-1 ring-amber-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>
                            Terkunci · Pratinjau Terbatas
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-0.5 text-[11px] font-bold text-[#15803D] ring-1 ring-emerald-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#15803D]"></span>
                            Terbuka untuk Publik
                        </span>
                    @endif
                </div>
                <p class="mt-1 text-xs text-slate-500">
                    @if ($previewLock['enabled'] ?? false)
                        Pengunjung baru wajib memasukkan kata sandi pratinjau sebelum melihat halaman portal.
                    @else
                        Seluruh halaman publik dapat diakses langsung tanpa kata sandi pratinjau.
                    @endif
                </p>
            </div>

            @if ($previewLock['enabled'] ?? false)
                <form method="POST" action="{{ route('admin.pratinjau.update') }}">
                    @csrf
                    <input type="hidden" name="mode" value="unlock">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#15803D] px-4 text-xs font-bold text-white shadow-xs transition hover:bg-[#166534]">
                        <i data-lucide="lock-open" class="h-4 w-4"></i>
                        <span>Buka Akses Publik (Matikan Kunci)</span>
                    </button>
                </form>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.pratinjau.update') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
            @csrf
            <input type="hidden" name="mode" value="{{ ($previewLock['enabled'] ?? false) ? 'update_password' : 'lock' }}">

            <div class="flex-1">
                <label for="preview_password" class="block text-xs font-semibold text-[#4A2C1D]">
                    Kata Sandi Pratinjau
                </label>
                <div class="relative mt-1.5">
                    <input
                        id="preview_password"
                        name="preview_password"
                        :type="showPreviewKey ? 'text' : 'password'"
                        value="{{ old('preview_password', $previewLock['password'] ?? '') }}"
                        placeholder="Minimal 4 karakter..."
                        class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-3.5 pr-10 text-xs font-semibold text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                    >
                    <button
                        type="button"
                        @click="showPreviewKey = !showPreviewKey"
                        :aria-label="showPreviewKey ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-slate-400 transition hover:text-[#4A2C1D]"
                    >
                        <i data-lucide="eye" x-show="!showPreviewKey" class="h-4 w-4"></i>
                        <i data-lucide="eye-off" x-show="showPreviewKey" x-cloak class="h-4 w-4"></i>
                    </button>
                </div>
                @error('preview_password')
                    <p class="mt-1 text-xs font-medium text-[#B51F20]">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl {{ ($previewLock['enabled'] ?? false) ? 'bg-[#4A2C1D] hover:bg-[#3B2114]' : 'bg-[#B51F20] hover:bg-[#991B1B]' }} px-5 text-xs font-bold text-white shadow-xs transition">
                <i data-lucide="lock" class="h-4 w-4"></i>
                <span>{{ ($previewLock['enabled'] ?? false) ? 'Simpan Kata Sandi' : 'Aktifkan Kunci Pratinjau' }}</span>
            </button>
        </form>
    </section>

    {{-- KENDALI TAYANG LIVE SCORE --}}
    @php
        $day4Comps = collect($allCompetitions ?? [])->where('day_number', 4);
        $day4Total = $day4Comps->count();
        $day4Hidden = $day4Comps->where('is_embargoed', true)->count();
        $day4Live = $day4Total - $day4Hidden;
    @endphp
    <section
        x-data="{
            liveDay: 4,
            allCompetitions: @js($allCompetitions ?? []),
            get filteredLiveComps() {
                return this.allCompetitions.filter((c) => Number(c.day_number) === Number(this.liveDay));
            }
        }"
        class="overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-xs"
    >
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="flex flex-col justify-between gap-4 border-b border-black/[0.06] bg-gradient-to-r from-[#FAF3EA] via-[#FFF9F2] to-white px-6 py-5 lg:flex-row lg:items-center">
            <div>
                <h3 class="font-display text-lg font-bold text-[#2E1A0F]">Kendali Tayang Live Score</h3>
                <p class="mt-1 text-xs font-medium text-[#6B5B4E]">
                    Hari 4: <strong class="text-[#B51F20]">{{ $day4Hidden }} Ditutup</strong> &middot; <strong class="text-[#15803D]">{{ $day4Live }} Tayang Live</strong> (dari {{ $day4Total }} lomba). Skor yang ditutup disembunyikan dari publik hingga Malam Penutupan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form method="POST" action="{{ route('admin.lomba.embargo_day') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Tutup Live Score Hari 4?', text: 'Seluruh lomba Hari 4 akan disembunyikan dari Live Score publik dan Klasemen hingga Anda membukanya kembali pada Malam Penutupan.', icon: 'warning', confirmText: 'Ya, Tutup Hari 4' })">
                    @csrf
                    <input type="hidden" name="day_number" value="4">
                    <input type="hidden" name="action" value="tutup">
                    <input type="hidden" name="redirect_to" value="dashboard">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-full bg-[#B51F20] px-5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#8F1718]">
                        <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                        <span>Tutup Live Score Hari 4</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.lomba.embargo_day') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Buka Semua Live Score Hari 4?', text: 'Seluruh hasil lomba Hari 4 yang sudah final akan langsung tampil di Live Score publik dan Klasemen Medali.', icon: 'question', confirmText: 'Ya, Buka Hari 4' })">
                    @csrf
                    <input type="hidden" name="day_number" value="4">
                    <input type="hidden" name="action" value="buka">
                    <input type="hidden" name="redirect_to" value="dashboard">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-full bg-[#15803D] px-5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#166534]">
                        <i data-lucide="unlock" class="h-3.5 w-3.5"></i>
                        <span>Buka Semua Hari 4</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/[0.05] bg-[#FAF8F5] px-6 py-3">
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-[#E7DDD3] bg-[#EFE6DC]/70 p-1">
                <button type="button" @click="liveDay = 4" class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-semibold transition" :class="liveDay === 4 ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    Hari 4 (Hari Terakhir)
                </button>
                <button type="button" @click="liveDay = 1" class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-semibold transition" :class="liveDay === 1 ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    Hari 1
                </button>
                <button type="button" @click="liveDay = 2" class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-semibold transition" :class="liveDay === 2 ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    Hari 2
                </button>
                <button type="button" @click="liveDay = 3" class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-semibold transition" :class="liveDay === 3 ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    Hari 3
                </button>
            </div>
            <span class="text-[11px] font-medium text-[#6B5B4E]" x-text="'Menampilkan ' + filteredLiveComps.length + ' mata lomba pada Hari ' + liveDay"></span>
        </div>

        <div class="divide-y divide-black/[0.05]">
            <template x-for="comp in filteredLiveComps" :key="'dash-emb-' + comp.id">
                <div class="flex flex-col justify-between gap-3 px-6 py-3.5 text-xs transition hover:bg-[#FAF8F5]/70 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-md bg-[#FAF3EA] px-2 py-0.5 text-[11px] font-semibold tabular-nums text-[#4A2C1D]" x-text="comp.code"></span>
                            <p class="text-sm font-semibold text-[#1E293B]" x-text="comp.name"></p>
                            <span
                                class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                :class="comp.is_embargoed ? 'bg-[#FEF2F2] text-[#B51F20] ring-1 ring-[#FECACA]' : 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200'"
                            >
                                <span class="h-1.5 w-1.5 rounded-full" :class="comp.is_embargoed ? 'bg-[#B51F20]' : 'bg-[#15803D]'"></span>
                                <span x-text="comp.is_embargoed ? 'Ditutup' : 'Tayang Live'"></span>
                            </span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-slate-500" x-text="(comp.start_time && comp.end_time ? comp.start_time + '–' + comp.end_time + ' WIB' : 'Jadwal menyusul') + ' · ' + (comp.location_post || 'Lokasi menyusul') + ' · ' + comp.scored_teams_count + ' input juri masuk'"></p>
                    </div>

                    <form :action="'/admin/lomba/' + comp.id + '/embargo'" method="POST" class="shrink-0">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="redirect_to" value="dashboard">
                        <button
                            type="submit"
                            class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-full px-4 text-[11px] font-semibold transition"
                            :class="comp.is_embargoed
                                ? 'bg-[#15803D] text-white hover:bg-[#166534]'
                                : 'border border-[#FECACA] bg-[#FEF2F2] text-[#B51F20] hover:bg-[#B51F20] hover:text-white'"
                        >
                            <span x-text="comp.is_embargoed ? 'Buka Live Score' : 'Tutup / Sembunyikan'"></span>
                        </button>
                    </form>
                </div>
            </template>

            <div x-show="filteredLiveComps.length === 0" x-cloak class="px-6 py-8 text-center text-xs text-slate-400">
                Belum ada mata lomba pada hari ini.
            </div>
        </div>
    </section>

    {{-- ROLE SWITCHER + RINGKASAN STATUS MODUL --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section class="rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs lg:col-span-5">
            <h3 class="text-base font-bold text-[#4A2C1D]">Role Switcher Admin IT</h3>
            <p class="mt-1 text-xs text-slate-500">Masuk ke tampilan operasional peran lain secara instan untuk membantu tim di lapangan:</p>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach(['kwarda' => 'Kwarda Aceh', 'panitia' => 'Panitia LT-IV', 'kwarcab' => 'Kwarcab', 'juri' => 'Dewan Juri', 'reset' => 'Admin IT (Default)'] as $rKey => $rLabel)
                    <form method="POST" action="{{ route('dashboard.switch-role') }}">
                        @csrf
                        <input type="hidden" name="role" value="{{ $rKey }}">
                        <button type="submit" class="rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-4 py-2.5 text-xs font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">
                            {{ $rLabel }}
                        </button>
                    </form>
                @endforeach
            </div>
        </section>

        <section class="rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs lg:col-span-7">
            <h3 class="text-base font-bold text-[#4A2C1D]">Ringkasan Status Sistem &amp; Antrean</h3>
            <p class="mt-1 text-xs text-slate-500">Pilih menu manajemen di sidebar kiri untuk menjalankan operasi tambah, ubah, eskalasi, atau pemulihan data.</p>
            <div class="mt-4 grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                <a href="{{ route('admin.akun.index') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.08] bg-[#FAF8F5] px-4 py-3.5 transition hover:border-[#D97706]">
                    <div>
                        <p class="font-bold text-[#4A2C1D]">Manajemen Akun</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $stats['users_count'] ?? 0 }} akun aktif</p>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-black/10">Kelola</span>
                </a>

                <a href="{{ route('admin.nilai.index') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.08] bg-[#FAF8F5] px-4 py-3.5 transition hover:border-[#D97706]">
                    <div>
                        <p class="font-bold text-[#4A2C1D]">Koreksi Nilai</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $stats['locked_late_count'] ?? 0 }} form juri terkunci</p>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-red-700 ring-1 ring-red-200">Periksa</span>
                </a>

                <a href="{{ route('admin.pendaftaran.index') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.08] bg-[#FAF8F5] px-4 py-3.5 transition hover:border-[#D97706]">
                    <div>
                        <p class="font-bold text-[#4A2C1D]">Manajemen Pendaftaran</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Jadwal, template &amp; validasi berkas</p>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-black/10">Buka</span>
                </a>

                <a href="{{ route('admin.arsip.index') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.08] bg-[#FAF8F5] px-4 py-3.5 transition hover:border-[#D97706]">
                    <div>
                        <p class="font-bold text-[#4A2C1D]">Arsip &amp; Pemulihan</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $stats['trashed_count'] ?? 0 }} data tersimpan di arsip</p>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#B45309] ring-1 ring-amber-200">Lihat</span>
                </a>
            </div>
        </section>
    </div>

</div>
@endsection
