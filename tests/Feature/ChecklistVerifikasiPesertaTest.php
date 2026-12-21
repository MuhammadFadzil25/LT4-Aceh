<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChecklistVerifikasiPesertaTest extends TestCase
{
    use RefreshDatabase;

    private function peserta(): Participant
    {
        $event = Event::create([
            'slug' => 'lt4', 'name' => 'LT IV', 'location' => 'Aceh',
            'start_date' => '2027-01-01', 'end_date' => '2027-01-04',
            'age_cutoff_date' => '2027-01-01', 'is_active' => true,
        ]);
        $region = Kwarcab::create(['code' => 'BA', 'name' => 'Kota Banda Aceh']);
        $team = Team::create([
            'event_id' => $event->id, 'kwarcab_id' => $region->id,
            'gender' => 'putra', 'code' => 'PA1', 'name' => 'Regu Putra',
        ]);

        return $team->participants()->create([
            'slot_number' => 1, 'slot_type' => 'inti', 'slot_label' => 'Inti 1',
            'full_name' => 'Peserta Uji', 'birth_date' => '2013-01-01',
            'birth_place' => 'Banda Aceh', 'school_class' => 'VIII', 'gudep_number' => '01.001',
            'nisn' => '1234567890', 'bpjs_number' => '1234567890123',
        ]);
    }

    public function test_participant_detail_is_rendered_as_a_dialog(): void
    {
        $user = User::factory()->create([
            'role' => 'kwarda_panitia', 'is_active' => true, 'must_change_password' => false,
            'permissions' => ['kelola_administrasi'],
        ]);
        $participant = $this->peserta();

        $this->actingAs($user)->get(route('kwarda.administrasi.kwarcab', $participant->team->kwarcab_id))
            ->assertOk()
            ->assertSee('participant-dialog-'.$participant->id)
            ->assertSee('openParticipant(')
            ->assertSee('Tutup detail siswa')
            ->assertSee('Identitas Siswa')
            ->assertSee('Banda Aceh')
            ->assertSee('01.001');
    }

    public function test_checklist_saves_verifier_and_prevents_field_review_before_documents_are_valid(): void
    {
        $user = User::factory()->create([
            'role' => 'kwarda_panitia', 'is_active' => true, 'must_change_password' => false,
            'permissions' => ['kelola_administrasi'],
        ]);
        $participant = $this->peserta();
        $doc = $participant->documents()->create([
            'doc_type' => 'pas_foto', 'doc_label' => 'Pas Foto', 'file_path' => 'foto.jpg',
        ]);
        $url = route('kwarda.administrasi.participant.checklist', $participant);

        $this->actingAs($user)->post($url, ['stage' => 'lapangan', 'documents' => [$doc->id]])
            ->assertUnprocessable();
        $this->post($url, ['stage' => 'berkas', 'documents' => [$doc->id]])
            ->assertRedirect();
        $this->assertDatabaseHas('documents', [
            'id' => $doc->id, 'stage1_status' => 'valid', 'verified_by' => $user->id,
        ]);
    }

    public function test_checklist_rejects_documents_from_another_owner(): void
    {
        $user = User::factory()->create([
            'role' => 'kwarda_panitia', 'is_active' => true, 'must_change_password' => false,
            'permissions' => ['kelola_administrasi'],
        ]);
        $participant = $this->peserta();
        $other = $participant->team->participants()->create([
            'slot_number' => 2, 'slot_type' => 'inti', 'slot_label' => 'Inti 2',
            'full_name' => 'Peserta Lain', 'birth_date' => '2013-01-01',
        ]);
        $doc = $other->documents()->create([
            'doc_type' => 'pas_foto', 'doc_label' => 'Pas Foto', 'file_path' => 'foto.jpg',
        ]);

        $this->actingAs($user)->post(route('kwarda.administrasi.participant.checklist', $participant), [
            'stage' => 'berkas', 'documents' => [$doc->id],
        ])->assertUnprocessable();
        $this->assertDatabaseHas('documents', ['id' => $doc->id, 'stage1_status' => 'menunggu']);
    }
}
