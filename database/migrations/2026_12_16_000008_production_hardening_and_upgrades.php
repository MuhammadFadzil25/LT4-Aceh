<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('must_change_password')->default(false)->after('is_active');
            $table->timestamp('password_changed_at')->nullable()->after('must_change_password');
            $table->string('assigned_post', 120)->nullable()->after('unit_name');
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->string('emergency_contact_name', 120)->nullable()->after('kit_items');
            $table->string('emergency_contact_phone', 30)->nullable()->after('emergency_contact_name');
            $table->text('health_notes')->nullable()->after('emergency_contact_phone');
            $table->string('accommodation_block', 80)->nullable()->after('camp_plot');
            $table->string('arrival_status', 32)->default('belum_tiba')->after('registration_status');
            $table->timestamp('arrived_at')->nullable()->after('arrival_status');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `participants` ADD COLUMN `active_slot_flag` TINYINT AS (IF(`deleted_at` IS NULL, 1, NULL)) STORED');
            DB::statement('CREATE UNIQUE INDEX `participants_team_slot_active_unique` ON `participants` (`team_id`, `slot_number`, `active_slot_flag`)');
        } else {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS participants_team_slot_active_unique ON participants (team_id, slot_number) WHERE deleted_at IS NULL');
        }

        Schema::create('score_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('score_id')->nullable()->constrained('scores')->nullOnDelete();
            $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
            $table->foreignId('team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('judge_assignment_id')->nullable()->constrained('judge_assignments')->nullOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action_type', 32);
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->decimal('old_total', 6, 2)->nullable();
            $table->decimal('new_total', 6, 2)->nullable();
            $table->text('reason')->nullable();
            $table->string('evidence_path')->nullable();
            $table->timestamps();
        });

        Schema::create('official_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('competition_id')->nullable()->constrained('competitions')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->string('gender', 10);
            $table->unsignedInteger('rank')->nullable();
            $table->boolean('is_tied')->default(false);
            $table->decimal('final_score', 6, 2)->nullable();
            $table->unsignedInteger('gold_count')->default(0);
            $table->unsignedInteger('silver_count')->default(0);
            $table->unsignedInteger('bronze_count')->default(0);
            $table->unsignedInteger('points')->default(0);
            $table->string('predicate', 80)->nullable();
            $table->string('verification_code', 32)->unique();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('edition_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('category', 40);
            $table->string('document_number', 80)->nullable();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('edition_documents');
        Schema::dropIfExists('official_results');
        Schema::dropIfExists('score_revisions');

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('DROP INDEX `participants_team_slot_active_unique` ON `participants`');
            DB::statement('ALTER TABLE `participants` DROP COLUMN `active_slot_flag`');
        } else {
            DB::statement('DROP INDEX IF EXISTS participants_team_slot_active_unique');
        }

        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn([
                'emergency_contact_name',
                'emergency_contact_phone',
                'health_notes',
                'accommodation_block',
                'arrival_status',
                'arrived_at',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['must_change_password', 'password_changed_at', 'assigned_post']);
        });
    }
};
