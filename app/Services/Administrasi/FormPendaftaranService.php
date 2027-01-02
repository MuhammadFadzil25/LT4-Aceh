<?php

namespace App\Services\Administrasi;

use App\Models\ContingentLeader;
use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\RegistrationDocRequirement;
use App\Models\RegistrationFormField;
use App\Models\RegistrationTemplate;
use App\Models\TeamAdvisor;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class FormPendaftaranService
{
    public const SCOPES = ['kwarcab', 'bindamping', 'pinkoncab'];

    public const SCOPE_LABELS = [
        'kwarcab' => 'Data Kwarcab',
        'bindamping' => 'Pembina Pendamping',
        'pinkoncab' => 'Pimpinan Kontingen',
    ];

    public function __construct(
        private readonly LogAktivitasService $logAktivitasService,
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
    ) {}

    /**
     * @return array<string, array{field_key: string, label: string, placeholder: string, is_required: bool, is_visible: bool, sort_order: int}>
     */
    public function defaultFieldsForScope(string $scope): array
    {
        $raw = match ($scope) {
            'kwarcab' => [
                ['chairperson_name', 'Nama Ketua Kwarcab', 'mis. Drs. H. Ahmad Zaki', true, true, 1],
                ['chairperson_id_number', 'No. Tanda Pengenal Ketua', 'NTA / KTP / NIP', false, true, 2],
                ['secretary_name', 'Nama Sekretaris Kwarcab', 'mis. Cut Rahmawati, S.Pd', true, true, 3],
                ['secretary_id_number', 'No. Tanda Pengenal Sekretaris', 'NTA / KTP / NIP', false, true, 4],
                ['contact_person', 'Penanggung Jawab Kontingen', 'Nama lengkap penanggung jawab', true, true, 5],
                ['contact_phone', 'No. HP Penanggung Jawab Kontingen', '08xx-xxxx-xxxx', true, true, 6],
                ['office_email', 'Email', 'sekretariat@kwarcab.id', false, true, 7],
                ['district', 'Kecamatan', '-- Pilih Kecamatan --', false, true, 8],
                ['secretariat_address', 'Alamat Detail Sekretariat', 'Nama jalan, nomor kantor, atau gampong/kelurahan', false, true, 9],
            ],
            'bindamping' => [
                ['full_name', 'Nama Lengkap Pembina', 'Nama lengkap sesuai KTA/KTP', true, true, 1],
                ['nta_number', 'Nomor NTA', 'Nomor Tanda Anggota Pramuka', false, true, 2],
                ['phone', 'No. HP / WhatsApp', '08xx-xxxx-xxxx', true, true, 3],
                ['bpjs_number', 'No. BPJS (13 Digit)', '13 digit angka nomor BPJS', true, true, 4],
                ['photo', 'Pas Foto Pendamping', 'JPG/PNG/WEBP maks. 2 MB', false, true, 5],
            ],
            'pinkoncab' => [
                ['full_name', 'Nama Lengkap Pimpinan Kontingen', 'Nama lengkap sesuai KTA/KTP', true, true, 1],
                ['nta_number', 'Nomor NTA', 'Nomor Tanda Anggota Pramuka', true, true, 2],
                ['phone', 'No. HP / WhatsApp', '08xx-xxxx-xxxx', true, true, 3],
                ['bpjs_number', 'No. BPJS (13 Digit)', '13 digit angka nomor BPJS', true, true, 4],
                ['photo', 'Pas Foto Pinkoncab', 'JPG/PNG/WEBP maks. 2 MB', false, true, 5],
            ],
            default => [],
        };

        $map = [];
        foreach ($raw as $item) {
            $map[$item[0]] = [
                'field_key' => $item[0],
                'label' => $item[1],
                'placeholder' => $item[2],
                'is_required' => $item[3],
                'is_visible' => $item[4],
                'sort_order' => $item[5],
            ];
        }

        return $map;
    }

    /**
     * @return array<string, array{doc_type: string, doc_label: string, description: ?string, is_required: bool, is_active: bool, template_id: ?int, template_title: ?string, template_url: ?string, template_filename: ?string, sort_order: int}>
     */
    public function defaultDocsForScope(string $scope): array
    {
        $source = match ($scope) {
            'kwarcab' => SyaratBerkasService::KONTINGEN_DOCS,
            'bindamping' => SyaratBerkasService::BINDAMPING_DOCS,
            'pinkoncab' => SyaratBerkasService::PINKONCAB_DOCS,
            default => [],
        };

        $map = [];
        $order = 1;
        foreach ($source as $docType => $docLabel) {
            $map[$docType] = [
                'doc_type' => $docType,
                'doc_label' => $docLabel,
                'description' => null,
                'is_required' => true,
                'is_active' => true,
                'template_id' => null,
                'template_title' => null,
                'template_url' => null,
                'template_filename' => null,
                'sort_order' => $order++,
            ];
        }

        return $map;
    }

    /**
     * @return array<string, array{id?: int, field_key: string, label: string, placeholder: string, is_required: bool, is_visible: bool, sort_order: int}>
     */
    public function fieldsForScope(string $scope): array
    {
        $defaults = $this->defaultFieldsForScope($scope);

        if (! Schema::hasTable('registration_form_fields')) {
            return $defaults;
        }

        $rows = RegistrationFormField::where('scope', $scope)
            ->orderBy('sort_order')
            ->get();

        if ($rows->isEmpty()) {
            return $defaults;
        }

        $result = $defaults;
        foreach ($rows as $row) {
            if (! array_key_exists($row->field_key, $defaults)) {
                continue;
            }
            $result[$row->field_key] = [
                'id' => $row->id,
                'field_key' => $row->field_key,
                'label' => $row->label,
                'placeholder' => (string) ($row->placeholder ?? ''),
                'is_required' => (bool) $row->is_required,
                'is_visible' => (bool) $row->is_visible,
                'sort_order' => (int) $row->sort_order,
            ];
        }

        uasort($result, fn (array $a, array $b) => $a['sort_order'] <=> $b['sort_order']);

        return $result;
    }

    /**
     * @return array<int, array{id: ?int, doc_type: string, doc_label: string, description: ?string, is_required: bool, is_active: bool, template_id: ?int, template_title: ?string, template_url: ?string, template_filename: ?string, sort_order: int}>
     */
    public function documentRequirementsForScope(string $scope, bool $onlyActive = false): array
    {
        if (! Schema::hasTable('registration_doc_requirements')) {
            return array_values(array_map(fn (array $d) => ['id' => null] + $d, $this->defaultDocsForScope($scope)));
        }

        $query = RegistrationDocRequirement::with('template')
            ->where('scope', $scope)
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($onlyActive) {
            $query->where('is_active', true);
        }

        $rows = $query->get();

        if ($rows->isEmpty() && $onlyActive) {
            return array_values(array_map(fn (array $d) => ['id' => null] + $d, $this->defaultDocsForScope($scope)));
        }

        return $rows->map(fn (RegistrationDocRequirement $r) => [
            'id' => $r->id,
            'doc_type' => $r->doc_type,
            'doc_label' => $r->doc_label,
            'description' => $r->description,
            'is_required' => (bool) $r->is_required,
            'is_active' => (bool) $r->is_active,
            'template_id' => $r->template_id,
            'template_title' => $r->template?->title,
            'template_url' => $r->template ? route('template.unduh', $r->template) : null,
            'template_filename' => $r->template?->original_filename,
            'sort_order' => (int) $r->sort_order,
        ])->values()->all();
    }

    /**
     * @return array<string, string>
     */
    public function activeDocMapForScope(string $scope): array
    {
        $reqs = $this->documentRequirementsForScope($scope, true);
        $map = [];
        foreach ($reqs as $req) {
            $map[$req['doc_type']] = $req['doc_label'];
        }

        return $map;
    }

    /**
     * @return array<string, array{doc_label: string, description: ?string, is_required: bool, template_url: ?string, template_title: ?string}>
     */
    public function activeDocMetaForScope(string $scope): array
    {
        $reqs = $this->documentRequirementsForScope($scope, true);
        $meta = [];
        foreach ($reqs as $req) {
            $meta[$req['doc_type']] = [
                'doc_label' => $req['doc_label'],
                'description' => $req['description'],
                'is_required' => (bool) $req['is_required'],
                'template_url' => $req['template_url'],
                'template_title' => $req['template_title'],
            ];
        }

        return $meta;
    }

    /**
     * @param  array<string, array{label: string, placeholder?: ?string, is_required?: mixed, is_visible?: mixed, sort_order?: mixed}>  $fields
     */
    public function simpanFields(string $scope, array $fields, User $actor): void
    {
        $defaults = $this->defaultFieldsForScope($scope);

        foreach ($defaults as $key => $def) {
            $input = $fields[$key] ?? null;
            if (! is_array($input)) {
                continue;
            }

            // Field wajib sistem tertentu tidak boleh disembunyikan agar data tetap bisa diidentifikasi
            $forceVisible = in_array($key, ['chairperson_name', 'contact_person', 'contact_phone', 'full_name', 'nta_number', 'phone'], true);
            $isVisible = $forceVisible ? true : ! empty($input['is_visible']);
            $isRequired = $isVisible && ! empty($input['is_required']);

            RegistrationFormField::updateOrCreate(
                ['scope' => $scope, 'field_key' => $key],
                [
                    'label' => trim((string) ($input['label'] ?: $def['label'])),
                    'placeholder' => isset($input['placeholder']) ? trim((string) $input['placeholder']) : $def['placeholder'],
                    'is_required' => $isRequired,
                    'is_visible' => $isVisible,
                    'sort_order' => max(1, (int) ($input['sort_order'] ?? $def['sort_order'])),
                ]
            );
        }

        $this->logAktivitasService->catatLog(
            'pengaturan_form',
            $actor->name.' memperbarui konfigurasi field form '.(self::SCOPE_LABELS[$scope] ?? ucfirst($scope)).'.',
            'berhasil',
            RegistrationFormField::class,
            null,
            actor: $actor
        );
    }

    /**
     * @param  array{doc_label: string, description?: ?string, template_id?: ?int, template_title?: ?string, is_required?: mixed, is_active?: mixed}  $validated
     */
    public function simpanDokumen(Event $event, string $scope, array $validated, ?UploadedFile $templateFile, User $actor): RegistrationDocRequirement
    {
        $slug = Str::slug($validated['doc_label'], '_');
        $base = substr($slug !== '' ? $slug : 'dokumen_'.$scope, 0, 52);
        $docType = $base;
        $suffix = 1;
        while (RegistrationDocRequirement::where('scope', $scope)->where('doc_type', $docType)->exists()) {
            $docType = substr($base, 0, 48).'_'.$suffix++;
        }

        $templateId = ! empty($validated['template_id']) ? (int) $validated['template_id'] : null;
        if ($templateFile) {
            $category = $scope === 'kwarcab' ? 'kontingen' : $scope;
            $tpl = $this->jadwalPendaftaranService->simpanTemplate(
                $event,
                [
                    'title' => trim((string) ($validated['template_title'] ?: 'Template '.$validated['doc_label'])),
                    'category' => $category,
                    'description' => $validated['description'] ?? null,
                ],
                $templateFile,
                ! empty($validated['is_required']),
                $actor
            );
            $templateId = $tpl->id;
        }

        $nextOrder = ((int) RegistrationDocRequirement::where('scope', $scope)->max('sort_order')) + 1;

        $requirement = RegistrationDocRequirement::create([
            'scope' => $scope,
            'doc_type' => $docType,
            'doc_label' => trim($validated['doc_label']),
            'description' => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
            'template_id' => $templateId,
            'is_required' => ! empty($validated['is_required']),
            'is_active' => array_key_exists('is_active', $validated) ? ! empty($validated['is_active']) : true,
            'sort_order' => $nextOrder,
        ]);

        if ($requirement->is_active) {
            $this->sinkronDokumenKeEntitas($requirement);
        }

        $this->logAktivitasService->catatLog(
            'tambah_syarat_dokumen',
            $actor->name.' menambahkan syarat dokumen "'.$requirement->doc_label.'" pada form '.(self::SCOPE_LABELS[$scope] ?? ucfirst($scope)).'.',
            'berhasil',
            RegistrationDocRequirement::class,
            $requirement->id,
            actor: $actor
        );

        return $requirement;
    }

    /**
     * @param  array{doc_label: string, description?: ?string, template_id?: ?int, template_title?: ?string, is_required?: mixed, is_active?: mixed}  $validated
     */
    public function perbaruiDokumen(Event $event, RegistrationDocRequirement $requirement, array $validated, ?UploadedFile $templateFile, User $actor): RegistrationDocRequirement
    {
        $templateId = array_key_exists('template_id', $validated)
            ? (! empty($validated['template_id']) ? (int) $validated['template_id'] : null)
            : $requirement->template_id;

        if ($templateFile) {
            if ($requirement->template) {
                $tpl = $this->jadwalPendaftaranService->perbaruiTemplate(
                    $requirement->template,
                    [
                        'title' => trim((string) ($validated['template_title'] ?: $requirement->template->title)),
                        'category' => $requirement->scope === 'kwarcab' ? 'kontingen' : $requirement->scope,
                        'description' => $validated['description'] ?? $requirement->template->description,
                    ],
                    $templateFile,
                    $actor
                );
                $templateId = $tpl->id;
            } else {
                $tpl = $this->jadwalPendaftaranService->simpanTemplate(
                    $event,
                    [
                        'title' => trim((string) ($validated['template_title'] ?: 'Template '.$validated['doc_label'])),
                        'category' => $requirement->scope === 'kwarcab' ? 'kontingen' : $requirement->scope,
                        'description' => $validated['description'] ?? null,
                    ],
                    $templateFile,
                    ! empty($validated['is_required']),
                    $actor
                );
                $templateId = $tpl->id;
            }
        }

        $requirement->update([
            'doc_label' => trim($validated['doc_label']),
            'description' => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
            'template_id' => $templateId,
            'is_required' => ! empty($validated['is_required']),
            'is_active' => ! empty($validated['is_active']),
        ]);

        // Sinkronkan label dokumen ke seluruh entitas dengan doc_type yang sama
        $modelClass = match ($requirement->scope) {
            'kwarcab' => Kwarcab::class,
            'bindamping' => TeamAdvisor::class,
            'pinkoncab' => ContingentLeader::class,
            default => null,
        };

        if ($modelClass) {
            Document::where('documentable_type', $modelClass)
                ->where('doc_type', $requirement->doc_type)
                ->update(['doc_label' => $requirement->doc_label]);

            if ($requirement->is_active) {
                $this->sinkronDokumenKeEntitas($requirement);
            }
        }

        $this->logAktivitasService->catatLog(
            'ubah_syarat_dokumen',
            $actor->name.' memperbarui syarat dokumen "'.$requirement->doc_label.'" pada form '.(self::SCOPE_LABELS[$requirement->scope] ?? ucfirst($requirement->scope)).'.',
            'berhasil',
            RegistrationDocRequirement::class,
            $requirement->id,
            actor: $actor
        );

        return $requirement;
    }

    public function hapusDokumen(RegistrationDocRequirement $requirement, User $actor): string
    {
        $label = $requirement->doc_label;
        $scope = $requirement->scope;
        $docType = $requirement->doc_type;

        $modelClass = match ($scope) {
            'kwarcab' => Kwarcab::class,
            'bindamping' => TeamAdvisor::class,
            'pinkoncab' => ContingentLeader::class,
            default => null,
        };

        if ($modelClass) {
            // Hapus hanya placeholder kosong yang belum pernah diunggah agar riwayat berkas tetap aman
            Document::where('documentable_type', $modelClass)
                ->where('doc_type', $docType)
                ->whereNull('file_path')
                ->delete();
        }

        $requirement->delete();

        $this->logAktivitasService->catatLog(
            'hapus_syarat_dokumen',
            $actor->name.' menghapus syarat dokumen "'.$label.'" dari form '.(self::SCOPE_LABELS[$scope] ?? ucfirst($scope)).'.',
            'berhasil',
            RegistrationDocRequirement::class,
            null,
            actor: $actor
        );

        return $label;
    }

    private function sinkronDokumenKeEntitas(RegistrationDocRequirement $requirement): void
    {
        $query = match ($requirement->scope) {
            'kwarcab' => Kwarcab::query(),
            'bindamping' => TeamAdvisor::query(),
            'pinkoncab' => ContingentLeader::query(),
            default => null,
        };

        if (! $query) {
            return;
        }

        $query->chunkById(100, function ($items) use ($requirement) {
            foreach ($items as $item) {
                $item->documents()->firstOrCreate(
                    ['doc_type' => $requirement->doc_type],
                    [
                        'doc_label' => $requirement->doc_label,
                        'stage1_status' => 'menunggu',
                        'stage2_status' => 'belum_cek',
                    ]
                );
            }
        });
    }

    /**
     * @return Collection<int, RegistrationTemplate>
     */
    public function availableTemplates(Event $event)
    {
        return RegistrationTemplate::where('event_id', $event->id)
            ->orderBy('sort_order')
            ->get();
    }
}
