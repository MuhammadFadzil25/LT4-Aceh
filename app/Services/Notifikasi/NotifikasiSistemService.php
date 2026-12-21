<?php

namespace App\Services\Notifikasi;

use App\Models\KwardaNotification;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class NotifikasiSistemService
{
    private const ALLOWED_CATEGORIES = ['administrasi', 'penilaian', 'sanggahan', 'protes', 'verifikasi'];

    public function kirimKeKwarda(
        string $category,
        string $title,
        string $message,
        ?string $targetUrl = null,
        ?User $actor = null
    ): KwardaNotification {
        $user = $actor ?? Auth::user();
        $cleanCategory = in_array($category, self::ALLOWED_CATEGORIES, true) ? $category : 'administrasi';

        return KwardaNotification::create([
            'category' => $cleanCategory,
            'target_role' => 'kwarda',
            'kwarcab_id' => null,
            'title' => $title,
            'message' => $message,
            'target_url' => $targetUrl,
            'actor_user_id' => $user?->id,
            'actor_name' => $user?->name ?? 'Sistem LT4 Aceh',
            'actor_role' => $user?->effectiveRole() ?? 'sistem',
            'is_read' => false,
        ]);
    }

    public function kirimKeKwarcab(
        int $kwarcabId,
        string $category,
        string $title,
        string $message,
        ?string $targetUrl = null,
        ?User $actor = null
    ): KwardaNotification {
        $user = $actor ?? Auth::user();
        $cleanCategory = in_array($category, self::ALLOWED_CATEGORIES, true) ? $category : 'verifikasi';

        return KwardaNotification::create([
            'category' => $cleanCategory,
            'target_role' => 'kwarcab',
            'kwarcab_id' => $kwarcabId,
            'title' => $title,
            'message' => $message,
            'target_url' => $targetUrl,
            'actor_user_id' => $user?->id,
            'actor_name' => $user?->name ?? 'Panitia Kwarda Aceh',
            'actor_role' => $user?->effectiveRole() ?? 'kwarda_panitia',
            'is_read' => false,
        ]);
    }

    /**
     * Alias kompatibilitas untuk panggilan yang mengirim ke Kwarda.
     */
    public function kirimNotifikasi(
        string $category,
        string $title,
        string $message,
        ?string $targetUrl = null,
        ?User $actor = null
    ): KwardaNotification {
        return $this->kirimKeKwarda($category, $title, $message, $targetUrl, $actor);
    }

    /**
     * @return Collection<int, KwardaNotification>
     */
    public function daftarUntukKwarda(int $limit = 15): Collection
    {
        return KwardaNotification::with('actor')
            ->untukKwarda()
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function hitungBelumDibacaKwarda(): int
    {
        return KwardaNotification::untukKwarda()->where('is_read', false)->count();
    }

    public function tandaiDibacaKwarda(): void
    {
        KwardaNotification::untukKwarda()->where('is_read', false)->update(['is_read' => true]);
    }

    /**
     * @return Collection<int, KwardaNotification>
     */
    public function daftarUntukKwarcab(int $kwarcabId, int $limit = 15): Collection
    {
        return KwardaNotification::with('actor')
            ->untukKwarcab($kwarcabId)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function hitungBelumDibacaKwarcab(int $kwarcabId): int
    {
        return KwardaNotification::untukKwarcab($kwarcabId)->where('is_read', false)->count();
    }

    public function tandaiDibacaKwarcab(int $kwarcabId): void
    {
        KwardaNotification::untukKwarcab($kwarcabId)->where('is_read', false)->update(['is_read' => true]);
    }
}
