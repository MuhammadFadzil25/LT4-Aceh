@extends('layouts.panitia')

@section('title', 'Manajemen Jadwal · Panitia')
@section('page-heading', 'Manajemen Jadwal')

@section('content')
@php
    $canManageJadwal = auth()->user()?->hasKwardaPermission('kelola_jadwal') ?? false;

    $allRows = [];
    foreach ($scheduleDays as $day) {
        $dayNum = (int) $day['day_number'];
        $dayLabel = $dayNum === 0 ? 'H-1' : 'Hari '.$dayNum;
        $shortDate = $day['short_date'] ?? $dayLabel;

        foreach ($day['items'] ?? [] as $item) {
            $allRows[] = [
                'row_key' => $item['item_key'],
                'kind' => $item['kind'],
                'id' => $item['id'],
                'code' => $item['code'],
                'name' => $item['name'],
                'day_number' => $dayNum,
                'day_label' => $dayLabel,
                'date_label' => $shortDate,
                'is_scheduled' => true,
                'start_time' => $item['start_time'] ?? '',
                'end_time' => $item['end_time'] ?? '',
                'location_post' => $item['location_post'] ?? '',
                'pic_name' => $item['pic_name'] ?? '',
                'pic_phone' => $item['pic_phone'] ?? '',
                'description' => $item['description'] ?? '',
                'status' => $item['status'] ?? 'terjadwal',
            ];
        }
    }

    foreach ($unscheduledCompetitions ?? [] as $uc) {
        $allRows[] = [
            'row_key' => 'lomba-unsched-'.$uc['id'],
            'kind' => 'lomba',
            'id' => $uc['id'],
            'code' => $uc['code'],
            'name' => $uc['name'],
            'day_number' => null,
            'day_label' => 'Belum diatur',
            'date_label' => 'Menyusul',
            'is_scheduled' => false,
            'start_time' => $uc['start_time'] ?? '08:00',
            'end_time' => $uc['end_time'] ?? '10:00',
            'location_post' => $uc['location_post'] ?? '',
            'pic_name' => $uc['pic_name'] ?? '',
            'pic_phone' => '',
            'description' => '',
            'status' => 'belum_jadwal',
        ];
    }

    $totalRows = count($allRows);
    $umumCount = collect($allRows)->where('kind', 'umum')->count();
    $lombaCount = collect($allRows)->where('kind', 'lomba')->count();
    $unscheduledCount = count($unscheduledCompetitions ?? []);
