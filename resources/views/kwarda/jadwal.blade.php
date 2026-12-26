@extends('layouts.dashboard')

@section('title', 'Manajemen Jadwal · Kwarda')
@section('page-heading', 'Manajemen Jadwal')

@section('content')
@php
    $canManageJadwal = auth()->user()?->hasKwardaPermission('kelola_jadwal') ?? false;
@endphp
<div x-data="kwardaJadwalManager()" x-init="init()" class="space-y-6">

    {{-- SESSION PERTAMA: BANNER & 4 STATISTIK JADWAL --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-4 sm:px-6 sm:py-5">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-display text-2xl font-bold tracking-tight text-white sm:text-[1.75rem]">Manajemen Jadwal &amp; Rundown</h2>
                    <p class="mt-0.5 text-xs font-medium text-amber-100/80">Kelola jadwal umum (H-1 s.d. Hari 4) serta jam pelaksanaan perlombaan berbasis waktu WIB.</p>
                </div>

                @if ($canManageJadwal)
                    <button
                        type="button"
                        @click="openCreateGeneral()"
                        class="inline-flex h-10 shrink-0 items-center gap-2 rounded-xl bg-[#F59E0B] px-5 text-xs font-semibold text-[#24130A] shadow-md transition hover:bg-[#FCD34D]"
                    >
                        <i data-lucide="plus" class="h-4 w-4"></i>
                        <span>Tambah Jadwal Umum</span>
                    </button>
                @endif
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 border-t border-white/10 pt-3.5 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                    <p class="text-[11px] font-medium text-amber-100/80">Hari Pelaksanaan</p>
                    <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">H-1 + 4 Hari</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                    <p class="text-[11px] font-medium text-amber-100/80">Jadwal Umum</p>
                    <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-[#FCD34D]">{{ $stats['general_count'] }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                    <p class="text-[11px] font-medium text-amber-100/80">Total Mata Lomba</p>
                    <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['competitions_count'] }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                    <p class="text-[11px] font-medium text-emerald-200">Lomba Selesai</p>
                    <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['completed_count'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5 KARTU KALENDER HARIAN MACOS (H-1 + HARI 1..4) --}}
    <div class="flex justify-center">
        <div class="grid w-full max-w-4xl grid-cols-2 gap-3 sm:grid-cols-5 sm:gap-3.5">
            <template x-for="day in scheduleDays" :key="'kjd-'+day.day_number">
                <button
                    type="button"
                    @click="selectedDay = day.day_number"
                    class="group flex flex-col items-center focus:outline-none"
                >
                    <div
                        class="w-full overflow-hidden rounded-[22px] border text-center transition-all duration-200"
                        :class="selectedDay === day.day_number
                            ? '-translate-y-1 border-[#F59E0B]/70 bg-gradient-to-b from-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_36px_-14px_rgba(59,33,20,0.48)] ring-2 ring-[#F59E0B]/30'
                            : 'border-black/[0.08] bg-white text-[#4A2C1D] shadow-xs hover:-translate-y-0.5 hover:border-[#D97706]/50 hover:shadow-md'"
                    >
                        <div
                            class="px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] transition"
                            :class="selectedDay === day.day_number ? 'bg-[#D97706] text-white' : 'bg-[#F3ECE4] text-[#7A523B]'"
                            x-text="day.day_badge"
                        ></div>

                        <div class="px-2 py-3.5">
                            <p class="text-3xl font-extrabold leading-none tracking-tight tabular-nums sm:text-[2rem]" x-text="day.day_of_month"></p>
                            <p
                                class="mt-1.5 text-xs font-bold leading-none sm:text-sm"
                                :class="selectedDay === day.day_number ? 'text-[#FCD34D]' : 'text-[#4A2C1D]'"
                                x-text="day.day_name"
                            ></p>
                        </div>
                    </div>

                    <span
                        class="mt-2 h-1 rounded-full transition-all duration-200"
                        :class="selectedDay === day.day_number ? 'w-10 bg-[#D97706]' : 'w-0 bg-transparent'"
                    ></span>
                </button>
            </template>
        </div>
    </div>

    {{-- TABEL JADWAL HARI TERPILIH (GABUNGAN UMUM + LOMBA) --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.16)]">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>

        <div class="flex flex-col justify-between gap-3 bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-6 py-4 text-white sm:flex-row sm:items-center">
            <div class="flex items-center gap-3.5">
                <div class="flex h-11 w-11 shrink-0 flex-col overflow-hidden rounded-xl border border-white/15 bg-white/10 text-center">
                    <span class="bg-[#D97706] py-0.5 text-[9px] font-bold uppercase leading-none tracking-[0.16em] text-white" x-text="activeDay?.short_month_upper"></span>
                    <span class="flex flex-1 items-center justify-center text-base font-extrabold leading-none tabular-nums text-white" x-text="activeDay?.day_of_month"></span>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white sm:text-lg" x-text="(activeDay?.day_label ? activeDay.day_label + ' · ' : '') + (activeDay?.full_date || '')"></h3>
                    <p class="text-[11px] font-medium text-amber-100/80" x-text="activeDay?.theme || ''"></p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold text-[#FCD34D]" x-text="(activeDay?.general_count || 0) + ' Umum · ' + (activeDay?.competitions_count || 0) + ' Lomba'"></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-black/[0.06] bg-[#FAF8F5] text-[10px] font-bold uppercase tracking-[0.15em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3.5">Waktu (WIB)</th>
                        <th class="px-4 py-3.5">Kegiatan / Mata Lomba</th>
                        <th class="px-4 py-3.5">Lokasi / Pos</th>
                        <th class="px-4 py-3.5">PIC / Jendela Nilai</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="item in (activeDay?.items || [])" :key="item.item_key">
                        <tr class="transition hover:bg-[#FAF8F5]/80">
                            <td class="px-6 py-3.5 text-sm font-bold tabular-nums text-[#4A2C1D]" x-text="item.start_time + ' – ' + item.end_time"></td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span
                                        class="rounded-md px-2 py-0.5 text-[10px] font-bold"
                                        :class="item.kind === 'umum' ? 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200/80' : 'bg-[#F5EFE9] text-[#4A2C1D]'"
                                        x-text="item.kind === 'umum' ? ('Umum · ' + item.category) : ('Lomba · ' + item.code)"
                                    ></span>
                                </div>
                                <p class="mt-0.5 text-sm font-bold text-[#1E293B]" x-text="item.name"></p>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-600" x-text="item.location_post"></td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-[#1E293B]">
                                <template x-if="item.kind === 'umum'">
                                    <div>
                                        <p x-text="item.pic_name || 'Belum ditetapkan'" :class="item.pic_name ? 'text-[#4A2C1D]' : 'text-[#B45309]'"></p>
                                        <p x-show="item.pic_phone" class="mt-0.5 text-[11px] font-medium tabular-nums text-slate-500" x-text="item.pic_phone"></p>
                                    </div>
                                </template>
                                <template x-if="item.kind === 'lomba'">
                                    <span class="tabular-nums" x-text="'+' + item.scoring_window_minutes + ' mnt (s.d. ' + item.window_end_time + ')'"></span>
                                </template>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="statusBadge(item.status)" x-text="statusLabel(item.status)"></span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                @if ($canManageJadwal)
                                    <div class="inline-flex items-center gap-1.5">
                                        <template x-if="item.kind === 'umum'">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button type="button" @click="openEditGeneral(item)" class="inline-flex h-8 items-center rounded-full bg-[#4A2C1D] px-3.5 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                                                    Ubah
                                                </button>
                                                <form
                                                    method="POST"
                                                    :action="'/kwarda/jadwal/umum/' + item.id"
                                                    @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Jadwal Umum?', text: 'Jadwal umum ' + item.code + ' akan dihapus dari rundown Kwarda dan halaman jadwal publik.' })"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </template>
                                        <template x-if="item.kind === 'lomba'">
                                            <button type="button" @click="openEditSchedule(item)" class="inline-flex h-8 items-center rounded-full bg-[#4A2C1D] px-4 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                                                Ubah Jadwal
                                            </button>
                                        </template>
                                    </div>
                                @else
                                    <span class="text-[11px] font-semibold text-slate-400">Hanya Lihat</span>
                                @endif
                            </td>
                        </tr>
                    </template>
                    <tr x-show="(activeDay?.items || []).length === 0" x-cloak>
                        <td colspan="6" class="px-6 py-10 text-center text-xs font-semibold text-slate-400">
                            Belum ada jadwal kegiatan pada hari ini.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL UBAH JADWAL LOMBA --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="modalOpen = false">
        <div @click.outside="modalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <div>
                    <p class="text-[11px] font-bold text-[#FCD34D]" x-text="form.code + ' · Pengaturan Waktu Lomba'"></p>
                    <h3 class="text-base font-bold" x-text="form.name"></h3>
                </div>
                <button type="button" @click="modalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form
                method="POST"
                :action="'/kwarda/jadwal/' + form.id"
                @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Perubahan Jadwal?', text: 'Perubahan jam lomba akan langsung tampil di Jadwal Publik dan memengaruhi jendela input nilai juri.' })"
                class="space-y-4 p-6 text-xs"
            >
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block font-bold text-slate-700">Hari Pelaksanaan</label>
                        <select name="day_number" x-model="form.day_number" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="1">Hari 1 (Minggu, 4 Apr)</option>
                            <option value="2">Hari 2 (Senin, 5 Apr)</option>
                            <option value="3">Hari 3 (Selasa, 6 Apr)</option>
                            <option value="4">Hari 4 (Rabu, 7 Apr)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Pos Lokasi</label>
                        <input name="location_post" x-model="form.location_post" required class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Jam Mulai</label>
                        <input type="time" name="start_time" x-model="form.start_time" required class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Jam Selesai</label>
                        <input type="time" name="end_time" x-model="form.end_time" required class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Jendela Input Nilai</label>
                        <select name="scoring_window_minutes" x-model="form.scoring_window_minutes" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="30">30 Menit</option>
                            <option value="45">45 Menit</option>
                            <option value="60">60 Menit</option>
                            <option value="90">90 Menit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Status</label>
                        <select name="status" x-model="form.status" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="terjadwal">Terjadwal</option>
                            <option value="berlangsung">Berlangsung</option>
                            <option value="input_nilai">Input Nilai</option>
                            <option value="selesai">Final (Selesai)</option>
                            <option value="eskalasi_telat">Terkunci (Telat)</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="modalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white hover:bg-[#3B2114]">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH / UBAH JADWAL UMUM --}}
    <div x-show="generalModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="generalModalOpen = false">
        <div @click.outside="generalModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <div>
                    <p class="text-[11px] font-bold text-[#FCD34D]" x-text="generalMode === 'create' ? 'Template Jambore / LT-IV' : (generalForm.code + ' · Ubah Jadwal Umum')"></p>
                    <h3 class="text-base font-bold" x-text="generalMode === 'create' ? 'Tambah Jadwal Umum' : generalForm.title"></h3>
                </div>
                <button type="button" @click="generalModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form
                method="POST"
                :action="generalMode === 'create' ? '{{ route('kwarda.jadwal.umum.store') }}' : ('/kwarda/jadwal/umum/' + generalForm.id)"
                @submit.prevent="lt4ConfirmSubmit($event, { title: generalMode === 'create' ? 'Tambahkan Jadwal Umum?' : 'Simpan Perubahan Jadwal Umum?', text: 'Perubahan langsung tersinkron ke Rundown Kwarda dan halaman Jadwal Publik.' })"
                class="space-y-4 p-6 text-xs"
            >
                @csrf
                <template x-if="generalMode === 'edit'">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700">Nama Kegiatan</label>
                        <input name="title" x-model="generalForm.title" required placeholder="Contoh: Malam Pentas Seni Kontingen" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Hari</label>
                        <select name="day_number" x-model="generalForm.day_number" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="0">H-1 (Sabtu, 3 Apr)</option>
                            <option value="1">Hari 1 (Minggu, 4 Apr)</option>
                            <option value="2">Hari 2 (Senin, 5 Apr)</option>
                            <option value="3">Hari 3 (Selasa, 6 Apr)</option>
                            <option value="4">Hari 4 (Rabu, 7 Apr)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Kategori</label>
                        <select name="category" x-model="generalForm.category" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            @foreach ($generalCategories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Jam Mulai</label>
                        <input type="time" name="start_time" x-model="generalForm.start_time" required class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Jam Selesai</label>
                        <input type="time" name="end_time" x-model="generalForm.end_time" required class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Lokasi / Pos</label>
                        <input name="location_post" x-model="generalForm.location_post" required placeholder="Lapangan Upacara Saree" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Status</label>
                        <select name="status" x-model="generalForm.status" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="terjadwal">Terjadwal</option>
                            <option value="berlangsung">Berlangsung</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Nama PIC</label>
                        <input name="pic_name" x-model="generalForm.pic_name" placeholder="Nama penanggung jawab" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">No. Telepon PIC</label>
                        <input name="pic_phone" x-model="generalForm.pic_phone" placeholder="08xx-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700">Keterangan Singkat</label>
                        <textarea name="description" x-model="generalForm.description" rows="2" placeholder="Catatan operasional tambahan (opsional)" class="mt-1.5 w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-3 font-semibold text-[#1E293B]"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="generalModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white hover:bg-[#3B2114]" x-text="generalMode === 'create' ? 'Tambah Jadwal' : 'Simpan Perubahan'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function kwardaJadwalManager() {
        return {
            scheduleDays: @json($scheduleDays),
            selectedDay: {{ (int) $initialDay }},
            editGeneralId: @json($editGeneralId),
            modalOpen: false,
            generalModalOpen: false,
            generalMode: 'create',
            form: {
                id: null,
                code: '',
                name: '',
                day_number: 1,
                location_post: '',
                start_time: '08:00',
                end_time: '10:00',
                scoring_window_minutes: 60,
                status: 'terjadwal',
            },
            generalForm: {
                id: null,
                code: '',
                title: '',
                day_number: 0,
                category: 'Protokoler',
                location_post: '',
                pic_name: '',
                pic_phone: '',
                start_time: '08:00',
                end_time: '10:00',
                status: 'terjadwal',
                description: '',
            },

            init() {
                if (this.editGeneralId) {
                    const target = (this.activeDay?.items || []).find((i) => i.kind === 'umum' && Number(i.id) === Number(this.editGeneralId));
                    if (target) {
                        this.openEditGeneral(target);
                    }
                }
            },

            get activeDay() {
                return this.scheduleDays.find((d) => Number(d.day_number) === Number(this.selectedDay)) || this.scheduleDays[0] || null;
            },

            openEditSchedule(item) {
                this.form = { ...item };
                this.modalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openCreateGeneral() {
                this.generalMode = 'create';
                this.generalForm = {
                    id: null,
                    code: '',
                    title: '',
                    day_number: this.selectedDay,
                    category: 'Protokoler',
                    location_post: '',
                    pic_name: '',
                    pic_phone: '',
                    start_time: '08:00',
                    end_time: '10:00',
                    status: 'terjadwal',
                    description: '',
                };
                this.generalModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openEditGeneral(item) {
                this.generalMode = 'edit';
                this.generalForm = {
                    id: item.id,
                    code: item.code,
                    title: item.name,
                    day_number: item.day_number,
                    category: item.category,
                    location_post: item.location_post,
                    pic_name: item.pic_name || '',
                    pic_phone: item.pic_phone || '',
                    start_time: item.start_time,
                    end_time: item.end_time,
                    status: item.status,
                    description: item.description || '',
                };
                this.generalModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            statusLabel(status) {
                return {
                    selesai: 'Selesai',
                    input_nilai: 'Input Nilai',
                    eskalasi_telat: 'Terkunci',
                    berlangsung: 'Berlangsung',
                    terjadwal: 'Terjadwal',
                }[status] || status;
            },

            statusBadge(status) {
                return {
                    selesai: 'bg-emerald-50 text-[#15803D]',
                    input_nilai: 'bg-amber-50 text-[#B45309]',
                    eskalasi_telat: 'bg-red-50 text-red-700',
                    berlangsung: 'bg-sky-50 text-sky-700',
                    terjadwal: 'bg-slate-100 text-slate-600',
                }[status] || 'bg-slate-100 text-slate-600';
            }
        };
    }
</script>
@endpush
