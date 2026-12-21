<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('permissions')->nullable()->after('is_active');
            $table->softDeletes();
        });

        Schema::table('competitions', function (Blueprint $table) {
            $table->string('pic_name', 120)->nullable()->after('location_post');
            $table->string('pic_phone', 30)->nullable()->after('pic_name');
            $table->softDeletes();
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('news_posts', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('registration_templates', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn('permissions');
        });

        Schema::table('competitions', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['pic_name', 'pic_phone']);
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('news_posts', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('registration_templates', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
