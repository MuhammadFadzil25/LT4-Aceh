@extends('layouts.dashboard')

@section('title', 'Berita & Publikasi · Kwarda')
@section('page-heading', 'Berita & Publikasi LT-IV')

@section('content')
@php
    $canManagePublikasi = auth()->user()?->hasKwardaPermission('kelola_publikasi') ?? false;
@endphp
<div x-data="kwardaPublikasi()" class="grid gap-6 lg:grid-cols-12">

    {{-- Kiri: Etalase Flyer Resmi --}}
    <div class="lg:col-span-4">
        <div class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.16)]">
            <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
            <div class="border-b border-black/[0.06] px-5 py-4">
                <h2 class="text-base font-bold text-[#4A2C1D]">Flyer Utama LT-IV Aceh</h2>
                <p class="text-xs font-medium text-slate-500">Poster resmi yang tampil di halaman Berita publik.</p>
            </div>
            <div class="relative aspect-[3/4] w-full overflow-hidden bg-[#FAF7F4]">
                <img src="{{ asset($activeEvent->flyer_path ?: 'images/flyer/flyer-lt4-aceh.jpg') }}" alt="Flyer LT4 Aceh" class="h-full w-full object-cover">
            </div>
            <div class="space-y-3 border-t border-black/[0.06] bg-[#FAF7F4] px-5 py-3.5 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-semibold text-slate-500">Sinkron otomatis ke Beranda</span>
                    <a href="{{ asset($activeEvent->flyer_path ?: 'images/flyer/flyer-lt4-aceh.jpg') }}" download="Flyer-LT4-Aceh-2027.jpg" class="inline-flex items-center rounded-full bg-[#4A2C1D] px-4 py-1.5 font-bold text-white transition hover:bg-[#3B2114]">
                        Unduh Flyer HD
                    </a>
                </div>
                @if ($canManagePublikasi)
                    <form method="POST" action="{{ route('kwarda.publikasi.flyer') }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Perbarui Flyer Utama?', text: 'Flyer baru akan langsung tampil di Landing Page dan Halaman Berita.' })" class="flex flex-wrap items-center gap-2 border-t border-black/[0.06] pt-3">
                        @csrf
                        <input type="file" name="flyer" accept="image/*" required class="min-w-0 flex-1 rounded-xl border border-black/15 bg-white p-1.5 text-[11px]">
                        <button type="submit" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Ganti Flyer</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Kanan: Manajemen Berita --}}
    <div class="lg:col-span-8">
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.16)]">
            <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>

            <div class="flex flex-col justify-between gap-3.5 bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-6 py-4 text-white sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-[Nunito] text-lg font-black text-white">Artikel Berita &amp; Liputan</h2>
                    <p class="text-xs font-medium text-amber-100/80">{{ $posts->count() }} berita diterbitkan untuk publik &amp; kontingen.</p>
                </div>

                @if ($canManagePublikasi)
                    <button type="button" @click="openCreate()" class="inline-flex h-10 shrink-0 items-center justify-center self-start rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D] sm:self-auto">
                        Tulis Berita
                    </button>
                @endif
            </div>

            <div class="divide-y divide-black/[0.05]">
                @foreach($posts as $post)
                    <div class="flex flex-col justify-between gap-4 p-5 transition hover:bg-[#FAF8F5] sm:flex-row sm:items-center sm:px-6">
                        <div class="flex items-start gap-4 min-w-0">
                            <img src="{{ asset($post->image_path ?? 'images/gallery/seulawah-drone-arena.jpg') }}" alt="{{ $post->title }}" class="h-16 w-24 shrink-0 rounded-xl object-cover">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[#B45309]">{{ $post->category }}</span>
                                    @if($post->competition)
                                        <span class="rounded-full bg-[#FAF7F4] px-2.5 py-0.5 text-[#4A2C1D]">{{ $post->competition->code }}</span>
                                    @endif
                                    <span class="text-slate-400">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="mt-1 truncate text-sm font-bold text-[#1E293B]">{{ $post->title }}</h3>
                                <p class="mt-0.5 line-clamp-1 text-xs font-medium text-slate-500">{{ $post->excerpt }}</p>
                            </div>
                        </div>

                        @if ($canManagePublikasi)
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
                                    class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white"
                                >
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('kwarda.publikasi.destroy', $post) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Berita?', text: 'Artikel ini akan diarsipkan oleh Admin IT.', confirmText: 'Ya, Hapus' })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3.5 text-[11px] font-bold text-red-700 transition hover:bg-red-600 hover:text-white">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- MODAL TULIS / EDIT BERITA --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="modalOpen = false">
        <div @click.outside="modalOpen = false" class="w-full max-w-2xl overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold" x-text="editMode ? 'Edit Berita' : 'Tulis Berita Baru'"></h3>
                <button type="button" @click="modalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form
                method="POST"
                :action="editMode ? '/kwarda/publikasi/berita/' + form.id : '{{ route('kwarda.publikasi.store') }}'"
                enctype="multipart/form-data"
                @submit.prevent="lt4ConfirmSubmit($event, { title: editMode ? 'Simpan Perubahan Berita?' : 'Terbitkan Berita?', text: 'Berita akan langsung tayang pada halaman publik.' })"
                class="max-h-[75vh] space-y-4 overflow-y-auto p-6 text-xs"
            >
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block font-bold text-slate-700">Judul Berita</label>
                    <input name="title" x-model="form.title" required placeholder="Judul berita atau pengumuman..." class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block font-bold text-slate-700">Kategori</label>
                        <select name="category" x-model="form.category" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="Liputan Lomba">Liputan Lomba</option>
                            <option value="Pengumuman Panitia">Pengumuman Panitia</option>
                            <option value="Dokumentasi Pionering">Dokumentasi Pionering</option>
                            <option value="Info Penilaian">Info Penilaian</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Tautkan Lomba (Opsional)</label>
                        <select name="competition_id" x-model="form.competition_id" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="">Umum (Semua Lomba)</option>
                            @foreach($competitions as $comp)
                                <option value="{{ $comp->id }}">{{ $comp->code }} · {{ $comp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Foto Sampul</label>
                        <select name="image_path" x-model="form.image_path" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                            <option value="images/gallery/seulawah-drone-arena.jpg">Arena Lapangan Saree</option>
                            <option value="images/gallery/seulawah-gerbang-utama.jpg">Gerbang Utama Seulawah</option>
                            <option value="images/gallery/seulawah-drone-panorama.jpg">Panorama Kemah Saree</option>
                            <option value="images/gallery/seulawah-drone-senja.jpg">Senja Seulawah Camp</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700">Atau Unggah Gambar Berita Sendiri (Opsional · JPG/PNG/WEBP)</label>
                    <input type="file" name="image" accept="image/*" class="mt-1.5 block w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-1.5 text-[11px]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700">Ringkasan Singkat</label>
                    <textarea name="excerpt" x-model="form.excerpt" required rows="2" class="mt-1.5 w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-3 font-medium text-[#1E293B]"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700">Isi Berita Lengkap</label>
                    <textarea name="content" x-model="form.content" required rows="4" class="mt-1.5 w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-3 font-medium text-[#1E293B]"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="modalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white hover:bg-[#3B2114]">Simpan Berita</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function kwardaPublikasi() {
        return {
            modalOpen: false,
            editMode: false,
            form: {
                id: null,
                title: '',
                category: 'Liputan Lomba',
                competition_id: '',
                excerpt: '',
                content: '',
                image_path: 'images/gallery/seulawah-drone-arena.jpg',
            },

            openCreate() {
                this.editMode = false;
                this.form = {
                    id: null,
                    title: '',
                    category: 'Liputan Lomba',
                    competition_id: '',
                    excerpt: '',
                    content: '',
                    image_path: 'images/gallery/seulawah-drone-arena.jpg',
                };
                this.modalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openEdit(post) {
                this.editMode = true;
                this.form = {
                    id: post.id,
                    title: post.title,
                    category: post.category,
                    competition_id: post.competition_id || '',
                    excerpt: post.excerpt,
                    content: post.content,
                    image_path: post.image_path || 'images/gallery/seulawah-drone-arena.jpg',
                };
                this.modalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            }
        };
    }
</script>
@endpush
