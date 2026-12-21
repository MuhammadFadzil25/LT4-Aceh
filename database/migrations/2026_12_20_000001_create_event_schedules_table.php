<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('code', 24);
            $table->string('title');
            $table->unsignedTinyInteger('day_number'); // 0 = H-1, 1..4 = Hari 1..4
            $table->string('category', 48);
            $table->string('location_post', 120);
            $table->string('pic_name', 120)->nullable();
            $table->string('pic_phone', 32)->nullable();
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->string('status', 32)->default('terjadwal'); // terjadwal | berlangsung | selesai
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['event_id', 'day_number', 'start_at']);
            $table->unique(['event_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_schedules');
    }
};
