@extends('layouts.dashboard')

@section('title', 'Manajemen Event · Admin IT')
@section('page-heading', 'Manajemen Multi-Event Kwarda Aceh')

@section('content')
<div x-data="adminEventManager()" class="space-y-6">

    {{-- SESSION 1: BANNER MANAJEMEN EVENT --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                    <span>Kendali Multi-Event · Portal LT4 Aceh</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white">Manajemen Event Kwarda Aceh</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/85">
                    Event aktif saat ini: <strong>{{ $activeEvent?->name }}</strong>. Tambah, ubah jadwal pelaksanaan, aktifkan, atau arsipkan agenda kegiatan.
                </p>
            </div>

            <button type="button" @click="openCreateEvent()" class="inline-flex h-10 w-fit shrink-0 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                Tambah Event Baru
            </button>
        </div>
    </section>

    {{-- DAFTAR MULTI-EVENT --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
            <h3 class="text-base font-bold text-[#4A2C1D]">Daftar Agenda Event ({{ $events->count() }})</h3>
            <p class="text-xs text-slate-500">Hanya satu event yang aktif pada landing page dan seluruh dashboard operasional.</p>
        </div>

        <div class="divide-y divide-black/[0.05]">
            @forelse ($events as $ev)
                @php
                    $evPayload = [
                        'id' => $ev->id,
                        'name' => $ev->name,
                        'short_name' => $ev->short_name,
                        'tagline' => $ev->tagline,
                        'location' => $ev->location,
                        'start_date' => $ev->start_date?->format('Y-m-d'),
                        'end_date' => $ev->end_date?->format('Y-m-d'),
                        'min_age_years' => $ev->min_age_years,
                        'max_age_years' => $ev->max_age_years,
                        'guidebook_url' => $ev->guidebook_url,
                        'flyer_path' => $ev->flyer_path,
                        'status' => $ev->status,
                    ];
                @endphp
                <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold text-[#1E293B]">{{ $ev->name }}</p>
                            @if ($ev->is_active)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-[#15803D]">Event Aktif</span>
                            @endif
                        </div>
                        <p class="mt-0.5 text-[11px] text-slate-500">
                            {{ $ev->short_name }} · {{ $ev->location }} · {{ $ev->start_date?->translatedFormat('d M Y') }} – {{ $ev->end_date?->translatedFormat('d M Y') }} · Usia {{ $ev->min_age_years }}–{{ $ev->max_age_years }} thn
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('admin.event.publish_results', $ev) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Terbitkan Hasil Resmi?', text: 'Snapshot peringkat resmi per lomba & klasemen umum {{ $ev->short_name }} akan disimpan ke Arsip Publik.' })">
                            @csrf
                            <button type="submit" class="inline-flex h-8 items-center rounded-full border border-[#F59E0B]/50 bg-amber-50 px-3.5 text-[11px] font-bold text-[#92400E] hover:bg-[#F59E0B] hover:text-[#24130A]">
                                Terbitkan Hasil ({{ $ev->official_results_count ?? 0 }})
                            </button>
                        </form>

                        <button type="button" @click="openDocModal({{ $ev->id }}, {{ Js::from($ev->name) }})" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]">
                            + Dokumen SK ({{ $ev->edition_documents_count ?? 0 }})
                        </button>

                        @if (! $ev->is_active)
                            <form method="POST" action="{{ route('admin.event.activate', $ev) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Ganti Event Aktif?', text: 'Portal dan dashboard akan beralih ke {{ $ev->name }}.' })">
                                @csrf
                                <button type="submit" class="inline-flex h-8 items-center rounded-full bg-[#4A2C1D] px-3.5 text-[11px] font-bold text-white hover:bg-[#3B2114]">Aktifkan</button>
                            </form>
                        @endif

                        <button type="button" @click="openEditEvent({{ Js::from($evPayload) }})" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]">
                            Edit
                        </button>

                        @if (! $ev->is_active)
                            <form method="POST" action="{{ route('admin.event.destroy', $ev) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Event?', text: 'Event {{ $ev->name }} akan masuk ke Arsip / Pemulihan.', confirmText: 'Ya, Arsipkan' })">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3.5 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                            </form>
                        @endif
                    </div>
                </div>

                @if ($ev->editionDocuments->isNotEmpty())
                    <div class="bg-[#FCFBF9] px-6 py-3 text-xs">
                        <p class="mb-2 text-[10px] font-extrabold uppercase tracking-wider text-[#7A523B]">Dokumen Keputusan &amp; Arsip Resmi ({{ $ev->editionDocuments->count() }})</p>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            @foreach ($ev->editionDocuments as $edDoc)
                                <div class="flex items-center justify-between gap-2 rounded-xl border border-black/[0.07] bg-white px-3.5 py-2">
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-[#1E293B]">{{ $edDoc->title }}</p>
                                        <p class="text-[10px] text-slate-500">{{ strtoupper(str_replace('_', ' ', $edDoc->category)) }} {{ $edDoc->document_number ? '· ' . $edDoc->document_number : '' }}</p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <a href="{{ asset('storage/' . $edDoc->file_path) }}" target="_blank" class="rounded-full bg-[#F5EFE9] px-2.5 py-1 text-[10px] font-bold text-[#4A2C1D]">PDF</a>
                                        <form method="POST" action="{{ route('admin.event.documents.destroy', $edDoc) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Dokumen Arsip?', text: 'Dokumen {{ addslashes($edDoc->title) }} akan dihapus permanen.' })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-bold text-red-600 hover:bg-red-600 hover:text-white">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @empty
                <div class="px-6 py-10 text-center text-xs text-slate-400">Belum ada event terdaftar.</div>
            @endforelse
        </div>
    </section>

    {{-- PEMBERITAHUAN HALAMAN PUBLIK (PERLOMBAAN, JADWAL, BERITA) --}}
    @if ($activeEvent)
        @php
            $noticeConfigs = $activeEvent->publicNoticeConfig();
        @endphp
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#4A2C1D] via-[#F59E0B] to-[#B51F20]"></div>
            <div class="flex flex-col justify-between gap-2 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-base font-bold text-[#4A2C1D]">Pemberitahuan Halaman Publik ({{ $activeEvent->short_name }})</h3>
                    <p class="text-xs text-slate-500">
                        Aktifkan pemberitahuan saat data sedang diperbaiki. Jika data pada suatu halaman masih kosong, pemberitahuan tetap muncul otomatis.
                    </p>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('admin.event.notices.update', $activeEvent) }}"
                @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Pemberitahuan Publik?', text: 'Perubahan status pemberitahuan langsung tampil di halaman Perlombaan, Jadwal, dan Berita.' })"
                class="space-y-4 p-6"
            >
                @csrf
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    @foreach ($noticeConfigs as $key => $cfg)
                        <div class="flex flex-col rounded-2xl border {{ $cfg['enabled'] ? 'border-[#F59E0B]/60 bg-[#FFFDF5]' : 'border-black/[0.08] bg-[#FCFBF9]' }} p-4 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-sm font-bold text-[#1E293B]">{{ $cfg['label'] }}</h4>
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $cfg['enabled'] ? 'bg-amber-100 text-[#92400E]' : 'bg-emerald-50 text-[#15803D]' }}">
                                    {{ $cfg['enabled'] ? 'Sedang Diperbarui' : 'Resmi / Normal' }}
                                </span>
                            </div>

                            <label class="mt-3 flex cursor-pointer items-center gap-2 rounded-xl border border-black/[0.08] bg-white px-3 py-2 font-bold text-[#4A2C1D]">
                                <input type="hidden" name="notices[{{ $key }}][enabled]" value="0">
                                <input
                                    type="checkbox"
                                    name="notices[{{ $key }}][enabled]"
                                    value="1"
                                    @checked($cfg['enabled'])
                                    class="h-4 w-4 rounded border-black/20 text-[#B51F20] focus:ring-[#F59E0B]"
                                >
                                <span>Tampilkan Pemberitahuan Sedang Diperbaiki</span>
                            </label>

                            <div class="mt-3">
                                <label class="block font-bold text-slate-700">Judul Pemberitahuan</label>
                                <input
                                    type="text"
                                    name="notices[{{ $key }}][title]"
                                    value="{{ $cfg['title'] }}"
                                    maxlength="140"
                                    class="mt-1 h-9 w-full rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B]"
                                >
                            </div>

                            <div class="mt-3 flex-1">
                                <label class="block font-bold text-slate-700">Pesan Pemberitahuan</label>
                                <textarea
                                    name="notices[{{ $key }}][message]"
                                    rows="3"
                                    maxlength="500"
                                    class="mt-1 w-full rounded-xl border border-black/15 bg-white p-3 text-xs font-medium leading-relaxed text-[#334155]"
                                >{{ $cfg['message'] }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-end border-t border-black/[0.06] pt-4">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-5 text-xs font-bold text-white shadow-xs transition hover:bg-[#3B2114]">
                        Simpan Pemberitahuan Publik
                    </button>
                </div>
            </form>
        </section>
    @endif

    {{-- MODAL UNGGAH DOKUMEN KEPUTUSAN EDISI --}}
    <div x-show="docModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="docModalOpen = false">
        <div @click.outside="docModalOpen = false" class="w-full max-w-md overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <div>
                    <p class="text-[11px] font-bold text-[#FCD34D]" x-text="docEventName"></p>
                    <h3 class="text-base font-bold">Unggah Dokumen Keputusan / Arsip</h3>
                </div>
                <button type="button" @click="docModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <form method="POST" :action="'/admin/event/' + docEventId + '/dokumen-keputusan'" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Terbitkan Dokumen Resmi?', text: 'Dokumen PDF resmi akan tersimpan pada arsip edisi event.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700">Judul Dokumen</label>
                    <input name="title" required placeholder="mis. SK Dewan Hakim Hasil Final LT-IV Aceh" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Kategori</label>
                        <select name="category" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="keputusan">SK / Keputusan</option>
                            <option value="hasil_final">Hasil Final</option>
                            <option value="berita_acara">Berita Acara</option>
                            <option value="jadwal">Jadwal Resmi</option>
                            <option value="sertifikat">Sertifikat / Piagam</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Nomor Dokumen</label>
                        <input name="document_number" placeholder="mis. SK-01/LT4/2027" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Ringkasan Isi (Opsional)</label>
                    <textarea name="description" rows="2" class="mt-1 w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-3 font-semibold text-[#1E293B]"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Berkas PDF Resmi (Maks. 10MB)</label>
                    <input type="file" name="file" accept=".pdf" required class="mt-1 block w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-2 text-[11px]">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="docModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Terbitkan Dokumen</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT EVENT --}}
    <div x-show="eventModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="eventModalOpen = false">
        <div @click.outside="eventModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="eventEditMode ? 'Edit Event Kwarda' : 'Tambah Event Baru'"></h3>
                <button type="button" @click="eventModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form
                method="POST"
                :action="eventEditMode ? '/admin/event/' + eventForm.id : '{{ route('admin.event.store') }}'"
                enctype="multipart/form-data"
                @submit.prevent="lt4ConfirmSubmit($event, { title: eventEditMode ? 'Simpan Perubahan Event?' : 'Tambah Event Baru?', text: 'Pengaturan event akan langsung tersinkron ke Landing Page.' })"
                class="space-y-3.5 p-6 text-xs"
            >
                @csrf
                <template x-if="eventEditMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700">Nama Lengkap Event</label>
                        <input name="name" x-model="eventForm.name" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Singkatan</label>
                        <input name="short_name" x-model="eventForm.short_name" required placeholder="LT4" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700">Lokasi Pelaksanaan (Tampil di Hero &amp; Jadwal Publik)</label>
                    <input name="location" x-model="eventForm.location" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block font-bold text-slate-700">Tagline Event</label>
                        <input name="tagline" x-model="eventForm.tagline" placeholder="Tangguh, Berkarakter..." class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Unggah Flyer Utama Baru (Opsional)</label>
                        <input type="file" name="flyer" accept="image/*" class="mt-1 block w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-1.5 text-[11px]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Tanggal Mulai</label>
                        <input type="date" name="start_date" x-model="eventForm.start_date" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Tanggal Selesai</label>
                        <input type="date" name="end_date" x-model="eventForm.end_date" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Usia Min</label>
                        <input type="number" name="min_age_years" x-model="eventForm.min_age_years" min="9" max="14" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Usia Maks</label>
                        <input type="number" name="max_age_years" x-model="eventForm.max_age_years" min="12" max="17" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Status</label>
                        <select name="status" x-model="eventForm.status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="mendatang">Mendatang</option>
                            <option value="aktif">Aktif</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="eventModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminEventManager() {
        return {
            eventModalOpen: false,
            eventEditMode: false,
            docModalOpen: false,
            docEventId: null,
            docEventName: '',
            eventForm: {
                id: null,
                name: '',
                short_name: 'LT4',
                tagline: '',
                location: 'Seulawah Scout Camp, Pidie, Aceh',
                start_date: '2027-04-04',
                end_date: '2027-04-08',
                min_age_years: 11,
                max_age_years: 15,
                guidebook_url: '#pendaftaran',
                status: 'mendatang',
            },

            openCreateEvent() {
                this.eventEditMode = false;
                this.eventForm = {
                    id: null,
                    name: '',
                    short_name: 'LT4',
                    tagline: '',
                    location: 'Seulawah Scout Camp, Pidie, Aceh',
                    start_date: '2027-04-04',
                    end_date: '2027-04-08',
                    min_age_years: 11,
                    max_age_years: 15,
                    guidebook_url: '#pendaftaran',
                    status: 'mendatang',
                };
                this.eventModalOpen = true;
            },

            openEditEvent(ev) {
                this.eventEditMode = true;
                this.eventForm = { ...ev };
                this.eventModalOpen = true;
            },

            openDocModal(eventId, eventName) {
                this.docEventId = eventId;
                this.docEventName = eventName;
                this.docModalOpen = true;
            }
        };
    }
</script>
@endpush
