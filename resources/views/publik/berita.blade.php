@extends('layouts.layout')

@section('title', 'LT4-Aceh | Berita')

@section('content')
@php
    $flyerSrc = asset($activeEvent->flyer_path ?: 'images/flyer/flyer-lt4-aceh.jpg');
    $newsPayload = $newsPosts->map(fn ($post) => [
        'id' => $post->id,
        'title' => $post->title,
        'category' => $post->category,
        'competition' => $post->competition?->name,
        'image' => asset($post->image_path ?? 'images/hero/saree-1.jpg'),
        'published_short' => $post->published_at?->translatedFormat('d M Y') ?? '',
        'published' => ($post->published_at?->translatedFormat('d M Y · H:i') ?? '') . ' WIB',
        'excerpt' => $post->excerpt,
        'content' => $post->content,
    ])->values()->all();
@endphp

<div x-data="lt4Berita()" x-init="init()" class="bg-white">

    {{-- HERO RINGKAS RATA TENGAH (GAYA BERANDA) --}}
    <section class="relative flex min-h-[340px] items-center justify-center overflow-hidden bg-[#24130A] sm:min-h-[380px]">
        <div class="absolute inset-0">
            <img src="{{ asset('images/gallery/seulawah-drone-senja.jpg') }}" alt="Senja Seulawah Scout Camp" class="h-full w-full object-cover object-center">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgba(36, 19, 10, 0.84) 0%, rgba(54, 30, 18, 0.66) 62%, rgba(74, 44, 29, 0.34) 85%, rgba(255, 255, 255, 0.98) 100%);"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-24 bg-gradient-to-t from-white via-white/75 to-transparent"></div>
        <div class="pointer-events-none absolute -right-20 top-8 z-10 h-64 w-64 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 top-1/3 z-10 h-64 w-64 rounded-full bg-[#B51F20]/20 blur-3xl"></div>

        <div class="relative z-20 mx-auto flex max-w-4xl flex-col items-center px-4 pb-12 pt-10 text-center sm:px-6 sm:pb-14 sm:pt-12">
            <div class="mb-3 inline-flex items-center gap-3 text-[10px] font-bold uppercase tracking-[0.22em] text-amber-100/85 sm:text-[11px]">
                <span class="h-px w-6 bg-amber-200/45" aria-hidden="true"></span>
                <span>Media Center Resmi &middot; 2027</span>
                <span class="h-px w-6 bg-amber-200/45" aria-hidden="true"></span>
            </div>

            <h1 class="font-display text-3xl font-extrabold leading-tight tracking-[-0.03em] text-white sm:text-5xl">
                Berita, Dokumentasi &amp; Flyer Utama
            </h1>

            <p class="mt-3 max-w-2xl text-xs font-medium text-amber-50/90 sm:text-sm">
                Liputan resmi kegiatan dan materi publikasi {{ $activeEvent->name }} di {{ $activeEvent->location }}.
            </p>

            <div class="mt-6">
                <a href="#media-kit" class="lt4-press inline-flex h-11 items-center gap-2 rounded-full bg-gradient-to-b from-[#F59E0B] to-[#D97706] px-6 text-xs font-black text-[#24130A] shadow-[inset_0_1px_0_rgba(255,255,255,0.45),0_12px_26px_-8px_rgba(245,158,11,0.55)] transition hover:-translate-y-0.5 hover:brightness-105">
                    <i data-lucide="download" class="h-4 w-4"></i>
                    <span>Unduh Flyer Resmi</span>
                </a>
            </div>
        </div>
    </section>

    @includeWhen(!empty($publicNotice), 'partials.pemberitahuan-publik', ['notice' => $publicNotice])

    {{-- BAGIAN 1: FILTER & SOROTAN UTAMA (PURE WHITE -> WARM BLUSH) --}}
    <section class="bg-gradient-to-b from-white via-[#FFF9F5] to-[#FDF3EB] py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($newsPosts->isEmpty())
                <div class="rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-14 text-center shadow-xs">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FAF3EA] text-[#B45309] ring-1 ring-[#E7DDD3]">
                        <i data-lucide="newspaper" class="h-6 w-6"></i>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-extrabold text-[#2E1A0F]">Belum Ada Berita Dipublikasikan</h2>
                    <p class="mx-auto mt-1.5 max-w-md text-xs font-medium leading-relaxed text-[#6B5B4E] sm:text-sm">
                        Liputan dan pengumuman resmi sedang disiapkan tim publikasi Kwarda Aceh. Anda tetap dapat mengunduh Flyer Resmi di bawah ini.
                    </p>
                    <a href="#media-kit" class="lt4-press mt-5 inline-flex h-10 items-center gap-2 rounded-full bg-[#3B2114] px-5 text-xs font-extrabold text-white transition hover:bg-[#B51F20]">
                        <i data-lucide="download" class="h-4 w-4 text-[#FCD34D]"></i>
                        <span>Lihat Flyer Resmi</span>
                    </a>
                </div>
            @else
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                    <button
                        type="button"
                        @click="categoryFilter = 'all'"
                        class="shrink-0 cursor-pointer rounded-full px-4 py-1.5 text-xs font-extrabold transition"
                        :class="categoryFilter === 'all' ? 'bg-[#B51F20] text-white shadow-xs' : 'border border-[#E7DDD3] bg-white text-[#4A2C1D] hover:bg-[#FAF7F3]'"
                    >
                        Semua ({{ count($newsPayload) }})
                    </button>
                    @foreach($categories as $cat)
                        <button
                            type="button"
                            @click="categoryFilter = {{ Js::from($cat) }}"
                            class="shrink-0 cursor-pointer rounded-full px-4 py-1.5 text-xs font-extrabold transition"
                            :class="categoryFilter === {{ Js::from($cat) }} ? 'bg-[#B51F20] text-white shadow-xs' : 'border border-[#E7DDD3] bg-white text-[#4A2C1D] hover:bg-[#FAF7F3]'"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full sm:w-64">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#8C7A6B]"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Cari judul liputan..."
                        class="h-9 w-full rounded-full border border-[#E7DDD3] bg-white pl-8.5 pr-4 text-xs font-semibold text-[#2E1A0F] placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:outline-none"
                    >
                </div>
            </div>

            <template x-if="leadPost">
                <article @click="openNews(leadPost)" class="lt4-card-elevated lt4-fade-swap group mt-8 grid cursor-pointer grid-cols-1 overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white transition hover:border-[#B51F20]/40 lg:grid-cols-12">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#EFE6DC] lg:col-span-7 lg:aspect-auto lg:min-h-[380px]">
                        <img :src="leadPost.image" :alt="leadPost.title" class="h-full w-full transform-gpu object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]">
                        <span class="absolute left-4 top-4 rounded-full bg-[#B51F20] px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-white shadow-md">
                            Sorotan Utama
                        </span>
                    </div>

                    <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-5 lg:p-10">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                                <span class="rounded-md bg-[#FEF2F2] px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#B51F20] ring-1 ring-[#B51F20]/15" x-text="leadPost.category"></span>
                                <span class="text-[#8C7A6B]" x-text="leadPost.published_short"></span>
                            </div>
                            <h2 class="mt-4 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-[#2E1A0F] transition-colors group-hover:text-[#B51F20] sm:text-3xl" x-text="leadPost.title"></h2>
                            <p class="mt-3 text-sm font-medium leading-relaxed text-[#5C4B3E]" x-text="leadPost.excerpt"></p>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-[#F1EAE1] pt-4">
                            <span class="inline-flex items-center gap-2 text-xs font-extrabold text-[#B51F20] transition group-hover:gap-3">
                                <span>Baca Liputan Lengkap</span>
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </span>
                            <span class="text-[11px] font-semibold text-[#8C7A6B]" x-text="leadPost.published"></span>
                        </div>
                    </div>
                </article>
            </template>

            <div x-show="filteredPosts.length === 0" x-cloak class="mt-8 rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-14 text-center">
                <p class="font-display text-base font-extrabold text-[#2E1A0F]">Tidak ada liputan yang cocok</p>
                <button type="button" @click="categoryFilter = 'all'; search = ''" class="lt4-press mt-4 inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border border-[#DFD2C5] bg-[#FAF7F3] px-4 text-xs font-extrabold text-[#4A2C1D] hover:bg-[#EFE6DC]">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                    <span>Tampilkan Semua</span>
                </button>
            </div>
            @endif
        </div>
    </section>

    {{-- BAGIAN 2: GRID LIPUTAN TERBARU 3 KOLOM (CLEAN IVORY -> WHITE) --}}
    <section x-show="gridPosts.length > 0" class="border-t border-[#EFE6DC] bg-gradient-to-b from-[#FAF7F3] to-white py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-7 flex items-end justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#15803D]">Kabar Lapangan</p>
                    <h2 class="mt-1.5 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">Liputan Terbaru</h2>
                </div>
                <span class="text-xs font-semibold text-[#8C7A6B]" x-text="filteredPosts.length + ' Artikel'"></span>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="post in gridPosts" :key="categoryFilter + '-' + post.id">
                    <article @click="openNews(post)" class="lt4-smooth-card lt4-fade-swap group flex cursor-pointer flex-col overflow-hidden rounded-[22px] border border-[#E7DDD3] bg-white shadow-xs hover:-translate-y-0.5 hover:border-[#B51F20]/40 hover:shadow-md">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-[#EFE6DC]">
                            <img :src="post.image" :alt="post.title" class="h-full w-full transform-gpu object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-[11px] font-bold">
                                    <span class="rounded-md bg-[#FEF2F2] px-2 py-0.5 text-[10px] font-extrabold uppercase text-[#B51F20] ring-1 ring-[#B51F20]/15" x-text="post.category"></span>
                                    <span class="text-[#8C7A6B]" x-text="post.published_short"></span>
                                </div>
                                <h3 class="mt-3 line-clamp-2 font-display text-base font-extrabold leading-snug text-[#2E1A0F] transition-colors group-hover:text-[#B51F20]" x-text="post.title"></h3>
                                <p class="mt-1.5 line-clamp-2 text-xs font-medium leading-relaxed text-[#6B5B4E]" x-text="post.excerpt"></p>
                            </div>
                            <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#4A2C1D] transition-colors group-hover:text-[#B51F20]">
                                <span>Baca</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-1"></i>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    {{-- BAGIAN 3: SHOWCASE FLYER RESMI (WARM SAND-GOLD ALA LAUNCHING LOGO BERANDA) --}}
    <section id="media-kit" class="scroll-mt-20 border-t border-[#E6D5C3] bg-gradient-to-b from-[#F4E7D8] via-[#FAF3EA] to-[#FDF9F4] py-14 sm:py-16">
        <div data-reveal class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-5">
                    <div @click="flyerModalOpen = true" class="group relative mx-auto aspect-[3/4] max-w-[340px] cursor-pointer overflow-hidden rounded-[28px] border border-[#E7DDD3] bg-white shadow-[0_24px_60px_-32px_rgba(46,26,15,0.28)]">
                        <img src="{{ $flyerSrc }}" alt="Flyer Utama {{ $activeEvent->short_name }}" class="h-full w-full transform-gpu object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]">
                        <div class="absolute inset-x-0 top-0 bg-gradient-to-b from-white/95 via-white/70 to-transparent px-5 pb-9 pt-5 text-center">
                            <div class="mx-auto mb-2 inline-flex items-center gap-2 rounded-full bg-white/95 px-3.5 py-1 shadow-xs ring-1 ring-black/[0.06]">
                                <img src="{{ asset('images/logos/logo-kwarnas-pramuka.png') }}" alt="Kwarnas" class="h-4 w-4 object-contain">
                                <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Kwarda Aceh" class="h-5 w-5 object-contain">
                                <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="LT-IV Aceh" class="h-4.5 w-auto object-contain">
                                <img src="{{ asset('images/logos/logo-wosm-scout-2024.svg') }}" alt="WOSM" class="h-4 w-4 object-contain">
                            </div>
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#B51F20]">Kwarda Gerakan Pramuka Aceh</p>
                            <h3 class="mt-0.5 font-display text-xl font-extrabold text-[#2E1A0F]">LT-IV ACEH 2027</h3>
                        </div>
                        <div class="absolute inset-x-4 bottom-4 flex justify-center">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#2E1A0F]/90 px-4 py-1.5 text-[11px] font-extrabold text-white shadow-md backdrop-blur-md">
                                <i data-lucide="maximize-2" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                                <span>Perbesar Poster</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <p class="inline-flex items-center gap-1.5 rounded-full border border-[#FECACA] bg-[#FEF2F2] px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#B51F20]">
                        Media Kit Resmi
                    </p>

                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl lg:text-[2.25rem]">
                        Flyer Publikasi <span class="text-[#B51F20]">LT-IV Aceh 2027</span>
                    </h2>

                    <dl class="mt-6 divide-y divide-[#E7DDD3] border-y border-[#E7DDD3]">
                        <div class="flex items-start gap-4 py-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#4A2C1D] font-display text-[11px] font-extrabold text-[#FCD34D]">01</span>
                            <div class="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:gap-2">
                                <dt class="font-display text-sm font-extrabold text-[#2E1A0F] sm:w-40 sm:shrink-0">Tanggal Resmi</dt>
                                <dd class="text-sm font-medium text-[#5C4B3E]">{{ $activeEvent->start_date?->translatedFormat('j') }} – {{ $activeEvent->end_date?->translatedFormat('j F Y') }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 py-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#B51F20] font-display text-[11px] font-extrabold text-white">02</span>
                            <div class="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:gap-2">
                                <dt class="font-display text-sm font-extrabold text-[#2E1A0F] sm:w-40 sm:shrink-0">Lokasi Kegiatan</dt>
                                <dd class="text-sm font-medium text-[#5C4B3E]">{{ $activeEvent->location }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 py-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#15803D] font-display text-[11px] font-extrabold text-white">03</span>
                            <div class="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:gap-2">
                                <dt class="font-display text-sm font-extrabold text-[#2E1A0F] sm:w-40 sm:shrink-0">Format Siap Pakai</dt>
                                <dd class="text-sm font-medium text-[#5C4B3E]">Resolusi tinggi untuk gugus depan, media sosial Kwarcab, dan pers.</dd>
                            </div>
                        </div>
                    </dl>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ $flyerSrc }}" download="Flyer-{{ $activeEvent->short_name ?? 'LT4' }}-Aceh.jpg" class="lt4-press inline-flex h-11 items-center gap-2 rounded-full bg-[#B51F20] px-6 text-xs font-extrabold text-white shadow-[0_10px_24px_-8px_rgba(181,31,32,0.5)] transition hover:-translate-y-0.5 hover:bg-[#8F1718]">
                            <i data-lucide="download" class="h-4 w-4"></i>
                            <span>Unduh Poster HD</span>
                        </a>
                        <button type="button" @click="flyerModalOpen = true" class="lt4-press inline-flex h-11 cursor-pointer items-center gap-2 rounded-full border border-[#DFD2C5] bg-white px-5 text-xs font-extrabold text-[#2E1A0F] shadow-xs hover:bg-[#FAF7F3]">
                            <i data-lucide="maximize-2" class="h-4 w-4 text-[#D97706]"></i>
                            <span>Perbesar</span>
                        </button>
                        <button type="button" @click="copyLink()" class="lt4-press inline-flex h-11 cursor-pointer items-center gap-2 rounded-full border border-[#DFD2C5] bg-white px-5 text-xs font-extrabold text-[#4A2C1D] shadow-xs hover:border-[#B51F20]/40 hover:text-[#B51F20]">
                            <i data-lucide="share-2" class="h-4 w-4 text-[#B51F20]"></i>
                            <span>Salin Tautan</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL FLYER --}}
    <div
        x-show="flyerModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#180C06]/75 p-4 backdrop-blur-sm"
        @keydown.escape.window="flyerModalOpen = false"
    >
        <div @click.outside="flyerModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#EFE6DC] bg-[#FAF7F4] px-5 py-3.5">
                <h3 class="font-display text-sm font-extrabold text-[#2E1A0F]">Flyer Utama LT-IV Aceh 2027</h3>
                <button type="button" @click="flyerModalOpen = false" class="lt4-press flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#E7DDD3] bg-white text-slate-500 transition hover:bg-red-50 hover:text-red-500">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <div class="relative aspect-[3/4] w-full overflow-hidden bg-[#FAF7F4]">
                <img src="{{ $flyerSrc }}" alt="Flyer {{ $activeEvent->short_name }}" class="h-full w-full object-cover">
                <div class="absolute inset-x-0 top-0 bg-gradient-to-b from-white/95 via-white/65 to-transparent px-8 pb-10 pt-7 text-center">
                    <div class="mx-auto mb-2.5 inline-flex items-center gap-2 rounded-full bg-white/95 px-3.5 py-1 shadow-xs ring-1 ring-black/[0.06]">
                        <img src="{{ asset('images/logos/logo-kwarnas-pramuka.png') }}" alt="Kwarnas" class="h-4 w-4 object-contain">
                        <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Kwarda Aceh" class="h-5 w-5 object-contain">
                        <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="LT-IV Aceh" class="h-4.5 w-auto object-contain">
                        <img src="{{ asset('images/logos/logo-wosm-scout-2024.svg') }}" alt="WOSM" class="h-4 w-4 object-contain">
                    </div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#B51F20]">Kwartir Daerah Gerakan Pramuka Aceh</p>
                    <h4 class="mt-1 font-display text-3xl font-extrabold text-[#2E1A0F]">LT-IV ACEH 2027</h4>
                    <p class="mt-1.5 inline-block rounded-lg border-b-2 border-[#B51F20] bg-[#3B2114] px-3 py-1 text-[11px] font-extrabold text-[#FCD34D]">{{ $activeEvent->start_date?->translatedFormat('j') }} – {{ $activeEvent->end_date?->translatedFormat('j F Y') }} &middot; {{ $activeEvent->location }}</p>
                </div>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-[#EFE6DC] bg-[#FAF7F4] px-5 py-3.5">
                <a href="{{ $flyerSrc }}" download="Flyer-{{ $activeEvent->short_name ?? 'LT4' }}-Aceh.jpg" class="lt4-press inline-flex items-center gap-2 rounded-full bg-[#3B2114] px-5 py-2 text-xs font-extrabold text-white hover:bg-[#2E1A0F]">
                    <i data-lucide="download" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Unduh Gambar</span>
                </a>
                <button type="button" @click="copyLink()" class="lt4-press inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#DFD2C5] bg-white px-5 py-2 text-xs font-extrabold text-[#4A2C1D] hover:bg-[#FAF7F3]">
                    <i data-lucide="share-2" class="h-4 w-4 text-[#D97706]"></i>
                    <span>Bagikan Link</span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL BACA BERITA --}}
    <div
        x-show="newsModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#180C06]/70 p-4 backdrop-blur-sm"
        @keydown.escape.window="newsModalOpen = false"
    >
        <template x-if="selectedNews">
            <div @click.outside="newsModalOpen = false" class="lt4-fade-swap flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[28px] border border-[#E7DDD3] bg-white shadow-2xl">
                <div class="relative aspect-video w-full shrink-0 overflow-hidden bg-[#FAF7F3]">
                    <img :src="selectedNews.image" :alt="selectedNews.title" class="h-full w-full object-cover">
                    <button type="button" @click="newsModalOpen = false" class="lt4-press absolute right-4 top-4 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-black/55 text-white backdrop-blur-md transition hover:bg-black/80">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
                <div class="overflow-y-auto p-6 sm:p-7">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                        <span class="rounded-md bg-[#FEF2F2] px-2.5 py-0.5 text-[10px] font-extrabold uppercase text-[#B51F20] ring-1 ring-[#B51F20]/15" x-text="selectedNews.category"></span>
                        <span class="text-[#8C7A6B]" x-text="selectedNews.published"></span>
                        <span x-show="selectedNews.competition" class="rounded-md bg-[#FAF3EA] px-2 py-0.5 text-[10px] font-bold text-[#4A2C1D]" x-text="selectedNews.competition"></span>
                    </div>
                    <h3 class="mt-3 font-display text-2xl font-extrabold leading-tight text-[#2E1A0F]" x-text="selectedNews.title"></h3>
                    <p class="mt-4 whitespace-pre-line text-sm font-medium leading-relaxed text-[#334155]" x-text="selectedNews.content"></p>
                </div>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function lt4Berita() {
        return {
            posts: @json($newsPayload),
            categoryFilter: 'all',
            search: '',
            flyerModalOpen: false,
            newsModalOpen: false,
            selectedNews: null,

            init() {
                const syncScroll = () => {
                    document.body.classList.toggle('overflow-hidden', this.flyerModalOpen || this.newsModalOpen);
                };
                this.$watch('flyerModalOpen', syncScroll);
                this.$watch('newsModalOpen', syncScroll);
                this.$watch('categoryFilter', () => this.$nextTick(() => window.refreshLucide?.()));
                this.$nextTick(() => window.refreshLucide?.());
            },

            get filteredPosts() {
                const q = this.search.trim().toLowerCase();
                return this.posts.filter((p) => {
                    if (this.categoryFilter !== 'all' && p.category !== this.categoryFilter) {
                        return false;
                    }
                    if (q !== '') {
                        const hay = `${p.title} ${p.excerpt || ''} ${p.category || ''}`.toLowerCase();
                        return hay.includes(q);
                    }
                    return true;
                });
            },

            get leadPost() {
                return this.filteredPosts[0] || null;
            },

            get gridPosts() {
                return this.filteredPosts.slice(1);
            },

            openNews(post) {
                this.selectedNews = post;
                this.newsModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            copyLink() {
                navigator.clipboard?.writeText(window.location.href);
                window.Lt4Toast?.fire({ icon: 'success', title: 'Tautan Flyer disalin!' });
            },
        };
    }
</script>
@endpush
