@php
    $isUpdating = ($notice['mode'] ?? 'empty') === 'updating';
    $boxClass = $isUpdating
        ? 'border-[#F59E0B]/40 border-l-[#D97706] bg-gradient-to-r from-[#FFFBEB] via-[#FFFDF7] to-white'
        : 'border-[#E7DDD3] border-l-[#4A2C1D] bg-[#FAF7F3]';
    $iconWrapClass = $isUpdating
        ? 'bg-[#FEF3C7] text-[#B45309] ring-1 ring-[#F59E0B]/30'
        : 'bg-white text-[#4A2C1D] ring-1 ring-[#E7DDD3]';
    $badgeClass = $isUpdating
        ? 'bg-[#FEF3C7] text-[#92400E] ring-1 ring-[#F59E0B]/35'
        : 'bg-white text-[#4A2C1D] ring-1 ring-[#DFD2C5]';
@endphp

<section class="bg-white py-5 sm:py-6" aria-label="Pemberitahuan pembaruan resmi">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 rounded-[22px] border border-l-4 px-5 py-4 shadow-xs sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5 {{ $boxClass }}">
            <div class="flex items-start gap-3.5">
                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $iconWrapClass }}">
                    <i data-lucide="clock" class="h-5 w-5"></i>
                </span>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-[0.12em] {{ $badgeClass }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $isUpdating ? 'animate-pulse bg-[#D97706]' : 'bg-[#4A2C1D]' }}"></span>
                            <span>{{ $notice['badge'] ?? 'Pemberitahuan' }}</span>
                        </span>
                        @if(!empty($updatedLabel))
                            <span class="text-[11px] font-semibold text-[#8C7A6B]">{{ $updatedLabel }}</span>
                        @endif
                    </div>
                    <h2 class="mt-1.5 font-display text-base font-extrabold leading-snug text-[#2E1A0F] sm:text-lg">
                        {{ $notice['title'] }}
                    </h2>
                    <p class="mt-1 text-xs font-medium leading-relaxed text-[#5C4B3E] sm:text-sm">
                        {{ $notice['message'] }}
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2 self-start rounded-full border border-[#E7DDD3] bg-white px-4 py-2 text-[11px] font-extrabold text-[#4A2C1D] sm:self-center">
                <i data-lucide="refresh-cw" class="h-3.5 w-3.5 text-[#D97706]"></i>
                <span>Cek berkala untuk pembaruan resmi</span>
            </div>
        </div>
    </div>
</section>
