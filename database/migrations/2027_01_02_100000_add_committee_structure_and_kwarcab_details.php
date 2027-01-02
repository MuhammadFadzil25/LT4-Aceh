<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kwarcabs', function (Blueprint $table) {
            if (! Schema::hasColumn('kwarcabs', 'chairperson_id_number')) {
                $table->string('chairperson_id_number', 60)->nullable()->after('chairperson_name');
            }
            if (! Schema::hasColumn('kwarcabs', 'secretary_id_number')) {
                $table->string('secretary_id_number', 60)->nullable()->after('secretary_name');
            }
            if (! Schema::hasColumn('kwarcabs', 'province')) {
                $table->string('province', 80)->default('Aceh')->after('secretariat_address');
            }
            if (! Schema::hasColumn('kwarcabs', 'district')) {
                $table->string('district', 120)->nullable()->after('province');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'committee_structure')) {
                $table->string('committee_structure', 100)->nullable()->after('committee_type');
            }
            if (! Schema::hasColumn('users', 'committee_division')) {
                $table->string('committee_division', 120)->nullable()->after('committee_structure');
            }
            if (! Schema::hasColumn('users', 'gender')) {
                $table->string('gender', 16)->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'shirt_size')) {
                $table->string('shirt_size', 10)->nullable()->after('gender');
            }
            if (! Schema::hasColumn('users', 'address')) {
                $table->string('address', 300)->nullable()->after('shirt_size');
            }
        });

        if (! Schema::hasTable('committee_divisions')) {
            Schema::create('committee_divisions', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('structure_group', 80)->default('Bidang Operasional');
                $table->string('description', 300)->nullable();
                $table->unsignedSmallInteger('sort_order')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('committee_divisions')->count() === 0) {
            $now = now();
            DB::table('committee_divisions')->insert([
                ['name' => 'Pengurus Inti', 'structure_group' => 'Pimpinan', 'description' => 'Ketua, Wakil Ketua, Sekretaris, dan Bendahara panitia LT-IV Aceh.', 'sort_order' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Kesekretariatan & Administrasi', 'structure_group' => 'Bidang Operasional', 'description' => 'Verifikasi berkas kontingen, daftar ulang, dan arsip persuratan.', 'sort_order' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Perlombaan & Penjurian', 'structure_group' => 'Bidang Teknis', 'description' => 'Pengelolaan mata lomba, rubrik penilaian, dan koordinasi dewan juri.', 'sort_order' => 3, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Acara & Rundown', 'structure_group' => 'Bidang Operasional', 'description' => 'Upacara pembukaan, penutupan, dan pengaturan jadwal kegiatan harian.', 'sort_order' => 4, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Perkemahan & Logistik', 'structure_group' => 'Bidang Operasional', 'description' => 'Pengaturan tapak kemah, kapling tenda, sarana prasarana, dan perlengkapan.', 'sort_order' => 5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Humas, Dokumentasi & IT', 'structure_group' => 'Bidang Pendukung', 'description' => 'Publikasi berita, dokumentasi kegiatan, live score, dan dukungan sistem.', 'sort_order' => 6, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Kesehatan & Keamanan', 'structure_group' => 'Bidang Pendukung', 'description' => 'Layanan pos kesehatan, P3K, dan keamanan area perkemahan.', 'sort_order' => 7, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Konsumsi & Umum', 'structure_group' => 'Bidang Pendukung', 'description' => 'Distribusi konsumsi panitia, dewan juri, serta kebutuhan umum lapangan.', 'sort_order' => 8, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('committee_divisions');

        Schema::table('users', function (Blueprint $table) {
            foreach (['committee_structure', 'committee_division', 'gender', 'shirt_size', 'address'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('kwarcabs', function (Blueprint $table) {
            foreach (['chairperson_id_number', 'secretary_id_number', 'province', 'district'] as $col) {
                if (Schema::hasColumn('kwarcabs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
