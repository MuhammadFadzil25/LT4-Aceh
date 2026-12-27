@extends('layouts.dashboard')

@section('title', 'Administrasi Pendaftaran · Panitia')
@section('page-heading', 'Administrasi Pendaftaran')

@section('content')
<div x-data="kwardaAdminKwarcabs()" class="space-y-6">

    {{-- HERO TERINTEGRASI + 4 KPI FILTER --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-4 sm:px-6 sm:py-5">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <h2 class="font-display text-2xl font-bold text-white sm:text-[1.75rem]">
                    Administrasi Kontingen LT-IV Aceh
                </h2>
                <p class="mt-0.5 text-xs font-normal text-amber-100/80">
                    Seluruh 23 Kwarcab tetap mengikuti LT-IV. Ketidaksesuaian berkas hanya berlaku pada siswa dan diganti dengan cadangan.
                </p>
            </div>

            <a href="{{ route('panitia.administrasi.export') }}" class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                Unduh Rekapan
            </a>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2.5 border-t border-white/10 pt-3.5 lg:grid-cols-4">
            <button
                type="button"
                @click="statusFilter = 'semua'"
                class="cursor-pointer rounded-2xl border px-3.5 py-2.5 text-left backdrop-blur-md transition"
                :class="statusFilter === 'semua' ? 'border-[#F59E0B] bg-white/[0.16]' : 'border-white/15 bg-white/[0.08] hover:border-[#F59E0B]/50 hover:bg-white/[0.12]'"
            >
                <p class="text-[11px] font-medium text-amber-100/80">Total Kwarcab</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $summary['total_kwarcab'] }}</p>
                <p class="mt-0.5 text-[11px] font-normal text-amber-100/70">{{ $summary['belum_submit'] }} sedang melengkapi</p>
            </button>

            <button
                type="button"
                @click="statusFilter = 'is_proses_verifikasi'"
                class="cursor-pointer rounded-2xl border px-3.5 py-2.5 text-left backdrop-blur-md transition"
                :class="statusFilter === 'is_proses_verifikasi' ? 'border-[#F59E0B] bg-amber-500/25' : 'border-white/15 bg-white/[0.08] hover:border-[#F59E0B]/50 hover:bg-white/[0.12]'"
            >
                <p class="text-[11px] font-medium text-[#FCD34D]">Proses Verifikasi</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-[#FCD34D]">{{ $summary['proses_verifikasi'] }}</p>
                <p class="mt-0.5 text-[11px] font-normal text-amber-100/75">{{ $summary['sudah_submit'] }} Kwarcab sudah submit</p>
            </button>

            <button
                type="button"
                @click="statusFilter = 'is_lolos_administrasi'"
                class="cursor-pointer rounded-2xl border px-3.5 py-2.5 text-left backdrop-blur-md transition"
                :class="statusFilter === 'is_lolos_administrasi' ? 'border-sky-300 bg-sky-500/25' : 'border-white/15 bg-white/[0.08] hover:border-sky-300/60 hover:bg-white/[0.12]'"
            >
                <p class="text-[11px] font-medium text-sky-200">Lolos Administrasi</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $summary['lolos_administrasi'] }}</p>
                <p class="mt-0.5 text-[11px] font-normal text-sky-100/80">Siap daftar ulang lapangan</p>
            </button>

            <button
                type="button"
                @click="statusFilter = 'is_lolos_lapangan'"
                class="cursor-pointer rounded-2xl border px-3.5 py-2.5 text-left backdrop-blur-md transition"
                :class="statusFilter === 'is_lolos_lapangan' ? 'border-emerald-300 bg-emerald-500/25' : 'border-white/15 bg-white/[0.08] hover:border-emerald-300/60 hover:bg-white/[0.12]'"
            >
                <p class="text-[11px] font-medium text-emerald-200">Lolos Administrasi Lapangan</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $summary['lolos_lapangan'] }}</p>
                <p class="mt-0.5 text-[11px] font-normal text-emerald-100/80">Berkas fisik sah di Saree</p>
            </button>
        </div>
        </div>
    </section>

    {{-- TABEL UTAMA 23 KWARCAB --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3.5 sm:px-6 lg:flex-row lg:items-center">
            <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base">Daftar Kwarcab Se-Aceh</h3>

            <div class="flex flex-wrap items-center gap-2">
                <div class="relative w-full sm:w-56">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Cari Kwarcab atau sekolah..."
                        class="h-9 w-full rounded-xl border border-black/10 bg-white pl-8.5 pr-3 text-xs font-semibold text-[#1E293B] placeholder:text-slate-400 focus:border-[#D97706] focus:outline-none"
                    >
                </div>

                <div class="inline-flex rounded-xl border border-black/10 bg-white p-0.5 text-[11px]">
                    <button type="button" @click="regionFilter = 'semua'" class="rounded-lg px-2.5 py-1 font-bold transition" :class="regionFilter === 'semua' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'">Semua</button>
                    <button type="button" @click="regionFilter = 'kota'" class="rounded-lg px-2.5 py-1 font-bold transition" :class="regionFilter === 'kota' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'">Kota</button>
                    <button type="button" @click="regionFilter = 'kabupaten'" class="rounded-lg px-2.5 py-1 font-bold transition" :class="regionFilter === 'kabupaten' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'">Kabupaten</button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-5 py-3">Kwarcab</th>
                        <th class="px-4 py-3">Pengiriman</th>
                        <th class="px-4 py-3">Status Administrasi</th>
                        <th class="px-4 py-3">Catatan Peserta</th>
                        <th class="px-4 py-3">Kapling &amp; Kit</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="kw in filteredKwarcabs" :key="'kw-'+kw.id">
                        <tr class="transition hover:bg-[#FAF8F5]/80">
                            <td class="px-5 py-3">
                                <p class="text-sm font-bold text-[#1E293B]" x-text="kw.kwarcab_title"></p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500" x-text="kw.participants_count + ' peserta aktif'"></p>
                            </td>

                            <td class="px-4 py-3">
                                <p class="font-bold" :class="kw.sudah_submit ? 'text-[#15803D]' : 'text-slate-600'" x-text="kw.sudah_submit ? 'Sudah Submit' : 'Sedang Melengkapi'"></p>
                                <p x-show="kw.submitted_at_label" class="mt-0.5 text-[11px] text-slate-500" x-text="kw.submitted_at_label"></p>
                            </td>

                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-bold" :class="kw.status_ui.badge">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="kw.status_ui.dot"></span>
                                    <span x-text="kw.status_ui.label"></span>
                                </span>
                                <p class="mt-1 text-[11px] font-medium text-slate-500" x-text="kw.verification_admin ? 'Verifikator: ' + kw.verification_admin : 'Belum diperiksa'"></p>
                            </td>

                            <td class="px-4 py-3">
                                <p class="text-[11px]" :class="kw.participant_note_tone" x-text="kw.participant_note"></p>
                                <p x-show="kw.uploaded_docs > 0" class="mt-0.5 text-[11px] tabular-nums text-slate-500" x-text="kw.checked_docs + '/' + kw.uploaded_docs + ' berkas dicek'"></p>
                            </td>

                            <td class="px-4 py-3">
                                <p class="font-bold text-[#4A2C1D]" x-text="kw.camp_plot_label"></p>
                                <p class="mt-0.5 text-[11px] font-medium" :class="kw.kit_delivered ? 'text-[#15803D]' : 'text-slate-500'" x-text="'Kit: ' + kw.kit_status_label"></p>
                            </td>

                            <td class="px-5 py-3 text-right">
                                <a :href="kw.detail_url" class="inline-flex h-8 items-center rounded-lg bg-[#4A2C1D] px-3.5 text-xs font-bold text-[#FCD34D] transition hover:bg-[#3B2114]">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <div x-show="filteredKwarcabs.length === 0" x-cloak class="px-6 py-10 text-center text-xs font-semibold text-slate-500">
                Tidak ada Kwarcab yang sesuai filter pencarian.
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function kwardaAdminKwarcabs() {
        return {
            kwarcabs: @json($kwarcabRows),
            search: '',
            statusFilter: 'semua',
            regionFilter: 'semua',

            get filteredKwarcabs() {
                return this.kwarcabs.filter((kw) => {
                    if (this.statusFilter !== 'semua' && !kw[this.statusFilter]) return false;
                    if (this.regionFilter !== 'semua' && kw.region_type !== this.regionFilter) return false;
                    if (this.search.trim() !== '') {
                        const q = this.search.toLowerCase();
                        return kw.clean_name.toLowerCase().includes(q)
                            || kw.kwarcab_title.toLowerCase().includes(q)
                            || kw.official_name.toLowerCase().includes(q)
                            || kw.putra_school.toLowerCase().includes(q)
                            || kw.putri_school.toLowerCase().includes(q);
                    }
                    return true;
                });
            }
        };
    }
</script>
@endpush
