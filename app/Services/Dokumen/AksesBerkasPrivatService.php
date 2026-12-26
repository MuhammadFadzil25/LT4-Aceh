<?php

namespace App\Services\Dokumen;

use App\Models\ContingentLeader;
use App\Models\Document;
use App\Models\JudgeAssignment;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Score;
use App\Models\ScoreProtest;
use App\Models\ScoreRevision;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AksesBerkasPrivatService
{
    public function resolveKwarcabId(Document $document): ?int
    {
        $owner = $document->documentable;

        if ($owner instanceof Kwarcab) {
            return $owner->id;
        }
        if ($owner instanceof Team) {
            return $owner->kwarcab_id;
        }
        if ($owner instanceof TeamAdvisor) {
            return $owner->team?->kwarcab_id;
        }
        if ($owner instanceof ContingentLeader) {
            return $owner->kwarcab_id;
        }
        if ($owner instanceof Participant) {
            return $owner->team?->kwarcab_id;
        }

        return null;
    }

    public function authorizeDocument(?User $user, Document $document): void
    {
        if (! $user) {
            abort(403);
        }

        $role = $user->effectiveRole();
        if (in_array($role, ['admin_it', 'kwarda', 'panitia', 'kwarda_panitia'], true)) {
            return;
        }

        if ($role === 'kwarcab') {
            $ownerKwarcabId = $this->resolveKwarcabId($document);
            if ($ownerKwarcabId && (int) $user->kwarcab_id === (int) $ownerKwarcabId) {
                return;
            }
        }

        abort(403, 'Anda tidak berwenang mengakses dokumen ini.');
    }

    public function authorizeKwarcabOwner(?User $user, ?int $ownerKwarcabId, string $message = 'Anda tidak berwenang mengakses berkas ini.'): void
    {
        if (! $user) {
            abort(403);
        }

        $role = $user->effectiveRole();
        if (in_array($role, ['admin_it', 'kwarda', 'panitia', 'kwarda_panitia'], true)) {
            return;
        }

        if ($role === 'kwarcab' && $ownerKwarcabId && (int) $user->kwarcab_id === (int) $ownerKwarcabId) {
            return;
        }

        abort(403, $message);
    }

    public function authorizeJudgeFile(?User $user, ?int $ownerJudgeUserId, string $message): void
    {
        if (! $user) {
            abort(403);
        }

        $role = $user->effectiveRole();
        $isOwnerJudge = $role === 'juri' && $ownerJudgeUserId !== null && (int) $ownerJudgeUserId === (int) $user->id;
        $isAllowedKwarda = in_array($role, ['kwarda', 'panitia', 'kwarda_panitia'], true) && $user->hasKwardaPermission('lihat_penilaian_juri');

        if ($role !== 'admin_it' && ! $isOwnerJudge && ! $isAllowedKwarda) {
            abort(403, $message);
        }
    }

    public function resolveStoredDisk(?string $path)
    {
        if (! $path || str_contains($path, '..') || str_contains($path, "\0")) {
            return null;
        }

        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local');
        }
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public');
        }

        return null;
    }

    public function streamPrivateFile(string $fullPath, string $mime, string $disposition, string $filename)
    {
        $etag = '"'.md5_file($fullPath).'"';
        $safeName = str_replace(['"', "\r", "\n"], '', $filename);
        $headers = [
            'Content-Type' => $mime,
            'Content-Disposition' => $disposition.'; filename="'.$safeName.'"',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'ETag' => $etag,
        ];

        $ifNoneMatch = request()->headers->get('If-None-Match');
        if ($ifNoneMatch !== null && trim($ifNoneMatch) === $etag) {
            return response('', 304, array_merge($headers, [
                'Cache-Control' => 'private, max-age=3600, must-revalidate',
            ]));
        }

        $response = response()->file($fullPath, $headers);
        $response->setPrivate();
        $response->headers->set('Cache-Control', 'private, max-age=3600, must-revalidate');

        return $response;
    }

    public function streamScorePhoto(Score $score)
    {
        $disk = $score->form_photo_path ? $this->resolveStoredDisk($score->form_photo_path) : null;
        if (! $disk) {
            abort(404, 'Foto lembar penilaian fisik tidak ditemukan.');
        }

        $mime = $disk->mimeType($score->form_photo_path) ?: 'image/jpeg';

        return $this->streamPrivateFile($disk->path($score->form_photo_path), $mime, 'inline', basename($score->form_photo_path));
    }

    public function streamOfficialSheet(JudgeAssignment $assignment)
    {
        $disk = $assignment->official_sheet_path ? $this->resolveStoredDisk($assignment->official_sheet_path) : null;
        if (! $disk) {
            abort(404, 'Berkas penilaian asli belum diunggah.');
        }

        $filename = $assignment->official_sheet_original_name ?: basename($assignment->official_sheet_path);
        $mime = $assignment->official_sheet_mime ?: ($disk->mimeType($assignment->official_sheet_path) ?: 'application/pdf');

        return $this->streamPrivateFile($disk->path($assignment->official_sheet_path), $mime, 'inline', $filename);
    }

    public function streamProtestEvidence(ScoreProtest $protest)
    {
        $disk = $protest->evidence_path ? $this->resolveStoredDisk($protest->evidence_path) : null;
        if (! $disk) {
            abort(404, 'Bukti lampiran protes tidak ditemukan.');
        }

        $mime = $disk->mimeType($protest->evidence_path) ?: 'application/pdf';

        return $this->streamPrivateFile($disk->path($protest->evidence_path), $mime, 'inline', basename($protest->evidence_path));
    }

    public function streamRevisionEvidence(ScoreRevision $revision)
    {
        $disk = $revision->evidence_path ? $this->resolveStoredDisk($revision->evidence_path) : null;
        if (! $disk) {
            abort(404, 'Bukti revisi nilai tidak ditemukan.');
        }

        $mime = $disk->mimeType($revision->evidence_path) ?: 'application/pdf';

        return $this->streamPrivateFile($disk->path($revision->evidence_path), $mime, 'inline', basename($revision->evidence_path));
    }
}
