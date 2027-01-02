@extends('layouts.admin-it')

@section('title', 'Log Aktivitas Semua Role · Admin IT')
@section('page-heading', 'Log Aktivitas Semua Role')

@section('content')
<div x-data="adminLogViewer()" class="space-y-6 font-[Figtree]">

    {{-- HERO SERAGAM + RINGKASAN LOG LINTAS ROLE --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/15 pb-4 lg:flex-row lg:items-center lg:pb-5">
                <div>
                    <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">Log Aktivitas Sistem</h2>
                    <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">
                        Rekaman setiap aksi Admin IT, Kwarda, Panitia, Kwarcab, dan Dewan Juri beserta waktu WIB dan status.
                    </p>
                </div>

                <div class="relative w-full lg:w-72">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-amber-100/60"></i>
                    <input type="text" x-model="search" placeholder="Cari aktor, aktivitas, keterangan..." class="h-10 w-full rounded-xl border border-white/15 bg-[#2B170D]/80 pl-9 pr-3 text-xs font-medium text-white placeholder:text-amber-100/60 focus:border-[#F59E0B] focus:outline-none">
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-5">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-[#FCD34D]">Admin IT</p>
                    <p class="mt-1 font-display text-xl font-bold tabular-nums text-white">{{ $roleCounts['admin_it'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Kwarda</p>
                    <p class="mt-1 font-display text-xl font-bold tabular-nums text-white">{{ $roleCounts['kwarda'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-red-200">Panitia</p>
                    <p class="mt-1 font-display text-xl font-bold tabular-nums text-white">{{ $roleCounts['panitia'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-emerald-300">Kwarcab</p>
                    <p class="mt-1 font-display text-xl font-bold tabular-nums text-white">{{ $roleCounts['kwarcab'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-sky-200">Dewan Juri</p>
                    <p class="mt-1 font-display text-xl font-bold tabular-nums text-white">{{ $roleCounts['juri'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- TABEL LOG 3 TAB (UMUM, BERHASIL, ERROR) + FILTER ROLE --}}
    <section id="log-aktivitas" class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 lg:flex-row lg:items-center sm:px-6">
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-[#D8C9BA] bg-white p-1">
                <button
                    type="button"
                    @click="logTab = 'umum'"
                    class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-semibold transition"
                    :class="logTab === 'umum' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'"
                >
                    Umum ({{ $logsUmum->count() }})
                </button>
                <button
                    type="button"
                    @click="logTab = 'berhasil'"
                    class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-semibold transition"
                    :class="logTab === 'berhasil' ? 'bg-[#15803D] text-white' : 'text-slate-600 hover:text-[#15803D]'"
                >
                    Berhasil ({{ $logsBerhasil->count() }})
                </button>
                <button
                    type="button"
                    @click="logTab = 'error'"
                    class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-semibold transition"
                    :class="logTab === 'error' ? 'bg-[#B51F20] text-white' : 'text-slate-600 hover:text-[#B51F20]'"
                >
                    Error ({{ $logsError->count() }})
                </button>
            </div>

            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-[#D8C9BA] bg-white p-1 text-[11px]">
                <button type="button" @click="roleFilter = 'all'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition" :class="roleFilter === 'all' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Semua</button>
                <button type="button" @click="roleFilter = 'admin_it'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition" :class="roleFilter === 'admin_it' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Admin IT</button>
                <button type="button" @click="roleFilter = 'kwarda'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition" :class="roleFilter === 'kwarda' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Kwarda</button>
                <button type="button" @click="roleFilter = 'panitia'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition" :class="roleFilter === 'panitia' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Panitia</button>
                <button type="button" @click="roleFilter = 'kwarcab'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition" :class="roleFilter === 'kwarcab' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Kwarcab</button>
                <button type="button" @click="roleFilter = 'juri'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition" :class="roleFilter === 'juri' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Juri</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Tanggal &amp; Jam</th>
                        <th class="px-4 py-3">Aktor &amp; Peran</th>
                        <th class="px-4 py-3">Aktivitas &amp; Keterangan</th>
                        <th class="px-6 py-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE4]">
                    <template x-for="item in filteredLogs" :key="logTab + '-' + item.id">
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="whitespace-nowrap px-6 py-3.5 font-medium tabular-nums text-slate-600" x-text="item.time_label"></td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-[#2E1A0F]" x-text="item.user_name"></p>
                                <p class="text-[11px] text-slate-500" x-text="item.role_label"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-medium text-slate-700" x-text="item.description"></p>
                                <p class="mt-0.5 text-[11px] text-slate-400" x-text="'Kode Aksi: ' + item.action_label"></p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold"
                                    :class="item.status === 'error' ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200'"
                                    x-text="item.status === 'error' ? 'Error' : 'Berhasil'"
                                ></span>
                            </td>
                        </tr>
                    </template>
                    <template x-if="filteredLogs.length === 0">
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-xs font-medium text-slate-400">Tidak ada catatan aktivitas sesuai filter.</td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    <div class="sr-only" aria-hidden="true">
        @foreach ($logsUmum->take(5) as $row)
            <span>{{ $row['time_label'] }}</span>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminLogViewer() {
        return {
            logTab: 'umum',
            roleFilter: 'all',
            search: '',
            logsUmum: @json($logsUmum),
            logsBerhasil: @json($logsBerhasil),
            logsError: @json($logsError),

            get filteredLogs() {
                const source = this.logTab === 'berhasil'
                    ? this.logsBerhasil
                    : (this.logTab === 'error' ? this.logsError : this.logsUmum);

                const q = this.search.trim().toLowerCase();

                return source.filter((item) => {
                    if (this.roleFilter !== 'all' && item.role !== this.roleFilter) return false;
                    if (!q) return true;
                    return (item.user_name || '').toLowerCase().includes(q)
                        || (item.description || '').toLowerCase().includes(q)
                        || (item.action_label || '').toLowerCase().includes(q)
                        || (item.role_label || '').toLowerCase().includes(q);
                });
            }
        };
    }
</script>
@endpush
