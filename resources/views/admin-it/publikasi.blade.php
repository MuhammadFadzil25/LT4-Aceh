@extends('layouts.admin-it')

@section('title', 'Berita & Publikasi · Admin IT')
@section('page-heading', 'Berita & Publikasi')

@section('content')
<div x-data="adminPublikasiManager()" class="space-y-6 font-[Figtree]">

    {{-- HERO SERAGAM --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="flex flex-col justify-between gap-4 px-5 py-5 sm:flex-row sm:items-center sm:px-7 sm:py-6">
            <div>
                <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">Berita &amp; Publikasi</h2>
                <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">Terbitkan, ubah, atau arsipkan artikel berita dan flyer yang tampil di portal publik.</p>
            </div>
            <button type="button" @click="openCreate()" class="inline-flex h-10 w-fit shrink-0 cursor-pointer items-center justify-center rounded-xl bg-[#F59E0B] px-5 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                Tulis Berita Baru
            </button>
        </div>
    </section>

    {{-- FLYER UTAMA --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white p-5 shadow-xs sm:p-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-4">
                <img src="{{ asset($activeEvent->flyer_path ?: 'images/flyer/flyer-lt4-aceh.jpg') }}" alt="Flyer Utama" class="h-20 w-14 shrink-0 rounded-xl border border-[#E7DDD3] object-cover">
                <div>
                    <h3 class="font-display text-base font-bold text-[#3B2114]">Flyer Utama Event</h3>
                    <p class="mt-0.5 text-xs text-slate-600">Unggah poster JPG/PNG/WEBP baru untuk langsung mengganti Flyer Utama pada portal publik.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.publikasi.flyer') }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Perbarui Flyer Utama?', text: 'Flyer baru akan langsung tampil di Landing Page dan Halaman Berita.' })" class="flex flex-wrap items-center gap-2 text-xs">
                @csrf
                <input type="file" name="flyer" accept="image/*" required class="w-60 rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-1.5 text-[11px] font-medium text-slate-700 file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-[11px] file:font-semibold file:text-white">
                <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114]">Unggah Flyer</button>
            </form>
        </div>
    </section>

    {{-- DAFTAR BERITA --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
            <h3 class="font-display text-base font-bold text-[#3B2114]">Artikel Berita ({{ $posts->count() }})</h3>
        </div>
        <div class="divide-y divide-[#F3ECE4]">
            @forelse ($posts as $post)
                <div class="flex flex-col justify-between gap-4 p-5 transition hover:bg-[#FAF8F5]/70 sm:flex-row sm:items-center sm:px-6">
                    <div class="flex min-w-0 items-start gap-4">
                        <img src="{{ asset($post->image_path ?? 'images/gallery/seulawah-drone-arena.jpg') }}" alt="{{ $post->title }}" class="h-16 w-24 shrink-0 rounded-xl border border-[#E7DDD3] object-cover">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[#92400E] ring-1 ring-amber-200">{{ $post->category }}</span>
                                @if ($post->competition)
                                    <span class="rounded-full bg-[#F5EFE9] px-2.5 py-0.5 text-[#4A2C1D]">{{ $post->competition->code }}</span>
                                @endif
                                <span class="font-medium text-slate-500">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="mt-1 truncate text-sm font-semibold text-[#2E1A0F]">{{ $post->title }}</h3>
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
                            class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white"
                        >
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.publikasi.destroy', $post) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Berita?', text: 'Berita {{ $post->title }} akan dipindahkan ke Arsip / Sampah.', confirmText: 'Ya, Arsipkan' })">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-4 text-xs font-semibold text-[#B51F20] transition hover:bg-[#B51F20] hover:text-white">
                                Arsipkan
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-xs font-medium text-slate-400">Belum ada berita diterbitkan.</div>
            @endforelse
        </div>
    </section>

    {{-- MODAL TULIS / EDIT BERITA (max-w-2xl) --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
        <div class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="font-display text-base font-bold" x-text="editMode ? 'Edit Artikel Berita' : 'Tulis Berita Baru'"></h3>
                <button type="button" @click="modalOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="editMode ? '/admin/publikasi/' + form.id : '{{ route('admin.publikasi.store') }}'" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: editMode ? 'Simpan Perubahan Berita?' : 'Terbitkan Berita?', text: 'Artikel akan langsung tayang di portal publik.' })" class="flex min-h-0 flex-1 flex-col">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-6 text-xs sm:grid-cols-3">
                    <div class="sm:col-span-3">
                        <label class="block font-semibold text-[#2E1A0F]">Judul Berita</label>
                        <input name="title" x-model="form.title" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Kategori</label>
                        <select name="category" x-model="form.category" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            <option value="Liputan">Liputan</option>
                            <option value="Pengumuman">Pengumuman</option>
                            <option value="Dokumentasi">Dokumentasi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Mata Lomba Terkait</label>
                        <select name="competition_id" x-model="form.competition_id" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            <option value="">Umum / Semua Lomba</option>
                            @foreach ($competitions as $c)
                                <option value="{{ $c->id }}">{{ $c->code }} — {{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Foto Sampul (Opsional)</label>
                        <input type="file" name="image" accept="image/*" class="mt-1 block w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-1.5 text-[11px] font-medium text-slate-700 file:mr-2 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-2.5 file:py-1 file:text-[11px] file:font-semibold file:text-white">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block font-semibold text-[#2E1A0F]">Ringkasan Singkat</label>
                        <textarea name="excerpt" x-model="form.excerpt" rows="2" required class="mt-1 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"></textarea>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block font-semibold text-[#2E1A0F]">Isi Berita Lengkap</label>
                        <textarea name="content" x-model="form.content" rows="4" required class="mt-1 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"></textarea>
                    </div>
                </div>
                <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                    <button type="button" @click="modalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 font-semibold text-white hover:bg-[#3B2114]">Simpan Berita</button>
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
