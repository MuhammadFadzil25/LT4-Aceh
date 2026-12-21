@extends('layouts.dashboard')

@section('title', 'Manajemen Peserta & Regu · Admin IT')
@section('page-heading', 'Manajemen Peserta & Regu')

@section('content')
<div x-data="adminPesertaManager()" class="space-y-6">

    {{-- SESSION 1: BANNER PESERTA & REGU --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="clipboard-check" class="h-3.5 w-3.5"></i>
                    <span>Kendali Penuh Peserta &amp; 46 Regu · Admin IT</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white">Manajemen Peserta &amp; Regu Kontingen</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/85">
                    Tambah atau ubah biodata peserta secara langsung, proses penggantian darurat Hari-H, perbarui data regu/tenda, atau arsipkan peserta.
                </p>
            </div>

            <button type="button" @click="openAddParticipant()" class="inline-flex h-10 w-fit shrink-0 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                Tambah Peserta Baru
            </button>
        </div>

        <div class="mt-5 inline-flex flex-wrap gap-1 rounded-2xl border border-white/15 bg-black/25 p-1">
            <button type="button" @click="tab = 'peserta'" class="rounded-xl px-4 py-2 text-xs font-bold transition" :class="tab === 'peserta' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                Daftar Peserta ({{ count($participants) }})
            </button>
            <button type="button" @click="tab = 'regu'" class="rounded-xl px-4 py-2 text-xs font-bold transition" :class="tab === 'regu' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                Kontrol 46 Regu ({{ count($teams) }})
            </button>
        </div>
    </section>

    {{-- TAB 1: DAFTAR PESERTA SELURUH KWARCAB --}}
    <section x-show="tab === 'peserta'" class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
            <h3 class="text-base font-bold text-[#4A2C1D]">Daftar Peserta Seluruh Kwarcab</h3>
            <div class="flex flex-wrap gap-2">
                <select x-model="kwFilter" class="h-9 rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B]">
                    <option value="">Semua 23 Kwarcab</option>
                    @foreach ($kwarcabs as $kw)
                        <option value="{{ $kw->id }}">{{ $kw->displayTitle() }}</option>
                    @endforeach
                </select>
                <input type="text" x-model="search" placeholder="Cari nama / NISN..." class="h-9 w-48 rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B]">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Peserta</th>
                        <th class="px-4 py-3">Kwarcab &amp; Slot</th>
                        <th class="px-4 py-3">NISN / Lahir</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi Admin IT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="p in filteredParticipants" :key="'ap-'+p.id">
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5">
                                <p class="text-sm font-bold text-[#1E293B]" x-text="p.full_name"></p>
                                <p class="text-[11px] text-slate-500" x-text="'SKU: ' + (p.sku_level || '-') + ' · BPJS: ' + (p.bpjs_number || '-')"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-[#4A2C1D]" x-text="p.kwarcab_title + ' (' + p.team_code + ')'"></p>
                                <p class="text-[11px] text-slate-500" x-text="p.slot_label"></p>
                            </td>
                            <td class="px-4 py-3.5 tabular-nums">
                                <p class="font-semibold text-[#1E293B]" x-text="p.nisn || '-'"></p>
                                <p class="text-[11px] text-slate-500" x-text="p.birth_date_label"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[10px] font-bold text-[#4A2C1D] ring-1 ring-black/[0.08]" x-text="p.stage1_status + ' / ' + p.stage2_status"></span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <button type="button" @click="openEditParticipant(p)" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Edit</button>
                                    <button type="button" @click="openReplaceModal(p)" class="inline-flex h-8 items-center rounded-full bg-amber-50 px-3 text-[11px] font-bold text-[#B45309] ring-1 ring-amber-200 hover:bg-amber-100">Ganti Hari-H</button>
                                    <form method="POST" :action="'/admin/peserta/' + p.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Peserta?', text: 'Peserta ' + p.full_name + ' akan dipindahkan ke Arsip & Pemulihan.', confirmText: 'Ya, Arsipkan' })">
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

    {{-- TAB 2: KONTROL DATA 46 REGU --}}
    <section x-show="tab === 'regu'" x-cloak class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
            <h3 class="text-base font-bold text-[#4A2C1D]">Kendali Data 46 Regu (Bypass Kunci)</h3>
            <div class="flex flex-wrap gap-2">
                <select x-model="kwFilter" class="h-9 rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B]">
                    <option value="">Semua 23 Kwarcab</option>
                    @foreach ($kwarcabs as $kw)
                        <option value="{{ $kw->id }}">{{ $kw->displayTitle() }}</option>
                    @endforeach
                </select>
                <input type="text" x-model="search" placeholder="Cari kode / nama regu..." class="h-9 w-48 rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B]">
            </div>
        </div>
        <div class="divide-y divide-black/[0.05]">
            <template x-for="t in filteredTeams" :key="'at-'+t.id">
                <div class="flex flex-col justify-between gap-3 px-6 py-3.5 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-[#1E293B]" x-text="t.code + ' · ' + t.kwarcab_title + ' — ' + t.name"></p>
                        <p class="text-[11px] text-slate-500" x-text="(t.school_name || 'Sekolah belum diisi') + ' · No. Urut: ' + (t.order_number || '-') + ' · Kapling: ' + (t.camp_plot || '-') + ' · Status: ' + t.registration_status"></p>
                    </div>
                    <button type="button" @click="openEditTeam(t)" class="inline-flex h-8 w-fit items-center rounded-full border border-black/15 bg-white px-4 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">
                        Edit Regu
                    </button>
                </div>
            </template>
        </div>
    </section>

    {{-- MODAL TAMBAH / EDIT PESERTA --}}
    <div x-show="partModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="partModalOpen = false">
        <div @click.outside="partModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="partEditMode ? 'Edit Biodata &amp; Status Peserta' : 'Tambah Peserta Baru'"></h3>
                <button type="button" @click="partModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="partEditMode ? '/admin/peserta/' + partForm.id : '{{ route('admin.peserta.store') }}'" @submit.prevent="lt4ConfirmSubmit($event, { title: partEditMode ? 'Simpan Perubahan Peserta?' : 'Tambah Peserta Baru?', text: 'Data peserta diperbarui langsung oleh Admin IT.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                <template x-if="partEditMode"><input type="hidden" name="_method" value="PUT"></template>

                <template x-if="!partEditMode">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700">Regu</label>
                            <select name="team_id" x-model="partForm.team_id" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <template x-for="t in teams" :key="'mt-'+t.id">
                                    <option :value="t.id" x-text="t.code + ' · ' + t.kwarcab_title"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">Slot (1–10)</label>
                            <input type="number" name="slot_number" x-model="partForm.slot_number" min="1" max="10" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                    </div>
                </template>

                <div>
                    <label class="block font-bold text-slate-700">Nama Lengkap</label>
                    <input name="full_name" x-model="partForm.full_name" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Tanggal Lahir</label>
                        <input type="date" name="birth_date" x-model="partForm.birth_date" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">NISN (10 Digit)</label>
                        <input name="nisn" x-model="partForm.nisn" required pattern="\d{10}" maxlength="10" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">No. BPJS (13 Digit)</label>
                        <input name="bpjs_number" x-model="partForm.bpjs_number" required pattern="\d{13}" maxlength="13" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>

                <template x-if="partEditMode">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700">Status Berkas</label>
                            <select name="stage1_status" x-model="partForm.stage1_status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <option value="menunggu">Menunggu</option>
                                <option value="sah">Sah</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">Status Lapangan</label>
                            <select name="stage2_status" x-model="partForm.stage2_status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <option value="belum_daftar_ulang">Belum Daftar Ulang</option>
                                <option value="sah_fisik">Sah Fisik</option>
                                <option value="tidak_sesuai">Tidak Sesuai</option>
                            </select>
                        </div>
                    </div>
                </template>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="partModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Peserta</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL GANTI DARURAT HARI-H --}}
    <div x-show="replaceModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="replaceModalOpen = false">
        <div @click.outside="replaceModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="'Penggantian Darurat Hari-H · ' + replaceForm.old_name"></h3>
                <button type="button" @click="replaceModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="'/admin/peserta/' + replaceForm.id + '/ganti-darurat'" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Proses Penggantian Hari-H?', text: 'Peserta pengganti akan masuk ke antrean Validasi Lapangan Hari-H.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700">Nomor Surat Resmi Penggantian Kwarcab</label>
                    <input name="replacement_letter_number" required placeholder="099/KWC-BA/IV/2027" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Nama Peserta Pengganti</label>
                    <input name="full_name" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Tanggal Lahir</label>
                        <input type="date" name="birth_date" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">NISN (10 Digit)</label>
                        <input name="nisn" required pattern="\d{10}" maxlength="10" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">BPJS (13 Digit)</label>
                        <input name="bpjs_number" required pattern="\d{13}" maxlength="13" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="replaceModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Proses Penggantian</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT REGU --}}
    <div x-show="teamModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="teamModalOpen = false">
        <div @click.outside="teamModalOpen = false" class="w-full max-w-md overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="'Edit Regu · ' + teamForm.code"></h3>
                <button type="button" @click="teamModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="'/admin/regu/' + teamForm.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Data Regu?', text: 'Perubahan regu disimpan langsung oleh Admin IT.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700">Nama Regu</label>
                    <input name="name" x-model="teamForm.name" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Asal Sekolah</label>
                    <input name="school_name" x-model="teamForm.school_name" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">No. Urut</label>
                        <input type="number" name="order_number" x-model="teamForm.order_number" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Kapling Tenda</label>
                        <input name="camp_plot" x-model="teamForm.camp_plot" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Status Pendaftaran</label>
                    <select name="registration_status" x-model="teamForm.registration_status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        <option value="draft">Draft</option>
                        <option value="terkunci">Terkunci</option>
                        <option value="tahap_1_revisi">Revisi</option>
                        <option value="tahap_1_sah">Lolos Berkas</option>
                        <option value="tahap_2_sah">Sah Hari-H</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="teamModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Regu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminPesertaManager() {
        return {
            tab: 'peserta',
            kwFilter: '',
            search: '',
            participants: @json($participants),
            teams: @json($teams),

            partModalOpen: false,
            partEditMode: false,
            partForm: {
                id: null,
                team_id: '',
                slot_number: 1,
                full_name: '',
                birth_date: '2013-06-15',
                nisn: '',
                bpjs_number: '',
                stage1_status: 'menunggu',
                stage2_status: 'belum_daftar_ulang',
            },

            replaceModalOpen: false,
            replaceForm: { id: null, old_name: '' },

            teamModalOpen: false,
            teamForm: { id: null, code: '', name: '', school_name: '', order_number: '', camp_plot: '', registration_status: 'draft' },

            get filteredParticipants() {
                const q = this.search.trim().toLowerCase();
                return this.participants.filter((p) => {
                    if (this.kwFilter && String(p.kwarcab_id) !== String(this.kwFilter)) return false;
                    if (!q) return true;
                    return (p.full_name || '').toLowerCase().includes(q)
                        || (p.nisn || '').includes(q)
                        || (p.kwarcab_title || '').toLowerCase().includes(q);
                });
            },

            get filteredTeams() {
                const q = this.search.trim().toLowerCase();
                return this.teams.filter((t) => {
                    if (this.kwFilter && String(t.kwarcab_id) !== String(this.kwFilter)) return false;
                    if (!q) return true;
                    return (t.name || '').toLowerCase().includes(q) || (t.code || '').toLowerCase().includes(q) || (t.kwarcab_title || '').toLowerCase().includes(q);
                });
            },

            openAddParticipant() {
                this.partEditMode = false;
                this.partForm = {
                    id: null,
                    team_id: this.teams.length ? this.teams[0].id : '',
                    slot_number: 10,
                    full_name: '',
                    birth_date: '2013-06-15',
                    nisn: '',
                    bpjs_number: '',
                    stage1_status: 'menunggu',
                    stage2_status: 'belum_daftar_ulang',
                };
                this.partModalOpen = true;
            },

            openEditParticipant(p) {
                this.partEditMode = true;
                this.partForm = { ...p };
                this.partModalOpen = true;
            },

            openReplaceModal(p) {
                this.replaceForm = { id: p.id, old_name: p.full_name };
                this.replaceModalOpen = true;
            },

            openEditTeam(t) {
                this.teamForm = { ...t };
                this.teamModalOpen = true;
            }
        };
    }
</script>
@endpush
