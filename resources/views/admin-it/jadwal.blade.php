@extends('layouts.dashboard')

@section('title', 'Manajemen Jadwal & Embargo · Admin IT')
@section('page-heading', 'Manajemen Jadwal & Embargo Live Score')

@section('content')
<div x-data="adminJadwalManager()" class="space-y-6">

    {{-- SESSION 1: BANNER MANAJEMEN JADWAL --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="calendar-clock" class="h-3.5 w-3.5"></i>
                    <span>Kendali Jadwal &amp; Tayangan Publik · Admin IT</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white">Manajemen Jadwal H-1 s.d. Hari 4 &amp; Embargo Skor</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/85">
                    Kelola jadwal umum (administrasi, masuk camp, upacara, pentas seni) serta jam lomba, lokasi pos, dan embargo Live Score secara instan.
                </p>
            </div>
            <button
                type="button"
                @click="openCreateGeneral()"
                class="inline-flex h-10 shrink-0 items-center gap-2 rounded-xl bg-[#F59E0B] px-5 text-xs font-bold text-[#24130A] shadow-md transition hover:bg-[#FCD34D]"
            >
                <i data-lucide="plus" class="h-4 w-4"></i>
                <span>Tambah Jadwal Umum</span>
            </button>
        </div>
    </section>

    {{-- JADWAL UMUM (H-1 S.D. HARI 4) --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
            <div class="flex flex-wrap items-center gap-3">
                <h3 class="text-sm font-extrabold text-[#4A2C1D]">Jadwal Umum (Template Jambore)</h3>
                <div class="inline-flex flex-wrap gap-1 rounded-xl border border-black/10 bg-white p-1">
                    <template x-for="tab in generalDayTabs" :key="'agd-'+tab.key">
                        <button type="button" @click="generalDayFilter = tab.key" class="rounded-lg px-2.5 py-1 text-[11px] font-bold transition" :class="generalDayFilter === tab.key ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'" x-text="tab.label"></button>
                    </template>
                </div>
            </div>
            <input type="text" x-model="generalSearch" placeholder="Cari kode, kegiatan, PIC, lokasi..." class="h-9 w-full rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B] sm:w-64">
        </div>

        <div class="divide-y divide-black/[0.05]">
            <template x-for="g in filteredGeneralSchedules" :key="'agw-'+g.id">
                <div class="flex flex-col justify-between gap-3 px-6 py-3.5 text-xs sm:flex-row sm:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-[#B45309] ring-1 ring-amber-200/80" x-text="g.code + ' · ' + g.category"></span>
                            <p class="text-sm font-bold text-[#1E293B]" x-text="g.title"></p>
                        </div>
                        <p class="mt-0.5 text-[11px] text-slate-500" x-text="g.day_label + ' (' + g.date_label + ') · ' + g.start_time + '–' + g.end_time + ' WIB · ' + g.location_post + (g.pic_name ? ' · PIC: ' + g.pic_name : '')"></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="openEditGeneral(g)" class="inline-flex h-8 items-center rounded-full bg-[#4A2C1D] px-4 text-[11px] font-bold text-white hover:bg-[#3B2114]">Ubah</button>
                        <form
                            method="POST"
                            :action="'/admin/jadwal/umum/' + g.id"
                            @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Jadwal Umum?', text: 'Jadwal umum ' + g.code + ' akan dihapus dari rundown dan halaman publik.' })"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3.5 text-[11px] font-bold text-red-700 hover:bg-red-100">Hapus</button>
                        </form>
                    </div>
                </div>
            </template>
            <div x-show="filteredGeneralSchedules.length === 0" x-cloak class="px-6 py-8 text-center text-xs font-semibold text-slate-400">
                Tidak ada jadwal umum sesuai filter.
            </div>
        </div>
    </section>

    {{-- DAFTAR JADWAL 32 LOMBA --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
            <div class="flex flex-wrap items-center gap-3">
                <h3 class="text-sm font-extrabold text-[#4A2C1D]">Jadwal 32 Mata Lomba &amp; Embargo</h3>
                <div class="inline-flex flex-wrap gap-1 rounded-xl border border-black/10 bg-white p-1">
                    <template x-for="d in [0,1,2,3,4]" :key="'ajd-'+d">
                        <button type="button" @click="dayFilter = d" class="rounded-lg px-3 py-1 text-[11px] font-bold transition" :class="dayFilter === d ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'" x-text="d === 0 ? 'Semua' : 'Hari ' + d"></button>
                    </template>
                </div>
            </div>
            <input type="text" x-model="search" placeholder="Cari kode, lomba, lokasi pos..." class="h-9 w-full rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B] sm:w-64">
        </div>

        <div class="divide-y divide-black/[0.05]">
            <template x-for="c in filteredCompetitions" :key="'ajw-'+c.id">
                <div class="flex flex-col justify-between gap-3 px-6 py-3.5 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-[#1E293B]" x-text="c.code + ' — ' + c.name"></p>
                        <p class="mt-0.5 text-[11px] text-slate-500" x-text="'Hari ' + c.day_number + ' (' + c.date_label + ') · ' + c.start_time + '–' + c.end_time + ' WIB · ' + c.location_post"></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" :action="'/admin/lomba/' + c.id + '/embargo'">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex h-8 items-center rounded-full px-3.5 text-[11px] font-bold" :class="c.is_embargoed ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200'" x-text="c.is_embargoed ? 'Ditahan (Embargo)' : 'Tayang Publik'"></button>
                        </form>
                        <button type="button" @click="openEditJadwal(c)" class="inline-flex h-8 items-center rounded-full bg-[#4A2C1D] px-4 text-[11px] font-bold text-white hover:bg-[#3B2114]">Ubah Jadwal</button>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- MODAL UBAH JADWAL & POS LOMBA --}}
    <div x-show="jadwalModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="jadwalModalOpen = false">
        <div @click.outside="jadwalModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="'Ubah Jadwal · ' + form.code + ' — ' + form.name"></h3>
                <button type="button" @click="jadwalModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="'/admin/lomba/' + form.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Jadwal Lomba?', text: 'Perubahan jadwal langsung tersinkron ke landing page dan dashboard.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="jadwal">
                <input type="hidden" name="code" :value="form.code">
                <input type="hidden" name="name" :value="form.name">
                <input type="hidden" name="pic_name" :value="form.pic_name">
                <input type="hidden" name="pic_phone" :value="form.pic_phone">

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Hari</label>
                        <select name="day_number" x-model="form.day_number" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="1">Hari 1 (4 Apr)</option>
                            <option value="2">Hari 2 (5 Apr)</option>
                            <option value="3">Hari 3 (6 Apr)</option>
                            <option value="4">Hari 4 (7 Apr)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Mulai</label>
                        <input type="time" name="start_time" x-model="form.start_time" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Selesai</label>
                        <input type="time" name="end_time" x-model="form.end_time" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block font-bold text-slate-700">Pos Lokasi</label>
                        <input name="location_post" x-model="form.location_post" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Status</label>
                        <select name="status" x-model="form.status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="terjadwal">Terjadwal</option>
                            <option value="berlangsung">Berlangsung</option>
                            <option value="input_nilai">Input Nilai</option>
                            <option value="selesai">Final</option>
                            <option value="eskalasi_telat">Terkunci (Telat)</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="jadwalModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH / UBAH JADWAL UMUM --}}
    <div x-show="generalModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="generalModalOpen = false">
        <div @click.outside="generalModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="generalMode === 'create' ? 'Tambah Jadwal Umum' : ('Ubah · ' + generalForm.code)"></h3>
                <button type="button" @click="generalModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form
                method="POST"
                :action="generalMode === 'create' ? '{{ route('admin.jadwal.umum.store') }}' : ('/admin/jadwal/umum/' + generalForm.id)"
                @submit.prevent="lt4ConfirmSubmit($event, { title: generalMode === 'create' ? 'Tambah Jadwal Umum?' : 'Simpan Jadwal Umum?', text: 'Perubahan langsung tersinkron ke landing page dan dashboard.' })"
                class="space-y-3.5 p-6 text-xs"
            >
                @csrf
                <template x-if="generalMode === 'edit'">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700">Nama Kegiatan</label>
                        <input name="title" x-model="generalForm.title" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Hari</label>
                        <select name="day_number" x-model="generalForm.day_number" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="0">H-1 (3 Apr)</option>
                            <option value="1">Hari 1 (4 Apr)</option>
                            <option value="2">Hari 2 (5 Apr)</option>
                            <option value="3">Hari 3 (6 Apr)</option>
                            <option value="4">Hari 4 (7 Apr)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Kategori</label>
                        <select name="category" x-model="generalForm.category" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            @foreach ($generalCategories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Mulai</label>
                        <input type="time" name="start_time" x-model="generalForm.start_time" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Selesai</label>
                        <input type="time" name="end_time" x-model="generalForm.end_time" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Lokasi / Pos</label>
                        <input name="location_post" x-model="generalForm.location_post" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Status</label>
                        <select name="status" x-model="generalForm.status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="terjadwal">Terjadwal</option>
                            <option value="berlangsung">Berlangsung</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">PIC</label>
                        <input name="pic_name" x-model="generalForm.pic_name" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">No. HP PIC</label>
                        <input name="pic_phone" x-model="generalForm.pic_phone" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="generalModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white" x-text="generalMode === 'create' ? 'Tambah Jadwal' : 'Simpan Jadwal'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminJadwalManager() {
        return {
            competitions: @json($competitions),
            generalSchedules: @json($generalSchedules),
            dayFilter: 0,
            search: '',
            generalDayFilter: 'semua',
            generalSearch: '',
            generalDayTabs: [
                { key: 'semua', label: 'Semua' },
                { key: '0', label: 'H-1' },
                { key: '1', label: 'Hari 1' },
                { key: '2', label: 'Hari 2' },
                { key: '3', label: 'Hari 3' },
                { key: '4', label: 'Hari 4' },
            ],
            jadwalModalOpen: false,
            generalModalOpen: false,
            generalMode: 'create',
            form: { id: null, code: '', name: '', pic_name: '', pic_phone: '', day_number: 1, location_post: '', start_time: '08:00', end_time: '10:00', status: 'terjadwal' },
            generalForm: { id: null, code: '', title: '', day_number: 0, category: 'Protokoler', location_post: '', pic_name: '', pic_phone: '', start_time: '08:00', end_time: '10:00', status: 'terjadwal', description: '' },

            get filteredCompetitions() {
                const q = this.search.trim().toLowerCase();
                return this.competitions.filter((c) => {
                    if (this.dayFilter !== 0 && c.day_number !== this.dayFilter) return false;
                    if (!q) return true;
                    return c.code.toLowerCase().includes(q)
                        || c.name.toLowerCase().includes(q)
                        || c.location_post.toLowerCase().includes(q);
                });
            },

            get filteredGeneralSchedules() {
                const q = this.generalSearch.trim().toLowerCase();
                return this.generalSchedules.filter((g) => {
                    if (this.generalDayFilter !== 'semua' && String(g.day_number) !== this.generalDayFilter) return false;
                    if (!q) return true;
                    return g.code.toLowerCase().includes(q)
                        || g.title.toLowerCase().includes(q)
                        || g.location_post.toLowerCase().includes(q)
                        || (g.pic_name || '').toLowerCase().includes(q);
                });
            },

            openEditJadwal(c) {
                this.form = { ...c, pic_name: c.pic_name || '', pic_phone: c.pic_phone || '' };
                this.jadwalModalOpen = true;
            },

            openCreateGeneral() {
                this.generalMode = 'create';
                this.generalForm = {
                    id: null,
                    code: '',
                    title: '',
                    day_number: this.generalDayFilter !== 'semua' ? Number(this.generalDayFilter) : 0,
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
            },

            openEditGeneral(g) {
                this.generalMode = 'edit';
                this.generalForm = { ...g, pic_name: g.pic_name || '', pic_phone: g.pic_phone || '', description: g.description || '' };
                this.generalModalOpen = true;
            }
        };
    }
</script>
@endpush
