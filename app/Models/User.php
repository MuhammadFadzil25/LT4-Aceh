<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const COMMITTEE_TYPES = [
        'kwarda' => 'Kwarda',
        'panitia' => 'Panitia',
        'kwarda_panitia' => 'Kwarda & Panitia',
    ];

    public const KWARDA_PERMISSIONS = [
        'kelola_administrasi' => [
            'label' => 'Administrasi & Verifikasi',
            'desc' => 'Verifikasi berkas & lapangan Hari-H, tetapkan no. urut, kapling, dan serah terima kit.',
        ],
        'kelola_pendaftaran' => [
            'label' => 'Pendaftaran & Template',
            'desc' => 'Kelola template berkas resmi dan putusan sanggahan Kwarcab (jadwal buka/tutup pendaftaran diatur Admin IT).',
        ],
        'kelola_lomba' => [
            'label' => 'Manajemen Lomba, PIC & Rubrik',
            'desc' => 'Tambah/edit/hapus mata lomba, atur PIC lomba, dan kelola indikator rubrik.',
        ],
        'kelola_juri' => [
            'label' => 'Penugasan Dewan Juri',
            'desc' => 'Atur penugasan dewan juri ke cabang lomba (pembuatan akun tetap khusus Admin IT).',
        ],
        'kelola_jadwal' => [
            'label' => 'Penanggung Jawab Rundown & Jadwal',
            'desc' => 'Mengelola CRUD jadwal umum (H-1 s.d. Hari 4), perubahan jam lomba, dan status rundown kegiatan.',
        ],
        'kelola_publikasi' => [
            'label' => 'Berita & Publikasi',
            'desc' => 'Tulis, edit, dan hapus artikel berita serta dokumentasi publik.',
        ],
        'kelola_operasional' => [
            'label' => 'Operasional Hari-H',
            'desc' => 'Absensi pos anti-joki, embargo hasil penutupan, dan putusan protes nilai.',
        ],
        'lihat_penilaian_juri' => [
            'label' => 'Penilaian Dewan Juri (Nama Asli)',
            'desc' => 'Melihat rincian skor per indikator, foto lembar fisik, tanda tangan, dan nama asli setiap Dewan Juri.',
        ],
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'kwarcab_id',
        'phone',
        'identity_number',
        'position',
        'unit_name',
        'committee_type',
        'assigned_post',
        'is_active',
        'must_change_password',
        'password_changed_at',
        'permissions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
            'password_changed_at' => 'datetime',
            'permissions' => 'array',
        ];
    }

    public function hasKwardaPermission(string $permission): bool
    {
        if ($this->role === 'admin_it') {
            return true;
        }

        if ($this->role !== 'kwarda_panitia') {
            return false;
        }

        return in_array($permission, $this->permissions ?? [], true);
    }

    public function kwardaPermissionLabels(): array
    {
        $active = $this->permissions ?? [];
        $labels = [];

        foreach (self::KWARDA_PERMISSIONS as $key => $meta) {
            if (in_array($key, $active, true)) {
                $labels[$key] = $meta['label'];
            }
        }

        return $labels;
    }

    public function kwarcab(): BelongsTo
    {
        return $this->belongsTo(Kwarcab::class);
    }

    public function judgeAssignments(): HasMany
    {
        return $this->hasMany(JudgeAssignment::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function effectiveRole(): string
    {
        if ($this->role === 'admin_it') {
            $switched = session('role_admin_it');
            if (in_array($switched, ['kwarda_panitia', 'kwarcab', 'juri'], true)) {
                return $switched;
            }
        }

        return $this->role;
    }

    public function dashboardRouteName(): string
    {
        return match ($this->effectiveRole()) {
            'admin_it' => 'admin.dashboard',
            'kwarda_panitia' => 'kwarda.dashboard',
            'kwarcab' => 'kwarcab.dashboard',
            'juri' => 'juri.dashboard',
            default => 'landing',
        };
    }

    public function committeeTypeLabel(): string
    {
        return self::COMMITTEE_TYPES[$this->committee_type ?? 'panitia'] ?? 'Panitia';
    }

    public function roleLabel(?string $roleOverride = null): string
    {
        $role = $roleOverride ?? $this->role;

        return match ($role) {
            'admin_it' => 'Admin IT (Pusat Kendali)',
            'kwarda_panitia' => 'Panitia & Kwarda',
            'kwarcab' => 'Kontingen Kwarcab',
            'juri' => 'Dewan Juri',
            default => ucfirst($role),
        };
    }
}
