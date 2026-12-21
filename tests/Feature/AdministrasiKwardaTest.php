<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministrasiKwardaTest extends TestCase
{
    use RefreshDatabase;

    public function test_kwarcab_detail_contains_document_dialogs_and_review_controls(): void
    {
        $panitia = User::factory()->create([
            'role' => 'kwarda_panitia', 'is_active' => true, 'must_change_password' => false,
            'permissions' => ['kelola_administrasi'],
        ]);
        $event = Event::create([
            'slug' => 'lt4', 'name' => 'LT IV', 'location' => 'Aceh',
            'start_date' => '2027-01-01', 'end_date' => '2027-01-04',
            'age_cutoff_date' => '2027-01-01', 'is_active' => true,
        ]);
        $region = Kwarcab::create(['code' => 'BA', 'name' => 'Kota Banda Aceh']);
        Team::create([
            'event_id' => $event->id, 'kwarcab_id' => $region->id,
            'gender' => 'putra', 'code' => 'PA1', 'name' => 'Regu Putra',
        ]);

        $this->actingAs($panitia)->get(route('kwarda.administrasi.kwarcab', $region))
            ->assertOk()
            ->assertSee('Dokumen Pendukung Kwarcab')
            ->assertSee('Dokumen Pendamping Pelengkap Regu')
            ->assertSee('Validasi Lapangan')
            ->assertSee('openDocuments');
    }

    public function test_sim_print_endpoint_is_removed(): void
    {
        $this->get('/cetak/regu/1/simt')->assertNotFound();
    }

    public function test_kpi_counts_follow_registration_and_verification_statuses(): void
    {
        $panitia = User::factory()->create([
            'role' => 'kwarda_panitia', 'is_active' => true, 'must_change_password' => false,
        ]);
        $event = Event::create([
            'slug' => 'lt4', 'name' => 'LT IV', 'location' => 'Aceh',
            'start_date' => '2027-01-01', 'end_date' => '2027-01-04',
            'age_cutoff_date' => '2027-01-01', 'is_active' => true,
        ]);

        foreach ([
            'A' => ['tahap_1_sah', 'tahap_2_sah'],
            'B' => ['terkunci', 'draft'],
            'C' => ['draft', 'draft'],
            'D' => ['tahap_1_revisi', 'draft'],
            'E' => ['terkunci', 'draft'],
        ] as $code => $statuses) {
            $region = Kwarcab::create(['code' => $code, 'name' => 'Kab. '.$code]);
            if (in_array($code, ['A', 'E'], true)) {
                $region->documents()->create([
                    'doc_type' => 'surat', 'doc_label' => 'Surat',
                    'file_path' => 'surat.pdf',
                    'stage1_status' => $code === 'A' ? 'valid' : 'tolak',
                    'verified_by' => $panitia->id, 'verified_at' => now(),
                ]);
            }
            foreach (['putra', 'putri'] as $index => $gender) {
                $team = Team::create([
                    'event_id' => $event->id, 'kwarcab_id' => $region->id,
                    'gender' => $gender, 'code' => $code.$index, 'name' => 'Regu '.$code.$index,
                    'registration_status' => $statuses[$index],
                ]);

                if ($gender === 'putra' && in_array($code, ['A', 'B', 'D'], true)) {
                    ActivityLog::create([
                        'role' => 'kwarcab', 'action' => 'kwarcab_kirim_kunci',
                        'status' => 'berhasil', 'subject_type' => Team::class,
                        'subject_id' => $team->id, 'description' => 'Mengirim pendaftaran.',
                    ]);
                }
            }
        }

        $this->actingAs($panitia)->get(route('kwarda.administrasi'))
            ->assertOk()
            ->assertViewHas('kwarcabRows', function (array $rows) use ($panitia) {
                $rows = collect($rows)->keyBy('clean_name');

                return $rows['A']['stage_key'] === 'lolos_administrasi'
                    && $rows['A']['verification_admin'] === $panitia->name
                    && $rows['E']['stage_key'] === 'proses_verifikasi'
                    && $rows['E']['rejected_docs'] === 1
                    && $rows['E']['verification_admin'] === $panitia->name
                    && $rows['C']['stage_key'] === 'belum_submit'
                    && $rows['C']['verification_admin'] === null;
            })
            ->assertViewHas('summary', fn (array $summary) => $summary['total_kwarcab'] === 5
                && $summary['sudah_submit'] === 4
                && $summary['lolos_administrasi'] === 1
                && $summary['proses_verifikasi'] === 3
                && $summary['belum_submit'] === 1
                && $summary['lolos_lapangan'] === 0
            );
    }
}
