<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contingent_leaders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kwarcab_id')->constrained()->cascadeOnDelete();
            $table->string('gender', 10);
            $table->string('full_name', 120);
            $table->string('nta_number', 60)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('bpjs_number', 20)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->string('stage1_status', 30)->default('menunggu');
            $table->string('stage2_status', 30)->default('belum_daftar_ulang');
            $table->timestamps();

            $table->unique(['event_id', 'kwarcab_id', 'gender']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contingent_leaders');
    }
};
