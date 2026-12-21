<?php

namespace App\Services\Administrasi;

use App\Models\Document;
use App\Models\Event;
use App\Models\Participant;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Storage;

class ValidasiSistemService
{
    /**
     * @return array{age: int|null, valid: bool, label: string}
     */
    public function evaluateAge(?CarbonInterface $birthDate, Event $event): array
    {
        $cutoff = $event->age_cutoff_date ?? $event->start_date;
        $minAge = (int) ($event->min_age_years ?? 11);
        $maxAge = (int) ($event->max_age_years ?? 15);

        if (! $birthDate || ! $cutoff) {
            return [
                'age' => null,
                'valid' => false,
                'label' => 'Tanggal lahir belum diisi',
            ];
        }

        if ($birthDate->gt($cutoff)) {
            return [
                'age' => null,
                'valid' => false,
                'label' => 'Tanggal lahir melewati pembukaan kegiatan',
            ];
        }

        $age = (int) $birthDate->diff($cutoff)->y;
        $valid = $age >= $minAge && $age <= $maxAge;

        return [
            'age' => $age,
            'valid' => $valid,
            'label' => $valid
                ? $age.' thn (Sesuai syarat '.$minAge.'–'.$maxAge.' thn)'
                : $age.' thn (Di luar batas '.$minAge.'–'.$maxAge.' thn)',
        ];
    }

    /**
     * @return array{valid: bool, nisn_valid: bool, bpjs_valid: bool, nisn_duplicate: bool, bpjs_duplicate: bool, issues: array<int, string>, summary: string}
     */
    public function evaluateIdentity(Participant $participant, int $eventId): array
    {
        $issues = [];
        $nisn = trim((string) ($participant->nisn ?? ''));
        $bpjs = trim((string) ($participant->bpjs_number ?? ''));

        $nisnValid = (bool) preg_match('/^\d{10}$/', $nisn);
        $bpjsValid = (bool) preg_match('/^\d{13}$/', $bpjs);

        if (! $nisnValid) {
            $issues[] = 'NISN wajib 10 digit angka';
        }
        if (! $bpjsValid) {
            $issues[] = 'No. BPJS wajib 13 digit angka';
        }

        $nisnDuplicate = false;
        if ($nisnValid) {
            $nisnDuplicate = Participant::query()
                ->where('id', '!=', $participant->id)
                ->where('nisn', $nisn)
                ->where('stage1_status', '!=', 'diganti_cadangan')
                ->whereHas('team', fn ($q) => $q->where('event_id', $eventId))
                ->exists();

            if ($nisnDuplicate) {
                $issues[] = 'NISN terdeteksi ganda di peserta lain';
            }
        }

        $bpjsDuplicate = false;
        if ($bpjsValid) {
            $bpjsDuplicate = Participant::query()
                ->where('id', '!=', $participant->id)
                ->where('bpjs_number', $bpjs)
                ->where('stage1_status', '!=', 'diganti_cadangan')
                ->whereHas('team', fn ($q) => $q->where('event_id', $eventId))
                ->exists();

            if ($bpjsDuplicate) {
                $issues[] = 'No. BPJS terdeteksi ganda di peserta lain';
            }
        }

        return [
            'valid' => empty($issues),
            'nisn_valid' => $nisnValid && ! $nisnDuplicate,
            'bpjs_valid' => $bpjsValid && ! $bpjsDuplicate,
            'nisn_duplicate' => $nisnDuplicate,
            'bpjs_duplicate' => $bpjsDuplicate,
            'issues' => $issues,
            'summary' => empty($issues) ? 'Valid & Unik (Sistem)' : implode(' · ', $issues),
        ];
    }

    /**
     * @return array{uploaded: bool, valid_file: bool, is_image: bool, ext: string, size_label: string, label: string}
     */
    public function evaluateDocumentFile(Document $document): array
    {
        $path = $document->file_path;
        if (! $path) {
            return [
                'uploaded' => false,
                'valid_file' => false,
                'is_image' => false,
                'ext' => '',
                'size_label' => 'Belum diunggah',
                'label' => 'File belum diunggah',
            ];
        }

        $localDisk = Storage::disk('local');
        $publicDisk = Storage::disk('public');
        $disk = $localDisk->exists($path) ? $localDisk : $publicDisk;
        $exists = $disk->exists($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
        $allowedExt = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'webp'], true);
        $size = $document->file_size_bytes ?: ($exists ? $disk->size($path) : 0);

        $sizeLabel = $size >= 1048576
            ? number_format($size / 1048576, 1).' MB'
            : max(1, (int) round($size / 1024)).' KB';

        return [
            'uploaded' => $exists,
            'valid_file' => $exists && $allowedExt && $size > 0 && $size <= 2097152,
            'is_image' => $isImage,
            'ext' => strtoupper($ext),
            'size_label' => $exists ? strtoupper($ext).' · '.$sizeLabel : 'File tidak ditemukan',
            'label' => $exists ? ($allowedExt ? 'File siap periksa ('.strtoupper($ext).' · '.$sizeLabel.')' : 'Format file tidak didukung') : 'Berkas belum tersedia di server',
        ];
    }
}
