<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('code', 24)->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedTinyInteger('day_number'); // 1..4
            $table->string('category', 64); // Giat Umum | Pengetahuan & Teknik | Keterampilan & Ketangkasan | Seni & Budaya | Survival & Bakti
            $table->string('location_post', 120);
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->unsignedInteger('scoring_window_minutes')->default(60); // 30 atau 60 menit setelah selesai lomba
            $table->unsignedTinyInteger('min_judges')->default(3);
            $table->unsignedTinyInteger('max_judges')->default(5);
            $table->unsignedTinyInteger('assigned_judges_count')->default(3);
            $table->string('status', 32)->default('terjadwal'); // terjadwal | berlangsung | input_nilai | selesai | eskalasi_telat
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            $table->json('required_docs')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('rubric_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
            $table->string('name');
            $table->string('description')->nullable();
            $table->decimal('min_score', 8, 2)->default(60);
            $table->decimal('max_score', 8, 2)->default(100);
            $table->decimal('weight', 5, 2)->default(1);
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('judge_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('judge_index'); // 1..5
            $table->string('initial_label', 24); // Juri 1..Juri 5
            $table->timestamps();

            $table->unique(['competition_id', 'judge_index']);
        });

        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('judge_assignment_id')->constrained('judge_assignments')->cascadeOnDelete();
            $table->decimal('raw_total', 8, 2)->nullable();
            $table->decimal('weighted_total', 8, 2)->nullable();
            $table->string('form_photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 32)->default('draft'); // draft | submitted | locked_late | overridden
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['competition_id', 'team_id', 'judge_assignment_id']);
        });

        Schema::create('score_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('score_id')->constrained('scores')->cascadeOnDelete();
            $table->foreignId('rubric_criteria_id')->constrained('rubric_criteria')->cascadeOnDelete();
            $table->decimal('raw_value', 8, 2);
            $table->timestamps();

            $table->unique(['score_id', 'rubric_criteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_items');
        Schema::dropIfExists('scores');
        Schema::dropIfExists('judge_assignments');
        Schema::dropIfExists('rubric_criteria');
        Schema::dropIfExists('competitions');
    }
};
