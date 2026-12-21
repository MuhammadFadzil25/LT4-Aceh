<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kwarcabs', function (Blueprint $table) {
            $table->string('chairperson_name', 120)->nullable()->after('contact_phone');
            $table->string('secretary_name', 120)->nullable()->after('chairperson_name');
            $table->text('secretariat_address')->nullable()->after('secretary_name');
            $table->string('office_email', 150)->nullable()->after('secretariat_address');
            $table->string('contingent_leader_name', 120)->nullable()->after('office_email');
            $table->string('contingent_leader_nta', 60)->nullable()->after('contingent_leader_name');
            $table->string('contingent_leader_phone', 30)->nullable()->after('contingent_leader_nta');
            $table->string('contingent_staff_name', 120)->nullable()->after('contingent_leader_phone');
            $table->string('contingent_staff_phone', 30)->nullable()->after('contingent_staff_name');
            $table->text('contingent_notes')->nullable()->after('contingent_staff_phone');
        });
    }

    public function down(): void
    {
        Schema::table('kwarcabs', function (Blueprint $table) {
            $table->dropColumn([
                'chairperson_name',
                'secretary_name',
                'secretariat_address',
                'office_email',
                'contingent_leader_name',
                'contingent_leader_nta',
                'contingent_leader_phone',
                'contingent_staff_name',
                'contingent_staff_phone',
                'contingent_notes',
            ]);
        });
    }
};
