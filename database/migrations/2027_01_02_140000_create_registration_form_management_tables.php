<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('registration_form_fields')) {
            Schema::create('registration_form_fields', function (Blueprint $table) {
                $table->id();
                $table->string('scope', 32)->index();
                $table->string('field_key', 64);
                $table->string('label', 120);
                $table->string('placeholder', 160)->nullable();
                $table->boolean('is_required')->default(true);
                $table->boolean('is_visible')->default(true);
                $table->unsignedInteger('sort_order')->default(1);
                $table->timestamps();

                $table->unique(['scope', 'field_key'], 'reg_form_fields_scope_key_uq');
            });
        }

        if (! Schema::hasTable('registration_doc_requirements')) {
            Schema::create('registration_doc_requirements', function (Blueprint $table) {
                $table->id();
                $table->string('scope', 32)->index();
                $table->string('doc_type', 64);
                $table->string('doc_label', 160);
                $table->string('description', 400)->nullable();
                $table->foreignId('template_id')->nullable()->constrained('registration_templates')->nullOnDelete();
                $table->boolean('is_required')->default(true);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(1);
                $table->timestamps();

                $table->unique(['scope', 'doc_type'], 'reg_doc_req_scope_type_uq');
            });
        }

        $now = now();

        if (DB::table('registration_form_fields')->count() === 0) {
            $defaultFields = [
                // Kwarcab
                ['kwarcab', 'chairperson_name', 'Nama Ketua Kwarcab', 'mis. Drs. H. Ahmad Zaki', true, true, 1],
                ['kwarcab', 'chairperson_id_number', 'No. Tanda Pengenal Ketua', 'NTA / KTP / NIP', false, true, 2],
                ['kwarcab', 'secretary_name', 'Nama Sekretaris Kwarcab', 'mis. Cut Rahmawati, S.Pd', true, true, 3],
                ['kwarcab', 'secretary_id_number', 'No. Tanda Pengenal Sekretaris', 'NTA / KTP / NIP', false, true, 4],
                ['kwarcab', 'contact_person', 'Penanggung Jawab Kontingen', 'Nama lengkap penanggung jawab', true, true, 5],
                ['kwarcab', 'contact_phone', 'No. HP Penanggung Jawab Kontingen', '08xx-xxxx-xxxx', true, true, 6],
                ['kwarcab', 'office_email', 'Email', 'sekretariat@kwarcab.id', false, true, 7],
                ['kwarcab', 'district', 'Kecamatan', '-- Pilih Kecamatan --', false, true, 8],
                ['kwarcab', 'secretariat_address', 'Alamat Detail Sekretariat', 'Nama jalan, nomor kantor, atau gampong/kelurahan', false, true, 9],
                // Bindamping
                ['bindamping', 'full_name', 'Nama Lengkap Pembina', 'Nama lengkap sesuai KTA/KTP', true, true, 1],
                ['bindamping', 'nta_number', 'Nomor NTA', 'Nomor Tanda Anggota Pramuka', false, true, 2],
                ['bindamping', 'phone', 'No. HP / WhatsApp', '08xx-xxxx-xxxx', true, true, 3],
                ['bindamping', 'bpjs_number', 'No. BPJS (13 Digit)', '13 digit angka nomor BPJS', true, true, 4],
                ['bindamping', 'photo', 'Pas Foto Pendamping', 'JPG/PNG/WEBP maks. 2 MB', false, true, 5],
                // Pinkoncab
                ['pinkoncab', 'full_name', 'Nama Lengkap Pimpinan Kontingen', 'Nama lengkap sesuai KTA/KTP', true, true, 1],
                ['pinkoncab', 'nta_number', 'Nomor NTA', 'Nomor Tanda Anggota Pramuka', true, true, 2],
                ['pinkoncab', 'phone', 'No. HP / WhatsApp', '08xx-xxxx-xxxx', true, true, 3],
                ['pinkoncab', 'bpjs_number', 'No. BPJS (13 Digit)', '13 digit angka nomor BPJS', true, true, 4],
                ['pinkoncab', 'photo', 'Pas Foto Pinkoncab', 'JPG/PNG/WEBP maks. 2 MB', false, true, 5],
            ];

            $fieldRows = array_map(fn (array $f) => [
                'scope' => $f[0],
                'field_key' => $f[1],
                'label' => $f[2],
                'placeholder' => $f[3],
                'is_required' => $f[4],
                'is_visible' => $f[5],
                'sort_order' => $f[6],
                'created_at' => $now,
                'updated_at' => $now,
            ], $defaultFields);

            DB::table('registration_form_fields')->insert($fieldRows);
        }

        if (DB::table('registration_doc_requirements')->count() === 0) {
            $defaultDocs = [
                // Kwarcab
                ['kwarcab', 'form_kesediaan_kwarcab', 'Form Kesediaan Kwarcab', 'Formulir kesediaan mengikuti LT-IV yang ditandatangani Ketua Kwarcab.', 1],
                ['kwarcab', 'surat_mandat_kwarcab', 'Surat Pengantar / Mandat Resmi Kwarcab', 'Surat pengantar atau mandat resmi kontingen dari Kwarcab.', 2],
                // Bindamping
                ['bindamping', 'surat_tugas_bindamping', 'Surat Tugas Pembina Pendamping', 'Surat tugas resmi Pembina Pendamping dari Kwarcab/Gudep.', 1],
                ['bindamping', 'kta_bindamping', 'KTA Pramuka Bindamping', 'Kartu Tanda Anggota Gerakan Pramuka yang masih berlaku.', 2],
                ['bindamping', 'ijazah_kmd_kml', 'Ijazah / Sertifikat KMD atau KML', 'Scan ijazah/sertifikat kursus pembina mahir dasar atau lanjutan.', 3],
                ['bindamping', 'bpjs_sehat_bindamping', 'Kartu BPJS & Surat Sehat Bindamping', 'Kartu BPJS/JKN aktif dan surat keterangan sehat dokter.', 4],
                // Pinkoncab
                ['pinkoncab', 'surat_tugas_pinkoncab', 'Surat Tugas Pimpinan Kontingen', 'Surat tugas resmi Pinkoncab yang ditandatangani Ketua Kwarcab.', 1],
                ['pinkoncab', 'kta_pinkoncab', 'KTA Pramuka Pimpinan Kontingen', 'Kartu Tanda Anggota Gerakan Pramuka yang masih berlaku.', 2],
                ['pinkoncab', 'bpjs_sehat_pinkoncab', 'Kartu BPJS & Surat Sehat Pinkoncab', 'Kartu BPJS/JKN aktif dan surat keterangan sehat dokter.', 3],
            ];

            $docRows = array_map(fn (array $d) => [
                'scope' => $d[0],
                'doc_type' => $d[1],
                'doc_label' => $d[2],
                'description' => $d[3],
                'template_id' => null,
                'is_required' => true,
                'is_active' => true,
                'sort_order' => $d[4],
                'created_at' => $now,
                'updated_at' => $now,
            ], $defaultDocs);

            DB::table('registration_doc_requirements')->insert($docRows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_doc_requirements');
        Schema::dropIfExists('registration_form_fields');
    }
};
