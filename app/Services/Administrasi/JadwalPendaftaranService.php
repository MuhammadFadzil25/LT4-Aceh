<?php

namespace App\Services\Administrasi;

use App\Models\Event;
use App\Models\RegistrationTemplate;
use App\Models\Team;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use Illuminate\Http\UploadedFile;

class JadwalPendaftaranService
{
    public function __construct(
        private readonly LogAktivitasService $logAktivitasService,
    ) {}

    /**
     * @return array{open: bool, status_label: string, period_label: string}
     */
    public function registrationWindowState(Event $event): array
    {
        $now = now();
        $openAt = $event->registration_open_at;
        $closeAt = $event->registration_close_at;

        $isOpen = true;
        $statusLabel = 'Pendaftaran Dibuka';

        if ($openAt && $now->lt($openAt)) {
            $isOpen = false;
            $statusLabel = 'Belum Dibuka';
        } elseif ($closeAt && $now->gt($closeAt)) {
            $isOpen = false;
            $statusLabel = 'Pendaftaran Ditutup';
        }

        $periodLabel = match (true) {
            $openAt && $closeAt => $openAt->timezone('Asia/Jakarta')->translatedFormat('d M Y').' – '.$closeAt->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i').' WIB',
            $closeAt => 'Batas akhir '.$closeAt->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i').' WIB',
            default => 'Mengikuti jadwal resmi Kwarda Aceh',
        };

        return [
            'open' => $isOpen,
            'status_label' => $statusLabel,
            'period_label' => $periodLabel,
        ];
    }

    public function canKwarcabEditTeam(Team $team, Event $event): bool
    {
        $window = $this->registrationWindowState($event);
        if (! $window['open']) {
            return false;
        }

        return $team->registration_status === 'draft' || (bool) $team->is_unlocked_for_revision;
    }

    /**
     * @return array<int, array{step: int, title: string, date_range: string, status: string}>
     */
    public function buildRegistrationTimeline(Event $event): array
    {
        $now = now()->timezone('Asia/Jakarta');
        $openAt = $event->registration_open_at?->timezone('Asia/Jakarta') ?? $now->copy()->subDays(7);
        $closeAt = $event->registration_close_at?->timezone('Asia/Jakarta') ?? $event->start_date->copy()->subDays(5)->timezone('Asia/Jakarta');
        $eventStart = $event->start_date->copy()->timezone('Asia/Jakarta')->startOfDay();
        $eventEnd = $event->end_date->copy()->timezone('Asia/Jakarta')->endOfDay();

        $phaseStatus = function ($start, $end) use ($now): string {
            if ($now->lt($start)) {
                return 'mendatang';
            }
            if ($now->gt($end)) {
                return 'selesai';
            }

            return 'berlangsung';
        };

        $verifStart = $openAt;
        $verifEnd = $closeAt->copy()->addDays(3);
        $checkinStart = $eventStart->copy()->subDay()->setTime(8, 0);
        $checkinEnd = $eventStart->copy()->setTime(17, 0);

        return [
            [
                'step' => 1,
                'title' => 'Pendaftaran & Unggah Berkas',
                'date_range' => $openAt->translatedFormat('d M Y').' – '.$closeAt->translatedFormat('d M Y'),
                'status' => $phaseStatus($openAt, $closeAt),
            ],
            [
                'step' => 2,
                'title' => 'Verifikasi Online Kwarda',
                'date_range' => $verifStart->translatedFormat('d M').' – '.$verifEnd->translatedFormat('d M Y'),
                'status' => $phaseStatus($verifStart, $verifEnd),
            ],
            [
                'step' => 3,
                'title' => 'Daftar Ulang Fisik Saree',
                'date_range' => $checkinStart->translatedFormat('d M').' – '.$checkinEnd->translatedFormat('d M Y'),
                'status' => $phaseStatus($checkinStart, $checkinEnd),
            ],
            [
                'step' => 4,
                'title' => 'Pelaksanaan LT-IV Aceh',
                'date_range' => $eventStart->translatedFormat('d M').' – '.$eventEnd->translatedFormat('d M Y'),
                'status' => $phaseStatus($eventStart, $eventEnd),
            ],
        ];
    }

    /**
     * @param  array{registration_open_at: string, registration_close_at: string, min_age_years: int, max_age_years: int}  $validated
     */
    public function perbaruiJadwal(Event $event, array $validated, User $actor): void
    {
        $event->update($validated);

        $this->logAktivitasService->catatLog(
            'pengaturan_pendaftaran',
            $actor->name.' memperbarui jadwal buka/tutup pendaftaran & batas usia Penggalang ('.$validated['min_age_years'].'–'.$validated['max_age_years'].' thn).',
            'berhasil',
            Event::class,
            $event->id,
            actor: $actor
        );
    }

    /**
     * @param  array{title: string, category: string, description?: string|null}  $validated
     */
    public function simpanTemplate(Event $event, array $validated, UploadedFile $uploaded, bool $isRequired, User $actor): RegistrationTemplate
    {
        $path = $uploaded->store('templates', 'public');
        $nextOrder = ((int) RegistrationTemplate::where('event_id', $event->id)->max('sort_order')) + 1;

        $tpl = RegistrationTemplate::create([
            'event_id' => $event->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'original_filename' => $uploaded->getClientOriginalName(),
            'file_size_bytes' => $uploaded->getSize(),
            'is_required' => $isRequired,
            'sort_order' => $nextOrder,
            'is_active' => true,
            'uploaded_by' => $actor->id,
        ]);

        $this->logAktivitasService->catatLog(
            'tambah_template',
            $actor->name.' mengunggah template "'.$tpl->title.'".',
            'berhasil',
            RegistrationTemplate::class,
            $tpl->id,
            actor: $actor
        );

        return $tpl;
    }

    public function perbaruiTemplate(RegistrationTemplate $template, array $validated, ?UploadedFile $uploaded, User $actor): RegistrationTemplate
    {
        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? $template->description,
        ];

        if ($uploaded) {
            $data['file_path'] = $uploaded->store('templates', 'public');
            $data['original_filename'] = $uploaded->getClientOriginalName();
            $data['file_size_bytes'] = $uploaded->getSize();
            $data['uploaded_by'] = $actor->id;
        }

        $template->update($data);

        $this->logAktivitasService->catatLog(
            'ubah_template',
            $actor->name.' memperbarui template "'.$template->title.'"'.($uploaded ? ' (beserta file baru).' : '.'),
            'berhasil',
            RegistrationTemplate::class,
            $template->id,
            actor: $actor
        );

        return $template;
    }

    public function ubahStatusTemplate(RegistrationTemplate $template): void
    {
        $template->update(['is_active' => ! $template->is_active]);
    }

    public function hapusTemplate(RegistrationTemplate $template, User $actor): string
    {
        $title = $template->title;
        $template->delete();

        $this->logAktivitasService->catatLog(
            'hapus_template',
            $actor->name.' mengarsipkan template "'.$title.'".',
            actor: $actor
        );

        return $title;
    }
}
