<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('judge_assignments', function (Blueprint $table) {
            $table->string('scoring_scheme', 30)->default('skema_1_langsung')->after('initial_label');
            $table->string('official_sheet_path')->nullable()->after('scoring_scheme');
            $table->string('official_sheet_original_name')->nullable()->after('official_sheet_path');
            $table->string('official_sheet_mime', 100)->nullable()->after('official_sheet_original_name');
            $table->timestamp('official_sheet_uploaded_at')->nullable()->after('official_sheet_mime');
        });
    }

    public function down(): void
    {
        Schema::table('judge_assignments', function (Blueprint $table) {
            $table->dropColumn([
                'scoring_scheme',
                'official_sheet_path',
                'official_sheet_original_name',
                'official_sheet_mime',
                'official_sheet_uploaded_at',
            ]);
        });
    }
};
