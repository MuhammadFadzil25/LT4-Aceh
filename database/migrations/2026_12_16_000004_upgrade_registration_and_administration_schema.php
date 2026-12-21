<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->timestamp('registration_open_at')->nullable()->after('end_date');
            $table->timestamp('registration_close_at')->nullable()->after('registration_open_at');
            $table->unsignedInteger('min_age_years')->default(11)->after('age_cutoff_date');
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->string('simp_number', 64)->nullable()->after('simt_number');
            $table->timestamp('kit_received_at')->nullable()->after('locked_at');
            $table->foreignId('kit_handed_by')->nullable()->after('kit_received_at')->constrained('users')->nullOnDelete();
            $table->string('kit_receiver_name', 120)->nullable()->after('kit_handed_by');
            $table->json('kit_items')->nullable()->after('kit_receiver_name');
            $table->boolean('is_unlocked_for_revision')->default(false)->after('kit_items');
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('bpjs_number');
            $table->string('kta_number', 40)->nullable()->after('photo_path');
            $table->string('sku_level', 32)->nullable()->after('kta_number');
            $table->boolean('is_emergency_replacement')->default(false)->after('replacement_letter_number');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->string('original_filename')->nullable()->after('file_path');
            $table->string('mime_type', 80)->nullable()->after('original_filename');
            $table->unsignedBigInteger('file_size_bytes')->nullable()->after('mime_type');
            $table->foreignId('uploaded_by')->nullable()->after('file_size_bytes')->constrained('users')->nullOnDelete();
            $table->timestamp('uploaded_at')->nullable()->after('uploaded_by');
            $table->unsignedInteger('revision_count')->default(0)->after('uploaded_at');
        });

        Schema::create('team_advisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->unique()->constrained('teams')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('nta_number', 40)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('school_name', 150)->nullable();
            $table->string('qualification', 32)->default('KMD');
            $table->string('bpjs_number', 32)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('stage1_status', 24)->default('menunggu');
            $table->string('stage2_status', 24)->default('belum_daftar_ulang');
            $table->timestamps();
        });

        Schema::create('registration_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('title');
            $table->string('category', 32)->default('peserta'); // juknis | kontingen | regu | bindamping | peserta
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('original_filename');
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('registration_appeals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('participant_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->string('status', 24)->default('menunggu'); // menunggu | disetujui | ditolak
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_appeals');
        Schema::dropIfExists('registration_templates');
        Schema::dropIfExists('team_advisors');

        Schema::table('documents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('uploaded_by');
            $table->dropColumn([
                'original_filename',
                'mime_type',
                'file_size_bytes',
                'uploaded_at',
                'revision_count',
            ]);
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn([
                'photo_path',
                'kta_number',
                'sku_level',
                'is_emergency_replacement',
            ]);
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kit_handed_by');
            $table->dropColumn([
                'simp_number',
                'kit_received_at',
                'kit_receiver_name',
                'kit_items',
                'is_unlocked_for_revision',
            ]);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'registration_open_at',
                'registration_close_at',
                'min_age_years',
            ]);
        });
    }
};
