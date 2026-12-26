<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\RegistrationTemplate;
use App\Models\Team;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\Administrasi\SyaratBerkasService;

class PendaftaranController extends Controller
{
    public function __construct(private readonly JadwalPendaftaranService $jadwalPendaftaranService) {}

    public function index()
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();

        $kwarcabsCount = Kwarcab::count();
        $totalTeams = Team::where('event_id', $activeEvent->id)->count();
        $verifiedTeams = Team::where('event_id', $activeEvent->id)
            ->whereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah'])
            ->count();
        $competitionsCount = Competition::where('event_id', $activeEvent->id)->count();

        $templates = RegistrationTemplate::where('event_id', $activeEvent->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $registrationWindow = $this->jadwalPendaftaranService->registrationWindowState($activeEvent);

        $regOpenAt = $activeEvent->registration_open_at?->copy()->timezone('Asia/Jakarta');
        $regCloseAt = $activeEvent->registration_close_at?->copy()->timezone('Asia/Jakarta');
        $registrationPeriodShort = match (true) {
            $regOpenAt && $regCloseAt => $regOpenAt->translatedFormat('d M').' – '.$regCloseAt->translatedFormat('d M Y'),
            $regCloseAt => 's.d. '.$regCloseAt->translatedFormat('d M Y'),
            default => 'Sesuai jadwal resmi',
        };

        $startAt = $activeEvent->start_date?->copy()->timezone('Asia/Jakarta');
        $endAt = $activeEvent->end_date?->copy()->timezone('Asia/Jakarta');
        $eventYear = $startAt ? $startAt->format('Y') : now('Asia/Jakarta')->format('Y');

        $compEndAt = $startAt
            ? (($endAt && $startAt->diffInDays($endAt) >= 4) ? $startAt->copy()->addDays(3) : ($endAt ?? $startAt->copy()->addDays(3)))
            : null;

        $eventDateRange = ($startAt && $compEndAt)
            ? ($startAt->month === $compEndAt->month && $startAt->year === $compEndAt->year
                ? $startAt->day.'–'.$compEndAt->day.' '.$startAt->translatedFormat('F Y')
                : $startAt->translatedFormat('d M').' – '.$compEndAt->translatedFormat('d M Y'))
            : '4–7 April '.$eventYear;

        $docLevels = [
            [
                'step' => '01',
                'label' => 'Kwarcab',
                'owner' => 'Kwartir Cabang',
                'desc' => 'Dokumen resmi tingkat Kwartir Cabang sebagai dasar keikutsertaan kontingen.',
                'items' => array_values(SyaratBerkasService::KONTINGEN_DOCS),
            ],
            [
                'step' => '02',
                'label' => 'Regu & Sekolah',
                'owner' => 'Gugusdepan / Sekolah',
                'desc' => 'Dokumen penetapan regu perwakilan dan surat tugas gugusdepan atau sekolah.',
                'items' => array_values(SyaratBerkasService::REGU_DOCS),
            ],
            [
                'step' => '03',
                'label' => 'Pinkoncab & Bindamping',
                'owner' => 'Pimpinan & Pembina',
                'desc' => 'Dokumen Pimpinan Kontingen Cabang dan Pembina Pendamping Putra & Putri.',
                'items' => array_values(array_merge(
                    SyaratBerkasService::PINKONCAB_DOCS,
                    SyaratBerkasService::BINDAMPING_DOCS,
                )),
            ],
            [
                'step' => '04',
                'label' => 'Peserta Regu',
                'owner' => '8 Anggota (6 Inti + 2 Cadangan)',
                'desc' => count(SyaratBerkasService::PARTICIPANT_DOCS).' berkas wajib per anggota regu (6 inti termasuk PINRU dan 2 cadangan).',
                'items' => array_values(SyaratBerkasService::PARTICIPANT_DOCS),
            ],
        ];

        $totalRequiredDocs = (int) collect($docLevels)->sum(fn (array $level): int => count($level['items']));

        $flowSteps = [
            [
                'step' => '01',
                'label' => 'Data Kontingen',
                'desc' => 'Kwarcab melengkapi identitas kontingen, asal sekolah regu putra dan putri, serta data Pimpinan Kontingen dan Pembina Pendamping.',
            ],
            [
                'step' => '02',
                'label' => 'Input 8 Anggota',
                'desc' => 'Masukkan 6 peserta inti (termasuk PINRU) dan 2 peserta cadangan per regu, unggah berkas wajib, lalu simpan bertahap sebagai draft.',
            ],
            [
                'step' => '03',
                'label' => 'Submit & Verifikasi Online',
                'desc' => 'Kirim pendaftaran sebelum batas waktu berakhir agar panitia Kwarda memeriksa kelengkapan dokumen dan menerbitkan nomor urut.',
            ],
            [
                'step' => '04',
                'label' => 'Daftar Ulang Hari-H',
                'desc' => 'Tunjukkan dokumen fisik asli di posko Seulawah Scout Camp untuk pengesahan lapangan, nomor kapling, dan pengambilan kit regu.',
            ],
        ];

        return view('publik.pendaftaran', [
            'activeEvent' => $activeEvent,
            'templates' => $templates,
            'registrationWindow' => $registrationWindow,
            'registrationPeriodShort' => $registrationPeriodShort,
            'docLevels' => $docLevels,
            'totalRequiredDocs' => $totalRequiredDocs,
            'flowSteps' => $flowSteps,
            'eventYear' => $eventYear,
            'eventDateRange' => $eventDateRange,
            'stats' => [
                'kwarcabs_count' => $kwarcabsCount,
                'teams_count' => $totalTeams,
                'verified_teams_count' => $verifiedTeams,
                'competitions_count' => $competitionsCount,
            ],
        ]);
    }
}
