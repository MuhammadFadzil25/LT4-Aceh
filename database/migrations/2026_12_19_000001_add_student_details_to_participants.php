<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('birth_place', 120)->nullable();
            $table->string('school_class', 30)->nullable();
            $table->string('gudep_number', 60)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['birth_place', 'school_class', 'gudep_number']);
        });
    }
};
