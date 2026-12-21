<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\Event;
use App\Models\JudgeAssignment;
use App\Models\Kwarcab;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuditSecurityAndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        $this->seed();
    }

    public function test_deactivated_user_is_logged_out_on_shared_authenticated_routes(): void
    {
        $user = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $user->update(['is_active' => false]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_blind_scoring_and_permission_guards_on_berita_acara_result_book_and_feed(): void
    {
        $juri1 = User::where('email', 'juri1@lt4aceh.id')->firstOrFail();
        $l01 = Competition::where('code', 'L01')->firstOrFail();
        $l01->update(['status' => 'input_nilai']);

        $this->actingAs($juri1)
            ->get(route('cetak.berita_acara', $l01))
            ->assertStatus(403);

        $panitiaNoPerm = User::factory()->create([
            'role' => 'kwarda_panitia',
            'committee_type' => 'panitia',
            'is_active' => true,
            'must_change_password' => false,
            'permissions' => ['kelola_publikasi'],
        ]);

        $this->actingAs($panitiaNoPerm)
            ->get(route('cetak.berita_acara', $l01))
            ->assertStatus(403);

        $this->actingAs($panitiaNoPerm)
            ->get(route('kwarda.monitoring.result_book'))
            ->assertStatus(403);

        $feed = $this->getJson('/live-score/feed')->assertOk()->json('competitions');
        $firstJudge = $feed[0]['judges'][0] ?? null;
        $this->assertNotNull($firstJudge);
        $this->assertNull($firstJudge['user_id']);
    }

    public function test_private_document_headers_and_field_zip_bundle_download(): void
    {
        $bandaUser = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $kwardaAdmin = User::where('email', 'panitia@lt4aceh.id')->firstOrFail();
        $team = Team::where('kwarcab_id', $bandaUser->kwarcab_id)->where('gender', 'putra')->firstOrFail();
        $doc = $team->participants()->firstOrFail()->documents()->firstOrFail();

        Storage::disk('local')->put($doc->file_path, '%PDF-1.4 sample private bytes');

        $viewRes = $this->actingAs($kwardaAdmin)
            ->get(route('dokumen.lihat', $doc))
            ->assertOk();

        $this->assertStringContainsString('private', (string) $viewRes->headers->get('Cache-Control'));
        $this->assertSame('nosniff', $viewRes->headers->get('X-Content-Type-Options'));
        $this->assertSame('SAMEORIGIN', $viewRes->headers->get('X-Frame-Options'));

        $this->actingAs($bandaUser)
            ->get(route('kwarda.administrasi.team.download_bundle', $team))
            ->assertStatus(403);

        $zipRes = $this->actingAs($kwardaAdmin)
            ->get(route('kwarda.administrasi.team.download_bundle', $team))
            ->assertOk();

        $this->assertStringContainsString('application/zip', (string) $zipRes->headers->get('Content-Type'));
    }

    public function test_production_account_issuance_with_temporary_password_and_forced_change(): void
    {
        $admin = User::where('email', 'admin@lt4aceh.id')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.akun.pengguna.store'), [
                'role' => 'kwarda_panitia',
                'committee_type' => 'kwarda',
                'name' => 'Petugas Baru Produksi',
                'email' => 'produksi.kwarda@lt4aceh.id',
                'must_change_password' => '1',
                'permissions' => ['kelola_administrasi'],
            ])
            ->assertRedirect(route('admin.akun.index', ['tab' => 'kwarda']))
            ->assertSessionHas('issued_account_credential');

        $cred = session('issued_account_credential');
        $this->assertStringStartsWith('LT4-', $cred['password']);
        $this->assertTrue($cred['must_change_password']);

        $newUser = User::where('email', 'produksi.kwarda@lt4aceh.id')->firstOrFail();
        $this->assertTrue(Hash::check($cred['password'], $newUser->password));
        $this->assertTrue((bool) $newUser->must_change_password);

        $this->actingAs($newUser)
            ->get(route('kwarda.dashboard'))
            ->assertRedirect(route('profile.edit', ['tab' => 'sandi']));

        $this->actingAs($newUser)
            ->put(route('profile.password'), [
                'current_password' => $cred['password'],
                'password' => 'KwardaAman2027!',
                'password_confirmation' => 'KwardaAman2027!',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertFalse((bool) $newUser->fresh()->must_change_password);
        $this->actingAs($newUser->fresh())
            ->get(route('kwarda.dashboard'))
            ->assertOk();
    }

    public function test_kwarcab_updates_jambore_identity_in_unified_profile_page(): void
    {
        $kwUser = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $kwarcab = Kwarcab::findOrFail($kwUser->kwarcab_id);

        $this->actingAs($kwUser)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Identitas Resmi Kontingen Kwarcab (Format Jambore / LT-IV)')
            ->assertSee('Keamanan Kata Sandi');

        $this->actingAs($kwUser)
            ->put(route('profile.update'), [
                'name' => $kwUser->name,
                'email' => $kwUser->email,
                'phone' => '0812-1111-2222',
                'chairperson_name' => 'Dr. H. Ketua Kwarcab',
                'secretary_name' => 'H. Sekretaris Kwarcab',
                'office_email' => 'sekretariat@bandaaceh.pramuka.id',
                'secretariat_address' => 'Jl. Cut Meutia No. 10, Banda Aceh',
                'contingent_leader_name' => 'Kak Pinkoncab Resmi',
                'contingent_leader_nta' => '0101.00.009',
                'contingent_leader_phone' => '0813-3333-4444',
                'contact_person' => 'Narahubung Utama',
                'contact_phone' => '0812-5555-6666',
                'contingent_staff_name' => 'Staf Operator LT4',
                'contingent_staff_phone' => '0812-7777-8888',
                'contingent_notes' => 'Berangkat H-1 pagi.',
            ])
            ->assertRedirect(route('profile.edit'));

        $kwarcab->refresh();
        $this->assertSame('Dr. H. Ketua Kwarcab', $kwarcab->chairperson_name);
        $this->assertSame('Kak Pinkoncab Resmi', $kwarcab->contingent_leader_name);
        $this->assertSame('Jl. Cut Meutia No. 10, Banda Aceh', $kwarcab->secretariat_address);
    }

    public function test_juri_two_schemes_and_private_legal_sheet_archiving(): void
    {
        $juri1 = User::where('email', 'juri1@lt4aceh.id')->firstOrFail();
        $otherJuri = User::where('email', 'juri.memasak@lt4aceh.id')->firstOrFail();
        $kwarcabUser = User::where('email', 'bandaaceh@lt4aceh.id')->firstOrFail();
        $koordinator = User::where('email', 'koordinator@lt4aceh.id')->firstOrFail();
        $event = Event::where('is_active', true)->firstOrFail();

        $assignment = JudgeAssignment::where('user_id', $juri1->id)
            ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
            ->firstOrFail();

        $this->actingAs($juri1)
            ->post(route('juri.skema'), ['scoring_scheme' => 'skema_2_pasca_lomba'])
            ->assertRedirect();

        $this->assertSame('skema_2_pasca_lomba', $assignment->fresh()->scoring_scheme);

        $legalPdf = UploadedFile::fake()->create('lembar-penilaian-asli.pdf', 180, 'application/pdf');
        $this->actingAs($juri1)
            ->post(route('juri.berkas_asli'), [
                'official_sheet' => $legalPdf,
                'scoring_scheme' => 'skema_2_pasca_lomba',
            ])
            ->assertRedirect();

        $assignment->refresh();
        $this->assertNotNull($assignment->official_sheet_path);
        Storage::disk('local')->assertExists($assignment->official_sheet_path);

        $this->actingAs($juri1)
            ->get(route('dokumen.juri.berkas_asli', $assignment))
            ->assertOk();

        $this->actingAs($koordinator)
            ->get(route('dokumen.juri.berkas_asli', $assignment))
            ->assertOk();

        $this->actingAs($otherJuri)
            ->get(route('dokumen.juri.berkas_asli', $assignment))
            ->assertStatus(403);

        $this->actingAs($kwarcabUser)
            ->get(route('dokumen.juri.berkas_asli', $assignment))
            ->assertStatus(403);
    }

    public function test_login_rate_limiting_blocks_repeated_failed_attempts(): void
    {
        RateLimiter::clear('lt4-login:salah@lt4aceh.id|127.0.0.1');

        for ($i = 0; $i < 10; $i++) {
            $this->post(route('login.post'), [
                'email' => 'salah@lt4aceh.id',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post(route('login.post'), [
            'email' => 'salah@lt4aceh.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertStringContainsString('Terlalu banyak percobaan masuk', (string) session('errors')->first('email'));
    }
}
