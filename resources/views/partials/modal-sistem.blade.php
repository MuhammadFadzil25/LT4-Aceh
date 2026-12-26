<div
    id="systemModal"
    class="fixed inset-0 z-[99999] hidden items-center justify-center bg-slate-950/50 p-5 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="systemModalTitle"
>
    <div id="systemModalPanel" class="w-full max-w-3xl overflow-hidden rounded-3xl border border-[#E7DDD3] bg-white shadow-[0_30px_100px_rgba(74,44,29,0.25)]">
        {{-- HEADER --}}
        <div class="flex items-center justify-between border-b border-slate-200 bg-[#FAFBFC] px-7 py-5">
            <div class="flex items-center gap-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#FAF7F4] text-[#4A2C1D] ring-1 ring-[#E7DDD3]">
                    <i data-lucide="settings" class="h-5 w-5"></i>
                </div>

                <div>
                    <h2 id="systemModalTitle" class="font-display text-lg font-bold tracking-tight text-[#2E1A0F]">
                        Pengaturan &amp; Pusat Kendali Sistem
                    </h2>
                    <p class="mt-0.5 text-xs font-medium text-slate-500">
                        Kelola konfigurasi utama &amp; switch akses LT4 Aceh
                    </p>
                </div>
            </div>

            <button
                type="button"
                id="closeSystemModal"
                class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-400 transition hover:border-red-200 hover:bg-red-50 hover:text-red-500"
                aria-label="Tutup"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        {{-- CONTENT --}}
        <div class="max-h-[70vh] overflow-y-auto p-6">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                {{-- Switch ke Kwarda --}}
                <form method="POST" action="{{ route('dashboard.switch-role') }}">
                    @csrf
                    <input type="hidden" name="role" value="kwarda">
                    <button type="submit" class="group flex w-full items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-[#4A2C1D]/30 hover:bg-[#FAF7F4]">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FAF7F4] text-[#4A2C1D]">
                            <i data-lucide="shield-check" class="h-5 w-5"></i>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-[#2E1A0F]">Mode Kwarda Aceh</span>
                            <span class="mt-1 block text-xs font-normal leading-relaxed text-slate-500">Masuk ke pemantauan administrasi, lomba &amp; publikasi.</span>
                        </span>
                        <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-[#4A2C1D]"></i>
                    </button>
                </form>

                {{-- Switch ke Panitia --}}
                <form method="POST" action="{{ route('dashboard.switch-role') }}">
                    @csrf
                    <input type="hidden" name="role" value="panitia">
                    <button type="submit" class="group flex w-full items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-[#4A2C1D]/30 hover:bg-[#FAF7F4]">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FEF2F2] text-[#B51F20]">
                            <i data-lucide="file-check-2" class="h-5 w-5"></i>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-[#2E1A0F]">Mode Panitia LT-IV</span>
                            <span class="mt-1 block text-xs font-normal leading-relaxed text-slate-500">Verifikasi berkas regu, jadwal, dan penugasan juri.</span>
                        </span>
                        <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-[#4A2C1D]"></i>
                    </button>
                </form>

                {{-- Switch ke Kwarcab --}}
                <form method="POST" action="{{ route('dashboard.switch-role') }}">
                    @csrf
                    <input type="hidden" name="role" value="kwarcab">
                    <button type="submit" class="group flex w-full items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-[#4A2C1D]/30 hover:bg-[#FAF7F4]">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-[#B45309]">
                            <i data-lucide="users" class="h-5 w-5"></i>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-[#2E1A0F]">Mode Operator Kwarcab</span>
                            <span class="mt-1 block text-xs font-normal leading-relaxed text-slate-500">Tinjau form pendaftaran 6 Inti + 2 Cadangan.</span>
                        </span>
                        <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-[#4A2C1D]"></i>
                    </button>
                </form>

                {{-- Switch ke Dewan Juri --}}
                <form method="POST" action="{{ route('dashboard.switch-role') }}">
                    @csrf
                    <input type="hidden" name="role" value="juri">
                    <button type="submit" class="group flex w-full items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-[#4A2C1D]/30 hover:bg-[#FAF7F4]">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-[#15803D]">
                            <i data-lucide="clipboard-check" class="h-5 w-5"></i>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-extrabold text-[#1E293B]">Mode Dewan Juri</span>
                            <span class="mt-1 block text-xs font-medium leading-relaxed text-slate-500">Simulasi input nilai kode regu &amp; eskalasi telat.</span>
                        </span>
                        <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-[#4A2C1D]"></i>
                    </button>
                </form>

                {{-- Reset ke Admin IT --}}
                <form method="POST" action="{{ route('dashboard.switch-role') }}">
                    @csrf
                    <input type="hidden" name="role" value="reset">
                    <button type="submit" class="group flex w-full items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-[#4A2C1D]/30 hover:bg-[#FAF7F4]">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <i data-lucide="shield-check" class="h-5 w-5"></i>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-extrabold text-[#1E293B]">Kembali ke Admin IT</span>
                            <span class="mt-1 block text-xs font-medium leading-relaxed text-slate-500">Mode kendali penuh CRUD &amp; log aktivitas.</span>
                        </span>
                        <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-[#4A2C1D]"></i>
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
