<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'short_name',
        'tagline',
        'location',
        'start_date',
        'end_date',
        'registration_open_at',
        'registration_close_at',
        'age_cutoff_date',
        'min_age_years',
        'max_age_years',
        'flyer_path',
        'guidebook_url',
        'public_notices',
        'status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'registration_open_at' => 'datetime',
            'registration_close_at' => 'datetime',
            'age_cutoff_date' => 'date',
            'public_notices' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return array<string, array{label: string, enabled: bool, title: string, message: string, empty_title: string, empty_message: string}>
     */
    public static function defaultPublicNotices(): array
    {
        return [
            'perlombaan' => [
                'label' => 'Perlombaan & Rubrik',
                'enabled' => false,
                'title' => 'Daftar Perlombaan & Rubrik Sedang Diperbarui',
                'message' => 'Daftar mata lomba dan rubrik penilaian LT-IV Aceh 2027 sedang diperbaiki dan disinkronkan oleh Panitia Kwarda Aceh. Silakan cek secara berkala untuk melihat daftar resminya.',
                'empty_title' => 'Daftar Perlombaan Belum Dipublikasikan',
                'empty_message' => 'Data mata lomba dan rubrik penilaian LT-IV Aceh 2027 sedang disiapkan oleh Panitia Kwarda Aceh. Silakan cek secara berkala untuk melihat daftar resminya.',
            ],
            'jadwal' => [
                'label' => 'Jadwal Perlombaan',
                'enabled' => false,
                'title' => 'Penjadwalan Lomba LT-IV Sedang Diperbaiki',
                'message' => 'Penjadwalan lomba LT-IV Aceh 2027 sedang diperbaiki oleh Panitia Kwarda Aceh. Silakan cek secara berkala untuk melihat jadwal resminya.',
                'empty_title' => 'Jadwal Resmi Belum Dipublikasikan',
                'empty_message' => 'Penjadwalan lomba LT-IV Aceh 2027 sedang disusun oleh Panitia Kwarda Aceh. Silakan cek secara berkala untuk melihat jadwal resminya.',
            ],
            'berita' => [
                'label' => 'Berita & Dokumentasi',
                'enabled' => false,
                'title' => 'Berita & Dokumentasi Sedang Diperbarui',
                'message' => 'Informasi berita dan dokumentasi resmi LT-IV Aceh 2027 sedang diperbarui oleh tim publikasi Kwarda Aceh. Silakan cek secara berkala untuk pembaruan terbaru.',
                'empty_title' => 'Belum Ada Berita Dipublikasikan',
                'empty_message' => 'Liputan dan berita resmi LT-IV Aceh 2027 belum diinput oleh tim publikasi Kwarda Aceh. Silakan cek secara berkala untuk pembaruan terbaru.',
            ],
        ];
    }

    /**
     * @return array<string, array{label: string, enabled: bool, title: string, message: string, empty_title: string, empty_message: string}>
     */
    public function publicNoticeConfig(): array
    {
        $defaults = self::defaultPublicNotices();
        $stored = is_array($this->public_notices) ? $this->public_notices : [];

        foreach ($defaults as $key => $config) {
            $saved = is_array($stored[$key] ?? null) ? $stored[$key] : [];
            $defaults[$key] = [
                'label' => $config['label'],
                'enabled' => (bool) ($saved['enabled'] ?? $config['enabled']),
                'title' => trim((string) ($saved['title'] ?? '')) !== '' ? trim((string) $saved['title']) : $config['title'],
                'message' => trim((string) ($saved['message'] ?? '')) !== '' ? trim((string) $saved['message']) : $config['message'],
                'empty_title' => $config['empty_title'],
                'empty_message' => $config['empty_message'],
            ];
        }

        return $defaults;
    }

    /**
     * @return array{mode: string, badge: string, title: string, message: string}|null
     */
    public function publicNoticeFor(string $section, bool $isEmpty = false): ?array
    {
        $config = $this->publicNoticeConfig()[$section] ?? null;
        if (! $config) {
            return null;
        }

        if ($config['enabled']) {
            return [
                'mode' => 'updating',
                'badge' => 'Sedang Diperbarui',
                'title' => $config['title'],
                'message' => $config['message'],
            ];
        }

        if ($isEmpty) {
            return [
                'mode' => 'empty',
                'badge' => 'Menunggu Publikasi',
                'title' => $config['empty_title'],
                'message' => $config['empty_message'],
            ];
        }

        return null;
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function competitions(): HasMany
    {
        return $this->hasMany(Competition::class);
    }

    public function eventSchedules(): HasMany
    {
        return $this->hasMany(EventSchedule::class)->orderBy('day_number')->orderBy('start_at')->orderBy('sort_order');
    }

    public function newsPosts(): HasMany
    {
        return $this->hasMany(NewsPost::class);
    }

    public function templates(): HasMany
    {
        return $this->hasMany(RegistrationTemplate::class)->orderBy('sort_order');
    }

    public function appeals(): HasMany
    {
        return $this->hasMany(RegistrationAppeal::class)->latest();
    }

    public function officialResults(): HasMany
    {
        return $this->hasMany(OfficialResult::class)->orderBy('rank');
    }

    public function editionDocuments(): HasMany
    {
        return $this->hasMany(EditionDocument::class)->latest('published_at');
    }
}
