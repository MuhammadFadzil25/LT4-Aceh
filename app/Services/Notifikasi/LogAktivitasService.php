<?php

namespace App\Services\Notifikasi;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LogAktivitasService
{
    /**
     * @param  array<string, mixed>  $meta
     */
    public function catatLog(
        string $action,
        string $description,
        string $status = 'berhasil',
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $meta = [],
        ?User $actor = null
    ): ActivityLog {
        $user = $actor ?? Auth::user();
        $normalizedStatus = $status === 'error' ? 'error' : 'berhasil';

        $log = ActivityLog::create([
            'user_id' => $user?->id,
            'role' => $user?->effectiveRole() ?? 'sistem',
            'action' => $action,
            'status' => $normalizedStatus,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'description' => $description,
            'meta' => $meta ?: null,
        ]);

        request()->attributes->set('kegiatan_dicatat', true);

        return $log;
    }
}
