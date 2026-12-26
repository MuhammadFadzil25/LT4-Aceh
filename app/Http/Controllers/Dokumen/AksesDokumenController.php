<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use App\Models\ContingentLeader;
use App\Models\Document;
use App\Models\JudgeAssignment;
use App\Models\Participant;
use App\Models\RegistrationTemplate;
use App\Models\Score;
use App\Models\ScoreProtest;
use App\Models\ScoreRevision;
use App\Models\TeamAdvisor;
use App\Services\Dokumen\AksesBerkasPrivatService;
use App\Services\Dokumen\PembuatPdfService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AksesDokumenController extends Controller
{
    public function __construct(
        private readonly AksesBerkasPrivatService $aksesBerkasPrivatService,
        private readonly PembuatPdfService $pembuatPdfService,
    ) {}

    private function resolveOrHealDocumentDisk(Document $document)
    {
        $disk = $document->file_path ? $this->aksesBerkasPrivatService->resolveStoredDisk($document->file_path) : null;

        if (! $disk && $document->file_path && str_starts_with($document->file_path, 'dokumen/standar/')) {
            $label = $document->doc_label ?: 'Dokumen Administrasi';
            $this->pembuatPdfService->ensureFile(
                $document->file_path,
                'BERKAS ADMINISTRASI: '.$label,
                [
                    'Jenis Dokumen: '.$label.' ('.$document->doc_type.')',
                    'Status Arsip: Terarsip di Sistem Administrasi LT-IV Kwarda Aceh',
                    'Lokasi Kegiatan: Seulawah Scout Camp, Pidie, Aceh',
                ],
                'local'
            );
            $disk = $this->aksesBerkasPrivatService->resolveStoredDisk($document->file_path);
        }

        return $disk;
    }

    public function lihat(Document $document)
    {
        $this->aksesBerkasPrivatService->authorizeDocument(Auth::user(), $document);

        $disk = $this->resolveOrHealDocumentDisk($document);
        if (! $disk) {
            abort(404, 'Berkas belum tersedia di server.');
        }

        $filename = $document->original_filename ?: basename($document->file_path);
        $mime = $document->mime_type ?: ($disk->mimeType($document->file_path) ?: 'application/pdf');

        return $this->aksesBerkasPrivatService->streamPrivateFile($disk->path($document->file_path), $mime, 'inline', $filename);
    }

    public function unduh(Document $document)
    {
        $this->aksesBerkasPrivatService->authorizeDocument(Auth::user(), $document);

        $disk = $this->resolveOrHealDocumentDisk($document);
        if (! $disk) {
            abort(404, 'Berkas belum tersedia di server.');
        }

        $filename = $document->original_filename ?: basename($document->file_path);
        $mime = $document->mime_type ?: ($disk->mimeType($document->file_path) ?: 'application/octet-stream');

        return $this->aksesBerkasPrivatService->streamPrivateFile($disk->path($document->file_path), $mime, 'attachment', $filename);
    }

    public function fotoPeserta(Participant $participant)
    {
        $this->aksesBerkasPrivatService->authorizeKwarcabOwner(Auth::user(), $participant->team?->kwarcab_id);

        if ($participant->photo_path && ! str_starts_with($participant->photo_path, 'images/')) {
            $disk = $this->aksesBerkasPrivatService->resolveStoredDisk($participant->photo_path);
            if ($disk) {
                $mime = $disk->mimeType($participant->photo_path) ?: 'image/jpeg';

                return $this->aksesBerkasPrivatService->streamPrivateFile($disk->path($participant->photo_path), $mime, 'inline', basename($participant->photo_path));
            }
        }

        $gender = $participant->team?->gender === 'putri' ? 'putri' : 'putra';

        return response()->file(public_path('images/avatars/pramuka-'.$gender.'.svg'));
    }

    public function fotoBindamping(TeamAdvisor $advisor)
    {
        $this->aksesBerkasPrivatService->authorizeKwarcabOwner(Auth::user(), $advisor->team?->kwarcab_id);

        if ($advisor->photo_path && ! str_starts_with($advisor->photo_path, 'images/')) {
            $disk = $this->aksesBerkasPrivatService->resolveStoredDisk($advisor->photo_path);
            if ($disk) {
                $mime = $disk->mimeType($advisor->photo_path) ?: 'image/jpeg';

                return $this->aksesBerkasPrivatService->streamPrivateFile($disk->path($advisor->photo_path), $mime, 'inline', basename($advisor->photo_path));
            }
        }

        $gender = $advisor->team?->gender === 'putri' ? 'putri' : 'putra';

        return response()->file(public_path('images/avatars/pramuka-'.$gender.'.svg'));
    }

    public function fotoPinkoncab(ContingentLeader $leader)
    {
        $this->aksesBerkasPrivatService->authorizeKwarcabOwner(Auth::user(), $leader->kwarcab_id);

        if ($leader->photo_path && ! str_starts_with($leader->photo_path, 'images/')) {
            $disk = $this->aksesBerkasPrivatService->resolveStoredDisk($leader->photo_path);
            if ($disk) {
                $mime = $disk->mimeType($leader->photo_path) ?: 'image/jpeg';

                return $this->aksesBerkasPrivatService->streamPrivateFile($disk->path($leader->photo_path), $mime, 'inline', basename($leader->photo_path));
            }
        }

        $gender = $leader->gender === 'putri' ? 'putri' : 'putra';

        return response()->file(public_path('images/avatars/pramuka-'.$gender.'.svg'));
    }

    public function unduhTemplate(RegistrationTemplate $template)
    {
        $user = Auth::user();
        $isStaff = $user && in_array($user->effectiveRole(), ['admin_it', 'kwarda', 'panitia', 'kwarda_panitia'], true);

        if (! $template->is_active && ! $isStaff) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if ($template->file_path && ! $disk->exists($template->file_path) && str_starts_with($template->file_path, 'templates/')) {
            $this->pembuatPdfService->ensureFile(
                $template->file_path,
                $template->title,
                [
                    'Kategori: '.ucfirst((string) $template->category),
                    $template->description ?: 'Format resmi pendaftaran LT-IV Kwarda Aceh.',
                    'Lokasi Kegiatan: Seulawah Scout Camp, Pidie, Aceh',
                ],
                'public'
            );
        }

        if (! $template->file_path || ! $disk->exists($template->file_path)) {
            abort(404, 'File template tidak ditemukan.');
        }

        return $disk->download($template->file_path, $template->original_filename ?: basename($template->file_path));
    }

    public function fotoSkor(Score $score)
    {
        $score->loadMissing('judgeAssignment');
        $this->aksesBerkasPrivatService->authorizeJudgeFile(
            Auth::user(),
            $score->judgeAssignment?->user_id,
            'Anda tidak berwenang mengakses foto lembar penilaian ini.'
        );

        return $this->aksesBerkasPrivatService->streamScorePhoto($score);
    }

    public function berkasAsliJuri(JudgeAssignment $assignment)
    {
        $this->aksesBerkasPrivatService->authorizeJudgeFile(
            Auth::user(),
            $assignment->user_id,
            'Anda tidak berwenang mengakses berkas penilaian asli ini.'
        );

        return $this->aksesBerkasPrivatService->streamOfficialSheet($assignment);
    }

    public function buktiProtes(ScoreProtest $protest)
    {
        $this->aksesBerkasPrivatService->authorizeKwarcabOwner(
            Auth::user(),
            $protest->team?->kwarcab_id,
            'Anda tidak berwenang mengakses bukti protes ini.'
        );

        return $this->aksesBerkasPrivatService->streamProtestEvidence($protest);
    }

    public function buktiRevisi(ScoreRevision $revision)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $role = $user->effectiveRole();
        $isAllowedKwarda = in_array($role, ['kwarda', 'panitia', 'kwarda_panitia'], true) && $user->hasKwardaPermission('lihat_penilaian_juri');

        if ($role !== 'admin_it' && ! $isAllowedKwarda) {
            abort(403, 'Anda tidak berwenang mengakses bukti audit perubahan nilai ini.');
        }

        return $this->aksesBerkasPrivatService->streamRevisionEvidence($revision);
    }
}
