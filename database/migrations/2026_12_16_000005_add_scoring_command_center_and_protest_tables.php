<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            $table->boolean('is_embargoed')->default(false)->after('is_featured');
            $table->timestamp('extended_until')->nullable()->after('is_embargoed');
        });

        Schema::table('scores', function (Blueprint $table) {
            $table->decimal('penalty_points', 8, 2)->default(0)->after('weighted_total');
            $table->text('penalty_reason')->nullable()->after('penalty_points');
            $table->boolean('is_disqualified')->default(false)->after('penalty_reason');
            $table->longText('signature_data')->nullable()->after('form_photo_path');
            $table->foreignId('overridden_by')->nullable()->after('submitted_at')->constrained('users')->nullOnDelete();
        });

        Schema::create('competition_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('participant_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->foreignId('checked_in_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('checked_in_at');
            $table->string('status', 24)->default('hadir'); // hadir | terlambat | dibatalkan
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->unique(['competition_id', 'team_id', 'participant_id'], 'comp_checkins_comp_team_part_unique');
        });

        Schema::create('score_protests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->string('evidence_path')->nullable();
            $table->string('status', 24)->default('menunggu'); // menunggu | diterima | ditolak
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_protests');
        Schema::dropIfExists('competition_checkins');

        Schema::table('scores', function (Blueprint $table) {
            $table->dropConstrainedForeignId('overridden_by');
            $table->dropColumn([
                'penalty_points',
                'penalty_reason',
                'is_disqualified',
                'signature_data',
            ]);
        });

        Schema::table('competitions', function (Blueprint $table) {
            $table->dropColumn(['is_embargoed', 'extended_until']);
        });
    }
};
