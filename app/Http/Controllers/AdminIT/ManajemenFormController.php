<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\RegistrationDocRequirement;
use App\Services\Administrasi\FormPendaftaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ManajemenFormController extends Controller
{
    public function __construct(
        private readonly FormPendaftaranService $formPendaftaranService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request)
    {
        $event = $this->activeEvent();
        $activeScope = in_array($request->query('scope'), FormPendaftaranService::SCOPES, true)
            ? (string) $request->query('scope')
            : 'kwarcab';

        $tablesReady = Schema::hasTable('registration_form_fields')
            && Schema::hasTable('registration_doc_requirements');

        $fieldsByScope = [];
        $docsByScope = [];
        foreach (FormPendaftaranService::SCOPES as $scope) {
            $fieldsByScope[$scope] = $this->formPendaftaranService->fieldsForScope($scope);
            $docsByScope[$scope] = $this->formPendaftaranService->documentRequirementsForScope($scope, false);
        }

        return view('admin-it.form-pendaftaran', [
            'activeEvent' => $event,
            'activeScope' => $activeScope,
            'scopes' => FormPendaftaranService::SCOPE_LABELS,
            'fieldsByScope' => $fieldsByScope,
            'docsByScope' => $docsByScope,
            'templates' => $this->formPendaftaranService->availableTemplates($event),
            'tablesReady' => $tablesReady,
        ]);
    }

    public function simpanFields(Request $request, string $scope)
    {
        if (! Schema::hasTable('registration_form_fields')) {
            return redirect()->route('admin.form.index', ['scope' => $scope])
                ->with('error', 'Tabel konfigurasi form belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $validated = $request->validate([
            'fields' => ['required', 'array'],
            'fields.*.label' => ['required', 'string', 'max:120'],
            'fields.*.placeholder' => ['nullable', 'string', 'max:160'],
            'fields.*.is_required' => ['nullable'],
            'fields.*.is_visible' => ['nullable'],
            'fields.*.sort_order' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $this->formPendaftaranService->simpanFields($scope, $validated['fields'], Auth::user());

        return redirect()->route('admin.form.index', ['scope' => $scope])
            ->with('success', 'Pengaturan field form '.(FormPendaftaranService::SCOPE_LABELS[$scope] ?? ucfirst($scope)).' berhasil disimpan.');
    }

    public function simpanDokumen(Request $request, string $scope)
    {
        if (! Schema::hasTable('registration_doc_requirements')) {
            return redirect()->route('admin.form.index', ['scope' => $scope])
                ->with('error', 'Tabel syarat dokumen belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $validated = $request->validate([
            'doc_label' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:400'],
            'template_id' => ['nullable', 'integer', 'exists:registration_templates,id'],
            'template_title' => ['nullable', 'string', 'max:150'],
            'template_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'is_required' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        $req = $this->formPendaftaranService->simpanDokumen(
            $this->activeEvent(),
            $scope,
            $validated,
            $request->file('template_file'),
            Auth::user()
        );

        return redirect()->route('admin.form.index', ['scope' => $scope])
            ->with('success', 'Syarat dokumen "'.$req->doc_label.'" berhasil ditambahkan.');
    }

    public function perbaruiDokumen(Request $request, RegistrationDocRequirement $requirement)
    {
        $validated = $request->validate([
            'doc_label' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:400'],
            'template_id' => ['nullable', 'integer', 'exists:registration_templates,id'],
            'template_title' => ['nullable', 'string', 'max:150'],
            'template_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'is_required' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        $updated = $this->formPendaftaranService->perbaruiDokumen(
            $this->activeEvent(),
            $requirement,
            $validated,
            $request->file('template_file'),
            Auth::user()
        );

        return redirect()->route('admin.form.index', ['scope' => $updated->scope])
            ->with('success', 'Syarat dokumen "'.$updated->doc_label.'" berhasil diperbarui.');
    }

    public function hapusDokumen(RegistrationDocRequirement $requirement)
    {
        $scope = $requirement->scope;
        $label = $this->formPendaftaranService->hapusDokumen($requirement, Auth::user());

        return redirect()->route('admin.form.index', ['scope' => $scope])
            ->with('success', 'Syarat dokumen "'.$label.'" berhasil dihapus.');
    }
}
