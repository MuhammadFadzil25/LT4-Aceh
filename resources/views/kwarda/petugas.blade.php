@extends('layouts.dashboard')

@section('title', 'Panitia · Kwarda')
@section('page-heading', 'Panitia')

@section('content')
<div x-data="{ detailModalOpen: false, selectedOfficer: null, typeFilter: 'semua' }" class="space-y-6">

    {{-- HERO TERINTEGRASI + 4 KPI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-5 py-4 text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)] sm:px-6 sm:py-5">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-[Nunito] text-2xl font-black text-white sm:text-[1.75rem]">Daftar Panitia &amp; Unsur Kwarda</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/80">
                    Pembuatan akun dan pengaturan hak akses dikendalikan terpusat melalui Admin IT.
                </p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2.5 border-t border-white/10 pt-3.5 lg:grid-cols-4">
            <button type="button" @click="typeFilter = 'semua'" class="rounded-2xl border px-3.5 py-2.5 text-left backdrop-blur-md transition" :class="typeFilter === 'semua' ? 'border-[#F59E0B] bg-white/[0.16]' : 'border-white/15 bg-white/[0.08] hover:bg-white/[0.12]'">
                <p class="text-[11px] font-bold text-amber-100/80">Total Terdaftar</p>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-white">{{ $stats['total'] }}</p>
            </button>
            <button type="button" @click="typeFilter = 'kwarda'" class="rounded-2xl border px-3.5 py-2.5 text-left backdrop-blur-md transition" :class="typeFilter === 'kwarda' ? 'border-[#F59E0B] bg-white/[0.16]' : 'border-white/15 bg-white/[0.08] hover:bg-white/[0.12]'">
                <p class="text-[11px] font-bold text-amber-100/80">Kwarda</p>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-[#FCD34D]">{{ $stats['kwarda'] }}</p>
            </button>
            <button type="button" @click="typeFilter = 'panitia'" class="rounded-2xl border px-3.5 py-2.5 text-left backdrop-blur-md transition" :class="typeFilter === 'panitia' ? 'border-[#F59E0B] bg-white/[0.16]' : 'border-white/15 bg-white/[0.08] hover:bg-white/[0.12]'">
                <p class="text-[11px] font-bold text-amber-100/80">Panitia</p>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-white">{{ $stats['panitia'] }}</p>
            </button>
            <button type="button" @click="typeFilter = 'kwarda_panitia'" class="rounded-2xl border px-3.5 py-2.5 text-left backdrop-blur-md transition" :class="typeFilter === 'kwarda_panitia' ? 'border-emerald-300 bg-emerald-500/20' : 'border-white/15 bg-white/[0.08] hover:bg-white/[0.12]'">
                <p class="text-[11px] font-bold text-emerald-200">Kwarda &amp; Panitia</p>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-white">{{ $stats['keduanya'] }}</p>
            </button>
        </div>
    </section>

    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3 sm:px-6">
            <h3 class="text-sm font-extrabold text-[#4A2C1D]">Direktori Panitia</h3>
            <div class="inline-flex rounded-xl border border-black/10 bg-white p-0.5 text-[11px]">
                @foreach (['semua' => 'Semua', 'kwarda' => 'Kwarda', 'panitia' => 'Panitia', 'kwarda_panitia' => 'Keduanya'] as $fKey => $fLabel)
                    <button type="button" @click="typeFilter = '{{ $fKey }}'" class="rounded-lg px-2.5 py-1 font-bold transition" :class="typeFilter === '{{ $fKey }}' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'">
                        {{ $fLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-5 py-3">Nama &amp; NTA</th>
                        <th class="px-4 py-3">Afiliasi</th>
                        <th class="px-4 py-3">Email Login</th>
                        <th class="px-4 py-3">Tugas &amp; Izin Modul</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    @foreach ($officers as $officer)
                        @php
                            $cType = $officer->committee_type ?? 'panitia';
                            $cLabel = $officer->committeeTypeLabel();
                            $cBadge = match ($cType) {
                                'kwarda' => 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
                                'kwarda_panitia' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                                default => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
                            };
                            $permLabels = $officer->kwardaPermissionLabels();
                            $officerPayload = [
                                'name' => $officer->name,
                                'email' => $officer->email,
                                'identity_number' => $officer->identity_number ?: '-',
                                'phone' => $officer->phone ?: '-',
                                'position' => $officer->position ?: 'Panitia',
                                'committee_label' => $cLabel,
                                'unit_name' => $officer->unit_name ?: 'Kwartir Daerah Aceh',
                                'is_active' => (bool) $officer->is_active,
                                'permissions' => array_values($permLabels),
                            ];
                        @endphp
                        <tr x-show="typeFilter === 'semua' || typeFilter === '{{ $cType }}'" class="transition hover:bg-[#FAF8F5]/80">
                            <td class="px-5 py-3">
                                <p class="text-sm font-bold text-[#1E293B]">{{ $officer->name }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500">{{ $officer->identity_number ?: '-' }} · {{ $officer->phone ?: '-' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $cBadge }}">
                                    {{ $cLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-600">{{ $officer->email }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#4A2C1D]">{{ $officer->position ?: 'Panitia' }}</p>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    @forelse ($permLabels as $pLabel)
                                        <span class="rounded bg-[#FAF8F5] px-2 py-0.5 text-[10px] font-semibold text-[#7A523B] ring-1 ring-black/[0.06]">{{ $pLabel }}</span>
                                    @empty
                                        <span class="text-[10px] font-semibold text-slate-400">Hanya Lihat</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $officer->is_active ? 'bg-emerald-50 text-[#15803D]' : 'bg-red-50 text-red-700' }}">
                                    {{ $officer->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <button
                                    type="button"
                                    @click="selectedOfficer = {{ Js::from($officerPayload) }}; detailModalOpen = true"
                                    class="inline-flex h-8 items-center rounded-lg border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white"
                                >
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL DETAIL PANITIA (READ-ONLY) --}}
    <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="detailModalOpen = false">
        <template x-if="selectedOfficer">
            <div @click.outside="detailModalOpen = false" class="w-full max-w-md overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="selectedOfficer.committee_label"></p>
                        <h3 class="text-base font-bold" x-text="selectedOfficer.name"></h3>
                    </div>
                    <button type="button" @click="detailModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="space-y-4 p-6 text-xs">
                    <div class="space-y-2 rounded-2xl border border-black/[0.07] bg-[#FAF8F5] p-4">
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Email Login</span>
                            <span class="font-bold text-[#1E293B]" x-text="selectedOfficer.email"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">NTA / Identitas</span>
                            <span class="font-bold text-[#1E293B]" x-text="selectedOfficer.identity_number"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">No. WhatsApp</span>
                            <span class="font-bold text-[#1E293B]" x-text="selectedOfficer.phone"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Afiliasi</span>
                            <span class="font-bold text-[#4A2C1D]" x-text="selectedOfficer.committee_label"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Surat Tugas</span>
                            <span class="text-right font-bold text-[#4A2C1D]" x-text="selectedOfficer.position"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Status Akun</span>
                            <span class="font-bold" :class="selectedOfficer.is_active ? 'text-[#15803D]' : 'text-red-700'" x-text="selectedOfficer.is_active ? 'Aktif' : 'Nonaktif'"></span>
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 font-bold text-[#4A2C1D]">Hak Akses Modul</p>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="perm in selectedOfficer.permissions" :key="'op-'+perm">
                                <span class="rounded-lg bg-[#FAF8F5] px-2.5 py-1 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-black/[0.08]" x-text="perm"></span>
                            </template>
                            <template x-if="selectedOfficer.permissions.length === 0">
                                <span class="text-slate-500">Hanya dapat melihat data.</span>
                            </template>
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="button" @click="detailModalOpen = false" class="rounded-lg bg-[#4A2C1D] px-5 py-2 font-bold text-white hover:bg-[#3B2114]">Tutup</button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
@endsection
