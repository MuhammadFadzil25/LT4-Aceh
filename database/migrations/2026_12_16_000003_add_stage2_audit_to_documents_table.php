<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->foreignId('stage2_verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            $table->timestamp('stage2_verified_at')->nullable()->after('stage2_verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('stage2_verified_by');
            $table->dropColumn('stage2_verified_at');
        });
    }
};