@endphp
<div x-data="panitiaJadwalManager()" x-init="init()" class="space-y-5">

    {{-- SECTION 1: HERO RINGKAS + TOMBOL + 4 KPI FILTER --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-4 sm:px-6 sm:py-5">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-display text-2xl font-bold tracking-tight text-white">Manajemen Jadwal</h2>
                    <p class="mt-0.5 text-xs font-medium text-amber-100/80">H-1 s.d. Hari 4 · Status otomatis sesuai waktu WIB.</p>
                </div>

                @if ($canManageJadwal)
                    <button
                        type="button"
                        @click="openCreateGeneral()"
                        class="inline-flex h-10 w-fit shrink-0 cursor-pointer items-center gap-1.5 rounded-xl bg-[#F59E0B] px-5 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]"
                    >
                        <span>+ Tambah Jadwal</span>
                    </button>
                @endif
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 border-t border-white/10 pt-3.5 lg:grid-cols-4">
                <button
                    type="button"
                    @click="dayFilter = 'semua'; kindFilter = 'semua'"
                    class="cursor-pointer rounded-2xl border px-3.5 py-2.5 text-left transition"
                    :class="dayFilter === 'semua' && kindFilter === 'semua' ? 'border-[#FCD34D] bg-white/[0.16]' : 'border-white/15 bg-white/[0.08] hover:bg-white/[0.12]'"
                >
                    <p class="text-[11px] font-medium text-amber-100/80">Semua Jadwal</p>
                    <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $totalRows }}</p>
                </button>
                <button
                    type="button"
                    @click="dayFilter = 'semua'; kindFilter = 'umum'"
                    class="cursor-pointer rounded-2xl border px-3.5 py-2.5 text-left transition"
                    :class="kindFilter === 'umum' ? 'border-[#FCD34D] bg-[#F59E0B]/20' : 'border-white/15 bg-white/[0.08] hover:bg-white/[0.12]'"
                >
                    <p class="text-[11px] font-medium text-amber-100/80">Jadwal Umum</p>
                    <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-[#FCD34D]">{{ $umumCount }}</p>
                </button>
                <button
                    type="button"
                    @click="dayFilter = 'semua'; kindFilter = 'lomba'"
                    class="cursor-pointer rounded-2xl border px-3.5 py-2.5 text-left transition"
                    :class="kindFilter === 'lomba' && dayFilter !== 'unscheduled' ? 'border-emerald-300 bg-emerald-500/20' : 'border-white/15 bg-white/[0.08] hover:bg-white/[0.12]'"
                >
                    <p class="text-[11px] font-medium text-emerald-200">Jadwal Lomba</p>
                    <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $lombaCount }}</p>
                </button>
                <button
                    type="button"
                    @click="dayFilter = 'unscheduled'; kindFilter = 'semua'"
                    class="cursor-pointer rounded-2xl border px-3.5 py-2.5 text-left transition"
                    :class="dayFilter === 'unscheduled' ? 'border-[#FCD34D] bg-[#F59E0B]/25' : 'border-white/15 bg-white/[0.08] hover:bg-white/[0.12]'"
                >
                    <p class="text-[11px] font-medium {{ $unscheduledCount > 0 ? 'text-[#FCD34D]' : 'text-amber-100/80' }}">Belum Dijadwalkan</p>
                    <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums {{ $unscheduledCount > 0 ? 'text-[#FCD34D]' : 'text-white' }}">{{ $unscheduledCount }}</p>
                </button>
            </div>
        </div>
    </section>

    {{-- SECTION 2: SATU TABEL JADWAL TERPADU (RINGKAS & LANGSUNG TO THE POINT) --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3.5 lg:flex-row lg:items-center lg:px-6">
            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex flex-wrap gap-1 rounded-xl border border-black/10 bg-white p-1">
                    <template x-for="tab in dayTabs" :key="'pjd-'+tab.key">
                        <button
                            type="button"
                            @click="dayFilter = tab.key"
                            class="cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition"
                            :class="dayFilter === tab.key ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'"
                            x-text="tab.label"
                        ></button>
                    </template>
                </div>

                <div class="inline-flex gap-1 rounded-xl border border-black/10 bg-white p-1">
                    <button type="button" @click="kindFilter = 'semua'" class="cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition" :class="kindFilter === 'semua' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Semua</button>
                    <button type="button" @click="kindFilter = 'umum'" class="cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition" :class="kindFilter === 'umum' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Umum</button>
                    <button type="button" @click="kindFilter = 'lomba'" class="cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-semibold transition" :class="kindFilter === 'lomba' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Lomba</button>
                </div>
            </div>

            <div class="relative w-full lg:w-64">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari kegiatan, lokasi, PIC..."
                    class="h-9 w-full rounded-xl border border-black/15 bg-white pl-8.5 pr-3 text-xs font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:outline-none"
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-5 py-3 sm:px-6">Waktu</th>
                        <th class="px-4 py-3">Kegiatan / Lomba</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">PIC</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right sm:px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="row in filteredRows" :key="row.row_key">
                        <tr class="transition hover:bg-[#FAF8F5]/80">
                            <td class="whitespace-nowrap px-5 py-3.5 sm:px-6">
                                <p class="font-semibold text-[#1E293B]" x-text="row.day_label"></p>
                                <p class="mt-0.5 tabular-nums text-[11px] text-slate-500" x-text="row.is_scheduled ? (row.start_time + '–' + row.end_time + ' WIB') : 'Jam belum diatur'"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span
                                        class="rounded-md px-2 py-0.5 text-[10px] font-semibold"
                                        :class="row.kind === 'umum' ? 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200/80' : 'bg-[#F5EFE9] text-[#4A2C1D]'"
                                        x-text="row.kind === 'umum' ? 'Umum' : 'Lomba ' + row.code"
                                    ></span>
                                    <p class="text-sm font-semibold text-[#1E293B]" x-text="row.name"></p>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600" x-text="row.location_post || 'Lokasi menyusul'"></td>
                            <td class="px-4 py-3.5">
                                <p class="font-medium" :class="row.pic_name ? 'text-[#4A2C1D]' : 'text-slate-400'" x-text="row.pic_name || '-'"></p>
                                <p x-show="row.pic_phone" class="mt-0.5 text-[11px] tabular-nums text-slate-500" x-text="row.pic_phone"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="statusBadge(row.status)" x-text="statusLabel(row.status)"></span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right sm:px-6">
                                @if ($canManageJadwal)
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="row.kind === 'umum' ? openEditGeneral(row) : openEditLomba(row)"
                                            class="inline-flex h-8 cursor-pointer items-center rounded-lg bg-[#4A2C1D] px-3.5 text-xs font-semibold text-[#FCD34D] transition hover:bg-[#3B2114]"
                                        >
                                            Ubah
                                        </button>
                                        <template x-if="row.kind === 'umum'">
                                            <form
                                                method="POST"
                                                :action="'/panitia/jadwal/umum/' + row.id"
                                                @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Jadwal?', text: 'Jadwal ' + row.name + ' akan dihapus dari rundown.' })"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex h-8 cursor-pointer items-center rounded-lg border border-red-200 bg-red-50 px-3 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white">
                                                    Hapus
                                                </button>
                                            </form>
                                        </template>
                                    </div>
                                @else
                                    <span class="text-[11px] font-medium text-slate-400">Lihat</span>
                                @endif
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredRows.length === 0" x-cloak>
                        <td colspan="6" class="px-6 py-10 text-center text-xs font-medium text-slate-400">
                            Belum ada jadwal sesuai filter.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL UBAH JADWAL LOMBA (1 HALAMAN SIMPEL) --}}
    <template x-teleport="body">
        <div x-show="lombaModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6" @click.self="lombaModalOpen = false" @keydown.escape.window="lombaModalOpen = false">
            <div role="dialog" aria-modal="true" class="flex w-full max-w-md flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]" x-text="'Lomba ' + lombaForm.code"></p>
                        <h3 class="truncate font-display text-lg font-bold tracking-tight text-[#3B2114]" x-text="lombaForm.name"></h3>
                    </div>
                    <button type="button" @click="lombaModalOpen = false" aria-label="Tutup modal jadwal lomba" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form
                    method="POST"
                    :action="'/panitia/jadwal/' + lombaForm.id"
                    @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Jadwal?', text: 'Perubahan jadwal lomba langsung aktif.' })"
                    class="space-y-4 p-5 text-xs sm:p-6"
                >
                    @csrf
                    @method('PATCH')

                    <div class="space-y-3 rounded-[20px] border border-[#E7DDD3] bg-white p-4">
                        <div>
                            <label class="block font-semibold text-slate-700">Hari Pelaksanaan</label>
                            <select name="day_number" x-model="lombaForm.day_number" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                <option value="1">Hari 1 (4 Apr)</option>
                                <option value="2">Hari 2 (5 Apr)</option>
                                <option value="3">Hari 3 (6 Apr)</option>
                                <option value="4">Hari 4 (7 Apr)</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700">Jam Mulai</label>
                                <input type="time" name="start_time" x-model="lombaForm.start_time" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700">Jam Selesai</label>
                                <input type="time" name="end_time" x-model="lombaForm.end_time" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Lokasi / Pos</label>
                            <input name="location_post" x-model="lombaForm.location_post" required placeholder="mis. Lapangan Utama" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="lombaModalOpen = false" class="inline-flex h-9.5 cursor-pointer items-center rounded-xl border border-[#D8C9BA] bg-white px-4 font-semibold text-slate-700">Batal</button>
                        <button type="submit" class="inline-flex h-9.5 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 font-semibold text-white hover:bg-[#3B2114]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- MODAL TAMBAH / UBAH JADWAL (1 HALAMAN SIMPEL) --}}
    <template x-teleport="body">
        <div x-show="generalModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6" @click.self="generalModalOpen = false" @keydown.escape.window="generalModalOpen = false">
            <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-2rem)] w-full max-w-md flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <h3 class="font-display text-lg font-bold tracking-tight text-[#3B2114]" x-text="generalMode === 'create' ? 'Tambah Jadwal' : 'Ubah Jadwal'"></h3>
                    <button type="button" @click="generalModalOpen = false" aria-label="Tutup modal jadwal" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form
                    method="POST"
                    :action="generalMode === 'create' ? '{{ route('panitia.jadwal.umum.store') }}' : ('/panitia/jadwal/umum/' + generalForm.id)"
                    @submit.prevent="lt4ConfirmSubmit($event, { title: generalMode === 'create' ? 'Tambah Jadwal?' : 'Simpan Jadwal?', text: 'Perubahan langsung tersinkron ke halaman Jadwal.' })"
                    class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 text-xs sm:p-6"
                >
                    @csrf
                    <template x-if="generalMode === 'edit'">
                        <input type="hidden" name="_method" value="PATCH">
                    </template>

                    <div class="space-y-3 rounded-[20px] border border-[#E7DDD3] bg-white p-4">
                        <div>
                            <label class="block font-semibold text-slate-700">Nama Kegiatan</label>
                            <input name="title" x-model="generalForm.title" required placeholder="mis. Apel Pagi & Pembukaan" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700">Hari</label>
                                <select name="day_number" x-model="generalForm.day_number" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                    <option value="0">H-1 (3 Apr)</option>
                                    <option value="1">Hari 1 (4 Apr)</option>
                                    <option value="2">Hari 2 (5 Apr)</option>
                                    <option value="3">Hari 3 (6 Apr)</option>
                                    <option value="4">Hari 4 (7 Apr)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700">Lokasi / Pos</label>
                                <input name="location_post" x-model="generalForm.location_post" required placeholder="Lapangan Utama" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700">Jam Mulai</label>
                                <input type="time" name="start_time" x-model="generalForm.start_time" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700">Jam Selesai</label>
                                <input type="time" name="end_time" x-model="generalForm.end_time" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700">PIC (Opsional)</label>
                                <input name="pic_name" x-model="generalForm.pic_name" placeholder="Nama PIC" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700">No. HP PIC</label>
                                <input name="pic_phone" x-model="generalForm.pic_phone" placeholder="08xx-xxxx-xxxx" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="generalModalOpen = false" class="inline-flex h-9.5 cursor-pointer items-center rounded-xl border border-[#D8C9BA] bg-white px-4 font-semibold text-slate-700">Batal</button>
                        <button type="submit" class="inline-flex h-9.5 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 font-semibold text-white hover:bg-[#3B2114]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
    function panitiaJadwalManager() {
        return {
            rows: @json($allRows),
            dayFilter: 'semua',
            kindFilter: 'semua',
            search: '',
            editGeneralId: @json($editGeneralId),
            dayTabs: [
                { key: 'semua', label: 'Semua' },
                { key: '0', label: 'H-1' },
                { key: '1', label: 'Hari 1' },
                { key: '2', label: 'Hari 2' },
                { key: '3', label: 'Hari 3' },
                { key: '4', label: 'Hari 4' },
                @if ($unscheduledCount > 0)
                    { key: 'unscheduled', label: 'Belum Dijadwalkan ({{ $unscheduledCount }})' },
                @endif
            ],
            lombaModalOpen: false,
            generalModalOpen: false,
            generalMode: 'create',
            lombaForm: { id: null, code: '', name: '', day_number: 1, location_post: '', start_time: '08:00', end_time: '10:00' },
            generalForm: { id: null, title: '', day_number: 0, location_post: '', pic_name: '', pic_phone: '', start_time: '08:00', end_time: '10:00' },

            init() {
                if (this.editGeneralId) {
                    const target = this.rows.find((r) => r.kind === 'umum' && Number(r.id) === Number(this.editGeneralId));
                    if (target) this.openEditGeneral(target);
                }
            },

            get filteredRows() {
                const q = this.search.trim().toLowerCase();
                return this.rows.filter((r) => {
                    if (this.dayFilter === 'unscheduled' && r.is_scheduled) return false;
                    if (!['semua', 'unscheduled'].includes(this.dayFilter) && String(r.day_number) !== this.dayFilter) return false;
                    if (this.kindFilter !== 'semua' && r.kind !== this.kindFilter) return false;
                    if (!q) return true;
                    return (r.name || '').toLowerCase().includes(q)
                        || (r.code || '').toLowerCase().includes(q)
                        || (r.location_post || '').toLowerCase().includes(q)
                        || (r.pic_name || '').toLowerCase().includes(q);
                });
            },

            openEditLomba(row) {
                this.lombaForm = {
                    id: row.id,
                    code: row.code || '',
                    name: row.name || '',
                    day_number: row.day_number ?? 1,
                    location_post: row.location_post || '',
                    start_time: row.start_time || '08:00',
                    end_time: row.end_time || '10:00',
                };
                this.lombaModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openCreateGeneral() {
                this.generalMode = 'create';
                this.generalForm = {
                    id: null,
                    title: '',
                    day_number: ['0', '1', '2', '3', '4'].includes(this.dayFilter) ? Number(this.dayFilter) : 0,
                    location_post: '',
                    pic_name: '',
                    pic_phone: '',
                    start_time: '08:00',
                    end_time: '10:00',
                };
                this.generalModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openEditGeneral(row) {
                this.generalMode = 'edit';
                this.generalForm = {
                    id: row.id,
                    title: row.name || '',
                    day_number: row.day_number ?? 0,
                    location_post: row.location_post || '',
                    pic_name: row.pic_name || '',
                    pic_phone: row.pic_phone || '',
                    start_time: row.start_time || '08:00',
                    end_time: row.end_time || '10:00',
                };
                this.generalModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            statusLabel(status) {
                return { selesai: 'Selesai', input_nilai: 'Menunggu Nilai', eskalasi_telat: 'Terkunci', berlangsung: 'Berlangsung', terjadwal: 'Terjadwal', belum_jadwal: 'Belum Diatur' }[status] || status;
            },

            statusBadge(status) {
                return { selesai: 'bg-emerald-50 text-[#15803D]', input_nilai: 'bg-amber-50 text-[#B45309]', eskalasi_telat: 'bg-red-50 text-red-700', berlangsung: 'bg-sky-50 text-sky-700', terjadwal: 'bg-slate-100 text-slate-600', belum_jadwal: 'bg-amber-50 text-[#B45309]' }[status] || 'bg-slate-100 text-slate-600';
            }
        };
    }
</script>
@endpush
