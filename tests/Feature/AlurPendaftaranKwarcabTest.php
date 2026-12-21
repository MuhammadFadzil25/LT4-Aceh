<?php

namespace Tests\Feature;

use App\Models\ContingentLeader;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Team;
use App\Models\User;
use App\Services\Administrasi\PendaftaranReguService;
use App\Services\Administrasi\SyaratBerkasService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurPendaftaranKwarcabTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(): array
    {
        $event = Event::create([
            'slug' => 'lt4', 'name' => 'LT IV', 'location' => 'Aceh',
            'start_date' => '2027-01-01', 'end_date' => '2027-01-04',
            'age_cutoff_date' => '2027-01-01', 'is_active' => true,
        ]);
        $kwarcab = Kwarcab::create(['code' => 'BA', 'name' => 'Kota Banda Aceh']);
        $user = User::factory()->create([
            'role' => 'kwarcab', 'kwarcab_id' => $kwarcab->id,
            'is_active' => true, 'must_change_password' => false,
        ]);
        $team = Team::create([
            'event_id' => $event->id, 'kwarcab_id' => $kwarcab->id,
            'gender' => 'putra', 'code' => 'PA1', 'name' => 'Regu Putra',
            'registration_status' => 'draft',
        ]);

        return [$event, $kwarcab, $user, $team];
    }

    public function test_draft_can_be_saved_and_incomplete_submission_remains_a_draft(): void
    {
        [$event, $kwarcab, $user, $team] = $this->fixture();

        $this->actingAs($user)->get(route('kwarcab.dashboard'))
            ->assertOk()
            ->assertSee('Kontingen Banda Aceh')
            ->assertSee('Proses Pendaftaran')
            ->assertSee('Data Kwarcab')
            ->assertSee('Data Bindamping')
            ->assertSee('Data Pinkoncab')
            ->assertDontSee('Timeline Pendaftaran LT-IV Aceh');

        $this->get(route('kwarcab.data.index'))->assertOk()->assertSee('Data Kwarcab Banda Aceh');
        $this->get(route('kwarcab.bindamping.index'))->assertOk()->assertSee('Data Pembina Pendamping');
        $this->get(route('kwarcab.pinkoncab.index'))->assertOk()->assertSee('Data Pimpinan Kontingen');

        $this->get(route('kwarcab.pendaftaran.regu', 'putra'))
            ->assertOk()
            ->assertSee('Regu Putra Kuartir Cabang Banda Aceh')
            ->assertSee('Daftar Siswa')
            ->assertSee('Cetak Bukti')
            ->assertSee('Submit Pendaftaran')
            ->assertDontSee('Ajukan Sanggahan');

        // Gagal tambah siswa bila Data Sekolah belum diisi
        $this->post(route('kwarcab.peserta.store', $team), [
            'slot_number' => 1, 'full_name' => 'Siswa Awal', 'birth_date' => '2013-01-01',
            'nisn' => '1234567890', 'bpjs_number' => '1234567890123',
        ])->assertRedirect()->assertSessionHas('error');

        $this->put(route('kwarcab.data.save'), [
            'contact_person' => 'Andi', 'contact_phone' => '08123456789',
        ])->assertRedirect();
        $this->put(route('kwarcab.regu.update', $team), [
            'school_name' => 'SMP 1', 'school_gudep_number' => '01.001', 'name' => 'Regu Putra',
        ])->assertRedirect();
        $this->post(route('kwarcab.peserta.store', $team), [
            'slot_number' => 1, 'full_name' => 'Siswa Satu', 'birth_date' => '2013-01-01',
            'nisn' => '1234567890', 'bpjs_number' => '1234567890123',
        ])->assertRedirect();
        $this->assertDatabaseHas('participants', ['team_id' => $team->id, 'gudep_number' => '01.001']);

        // Status sebelum submit wajib Menunggu Submit dan tombol Unggah Berkas
        $this->get(route('kwarcab.pendaftaran.regu', 'putra'))
            ->assertOk()
            ->assertSee('Menunggu Submit')
            ->assertSee('Unggah Berkas')
            ->assertSee('1/8 Org');

        $this->post(route('kwarcab.regu.submit', $team))->assertRedirect()
            ->assertSessionHas('registration_missing', true);
        $this->assertDatabaseHas('teams', ['id' => $team->id, 'registration_status' => 'draft']);
        $steps = app(PendaftaranReguService::class)->evaluateTeamReadiness($team->fresh(), $event)['steps'];
        $this->assertTrue($steps['sekolah']['complete']);
        $this->assertFalse($steps['pinkoncab']['complete']);
        $this->assertFalse($steps['dokumen_siswa']['complete']);
    }

    public function test_submission_requires_six_core_pinkoncab_and_each_document_type(): void
    {
        [$event, $kwarcab, $user, $team] = $this->fixture();
        $kwarcab->update(['contact_person' => 'Andi', 'contact_phone' => '08123456789']);
        $team->update(['school_name' => 'SMP 1', 'school_gudep_number' => '01.001']);
        $advisor = $team->advisor()->create([
            'full_name' => 'Pembina', 'nta_number' => '123', 'phone' => '08123456789',
            'qualification' => 'KML', 'bpjs_number' => '1234567890123',
        ]);
        $pinkoncab = ContingentLeader::create([
            'event_id' => $event->id, 'kwarcab_id' => $kwarcab->id, 'gender' => 'putra',
            'full_name' => 'Pinkoncab Putra', 'nta_number' => 'PK-01', 'phone' => '08123456780',
            'bpjs_number' => '1234567890124',
        ]);

        $addDocs = function ($owner, array $types): void {
            foreach ($types as $type => $label) {
                $owner->documents()->create(['doc_type' => $type, 'doc_label' => $label, 'file_path' => $type.'.pdf']);
            }
        };
        $addDocs($kwarcab, SyaratBerkasService::KONTINGEN_DOCS);
        $addDocs($team, SyaratBerkasService::REGU_DOCS);
        $addDocs($advisor, SyaratBerkasService::BINDAMPING_DOCS);
        $addDocs($pinkoncab, SyaratBerkasService::PINKONCAB_DOCS);

        for ($slot = 1; $slot <= 6; $slot++) {
            $participant = $team->participants()->create([
                'slot_number' => $slot, 'slot_type' => 'inti', 'slot_label' => 'Inti '.$slot,
                'full_name' => 'Siswa '.$slot, 'birth_date' => '2013-01-01',
                'nisn' => (string) (1234567800 + $slot), 'bpjs_number' => (string) (1234567890100 + $slot),
            ]);
            $types = SyaratBerkasService::PARTICIPANT_DOCS;
            if ($slot === 1) {
                unset($types['pas_foto']);
                $participant->documents()->create(['doc_type' => 'lainnya', 'doc_label' => 'Lainnya', 'file_path' => 'other.pdf']);
            }
            $addDocs($participant, $types);
        }

        $service = app(PendaftaranReguService::class);
        $this->assertFalse($service->evaluateTeamReadiness($team->fresh(), $event)['ready']);
        $participant = $team->participants()->where('slot_number', 1)->firstOrFail();
        $addDocs($participant, ['pas_foto' => 'Pas Foto']);
        $this->assertTrue($service->evaluateTeamReadiness($team->fresh(), $event)['ready']);
        $this->actingAs($user)->post(route('kwarcab.regu.submit', $team))->assertRedirect();
        $this->assertDatabaseHas('teams', ['id' => $team->id, 'registration_status' => 'terkunci']);
    }
}
