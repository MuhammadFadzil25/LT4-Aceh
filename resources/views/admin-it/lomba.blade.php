@extends('layouts.dashboard')

@section('title', 'Manajemen Lomba & PIC · Admin IT')
@section('page-heading', 'Manajemen Lomba, PIC & Dewan Juri')

@section('content')
<div x-data="adminLombaManager()" class="space-y-6">

    {{-- SESSION 1: BANNER MANAJEMEN 32 LOMBA --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="trophy" class="h-3.5 w-3.5"></i>
                    <span>Kendali Penuh 32 Lomba, PIC, Rubrik &amp; Juri · Admin IT</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white">Manajemen 32 Mata Lomba &amp; PIC</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/85">
                    Tambah atau arsipkan mata lomba, tetapkan PIC lomba, kelola indikator rubrik penilaian, dan atur susunan Dewan Juri (3–5 juri per lomba).
                </p>
            </div>

            <button type="button" @click="openCreateLomba()" class="inline-flex h-10 w-fit shrink-0 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                Tambah Mata Lomba
            </button>
        </div>
    </section>

    {{-- TABEL 32 MATA LOMBA & PIC --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-black/10 bg-white p-1">
                <template x-for="d in [0,1,2,3,4]" :key="'ald-'+d">
                    <button type="button" @click="dayFilter = d" class="rounded-lg px-3 py-1 text-[11px] font-bold transition" :class="dayFilter === d ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'" x-text="d === 0 ? 'Semua' : 'Hari ' + d"></button>
                </template>
            </div>
            <input type="text" x-model="search" placeholder="Cari kode, lomba, lokasi, PIC..." class="h-9 w-full rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B] sm:w-64">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Mata Lomba</th>
                        <th class="px-4 py-3">Lokasi &amp; Waktu</th>
                        <th class="px-4 py-3">PIC Lomba</th>
                        <th class="px-4 py-3">Rubrik</th>
                        <th class="px-4 py-3">Dewan Juri</th>
                        <th class="px-4 py-3">Status &amp; Progres</th>
                        <th class="px-6 py-3 text-right">Aksi Admin IT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="c in filteredCompetitions" :key="'ac-'+c.id">
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5">
                                <p class="text-sm font-bold text-[#1E293B]" x-text="c.code + ' — ' + c.name"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-bold tabular-nums text-[#1E293B]" x-text="c.date_label + ' · ' + c.start_time + '–' + c.end_time + ' WIB'"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="c.location_post"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-[#4A2C1D]" x-text="c.pic_name || 'Belum ditentukan'"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="c.pic_phone || '-'"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <button type="button" @click="openRubricModal(c)" class="rounded-full border border-black/15 bg-white px-3 py-1 font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]" x-text="c.criteria.length + ' Indikator'"></button>
                            </td>
                            <td class="px-4 py-3.5">
                                <button type="button" @click="openJudgesModal(c)" class="rounded-full border border-black/15 bg-white px-3 py-1 font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]" x-text="c.judges.length + ' Juri'"></button>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold" :class="statusBadge(c.status)" x-text="statusLabel(c.status)"></span>
                                <p class="mt-1 text-[11px] tabular-nums text-slate-500" x-text="c.scored_teams_count + ' skor final'"></p>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a :href="'/cetak/lomba/' + c.id + '/form-juri?skema=rekap'" target="_blank" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]">Form Juri</a>
                                    <button type="button" @click="openEditLomba(c)" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Edit</button>
                                    <form method="POST" :action="'/admin/lomba/' + c.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Lomba?', text: 'Mata lomba ' + c.code + ' dipindahkan ke Arsip & Pemulihan.', confirmText: 'Ya, Arsipkan' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL TAMBAH / EDIT LOMBA --}}
    <div x-show="lombaModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="lombaModalOpen = false">
        <div @click.outside="lombaModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="lombaEditMode ? 'Edit Mata Lomba' : 'Tambah Mata Lomba'"></h3>
                <button type="button" @click="lombaModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="lombaEditMode ? '/admin/lomba/' + lombaForm.id : '{{ route('admin.lomba.store') }}'" @submit.prevent="lt4ConfirmSubmit($event, { title: lombaEditMode ? 'Simpan Perubahan Lomba?' : 'Tambah Lomba Baru?', text: 'Perubahan langsung berlaku.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                <template x-if="lombaEditMode"><input type="hidden" name="_method" value="PUT"></template>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Kode</label>
                        <input name="code" x-model="lombaForm.code" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div class="col-span-2">
                        <label class="block font-bold text-slate-700">Nama Mata Lomba</label>
                        <input name="name" x-model="lombaForm.name" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">PIC Lomba (Ketua Lomba)</label>
                        <input name="pic_name" x-model="lombaForm.pic_name" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">No. HP PIC</label>
                        <input name="pic_phone" x-model="lombaForm.pic_phone" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Hari</label>
                        <select name="day_number" x-model="lombaForm.day_number" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="1">Hari 1 (4 Apr)</option>
                            <option value="2">Hari 2 (5 Apr)</option>
                            <option value="3">Hari 3 (6 Apr)</option>
                            <option value="4">Hari 4 (7 Apr)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Mulai</label>
                        <input type="time" name="start_time" x-model="lombaForm.start_time" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Selesai</label>
                        <input type="time" name="end_time" x-model="lombaForm.end_time" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3" :class="lombaEditMode ? 'sm:grid-cols-2' : ''">
                    <div>
                        <label class="block font-bold text-slate-700">Pos Lokasi</label>
                        <input name="location_post" x-model="lombaForm.location_post" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <template x-if="lombaEditMode">
                        <div>
                            <label class="block font-bold text-slate-700">Status</label>
                            <select name="status" x-model="lombaForm.status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <option value="terjadwal">Terjadwal</option>
                                <option value="berlangsung">Berlangsung</option>
                                <option value="input_nilai">Input Nilai</option>
                                <option value="selesai">Final</option>
                                <option value="eskalasi_telat">Terkunci (Telat)</option>
                            </select>
                        </div>
                    </template>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="lombaModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL RUBRIK --}}
    <div x-show="rubricModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="rubricModalOpen = false">
        <template x-if="activeComp">
            <div @click.outside="rubricModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <h3 class="text-base font-bold" x-text="activeComp.code + ' · Rubrik Penilaian'"></h3>
                    <button type="button" @click="rubricModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
                </div>
                <div class="space-y-4 p-6 text-xs">
                    <div class="divide-y divide-black/[0.06] overflow-hidden rounded-2xl border border-black/[0.07]">
                        <template x-for="crit in activeComp.criteria" :key="'acr-'+crit.id">
                            <div class="flex items-center justify-between gap-3 px-4 py-3">
                                <div>
                                    <p class="font-bold text-[#1E293B]" x-text="crit.name"></p>
                                    <p class="text-[11px] text-slate-500" x-text="crit.min_score + '–' + crit.max_score + ' · Bobot ' + crit.weight_percent + '%'"></p>
                                </div>
                                <form method="POST" :action="'/admin/lomba/' + activeComp.id + '/rubrik/' + crit.id">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-red-200 bg-red-50 px-3 py-1 font-bold text-red-700">Hapus</button>
                                </form>
                            </div>
                        </template>
                    </div>
                    <form method="POST" :action="'/admin/lomba/' + activeComp.id + '/rubrik'" class="space-y-2.5 rounded-2xl border border-black/[0.08] bg-[#FAF8F5] p-4">
                        @csrf
                        <input name="name" required placeholder="Tambah indikator..." class="h-9 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold">
                        <div class="grid grid-cols-4 gap-2">
                            <input type="number" name="min_score" value="60" min="0" max="99" required class="h-9 rounded-xl border border-black/15 bg-white px-3 font-semibold">
                            <input type="number" name="max_score" value="100" min="1" max="100" required class="h-9 rounded-xl border border-black/15 bg-white px-3 font-semibold">
                            <input type="number" name="weight_percent" value="25" min="1" max="100" required class="h-9 rounded-xl border border-black/15 bg-white px-3 font-semibold">
                            <button type="submit" class="h-9 rounded-xl bg-[#4A2C1D] font-bold text-white">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>

    {{-- MODAL ATUR DEWAN JURI --}}
    <div x-show="judgesModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="judgesModalOpen = false">
        <template x-if="activeComp">
            <div @click.outside="judgesModalOpen = false" class="w-full max-w-md overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <h3 class="text-base font-bold" x-text="'Dewan Juri · ' + activeComp.code"></h3>
                    <button type="button" @click="judgesModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
                </div>
                <form method="POST" :action="'/admin/lomba/' + activeComp.id + '/juri'" class="space-y-4 p-6 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700">Jumlah Juri (3–5)</label>
                        <select x-model.number="judgeSlotsCount" @change="resizeJudgeSlots()" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold">
                            <option value="3">3 Dewan Juri</option>
                            <option value="4">4 Dewan Juri</option>
                            <option value="5">5 Dewan Juri</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(uid, idx) in selectedJudgeIds" :key="'ajm-'+idx">
                            <div class="flex items-center gap-2">
                                <span class="w-14 shrink-0 font-bold text-[#4A2C1D]" x-text="'Juri ' + (idx + 1)"></span>
                                <select name="judge_user_ids[]" x-model="selectedJudgeIds[idx]" class="h-10 flex-1 rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold">
                                    <option value="">-- Pilih Juri --</option>
                                    <template x-for="j in availableJudgesForComp" :key="'ajo-'+idx+'-'+j.id">
                                        <option :value="j.id" x-text="j.name + (j.assigned_competitions_summary ? ' (' + j.assigned_competitions_summary + ')' : ' (Tersedia)')"></option>
                                    </template>
                                </select>
                            </div>
                        </template>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="judgesModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                        <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Juri</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminLombaManager() {
        const allJudges = @json($judges);

        return {
            competitions: @json($competitions),
            dayFilter: 0,
            search: '',

            lombaModalOpen: false,
            lombaEditMode: false,
            lombaForm: { id: null, code: '', name: '', day_number: 1, location_post: '', pic_name: '', pic_phone: '', start_time: '08:00', end_time: '10:00', status: 'terjadwal' },

            rubricModalOpen: false,
            judgesModalOpen: false,
            activeComp: null,
            judgeSlotsCount: 3,
            selectedJudgeIds: [],

            get filteredCompetitions() {
                const q = this.search.trim().toLowerCase();
                return this.competitions.filter((c) => {
                    if (this.dayFilter !== 0 && c.day_number !== this.dayFilter) return false;
                    if (!q) return true;
                    return c.code.toLowerCase().includes(q)
                        || c.name.toLowerCase().includes(q)
                        || c.location_post.toLowerCase().includes(q)
                        || (c.pic_name || '').toLowerCase().includes(q);
                });
            },

            openCreateLomba() {
                this.lombaEditMode = false;
                this.lombaForm = { id: null, code: '', name: '', day_number: 1, location_post: '', pic_name: '', pic_phone: '', start_time: '08:00', end_time: '10:00', status: 'terjadwal' };
                this.lombaModalOpen = true;
            },

            openEditLomba(c) {
                this.lombaEditMode = true;
                this.lombaForm = { ...c, pic_name: c.pic_name || '', pic_phone: c.pic_phone || '' };
                this.lombaModalOpen = true;
            },

            openRubricModal(c) {
                this.activeComp = c;
                this.rubricModalOpen = true;
            },

            openJudgesModal(c) {
                this.activeComp = c;
                const existingIds = (c.judges || []).map((j) => j.user_id);
                this.judgeSlotsCount = Math.max(3, Math.min(5, existingIds.length || 3));
                this.selectedJudgeIds = existingIds.slice(0, this.judgeSlotsCount);
                this.resizeJudgeSlots();
                this.judgesModalOpen = true;
            },

            get availableJudgesForComp() {
                if (!this.activeComp) return [];
                return allJudges;
            },

            resizeJudgeSlots() {
                const pool = this.availableJudgesForComp;
                while (this.selectedJudgeIds.length < this.judgeSlotsCount) {
                    const fallback = pool.find((j) => !this.selectedJudgeIds.includes(j.id));
                    this.selectedJudgeIds.push(fallback ? fallback.id : '');
                }
                if (this.selectedJudgeIds.length > this.judgeSlotsCount) {
                    this.selectedJudgeIds = this.selectedJudgeIds.slice(0, this.judgeSlotsCount);
                }
            },

            statusLabel(status) {
                return { selesai: 'Final', input_nilai: 'Input Nilai', eskalasi_telat: 'Terkunci', berlangsung: 'Berlangsung', terjadwal: 'Terjadwal' }[status] || status;
            },

            statusBadge(status) {
                return { selesai: 'bg-emerald-50 text-[#15803D]', input_nilai: 'bg-amber-50 text-[#B45309]', eskalasi_telat: 'bg-red-50 text-red-700', berlangsung: 'bg-sky-50 text-sky-700', terjadwal: 'bg-slate-100 text-slate-600' }[status] || 'bg-slate-100 text-slate-600';
            }
        };
    }
</script>
@endpush
