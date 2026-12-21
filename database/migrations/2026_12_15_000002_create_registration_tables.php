<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('kwarcab_id')->constrained('kwarcabs')->cascadeOnDelete();
            $table->string('gender', 10); // putra | putri
            $table->string('code', 24)->unique(); // Kode rahasia juri (anti-bias), mis. PA-014
            $table->string('name');
            $table->string('school_name')->nullable();
            $table->unsignedInteger('order_number')->nullable(); // Nomor urut pasca-verifikasi
            $table->string('participant_number_prefix', 32)->nullable();
            $table->string('camp_plot', 64)->nullable(); // Lokasi tenda / kapling
            $table->string('simt_number', 64)->nullable(); // SIM-T / SIM-P
            $table->string('registration_status', 32)->default('draft'); // draft | terkunci | tahap_1_revisi | tahap_1_sah | tahap_2_sah
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'kwarcab_id', 'gender']);
        });

        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->unsignedTinyInteger('slot_number'); // 1..10 (1 = PINRU, 2..8 = Inti, 9..10 = Cadangan)
            $table->string('slot_type', 16)->default('inti'); // inti | cadangan
            $table->boolean('is_pinru')->default(false);
            $table->string('slot_label', 64); // mis. Banda Aceh Putra 1 (PINRU)
            $table->string('participant_number', 32)->nullable(); // Nomor peserta terbit pasca-verifikasi
            $table->string('full_name');
            $table->date('birth_date');
            $table->string('nisn', 20)->nullable();
            $table->string('bpjs_number', 32)->nullable();
            $table->string('stage1_status', 24)->default('menunggu'); // menunggu | sah | ditolak | diganti_cadangan
            $table->string('stage2_status', 24)->default('belum_daftar_ulang'); // belum_daftar_ulang | sah_fisik | tidak_sesuai
            $table->foreignId('replaced_from_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->string('replacement_letter_number', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('documentable_type');
            $table->unsignedBigInteger('documentable_id');
            $table->string('doc_type', 50); // surat_mandat | akta_lahir | bpjs | kartu_pelajar | surat_sehat | surat_izin_ortu | pas_foto
            $table->string('doc_label', 100);
            $table->string('file_path')->nullable();
            $table->string('stage1_status', 24)->default('menunggu'); // menunggu | valid | tolak
            $table->text('stage1_note')->nullable();
            $table->string('stage2_status', 24)->default('belum_cek'); // belum_cek | sesuai_fisik | tidak_sesuai
            $table->text('stage2_note')->nullable();
            $table->timestamps();

            $table->index(['documentable_type', 'documentable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('participants');
        Schema::dropIfExists('teams');
    }
};
