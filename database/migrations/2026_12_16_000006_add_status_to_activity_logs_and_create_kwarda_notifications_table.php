<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('status', 20)->default('berhasil')->after('action')->index();
        });

        Schema::create('kwarda_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('category', 32)->index(); // administrasi | penilaian | sanggahan | protes
            $table->string('title');
            $table->text('message');
            $table->string('target_url')->nullable();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name')->nullable();
            $table->string('actor_role', 32)->nullable();
            $table->boolean('is_read')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kwarda_notifications');

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
