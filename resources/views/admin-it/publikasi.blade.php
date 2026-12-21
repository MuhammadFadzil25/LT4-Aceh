@extends('layouts.dashboard')

@section('title', 'Berita & Publikasi · Admin IT')
@section('page-heading', 'Berita & Publikasi Admin IT')

@section('content')
<div x-data="adminPublikasiManager()" class="space-y-6">

    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)]">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="newspaper" class="h-3.5 w-3.5"></i>
                    <span>Kendali Penuh Berita &amp; Liputan LT-IV</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white">Manajemen Berita &amp; Dokumentasi Publik</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/85">Terbitkan, ubah, atau arsipkan artikel berita yang tampil di portal publik.</p>
            </div>
            <button type="button" @click="openCreate()" class="inline-flex h-10 w-fit shrink-0 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                Tulis Berita Baru
            </button>
        </div>
    </section>

    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white p-5 shadow-xs sm:p-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-4">
                <img src="{{ asset($activeEvent->flyer_path ?: 'images/flyer/flyer-lt4-aceh.jpg') }}" alt="Flyer Utama" class="h-20 w-14 shrink-0 rounded-xl border border-black/10 object-cover">
                <div>
                    <h3 class="text-sm font-extrabold text-[#4A2C1D]">Flyer Utama Event (Sinkron Beranda &amp; Halaman Berita)</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Unggah poster JPG/PNG/WEBP baru untuk langsung mengganti Flyer Utama pada portal publik.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.publikasi.flyer') }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Perbarui Flyer Utama?', text: 'Flyer baru akan langsung tampil di Landing Page dan Halaman Berita.' })" class="flex flex-wrap items-center gap-2 text-xs">
                @csrf
                <input type="file" name="flyer" accept="image/*" required class="w-56 rounded-xl border border-black/15 bg-[#FAF8F5] p-1.5 text-[11px]">
                <button type="submit" class="inline-flex h-9 items-center rounded-full bg-[#4A2C1D] px-4 font-bold text-white hover:bg-[#3B2114]">Unggah Flyer</button>
            </form>
        </div>
    </section>

    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="divide-y divide-black/[0.05]">
            @forelse ($posts as $post)
                <div class="flex flex-col justify-between gap-4 p-5 transition hover:bg-[#FAF8F5] sm:flex-row sm:items-center sm:px-6">
                    <div class="flex items-start gap-4 min-w-0">
                        <img src="{{ asset($post->image_path ?? 'images/gallery/seulawah-drone-arena.jpg') }}" alt="{{ $post->title }}" class="h-16 w-24 shrink-0 rounded-xl object-cover">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[#B45309]">{{ $post->category }}</span>
                                @if ($post->competition)
                                    <span class="rounded-full bg-[#FAF7F4] px-2.5 py-0.5 text-[#4A2C1D]">{{ $post->competition->code }}</span>
                                @endif
                                <span class="text-slate-400">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="mt-1 truncate text-sm font-bold text-[#1E293B]">{{ $post->title }}</h3>
                            <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $post->excerpt }}</p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button
                            type="button"
                            @click="openEdit({{ Js::from([
                                'id' => $post->id,
                                'title' => $post->title,
                                'category' => $post->category,
                                'competition_id' => $post->competition_id,
                                'excerpt' => $post->excerpt,
                                'content' => $post->content,
                                'image_path' => $post->image_path,
                            ]) }})"
                            class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white"
                        >
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.publikasi.destroy', $post) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Berita?', text: 'Berita {{ $post->title }} akan dipindahkan ke Arsip / Sampah.', confirmText: 'Ya, Arsipkan' })">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3.5 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">
                                Arsipkan
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-xs text-slate-400">Belum ada berita diterbitkan.</div>
            @endforelse
        </div>
    </section>

    {{-- MODAL TULIS / EDIT BERITA --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="modalOpen = false">
        <div @click.outside="modalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="editMode ? 'Edit Artikel Berita' : 'Tulis Berita Baru'"></h3>
                <button type="button" @click="modalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="editMode ? '/admin/publikasi/' + form.id : '{{ route('admin.publikasi.store') }}'" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: editMode ? 'Simpan Perubahan Berita?' : 'Terbitkan Berita?', text: 'Artikel akan langsung tayang di portal publik.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                <div>
                    <label class="block font-bold text-slate-700">Judul Berita</label>
                    <input name="title" x-model="form.title" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div>
                        <label class="block font-bold text-slate-700">Kategori</label>
                        <select name="category" x-model="form.category" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="Liputan">Liputan</option>
                            <option value="Pengumuman">Pengumuman</option>
                            <option value="Dokumentasi">Dokumentasi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Mata Lomba Terkait</label>
                        <select name="competition_id" x-model="form.competition_id" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="">Umum / Semua Lomba</option>
                            @foreach ($competitions as $c)
                                <option value="{{ $c->id }}">{{ $c->code }} — {{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Unggah Foto (Opsional)</label>
                        <input type="file" name="image" accept="image/*" class="mt-1 block w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-1.5 text-[11px]">
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Ringkasan Singkat</label>
                    <textarea name="excerpt" x-model="form.excerpt" rows="2" required class="mt-1 w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-3 font-medium text-[#1E293B]"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Isi Berita Lengkap</label>
                    <textarea name="content" x-model="form.content" rows="4" required class="mt-1 w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-3 font-medium text-[#1E293B]"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="modalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Berita</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminPublikasiManager() {
        return {
            modalOpen: false,
            editMode: false,
            form: { id: null, title: '', category: 'Liputan', competition_id: '', excerpt: '', content: '', image_path: 'images/gallery/seulawah-drone-arena.jpg' },
            openCreate() {
                this.editMode = false;
                this.form = { id: null, title: '', category: 'Liputan', competition_id: '', excerpt: '', content: '', image_path: 'images/gallery/seulawah-drone-arena.jpg' };
                this.modalOpen = true;
            },
            openEdit(p) {
                this.editMode = true;
                this.form = { ...p, competition_id: p.competition_id || '' };
                this.modalOpen = true;
            }
        };
    }
</script>
@endpush
