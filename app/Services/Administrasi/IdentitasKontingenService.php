<?php

namespace App\Services\Administrasi;

use App\Models\ContingentLeader;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class IdentitasKontingenService
{
    public function cleanRegionName(?string $name): string
    {
        return trim((string) preg_replace('/^(Kota|Kab\.)\s+/u', '', $name ?? '-'));
    }

    public function kwarcabTitle(?string $name): string
    {
        return 'Kwarcab '.$this->cleanRegionName($name);
    }

    public function resolveKwarcabForUser(User $user): Kwarcab
    {
        if ($user->kwarcab) {
            return $user->kwarcab;
        }

        return Kwarcab::where('is_dummy_showcase', true)->orderBy('code')->first()
            ?? Kwarcab::orderBy('code')->firstOrFail();
    }

    public function teamDisplayName(Team $team): string
    {
        $region = $this->cleanRegionName($team->kwarcab?->name);
        $gender = $team->gender === 'putra' ? 'Putra' : 'Putri';

        return trim($region.' '.$gender);
    }

    /**
     * @return array{group: string, label: string, badge: string, dot: string}
     */
    public function unifiedAdminStatus(string $status): array
    {
        return match ($status) {
            'tahap_2_sah' => [
                'group' => 'lolos_lapangan',
                'label' => 'Lolos Administrasi Lapangan',
                'badge' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                'dot' => 'bg-[#15803D]',
            ],
            'tahap_1_sah' => [
                'group' => 'lolos_administrasi',
                'label' => 'Lolos Administrasi',
                'badge' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                'dot' => 'bg-sky-500',
            ],
            'terkunci', 'tahap_1_revisi' => [
                'group' => 'proses_verifikasi',
                'label' => 'Proses Verifikasi',
                'badge' => 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
                'dot' => 'bg-[#D97706]',
            ],
            default => [
                'group' => 'belum_submit',
                'label' => 'Sedang Melengkapi',
                'badge' => 'bg-slate-100 text-slate-600 ring-1 ring-slate-200',
                'dot' => 'bg-slate-400',
            ],
        };
    }

    /**
     * @return array{label: string, badge: string}
     */
    public function teamStatusUi(string $status): array
    {
        return match ($status) {
            'tahap_2_sah' => [
                'label' => 'Lolos Administrasi Lapangan',
                'badge' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
            ],
            'tahap_1_sah' => [
                'label' => 'Lolos Administrasi',
                'badge' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
            ],
            'terkunci', 'tahap_1_revisi' => [
                'label' => 'Proses Verifikasi',
                'badge' => 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
            ],
            default => [
                'label' => 'Sedang Melengkapi',
                'badge' => 'bg-slate-100 text-slate-600 ring-1 ring-slate-200',
            ],
        };
    }

    public function participantPhotoUrl(?Participant $participant): string
    {
        if ($participant?->photo_path) {
            if (str_starts_with($participant->photo_path, 'images/')) {
                return asset($participant->photo_path);
            }

            if (Storage::disk('local')->exists($participant->photo_path) || Storage::disk('public')->exists($participant->photo_path)) {
                return route('dokumen.foto.peserta', $participant);
            }
        }

        $gender = $participant?->team?->gender ?? 'putra';

        return asset($gender === 'putri' ? 'images/avatars/pramuka-putri.svg' : 'images/avatars/pramuka-putra.svg');
    }

    public function advisorPhotoUrl(?TeamAdvisor $advisor, string $gender = 'putra'): string
    {
        if ($advisor?->photo_path) {
            if (str_starts_with($advisor->photo_path, 'images/')) {
                return asset($advisor->photo_path);
            }

            if (Storage::disk('local')->exists($advisor->photo_path) || Storage::disk('public')->exists($advisor->photo_path)) {
                return route('dokumen.foto.bindamping', $advisor);
            }
        }

        return asset($gender === 'putri' ? 'images/avatars/pramuka-putri.svg' : 'images/avatars/pramuka-putra.svg');
    }

    public function pinkoncabPhotoUrl(?ContingentLeader $leader, string $gender = 'putra'): string
    {
        if ($leader?->photo_path) {
            if (str_starts_with($leader->photo_path, 'images/')) {
                return asset($leader->photo_path);
            }

            if (Storage::disk('local')->exists($leader->photo_path) || Storage::disk('public')->exists($leader->photo_path)) {
                return route('dokumen.foto.pinkoncab', $leader);
            }
        }

        return asset($gender === 'putri' ? 'images/avatars/pramuka-putri.svg' : 'images/avatars/pramuka-putra.svg');
    }
}
