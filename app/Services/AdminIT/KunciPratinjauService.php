<?php

namespace App\Services\AdminIT;

use App\Models\Event;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class KunciPratinjauService
{
    public const CACHE_KEY = 'lt4:preview_lock_config';

    /**
     * @return array{enabled: bool, password: string, source: string}
     */
    public function konfigurasi(): array
    {
        return Cache::remember(self::CACHE_KEY, 300, function (): array {
            $envPass = trim((string) config('app.preview_password', ''));

            try {
                $activeEvent = Event::where('is_active', true)->first() ?? Event::first();
                $stored = is_array($activeEvent?->public_notices) ? $activeEvent->public_notices : [];
                $saved = $stored['preview_lock'] ?? null;

                if (is_array($saved) && array_key_exists('enabled', $saved)) {
                    $savedPass = trim((string) ($saved['password'] ?? ''));

                    return [
                        'enabled' => (bool) $saved['enabled'],
                        'password' => $savedPass !== '' ? $savedPass : $envPass,
                        'source' => 'database',
                    ];
                }
            } catch (\Throwable) {
                return [
                    'enabled' => $envPass !== '',
                    'password' => $envPass,
                    'source' => 'env',
                ];
            }

            return [
                'enabled' => $envPass !== '',
                'password' => $envPass,
                'source' => 'env',
            ];
        });
    }

    public function kataSandiAktif(): string
    {
        $cfg = $this->konfigurasi();

        return ($cfg['enabled'] && $cfg['password'] !== '') ? $cfg['password'] : '';
    }

    /**
     * @return array{enabled: bool, password: string}
     */
    public function simpan(bool $enabled, ?string $password = null): array
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $current = $this->konfigurasi();
        $inputPass = trim((string) ($password ?? ''));
        $finalPassword = $inputPass !== '' ? $inputPass : $current['password'];

        if ($enabled && $finalPassword === '') {
            throw ValidationException::withMessages([
                'preview_password' => 'Isi kata sandi pratinjau sebelum mengaktifkan kunci situs.',
            ]);
        }

        $notices = is_array($activeEvent->public_notices) ? $activeEvent->public_notices : [];
        $notices['preview_lock'] = [
            'enabled' => $enabled,
            'password' => $finalPassword,
        ];

        $activeEvent->update(['public_notices' => $notices]);
        $this->invalidateCache();

        return [
            'enabled' => $enabled,
            'password' => $finalPassword,
        ];
    }

    public function invalidateCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
