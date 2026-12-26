@extends('layouts.layout')

@section('title', 'LT4-Aceh | Berita')
@section('meta_description', 'Berita resmi, pengumuman panitia, dan dokumentasi kegiatan Lomba Tingkat IV (LT-IV) Pramuka Penggalang Kwarda Aceh.')

@section('content')
@php
    $newsPayload = $newsPosts->map(fn ($post) => [
        'id' => $post->id,
        'title' => $post->title,
        'category' => $post->category,
        'competition' => $post->competition?->name,
        'image' => asset($post->image_path ?? 'images/hero/saree-1.webp'),
        'published_short' => $post->published_at?->translatedFormat('d M Y') ?? '',
        'published' => ($post->published_at?->translatedFormat('d M Y · H:i') ?? '') . ' WIB',
        'excerpt' => $post->excerpt,
        'content' => $post->content,
    ])->values()->all();
@endphp

<div x-data="lt4Berita()" x-init="init()" class="bg-white">

    {{-- HERO RINGKAS RATA TENGAH --}}
    <section class="relative flex min-h-[280px] items-center justify-center overflow-hidden bg-[#24130A] sm:min-h-[320px]">
        <div class="absolute inset-0">
            <img src="{{ asset('images/gallery/seulawah-drone-senja.webp') }}" alt="Senja Seulawah Scout Camp" width="1200" height="675" fetchpriority="high" decoding="async" class="h-full w-full object-cover object-center">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgba(36, 19, 10, 0.80) 0%, rgba(46, 26, 15, 0.72) 55%, rgba(30, 16, 8, 0.86) 100%);"></div>
        <div class="pointer-events-none absolute -right-20 top-8 z-10 h-64 w-64 rounded-full bg-[#F59E0B]/18 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 top-1/3 z-10 h-64 w-64 rounded-full bg-[#B51F20]/18 blur-3xl"></div>

        <div class="relative z-20 mx-auto flex max-w-4xl flex-col items-center px-4 py-16 text-center sm:px-6 sm:py-20 lg:py-24">
            <h1 class="font-display text-3xl font-bold leading-tight tracking-[-0.02em] text-white sm:text-5xl">
                Berita &amp; Dokumentasi
            </h1>

            <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-[#F59E0B]/45 bg-[#F59E0B]/20 px-4 py-1 text-xs font-semibold tracking-wide text-[#FDE68A] backdrop-blur-md">
                <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#F59E0B]"></i>
                <span>{{ $activeEvent->location }}</span>
            </div>
        </div>

        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-20 h-[3px]" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
    </section>

    @includeWhen(!empty($publicNotice) && ($publicNotice['mode'] ?? '') === 'updating', 'partials.pemberitahuan-publik', ['notice' => $publicNotice])

    {{-- BAGIAN 1: FILTER & SOROTAN UTAMA (PURE WHITE -> WARM BLUSH) --}}
    <section class="bg-gradient-to-b from-white via-[#FFF9F5] to-[#FDF3EB] py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($newsPosts->isEmpty())
                <div class="rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-16 text-center shadow-xs">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FAF3EA] text-[#B45309] ring-1 ring-[#E7DDD3]">
                        <i data-lucide="newspaper" class="h-6 w-6"></i>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-bold text-[#2E1A0F]">{{ $publicNotice['title'] ?? 'Belum Ada Berita Dipublikasikan' }}</h2>
                    <p class="mx-auto mt-1.5 max-w-md text-sm font-normal leading-relaxed text-[#6B5B4E]">
                        {{ $publicNotice['message'] ?? 'Liputan dan berita resmi LT-IV Aceh sedang disiapkan oleh tim publikasi Kwarda Aceh.' }}
                    </p>
                    <p class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-[#8C7A6B]">
                        <i data-lucide="refresh-cw" class="h-3.5 w-3.5 text-[#D97706]"></i>
                        <span>Cek berkala untuk pembaruan resmi</span>
                    </p>
                </div>
            @else
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                        <button
                            type="button"
                            @click="categoryFilter = 'all'"
                            class="shrink-0 cursor-pointer rounded-full px-4 py-1.5 text-xs font-semibold transition"
                            :class="categoryFilter === 'all' ? 'bg-[#B51F20] text-white shadow-xs' : 'border border-[#E7DDD3] bg-white text-[#4A2C1D] hover:bg-[#FAF7F3]'"
                        >
                            Semua ({{ count($newsPayload) }})
                        </button>
                        @foreach($categories as $cat)
                            <button
                                type="button"
                                @click="categoryFilter = {{ Js::from($cat) }}"
                                class="shrink-0 cursor-pointer rounded-full px-4 py-1.5 text-xs font-semibold transition"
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
                            class="h-9 w-full rounded-full border border-[#E7DDD3] bg-white pl-8.5 pr-4 text-xs font-medium text-[#2E1A0F] placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:outline-none"
                        >
                    </div>
                </div>

                <template x-if="leadPost">
                    <article @click="openNews(leadPost)" class="lt4-card-elevated lt4-fade-swap group mt-8 grid cursor-pointer grid-cols-1 overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white transition hover:border-[#B51F20]/40 lg:grid-cols-12">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#EFE6DC] lg:col-span-7 lg:aspect-auto lg:min-h-[380px]">
                            <img :src="leadPost.image" :alt="leadPost.title" class="h-full w-full transform-gpu object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]">
                        </div>

                        <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-5 lg:p-10">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs font-medium">
                                    <span class="rounded-md bg-[#FEF2F2] px-2.5 py-0.5 text-[11px] font-semibold text-[#B51F20] ring-1 ring-[#B51F20]/15" x-text="leadPost.category"></span>
                                    <span class="text-[#8C7A6B]" x-text="leadPost.published_short"></span>
                                </div>
                                <h2 class="mt-4 font-display text-2xl font-bold leading-tight tracking-[-0.02em] text-[#2E1A0F] transition-colors group-hover:text-[#B51F20] sm:text-3xl" x-text="leadPost.title"></h2>
                                <p class="mt-3 text-sm font-normal leading-relaxed text-[#5C4B3E]" x-text="leadPost.excerpt"></p>
                            </div>

                            <div class="mt-6 flex items-center justify-between border-t border-[#F1EAE1] pt-4">
                                <span class="inline-flex items-center gap-2 text-xs font-semibold text-[#B51F20] transition group-hover:gap-3">
                                    <span>Baca Liputan Lengkap</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </span>
                                <span class="text-xs font-medium text-[#8C7A6B]" x-text="leadPost.published"></span>
                            </div>
                        </div>
                    </article>
                </template>

                <div x-show="filteredPosts.length === 0" x-cloak class="mt-8 rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-14 text-center">
                    <p class="text-base font-semibold text-[#2E1A0F]">Tidak ada liputan yang cocok</p>
                    <button type="button" @click="categoryFilter = 'all'; search = ''" class="lt4-press mt-4 inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border border-[#DFD2C5] bg-[#FAF7F3] px-4 text-xs font-semibold text-[#4A2C1D] hover:bg-[#EFE6DC]">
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
                <h2 class="font-display text-2xl font-bold tracking-[-0.02em] text-[#2E1A0F] sm:text-3xl">Liputan Terbaru</h2>
                <span class="text-xs font-medium text-[#8C7A6B]" x-text="filteredPosts.length + ' Artikel'"></span>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="post in gridPosts" :key="categoryFilter + '-' + post.id">
                    <article @click="openNews(post)" class="lt4-smooth-card lt4-fade-swap group flex cursor-pointer flex-col overflow-hidden rounded-[22px] border border-[#E7DDD3] bg-white shadow-xs hover:-translate-y-0.5 hover:border-[#B51F20]/40 hover:shadow-md">
                        <div class="aspect-[16/10] w-full overflow-hidden bg-[#EFE6DC]">
                            <img :src="post.image" :alt="post.title" class="h-full w-full transform-gpu object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs font-medium">
                                    <span class="rounded-md bg-[#FEF2F2] px-2 py-0.5 text-[11px] font-semibold text-[#B51F20] ring-1 ring-[#B51F20]/15" x-text="post.category"></span>
                                    <span class="text-[#8C7A6B]" x-text="post.published_short"></span>
                                </div>
                                <h3 class="mt-3 line-clamp-2 text-base font-semibold leading-snug text-[#2E1A0F] transition-colors group-hover:text-[#B51F20]" x-text="post.title"></h3>
                                <p class="mt-1.5 line-clamp-2 text-xs font-normal leading-relaxed text-[#6B5B4E]" x-text="post.excerpt"></p>
                            </div>
                            <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-[#4A2C1D] transition-colors group-hover:text-[#B51F20]">
                                <span>Baca</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-1"></i>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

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
                    <div class="flex flex-wrap items-center gap-2 text-xs font-medium">
                        <span class="rounded-md bg-[#FEF2F2] px-2.5 py-0.5 text-[11px] font-semibold text-[#B51F20] ring-1 ring-[#B51F20]/15" x-text="selectedNews.category"></span>
                        <span class="text-[#8C7A6B]" x-text="selectedNews.published"></span>
                        <span x-show="selectedNews.competition" class="rounded-md bg-[#FAF3EA] px-2 py-0.5 text-[11px] font-medium text-[#4A2C1D]" x-text="selectedNews.competition"></span>
                    </div>
                    <h3 class="mt-3 font-display text-2xl font-bold leading-tight text-[#2E1A0F]" x-text="selectedNews.title"></h3>
                    <p class="mt-4 whitespace-pre-line text-sm font-normal leading-relaxed text-[#334155]" x-text="selectedNews.content"></p>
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
            newsModalOpen: false,
            selectedNews: null,

            init() {
                this.$watch('newsModalOpen', (open) => {
                    document.body.classList.toggle('overflow-hidden', open);
                });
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
        };
    }
</script>
@endpush
