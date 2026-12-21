<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4A2C1D">

    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="shortcut icon" href="{{ asset('images/logos/logo-kwarda-aceh.png') }}">

    <title>
        @hasSection('title')
            @yield('title') — LT4 Aceh
        @else
            Dashboard LT4 Aceh — Seulawah Scout Camp, Pidie, Aceh
        @endif
    </title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900|nunito:600,700,800,900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen overflow-x-hidden bg-[#FAF8F5] font-[Figtree] antialiased text-[#1E293B]">
    @include('partials.penanda-role')

    @php
        $user = auth()->user();
        $role = $user?->effectiveRole() ?? 'kwarcab';
        $roleLabel = $user?->roleLabel($role) ?? 'Pengguna LT4';

        $dashboardRouteName = $user?->dashboardRouteName() ?? 'dashboard';
        $dashboardActive = request()->routeIs('kwarda.dashboard', 'admin.dashboard', 'kwarcab.dashboard', 'juri.dashboard');
        $kwarcabDataActive = request()->routeIs('kwarcab.data.*');
        $kwarcabBindampingActive = request()->routeIs('kwarcab.bindamping.*');
        $kwarcabPinkoncabActive = request()->routeIs('kwarcab.pinkoncab.*');
        $kwarcabPutraActive = request()->routeIs('kwarcab.pendaftaran.regu') && request()->route('gender') === 'putra';
        $kwarcabPutriActive = request()->routeIs('kwarcab.pendaftaran.regu') && request()->route('gender') === 'putri';
        $kwarcabLombaActive = request()->routeIs('kwarcab.lomba');
        $kwarcabTemplateActive = request()->routeIs('kwarcab.template');
        $juriPenilaianActive = request()->routeIs('juri.penilaian');
        $juriRubrikActive = request()->routeIs('juri.rubrik');
        $juriReguActive = request()->routeIs('juri.regu');
        $juriSidebarAssignments = collect();
        $juriActiveLombaCode = null;
        if ($role === 'juri' && $user) {
            $sidebarEvent = \App\Models\Event::where('is_active', true)->first() ?? \App\Models\Event::first();
            if ($sidebarEvent) {
                $juriSidebarAssignments = app(\App\Services\Perlombaan\PenilaianJuriService::class)->daftarPenugasanJuri($user, $sidebarEvent);
                if ($juriPenilaianActive || $juriRubrikActive) {
                    $juriActiveLombaCode = strtoupper((string) request()->query('lomba', $juriSidebarAssignments->first()?->competition?->code ?? ''));
                }
            }
        }
        $adminLogActive = request()->routeIs('admin.log.*');
        $adminEventActive = request()->routeIs('admin.event.*');
        $adminAkunActive = request()->routeIs('admin.akun.*');
        $adminPesertaActive = request()->routeIs('admin.peserta.*', 'admin.regu.*');
        $adminPendaftaranActive = request()->routeIs('admin.pendaftaran.*', 'admin.dokumen.*');
        $adminLombaActive = request()->routeIs('admin.lomba.*');
        $adminJadwalActive = request()->routeIs('admin.jadwal.*');
        $adminNilaiActive = request()->routeIs('admin.nilai.*');
        $adminPublikasiActive = request()->routeIs('admin.publikasi.*');
        $adminArsipActive = request()->routeIs('admin.arsip.*');
        $adminActive = request()->routeIs('kwarda.administrasi*');
        $monitoringActive = request()->routeIs('kwarda.monitoring*');
        $pendaftaranActive = request()->routeIs('kwarda.pendaftaran*');
        $petugasActive = request()->routeIs('kwarda.petugas*');
        $lombaActive = request()->routeIs('kwarda.lomba*');
        $juriActive = request()->routeIs('kwarda.juri*');
        $penilaianJuriActive = request()->routeIs('kwarda.penilaian*');
        $jadwalActive = request()->routeIs('kwarda.jadwal*');
        $publikasiActive = request()->routeIs('kwarda.publikasi*');
        $profileActive = request()->routeIs('profile.*');
        $kwarcabTab = request()->query('tab');

        $navBase = 'group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold transition-all duration-200';
        $navInactive = 'text-slate-600 hover:bg-[#FAF8F5] hover:text-[#4A2C1D]';
        $navActive = 'bg-[#F5EFE9] text-[#4A2C1D] font-bold';
        $sectionLabel = 'px-3 pb-2 pt-5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400';
        $iconBase = 'h-[18px] w-[18px] shrink-0 transition-colors duration-200';
        $iconInactive = 'text-slate-400 group-hover:text-[#4A2C1D]';
        $iconActive = 'text-[#4A2C1D]';

        $initials = collect(explode(' ', trim($user?->name ?? 'LT')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div id="dashboard-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-[2px] transition-opacity duration-300 lg:hidden" aria-hidden="true"></div>

    <aside id="dashboard-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[84vw] -translate-x-full flex-col border-r border-black/[0.07] bg-white transition-transform duration-300 ease-in-out lg:translate-x-0">

        {{-- Header Sidebar Brand --}}
        <div class="flex h-[82px] shrink-0 items-center justify-between border-b border-black/[0.06] px-5">
            <a href="{{ route($dashboardRouteName) }}" class="flex min-w-0 items-center gap-2.5">
                <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Logo Kwarda Aceh" class="h-11 w-11 shrink-0 object-contain">
                <div class="min-w-0">
                    <h1 class="font-[Nunito] text-[24px] font-black leading-none tracking-[-1px]">
                        <span class="text-[#4A2C1D]">LT4</span><span class="text-[#D97706]">Aceh</span>
                    </h1>
                    <p class="ml-0.5 mt-1 truncate text-[10px] font-extrabold uppercase tracking-[0.11em] text-slate-500">
                        Seulawah Scout Camp · Pidie
                    </p>
                </div>
            </a>

            <button type="button" id="dashboard-sidebar-close" class="ml-2 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 lg:hidden" aria-label="Tutup sidebar">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        {{-- Navigasi Terisolasi per Role (Tanpa Akses Cepat Publik) --}}
        <nav class="flex-1 overflow-y-auto px-4 pb-5 pt-3">
            <p class="{{ $sectionLabel }} pt-2">Menu Utama</p>
            <div class="space-y-1">
                <a href="{{ route($dashboardRouteName) }}"
                    @if ($dashboardActive) aria-current="page" @endif
                    class="{{ $navBase }} {{ $dashboardActive ? $navActive : $navInactive }}">
                    @if ($dashboardActive)
                        <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                    @endif
                    <i data-lucide="layout-dashboard" class="{{ $iconBase }} {{ $dashboardActive ? $iconActive : $iconInactive }}"></i>
                    <span>{{ $role === 'admin_it' ? 'Dashboard Admin IT' : ($role === 'kwarda_panitia' ? 'Ringkasan Kwarda' : ($role === 'kwarcab' ? 'Dashboard Kwarcab' : 'Dashboard Dewan Juri')) }}</span>
                </a>
            </div>

            @if ($role === 'admin_it')
                <div class="mt-1 space-y-1">
                    <a href="{{ route('admin.log.index') }}"
                        @if ($adminLogActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminLogActive ? $navActive : $navInactive }}">
                        @if ($adminLogActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="activity" class="{{ $iconBase }} {{ $adminLogActive ? $iconActive : $iconInactive }}"></i>
                        <span>Log Aktivitas</span>
                    </a>
                </div>

                <p class="{{ $sectionLabel }}">Manajemen Sistem</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.event.index') }}"
                        @if ($adminEventActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminEventActive ? $navActive : $navInactive }}">
                        @if ($adminEventActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="layers" class="{{ $iconBase }} {{ $adminEventActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Event</span>
                    </a>

                    <a href="{{ route('admin.akun.index') }}"
                        @if ($adminAkunActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminAkunActive ? $navActive : $navInactive }}">
                        @if ($adminAkunActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="users" class="{{ $iconBase }} {{ $adminAkunActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Akun</span>
                    </a>

                    <a href="{{ route('admin.peserta.index') }}"
                        @if ($adminPesertaActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminPesertaActive ? $navActive : $navInactive }}">
                        @if ($adminPesertaActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="clipboard-check" class="{{ $iconBase }} {{ $adminPesertaActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Peserta &amp; Regu</span>
                    </a>

                    <a href="{{ route('admin.pendaftaran.index') }}"
                        @if ($adminPendaftaranActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminPendaftaranActive ? $navActive : $navInactive }}">
                        @if ($adminPendaftaranActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="folder-down" class="{{ $iconBase }} {{ $adminPendaftaranActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Pendaftaran</span>
                    </a>

                    <a href="{{ route('admin.lomba.index') }}"
                        @if ($adminLombaActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminLombaActive ? $navActive : $navInactive }}">
                        @if ($adminLombaActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="trophy" class="{{ $iconBase }} {{ $adminLombaActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Lomba</span>
                    </a>

                    <a href="{{ route('admin.jadwal.index') }}"
                        @if ($adminJadwalActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminJadwalActive ? $navActive : $navInactive }}">
                        @if ($adminJadwalActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="calendar-clock" class="{{ $iconBase }} {{ $adminJadwalActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Jadwal</span>
                    </a>

                    <a href="{{ route('admin.nilai.index') }}"
                        @if ($adminNilaiActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminNilaiActive ? $navActive : $navInactive }}">
                        @if ($adminNilaiActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="shield-alert" class="{{ $iconBase }} {{ $adminNilaiActive ? $iconActive : $iconInactive }}"></i>
                        <span>Eskalasi &amp; Override Nilai</span>
                    </a>

                    <a href="{{ route('admin.publikasi.index') }}"
                        @if ($adminPublikasiActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminPublikasiActive ? $navActive : $navInactive }}">
                        @if ($adminPublikasiActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="newspaper" class="{{ $iconBase }} {{ $adminPublikasiActive ? $iconActive : $iconInactive }}"></i>
                        <span>Berita &amp; Publikasi</span>
                    </a>

                    <a href="{{ route('admin.arsip.index') }}"
                        @if ($adminArsipActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminArsipActive ? $navActive : $navInactive }}">
                        @if ($adminArsipActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="rotate-ccw" class="{{ $iconBase }} {{ $adminArsipActive ? $iconActive : $iconInactive }}"></i>
                        <span>Arsip &amp; Pemulihan</span>
                    </a>
                </div>
            @elseif ($role === 'kwarda_panitia')
                <div class="mt-1 space-y-1">
                    <a href="{{ route('kwarda.administrasi') }}"
                        @if ($adminActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $adminActive ? $navActive : $navInactive }}">
                        @if ($adminActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="file-check-2" class="{{ $iconBase }} {{ $adminActive ? $iconActive : $iconInactive }}"></i>
                        <span>Administrasi</span>
                    </a>

                    <a href="{{ route('kwarda.pendaftaran.index') }}"
                        @if ($pendaftaranActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $pendaftaranActive ? $navActive : $navInactive }}">
                        @if ($pendaftaranActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="folder-down" class="{{ $iconBase }} {{ $pendaftaranActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Pendaftaran</span>
                    </a>

                    <a href="{{ route('kwarda.lomba.index') }}"
                        @if ($lombaActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $lombaActive ? $navActive : $navInactive }}">
                        @if ($lombaActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="trophy" class="{{ $iconBase }} {{ $lombaActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Lomba</span>
                    </a>

                    <a href="{{ route('kwarda.jadwal.index') }}"
                        @if ($jadwalActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $jadwalActive ? $navActive : $navInactive }}">
                        @if ($jadwalActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="calendar-clock" class="{{ $iconBase }} {{ $jadwalActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Jadwal</span>
                    </a>

                    <a href="{{ route('kwarda.juri.index') }}"
                        @if ($juriActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $juriActive ? $navActive : $navInactive }}">
                        @if ($juriActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="user-round-check" class="{{ $iconBase }} {{ $juriActive ? $iconActive : $iconInactive }}"></i>
                        <span>Manajemen Juri</span>
                    </a>

                    @if ($user?->hasKwardaPermission('lihat_penilaian_juri'))
                        <a href="{{ route('kwarda.penilaian.index') }}"
                            @if ($penilaianJuriActive) aria-current="page" @endif
                            class="{{ $navBase }} {{ $penilaianJuriActive ? $navActive : $navInactive }}">
                            @if ($penilaianJuriActive)
                                <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                            @endif
                            <i data-lucide="award" class="{{ $iconBase }} {{ $penilaianJuriActive ? $iconActive : $iconInactive }}"></i>
                            <span>Penilaian Dewan Juri</span>
                        </a>
                    @endif

                    <a href="{{ route('kwarda.monitoring.index') }}"
                        @if ($monitoringActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $monitoringActive ? $navActive : $navInactive }}">
                        @if ($monitoringActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="activity" class="{{ $iconBase }} {{ $monitoringActive ? $iconActive : $iconInactive }}"></i>
                        <span>Operasional Hari-H</span>
                    </a>

                    <a href="{{ route('kwarda.petugas.index') }}"
                        @if ($petugasActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $petugasActive ? $navActive : $navInactive }}">
                        @if ($petugasActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="shield-check" class="{{ $iconBase }} {{ $petugasActive ? $iconActive : $iconInactive }}"></i>
                        <span>Panitia</span>
                    </a>

                    <a href="{{ route('kwarda.publikasi.index') }}"
                        @if ($publikasiActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $publikasiActive ? $navActive : $navInactive }}">
                        @if ($publikasiActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="newspaper" class="{{ $iconBase }} {{ $publikasiActive ? $iconActive : $iconInactive }}"></i>
                        <span>Berita &amp; Publikasi</span>
                    </a>
                </div>
            @elseif ($role === 'kwarcab')
                <div class="mt-1 space-y-1">
                    <a href="{{ route('kwarcab.data.index') }}"
                        @if ($kwarcabDataActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $kwarcabDataActive ? $navActive : $navInactive }}">
                        @if ($kwarcabDataActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="building-2" class="{{ $iconBase }} {{ $kwarcabDataActive ? $iconActive : $iconInactive }}"></i>
                        <span>Data Kwarcab</span>
                    </a>
                    <a href="{{ route('kwarcab.bindamping.index') }}"
                        @if ($kwarcabBindampingActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $kwarcabBindampingActive ? $navActive : $navInactive }}">
                        @if ($kwarcabBindampingActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="user-round-check" class="{{ $iconBase }} {{ $kwarcabBindampingActive ? $iconActive : $iconInactive }}"></i>
                        <span>Data Bindamping</span>
                    </a>
                    <a href="{{ route('kwarcab.pinkoncab.index') }}"
                        @if ($kwarcabPinkoncabActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $kwarcabPinkoncabActive ? $navActive : $navInactive }}">
                        @if ($kwarcabPinkoncabActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="shield-check" class="{{ $iconBase }} {{ $kwarcabPinkoncabActive ? $iconActive : $iconInactive }}"></i>
                        <span>Data Pinkoncab</span>
                    </a>
                    <a href="{{ route('kwarcab.pendaftaran.regu', 'putra') }}"
                        @if ($kwarcabPutraActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $kwarcabPutraActive ? $navActive : $navInactive }}">
                        @if ($kwarcabPutraActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="users" class="{{ $iconBase }} {{ $kwarcabPutraActive ? $iconActive : $iconInactive }}"></i>
                        <span>Regu Putra</span>
                    </a>
                    <a href="{{ route('kwarcab.pendaftaran.regu', 'putri') }}"
                        @if ($kwarcabPutriActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $kwarcabPutriActive ? $navActive : $navInactive }}">
                        @if ($kwarcabPutriActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="users" class="{{ $iconBase }} {{ $kwarcabPutriActive ? $iconActive : $iconInactive }}"></i>
                        <span>Regu Putri</span>
                    </a>
                    <a href="{{ route('kwarcab.lomba') }}"
                        @if ($kwarcabLombaActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $kwarcabLombaActive ? $navActive : $navInactive }}">
                        @if ($kwarcabLombaActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="trophy" class="{{ $iconBase }} {{ $kwarcabLombaActive ? $iconActive : $iconInactive }}"></i>
                        <span>Lomba &amp; Capaian</span>
                    </a>
                    <a href="{{ route('kwarcab.template') }}"
                        @if ($kwarcabTemplateActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $kwarcabTemplateActive ? $navActive : $navInactive }}">
                        @if ($kwarcabTemplateActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="folder-down" class="{{ $iconBase }} {{ $kwarcabTemplateActive ? $iconActive : $iconInactive }}"></i>
                        <span>Alur &amp; Template</span>
                    </a>
                </div>
            @elseif ($role === 'juri')
                <div class="mt-1 space-y-1">
                    @forelse ($juriSidebarAssignments as $ja)
                        @php
                            $jaComp = $ja->competition;
                            $jaActive = ($juriPenilaianActive || $juriRubrikActive) && $juriActiveLombaCode === strtoupper((string) $jaComp?->code);
                        @endphp
                        @if ($jaComp)
                            <a href="{{ route('juri.penilaian', ['lomba' => $jaComp->code]) }}"
                                @if ($jaActive) aria-current="page" @endif
                                class="{{ $navBase }} {{ $jaActive ? $navActive : $navInactive }}">
                                @if ($jaActive)
                                    <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                                @endif
                                <i data-lucide="trophy" class="{{ $iconBase }} {{ $jaActive ? $iconActive : $iconInactive }}"></i>
                                <span class="truncate">{{ $jaComp->name }}</span>
                            </a>
                        @endif
                    @empty
                        <p class="px-3 py-2 text-xs font-medium text-slate-400">Belum ada lomba ditugaskan</p>
                    @endforelse

                    <a href="{{ route('juri.regu') }}"
                        @if ($juriReguActive) aria-current="page" @endif
                        class="{{ $navBase }} {{ $juriReguActive ? $navActive : $navInactive }}">
                        @if ($juriReguActive)
                            <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                        @endif
                        <i data-lucide="users" class="{{ $iconBase }} {{ $juriReguActive ? $iconActive : $iconInactive }}"></i>
                        <span>Data Regu</span>
                    </a>
                </div>
            @endif

            <div class="mt-1 space-y-1">
                <a href="{{ route('profile.edit') }}"
                    @if ($profileActive) aria-current="page" @endif
                    class="{{ $navBase }} {{ $profileActive ? $navActive : $navInactive }}">
                    @if ($profileActive)
                        <span class="absolute bottom-2 left-0 top-2 w-[3px] rounded-r-full bg-[#4A2C1D]"></span>
                    @endif
                    <i data-lucide="user-round" class="{{ $iconBase }} {{ $profileActive ? $iconActive : $iconInactive }}"></i>
                    <span>Profil</span>
                </a>
            </div>

            <div class="mt-3 border-t border-black/[0.06] pt-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="group flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold text-[#B51F20] transition-all duration-200 hover:bg-red-50 hover:text-[#8F1718]">
                        <i data-lucide="log-out" class="h-[18px] w-[18px] shrink-0 text-[#B51F20] transition-colors group-hover:text-[#8F1718]"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    {{-- AREA UTAMA --}}
    <div class="min-h-screen min-w-0 overflow-x-hidden lg:pl-72">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 border-b border-black/[0.06] bg-white/95 backdrop-blur-xl">
            <div class="flex h-[64px] items-center justify-between gap-3 px-3.5 sm:h-[76px] sm:gap-4 sm:px-6 lg:px-8">

                <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">
                    <button
                        type="button"
                        id="dashboard-sidebar-toggle"
                        aria-label="Buka navigasi"
                        aria-expanded="false"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-black/10 bg-white text-gray-700 transition hover:bg-gray-50 lg:hidden"
                    >
                        <i data-lucide="menu" class="h-5 w-5"></i>
                    </button>

                    <div class="min-w-0">
                        <p class="truncate text-[11px] font-semibold text-[#7A523B] sm:text-xs">
                            LT4 Aceh · {{ $roleLabel }}
                        </p>
                        <h1 class="truncate text-sm font-extrabold tracking-tight text-gray-900 sm:text-base lg:text-xl">
                            @yield('page-heading', 'Dashboard')
                        </h1>
                    </div>
                </div>

                {{-- Informasi Pengguna (Klik menuju Profil) --}}
                <a href="{{ route('profile.edit') }}" class="flex shrink-0 items-center gap-3 rounded-2xl border border-black/[0.06] bg-[#FAF8F5] px-3 py-1.5 transition hover:border-[#D97706]/40 hover:bg-white">
                    <div class="hidden text-right sm:block">
                        <p class="max-w-[210px] truncate text-xs font-extrabold text-gray-900">
                            {{ $user?->name ?? 'Pengguna LT4' }}
                        </p>
                        <p class="max-w-[210px] truncate text-[11px] font-medium text-slate-500">
                            {{ $user?->position ?: $roleLabel }}
                        </p>
                    </div>

                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#4A2C1D] text-xs font-extrabold text-[#FCD34D]">
                        {{ $initials }}
                    </div>
                </a>
            </div>
        </header>

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="px-4 pt-4 sm:px-6 lg:px-8">
                <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                    <div class="mb-1.5 flex items-center gap-2 font-extrabold">
                        <i data-lucide="alert-circle" class="h-4 w-4"></i>
                        <span>Ada data yang perlu diperiksa:</span>
                    </div>
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- KONTEN HALAMAN --}}
        <main class="min-h-[calc(100vh-150px)] px-3.5 py-4 sm:px-6 sm:py-6 lg:px-8">
            @yield('content')
        </main>

        {{-- FOOTER --}}
        <footer class="border-t border-black/[0.06] bg-white/70">
            <div class="flex flex-col items-center justify-between gap-2 px-4 py-5 text-center sm:flex-row sm:px-6 sm:text-left lg:px-8">
                <div>
                    <p class="text-xs font-semibold text-gray-600">
                        © {{ date('Y') }} LT4 Aceh · Kwartir Daerah Gerakan Pramuka Aceh
                    </p>
                </div>

                <div class="flex items-center gap-2 text-[11px] font-semibold text-gray-500">
                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                    <span>{{ $roleLabel }}</span>
                </div>
            </div>
        </footer>
    </div>

    @if ($user?->role === 'admin_it')
        @include('partials.modal-sistem')
    @endif

    {{-- SIDEBAR MOBILE & SYSTEM MODAL SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('dashboard-sidebar');
            const overlay = document.getElementById('dashboard-sidebar-overlay');
            const toggle = document.getElementById('dashboard-sidebar-toggle');
            const close = document.getElementById('dashboard-sidebar-close');

            const sysModal = document.getElementById('systemModal');
            const openSysBtn = document.getElementById('openSystemModal');
            const closeSysBtn = document.getElementById('closeSystemModal');

            function openSidebar() {
                sidebar?.classList.remove('-translate-x-full');
                overlay?.classList.remove('hidden');
                toggle?.setAttribute('aria-expanded', 'true');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                sidebar?.classList.add('-translate-x-full');
                overlay?.classList.add('hidden');
                toggle?.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
            }

            function openSysModal() {
                sysModal?.classList.remove('hidden');
                sysModal?.classList.add('flex');
                window.refreshLucide?.();
            }

            function closeSysModal() {
                sysModal?.classList.add('hidden');
                sysModal?.classList.remove('flex');
            }

            toggle?.addEventListener('click', function () {
                const isOpen = !sidebar?.classList.contains('-translate-x-full');
                isOpen ? closeSidebar() : openSidebar();
            });

            close?.addEventListener('click', closeSidebar);
            overlay?.addEventListener('click', closeSidebar);

            openSysBtn?.addEventListener('click', openSysModal);
            closeSysBtn?.addEventListener('click', closeSysModal);
            sysModal?.addEventListener('click', function (e) {
                if (e.target === sysModal) closeSysModal();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeSidebar();
                    closeSysModal();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) {
                    closeSidebar();
                }
            });
        });
    </script>

    @stack('scripts')

    @if (session('juri_welcome_modal'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const runWelcome = () => {
                    if (!window.Lt4Swal) {
                        setTimeout(runWelcome, 60);
                        return;
                    }
                    window.Lt4Swal.fire({
                        icon: 'info',
                        title: @json('Selamat Datang, '.($user?->name ?? 'Dewan Juri')),
                        html: `
                            <div style="text-align:left;font-size:13px;line-height:1.55;color:#334155;">
                                <p style="margin-bottom:10px;color:#475569;">Anda masuk sebagai <strong>Dewan Juri</strong>. Berikut panduan singkat fitur penilaian Anda:</p>
                                <div style="display:grid;gap:8px;">
                                    <div style="padding:10px 12px;border-radius:12px;background:#FAF8F5;border:1px solid #E7DDD3;">
                                        <strong style="color:#4A2C1D;">1. Pilih Lomba &amp; Kategori Regu</strong><br>
                                        Pilih lomba di sidebar kiri, lalu pastikan tab <strong>Regu Putra</strong> atau <strong>Regu Putri</strong> sudah tepat sebelum mengisi nilai.
                                    </div>
                                    <div style="padding:10px 12px;border-radius:12px;background:#FAF8F5;border:1px solid #E7DDD3;">
                                        <strong style="color:#4A2C1D;">2. Input Nilai &amp; Pantau Panel Juri</strong><br>
                                        Klik <strong>Input Nilai</strong> pada baris regu dan pantau status pengisian <strong>Juri 1, Juri 2, Juri 3</strong> secara berkala.
                                    </div>
                                    <div style="padding:10px 12px;border-radius:12px;background:#FAF8F5;border:1px solid #E7DDD3;">
                                        <strong style="color:#4A2C1D;">3. Unggah Foto &amp; Berkas Asli</strong><br>
                                        Ambil foto lembar nilai langsung di kolom <strong>Foto Berkas</strong> dan arsipkan <strong>Berkas Asli Penilaian</strong> setelah selesai.
                                    </div>
                                </div>
                            </div>
                        `,
                        confirmButtonText: 'Mulai Menilai',
                    });
                };
                runWelcome();
            });
        </script>
    @endif

    @if (session('kwarcab_welcome_modal'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const runKwarcabWelcome = () => {
                    if (!window.Lt4Swal) {
                        setTimeout(runKwarcabWelcome, 60);
                        return;
                    }
                    window.Lt4Swal.fire({
                        icon: 'info',
                        title: @json('Panduan Pendaftaran · '.($user?->name ?? 'Kwarcab')),
                        html: `
                            <div style="text-align:left;font-size:13px;line-height:1.55;color:#334155;">
                                <p style="margin-bottom:10px;color:#475569;">Ikuti <strong>5 langkah mudah</strong> berikut secara berurutan agar pendaftaran kontingen berjalan lancar:</p>
                                <div style="display:grid;gap:7px;">
                                    <div style="padding:8px 12px;border-radius:12px;background:#FAF8F5;border:1px solid #E7DDD3;">
                                        <strong style="color:#4A2C1D;">1. Data Kwarcab</strong><br>Isi identitas, kontak, dan unggah 2 dokumen resmi Kwarcab.
                                    </div>
                                    <div style="padding:8px 12px;border-radius:12px;background:#FAF8F5;border:1px solid #E7DDD3;">
                                        <strong style="color:#4A2C1D;">2. Data Bindamping</strong><br>Lengkapi biodata &amp; 4 berkas Pembina Pendamping Putra dan Putri.
                                    </div>
                                    <div style="padding:8px 12px;border-radius:12px;background:#FAF8F5;border:1px solid #E7DDD3;">
                                        <strong style="color:#4A2C1D;">3. Data Pinkoncab</strong><br>Lengkapi biodata &amp; 3 berkas Pimpinan Kontingen Putra dan Putri.
                                    </div>
                                    <div style="padding:8px 12px;border-radius:12px;background:#FAF8F5;border:1px solid #E7DDD3;">
                                        <strong style="color:#4A2C1D;">4. Regu Putra &amp; Regu Putri</strong><br>Isi asal sekolah, daftarkan <strong>6 Inti + 2 Cadangan (8 siswa)</strong>, lalu unggah berkas tiap siswa.
                                    </div>
                                    <div style="padding:8px 12px;border-radius:12px;background:#FAF8F5;border:1px solid #E7DDD3;">
                                        <strong style="color:#4A2C1D;">5. Submit Pendaftaran</strong><br>Klik <strong>Submit Pendaftaran</strong> pada masing-masing regu setelah semua lengkap.
                                    </div>
                                </div>
                            </div>
                        `,
                        confirmButtonText: 'Mulai Mengisi',
                    });
                };
                runKwarcabWelcome();
            });
        </script>
    @endif

    @if (session('success') || session('status') || session('error') || $errors->any())
        <script id="lt4-flash-data" type="application/json">@json([
            'success' => session('success') ?: session('status'),
            'error' => session('error') ?: ($errors->any() ? $errors->first() : null),
        ])</script>
    @endif

</body>
</html>
