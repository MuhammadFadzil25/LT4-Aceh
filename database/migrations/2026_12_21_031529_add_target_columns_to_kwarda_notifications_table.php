<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kwarda_notifications', function (Blueprint $table) {
            $table->string('target_role', 30)->default('kwarda')->index()->after('category');
            $table->foreignId('kwarcab_id')->nullable()->after('target_role')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kwarda_notifications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kwarcab_id');
            $table->dropColumn('target_role');
        });
    }
};
