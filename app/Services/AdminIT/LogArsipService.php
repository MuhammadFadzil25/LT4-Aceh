<?php

namespace App\Services\AdminIT;

use App\Models\ActivityLog;
use App\Models\Competition;
use App\Models\Event;
use App\Models\NewsPost;
use App\Models\Participant;
use App\Models\RegistrationTemplate;
use App\Models\User;
use App\Services\Administrasi\SinkronisasiStatusService;
use App\Services\Notifikasi\LogAktivitasService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class LogArsipService
{
    public function __construct(
        private readonly LogAktivitasService $logAktivitasService,
        private readonly SinkronisasiStatusService $sinkronisasiStatusService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function daftarLogData(): array
    {
        $mapLog = function (ActivityLog $log): array {
            $roleText = match ($log->role) {
                'admin_it' => 'Admin IT',
                'kwarda' => 'Kwarda',
                'panitia' => 'Panitia',
                'kwarda_panitia' => 'Kwarda & Panitia',
                'kwarcab' => 'Kwarcab',
                'juri' => 'Dewan Juri',
                default => ucfirst((string) ($log->role ?? 'sistem')),
            };

            return [
                'id' => $log->id,
                'role' => $log->role ?? 'sistem',
                'role_label' => $roleText,
                'user_name' => $log->user?->name ?? 'Sistem LT4',
                'action_label' => str_replace('_', ' ', (string) $log->action),
                'description' => $log->description,
                'status' => ($log->status ?? 'berhasil') === 'error' ? 'error' : 'berhasil',
                'time_label' => ($log->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i:s') ?? '-').' WIB',
            ];
        };

        return [
            'logsUmum' => ActivityLog::with('user')->orderByDesc('created_at')->orderByDesc('id')->limit(150)->get()->map($mapLog)->values(),
            'logsBerhasil' => ActivityLog::with('user')->where('status', 'berhasil')->orderByDesc('created_at')->orderByDesc('id')->limit(150)->get()->map($mapLog)->values(),
            'logsError' => ActivityLog::with('user')->where('status', 'error')->orderByDesc('created_at')->orderByDesc('id')->limit(150)->get()->map($mapLog)->values(),
            'roleCounts' => [
                'admin_it' => ActivityLog::where('role', 'admin_it')->count(),
                'kwarda' => ActivityLog::whereIn('role', ['kwarda', 'kwarda_panitia'])->count(),
                'panitia' => ActivityLog::where('role', 'panitia')->count(),
                'kwarcab' => ActivityLog::where('role', 'kwarcab')->count(),
                'juri' => ActivityLog::where('role', 'juri')->count(),
            ],
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function daftarArsipTerhapus(): Collection
    {
        return collect()
            ->merge(User::onlyTrashed()->get()->map(fn (User $u) => [
                'type' => 'user',
                'type_label' => 'Pengguna ('.$u->roleLabel().')',
                'id' => $u->id,
                'title' => $u->name,
                'subtitle' => $u->email,
                'deleted_at' => $u->deleted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
                'ts' => $u->deleted_at?->timestamp ?? 0,
            ]))
            ->merge(Participant::onlyTrashed()->with('team.kwarcab')->get()->map(fn (Participant $p) => [
                'type' => 'participant',
                'type_label' => 'Peserta Regu',
                'id' => $p->id,
                'title' => $p->full_name,
                'subtitle' => ($p->team?->kwarcab?->displayTitle() ?? '-').' · '.$p->slot_label,
                'deleted_at' => $p->deleted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
                'ts' => $p->deleted_at?->timestamp ?? 0,
            ]))
            ->merge(Competition::onlyTrashed()->get()->map(fn (Competition $c) => [
                'type' => 'competition',
                'type_label' => 'Mata Lomba',
                'id' => $c->id,
                'title' => $c->code.' — '.$c->name,
                'subtitle' => $c->location_post.($c->pic_name ? ' · PIC: '.$c->pic_name : ''),
                'deleted_at' => $c->deleted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
                'ts' => $c->deleted_at?->timestamp ?? 0,
            ]))
            ->merge(NewsPost::onlyTrashed()->get()->map(fn (NewsPost $n) => [
                'type' => 'news',
                'type_label' => 'Berita',
                'id' => $n->id,
                'title' => $n->title,
                'subtitle' => $n->category,
                'deleted_at' => $n->deleted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
                'ts' => $n->deleted_at?->timestamp ?? 0,
            ]))
            ->merge(RegistrationTemplate::onlyTrashed()->get()->map(fn (RegistrationTemplate $t) => [
                'type' => 'template',
                'type_label' => 'Template PDF',
                'id' => $t->id,
                'title' => $t->title,
                'subtitle' => $t->original_filename,
                'deleted_at' => $t->deleted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
                'ts' => $t->deleted_at?->timestamp ?? 0,
            ]))
            ->merge(Event::onlyTrashed()->get()->map(fn (Event $e) => [
                'type' => 'event',
                'type_label' => 'Event',
                'id' => $e->id,
                'title' => $e->name,
                'subtitle' => $e->short_name.' · '.$e->location,
                'deleted_at' => $e->deleted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
                'ts' => $e->deleted_at?->timestamp ?? 0,
            ]))
            ->sortByDesc('ts')
            ->values();
    }

    public function resolveModelClass(string $type): string
    {
        return match ($type) {
            'user' => User::class,
            'participant' => Participant::class,
            'competition' => Competition::class,
            'news' => NewsPost::class,
            'template' => RegistrationTemplate::class,
            'event' => Event::class,
            default => abort(404),
        };
    }

    public function pulihkan(string $type, int $id, User $actor): string
    {
        $class = $this->resolveModelClass($type);
        $model = $class::onlyTrashed()->findOrFail($id);
        $model->restore();

        if ($model instanceof User) {
            $model->update(['is_active' => true]);
        } elseif ($model instanceof Participant && $model->team) {
            $this->sinkronisasiStatusService->syncParticipant($model);
            $this->sinkronisasiStatusService->syncTeam($model->team);
        }

        $label = $model->name ?? $model->full_name ?? $model->title ?? ('#'.$id);

        $this->logAktivitasService->catatLog(
            'admin_pulihkan_arsip',
            $actor->name.' memulihkan data dari arsip ('.$type.'): '.$label.'.',
            'berhasil',
            $class,
            $id,
            actor: $actor
        );

        return $label;
    }

    public function hapusPermanen(string $type, int $id, User $actor): string
    {
        $class = $this->resolveModelClass($type);
        $model = $class::onlyTrashed()->findOrFail($id);
        $label = $model->name ?? $model->full_name ?? $model->title ?? ('#'.$id);

        if ($model instanceof Participant) {
            foreach ($model->documents as $doc) {
                if ($doc->file_path && ! str_starts_with($doc->file_path, 'dokumen/standar/')) {
                    foreach (['local', 'public'] as $dName) {
                        if (Storage::disk($dName)->exists($doc->file_path)) {
                            Storage::disk($dName)->delete($doc->file_path);
                        }
                    }
                }
                $doc->delete();
            }
        } elseif ($model instanceof RegistrationTemplate) {
            if ($model->file_path && ! str_starts_with($model->file_path, 'templates/') && Storage::disk('public')->exists($model->file_path)) {
                Storage::disk('public')->delete($model->file_path);
            }
        }

        $model->forceDelete();

        $this->logAktivitasService->catatLog(
            'admin_hapus_permanen',
            $actor->name.' menghapus permanen data dari arsip ('.$type.'): '.$label.'.',
            'berhasil',
            $class,
            $id,
            actor: $actor
        );

        return $label;
    }
}
