<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('participants', 'health_notes')) {
            Schema::table('participants', function (Blueprint $table) {
                $table->text('health_notes')->nullable()->after('sku_level');
            });
        }

        Schema::table('teams', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('participants', 'health_notes')) {
            Schema::table('participants', function (Blueprint $table) {
                $table->dropColumn('health_notes');
            });
        }
    }
};
