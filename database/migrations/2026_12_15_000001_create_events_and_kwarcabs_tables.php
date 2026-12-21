<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('short_name')->default('LT4');
            $table->string('tagline')->nullable();
            $table->string('location');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->date('age_cutoff_date');
            $table->unsignedInteger('max_age_years')->default(15);
            $table->string('flyer_path')->nullable();
            $table->string('guidebook_url')->nullable();
            $table->string('status')->default('aktif'); // aktif | arsip | mendatang
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('kwarcabs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->string('name');
            $table->string('region_type', 20)->default('kabupaten'); // kota | kabupaten
            $table->boolean('is_dummy_showcase')->default(false);
            $table->string('contact_person')->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('kwarcab')->after('password'); // admin_it | kwarda_panitia | kwarcab | juri
            $table->foreignId('kwarcab_id')->nullable()->after('role')->constrained('kwarcabs')->nullOnDelete();
            $table->string('phone', 30)->nullable()->after('kwarcab_id');
            $table->boolean('is_active')->default(true)->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kwarcab_id');
            $table->dropColumn(['role', 'phone', 'is_active']);
        });
        Schema::dropIfExists('kwarcabs');
        Schema::dropIfExists('events');
    }
};
