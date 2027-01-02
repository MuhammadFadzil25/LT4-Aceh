@extends('layouts.admin-it')

@section('title', 'Dashboard Admin IT')
@section('page-heading', 'Pusat Kendali Admin IT')

@section('content')
@php
    $allCompsCol = collect($allCompetitions ?? []);
    $hasRunning = $allCompsCol->contains(fn ($c) => ! empty($c['is_running_now']));
    $defaultLiveTab = $hasRunning ? 'berlangsung' : '4';
    $day4Comps = $allCompsCol->where('day_number', 4);
    $day4Total = $day4Comps->count();
    $day4Hidden = $day4Comps->where('is_embargoed', true)->count();
    $day4Live = $day4Total - $day4Hidden;
@endphp
<div class="space-y-6">

    {{-- SESSION 1: HERO ADMIN IT + 4 KPI + ROLE SWITCHER --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-5 sm:px-7 sm:py-6">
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
                    <a href="{{ route('admin.log.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        Buka Log Aktivitas
                    </a>
                    <a href="{{ route('admin.arsip.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-white/20 bg-white/10 px-4 text-xs font-semibold text-white transition hover:bg-white/20">
                        Arsip &amp; Pemulihan ({{ $stats['trashed_count'] ?? 0 }})
                    </a>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 p-4">
                    <p class="text-[11px] font-medium text-amber-100/80">Pengguna Aktif</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['users_count'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 p-4">
                    <p class="text-[11px] font-medium text-emerald-200">Regu Terverifikasi</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['verified_teams'] ?? 0 }} <span class="text-xs font-medium text-amber-100/70">/ 46</span></p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 p-4">
                    <p class="text-[11px] font-medium text-[#FCD34D]">Peserta &amp; Lomba</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['participants_count'] ?? 0 }} <span class="text-xs font-medium text-amber-100/70">/ {{ $stats['competitions_count'] ?? 0 }} Lomba</span></p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 p-4">
                    <p class="text-[11px] font-medium text-red-200">Juri Terkunci / Log Error</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['locked_late_count'] ?? 0 }} <span class="text-xs font-medium text-red-200/80">/ {{ $stats['logs_error_count'] ?? 0 }} err</span></p>
                </div>
            </div>

            {{-- Role Switcher terintegrasi di dalam Hero --}}
            <div class="mt-5 flex flex-col gap-2.5 border-t border-white/10 pt-4 sm:flex-row sm:flex-wrap sm:items-center">
                <span class="shrink-0 text-xs font-semibold text-amber-100/80">Beralih Tampilan Peran:</span>
                <div class="flex flex-wrap gap-2">
                    @foreach(['kwarda' => 'Kwarda Aceh', 'panitia' => 'Panitia LT-IV', 'kwarcab' => 'Kwarcab', 'juri' => 'Dewan Juri', 'reset' => 'Admin IT (Default)'] as $rKey => $rLabel)
                        <form method="POST" action="{{ route('dashboard.switch-role') }}">
                            @csrf
                            <input type="hidden" name="role" value="{{ $rKey }}">
                            <button
                                type="submit"
                                class="inline-flex h-8 cursor-pointer items-center rounded-lg border px-3.5 text-xs font-semibold transition {{ $rKey === 'reset' ? 'border-[#F59E0B]/40 bg-[#F59E0B]/15 text-[#FCD34D] hover:bg-[#F59E0B] hover:text-[#24130A]' : 'border-white/20 bg-white/10 text-white hover:bg-white/20' }}"
                            >
                                {{ $rLabel }}
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- SESSION 2: KUNCI PRATINJAU SITUS (LOCK PREVIEW) --}}
    <section x-data="{ showPreviewKey: false }" class="rounded-[24px] border border-[#E7DDD3] bg-white p-6 shadow-xs">
        <div class="flex flex-col justify-between gap-4 border-b border-[#EFE6DC] pb-4 sm:flex-row sm:items-center">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h3 class="font-display text-base font-bold text-[#4A2C1D]">Kunci Pratinjau Situs (Lock Preview)</h3>
                    @if ($previewLock['enabled'] ?? false)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-0.5 text-[11px] font-semibold text-[#B45309] ring-1 ring-amber-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>
                            Terkunci · Pratinjau Terbatas
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-0.5 text-[11px] font-semibold text-[#15803D] ring-1 ring-emerald-200">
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
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#15803D] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#166534]">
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
                        class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-3.5 pr-10 text-xs font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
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

            <button type="submit" class="inline-flex h-10 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl {{ ($previewLock['enabled'] ?? false) ? 'bg-[#4A2C1D] hover:bg-[#3B2114]' : 'bg-[#B51F20] hover:bg-[#991B1B]' }} px-5 text-xs font-semibold text-white shadow-xs transition">
                <i data-lucide="lock" class="h-4 w-4"></i>
                <span>{{ ($previewLock['enabled'] ?? false) ? 'Simpan Kata Sandi' : 'Aktifkan Kunci Pratinjau' }}</span>
            </button>
        </form>
    </section>

    {{-- SESSION 3: KENDALI TAYANG LIVE SCORE --}}
    <section
        x-data="{
            liveTab: @js($defaultLiveTab),
            allCompetitions: @js($allCompetitions ?? []),
            get filteredLiveComps() {
                if (this.liveTab === 'all') return this.allCompetitions;
                if (this.liveTab === 'berlangsung') return this.allCompetitions.filter((c) => !!c.is_running_now);
                return this.allCompetitions.filter((c) => Number(c.day_number) === Number(this.liveTab));
            },
            statusLabel(status) {
                return { selesai: 'Selesai', input_nilai: 'Menunggu Nilai', eskalasi_telat: 'Terkunci', berlangsung: 'Berlangsung', terjadwal: 'Terjadwal' }[status] || status;
            },
            statusBadge(status) {
                return {
                    selesai: 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                    input_nilai: 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
                    eskalasi_telat: 'bg-red-50 text-[#B51F20] ring-1 ring-red-200',
                    berlangsung: 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                    terjadwal: 'bg-slate-100 text-slate-600'
                }[status] || 'bg-slate-100 text-slate-600';
            }
        }"
        class="overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-xs"
    >
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="flex flex-col justify-between gap-4 border-b border-black/[0.06] bg-gradient-to-r from-[#FAF3EA] via-[#FFF9F2] to-white px-6 py-5 lg:flex-row lg:items-center">
            <div>
                <h3 class="font-display text-lg font-bold text-[#2E1A0F]">Kendali Tayang Live Score</h3>
                <p class="mt-1 text-xs font-medium text-[#6B5B4E]">
                    <strong class="text-sky-700">{{ $stats['running_count'] ?? 0 }} Berlangsung</strong>
                    &middot; <strong class="text-[#15803D]">{{ $stats['live_count'] ?? 0 }} Tayang Live</strong>
                    &middot; <strong class="text-[#B51F20]">{{ $stats['hidden_count'] ?? 0 }} Disembunyikan</strong>
                    <span class="hidden sm:inline"> &middot; Hari 4: {{ $day4Hidden }}/{{ $day4Total }} ditutup</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('live-score') }}" target="_blank" class="inline-flex h-10 items-center gap-1.5 rounded-full border border-[#DFD2C5] bg-white px-4 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                    <i data-lucide="tv" class="h-3.5 w-3.5"></i>
                    <span>Buka Layar Live Score</span>
                </a>

                <form method="POST" action="{{ route('admin.lomba.embargo_day') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Tutup Semua Live Score Hari 4?', text: 'Seluruh lomba Hari 4 akan disembunyikan dari Live Score publik hingga Anda membukanya kembali pada Malam Penutupan.', icon: 'warning', confirmText: 'Ya, Tutup Hari 4' })">
                    @csrf
                    <input type="hidden" name="day_number" value="4">
                    <input type="hidden" name="action" value="tutup">
                    <input type="hidden" name="redirect_to" value="dashboard">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-full bg-[#B51F20] px-4 text-xs font-semibold text-white shadow-sm transition hover:bg-[#8F1718]">
                        <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                        <span>Tutup Semua Hari 4</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.lomba.embargo_day') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Buka Semua Live Score Hari 4?', text: 'Seluruh hasil lomba Hari 4 yang sudah final akan langsung tampil di Live Score publik.', icon: 'question', confirmText: 'Ya, Buka Hari 4' })">
                    @csrf
                    <input type="hidden" name="day_number" value="4">
                    <input type="hidden" name="action" value="buka">
                    <input type="hidden" name="redirect_to" value="dashboard">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-full bg-[#15803D] px-4 text-xs font-semibold text-white shadow-sm transition hover:bg-[#166534]">
                        <i data-lucide="unlock" class="h-3.5 w-3.5"></i>
                        <span>Buka Semua Hari 4</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/[0.05] bg-[#FAF8F5] px-6 py-3">
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-[#E7DDD3] bg-[#EFE6DC]/70 p-1">
                <button type="button" @click="liveTab = 'berlangsung'" class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="liveTab === 'berlangsung' ? 'bg-sky-700 text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    <span class="h-1.5 w-1.5 rounded-full" :class="liveTab === 'berlangsung' ? 'bg-white animate-pulse' : 'bg-sky-500'"></span>
                    <span>Sedang Berlangsung ({{ $stats['running_count'] ?? 0 }})</span>
                </button>
                <button type="button" @click="liveTab = '4'" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="liveTab === '4' ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">Hari 4</button>
                <button type="button" @click="liveTab = '1'" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="liveTab === '1' ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">Hari 1</button>
                <button type="button" @click="liveTab = '2'" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="liveTab === '2' ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">Hari 2</button>
                <button type="button" @click="liveTab = '3'" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="liveTab === '3' ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">Hari 3</button>
                <button type="button" @click="liveTab = 'all'" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="liveTab === 'all' ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">Semua</button>
            </div>
            <span class="text-[11px] font-medium text-[#6B5B4E]" x-text="'Menampilkan ' + filteredLiveComps.length + ' mata lomba'"></span>
        </div>

        <div class="divide-y divide-black/[0.05]">
            <template x-for="comp in filteredLiveComps" :key="'dash-emb-' + comp.id">
                <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs transition hover:bg-[#FAF8F5]/70 lg:flex-row lg:items-center">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-md bg-[#FAF3EA] px-2 py-0.5 text-[11px] font-semibold tabular-nums text-[#4A2C1D]" x-text="comp.code"></span>
                            <p class="text-sm font-semibold text-[#1E293B]" x-text="comp.name"></p>
                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="statusBadge(comp.status)">
                                <span x-show="comp.status === 'berlangsung'" class="h-1.5 w-1.5 animate-pulse rounded-full bg-sky-500"></span>
                                <span x-text="statusLabel(comp.status)"></span>
                            </span>
                            <span
                                class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                :class="comp.is_embargoed ? 'bg-[#FEF2F2] text-[#B51F20] ring-1 ring-[#FECACA]' : 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200'"
                            >
                                <span x-text="comp.is_embargoed ? 'Disembunyikan' : 'Tayang Live'"></span>
                            </span>
                        </div>

                        <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-slate-500">
                            <span x-text="(comp.day_number && comp.start_time && comp.end_time ? 'Hari ' + comp.day_number + ' · ' + comp.start_time + '–' + comp.end_time + ' WIB' : (comp.day_number ? 'Hari ' + comp.day_number + ' · Jam menyusul' : 'Jadwal menyusul')) + ' · ' + (comp.location_post || 'Lokasi menyusul')"></span>
                            <span class="inline-flex items-center gap-2">
                                <span class="tabular-nums font-semibold text-[#4A2C1D]" x-text="comp.scored_teams_count + '/' + (comp.expected_inputs || 0) + ' input (' + (comp.completion_percent || 0) + '%)'"></span>
                                <span class="h-1.5 w-20 overflow-hidden rounded-full bg-[#EFE6DC]">
                                    <span class="block h-full rounded-full bg-[#15803D]" :style="'width: ' + (comp.completion_percent || 0) + '%'"></span>
                                </span>
                            </span>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <a :href="'{{ route('admin.nilai.index') }}?lomba=' + encodeURIComponent(comp.code)" class="inline-flex h-8 items-center rounded-full border border-[#DFD2C5] bg-white px-3.5 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                            Pantau Skor
                        </a>

                        <form :action="'/admin/lomba/' + comp.id + '/embargo'" method="POST">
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
                                <span x-text="comp.is_embargoed ? 'Tayangkan' : 'Sembunyikan'"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </template>

            <div x-show="filteredLiveComps.length === 0" x-cloak class="px-6 py-8 text-center text-xs text-slate-400">
                Belum ada mata lomba pada filter ini.
            </div>
        </div>
    </section>

</div>
@endsection
