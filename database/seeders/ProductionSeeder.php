<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Team;
use App\Models\User;
use App\Services\Administrasi\SyaratBerkasService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::firstOrCreate(
            ['slug' => 'lt4-aceh-2027'],
            [
                'name' => 'Lomba Tingkat Regu Pramuka Penggalang IV (LT-IV) Aceh',
                'short_name' => 'LT4',
                'tagline' => 'Tangguh, Berkarakter, dan Berprestasi di Seulawah Scout Camp, Pidie, Aceh',
                'location' => 'Seulawah Scout Camp, Pidie, Aceh',
                'start_date' => Carbon::create(2027, 4, 4, 8, 0, 0, 'Asia/Jakarta'),
                'end_date' => Carbon::create(2027, 4, 7, 17, 0, 0, 'Asia/Jakarta'),
                'registration_open_at' => Carbon::create(2027, 1, 1, 8, 0, 0, 'Asia/Jakarta'),
                'registration_close_at' => Carbon::create(2027, 1, 24, 23, 59, 59, 'Asia/Jakarta'),
                'age_cutoff_date' => Carbon::create(2027, 4, 4),
                'min_age_years' => 11,
                'max_age_years' => 15,
                'flyer_path' => 'images/flyer/flyer-lt4-aceh.jpg',
                'guidebook_url' => '#pendaftaran',
                'status' => 'aktif',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@lt4aceh.id'],
            [
                'name' => 'Admin IT Kwarda Aceh',
                'password' => Hash::make(env('LT4_ADMIN_PASSWORD', 'GantiSandiLT4!2027')),
                'role' => 'admin_it',
                'unit_name' => 'Kwartir Daerah Gerakan Pramuka Aceh',
                'position' => 'Administrator Sistem',
                'is_active' => true,
                'must_change_password' => true,
                'permissions' => array_keys(User::KWARDA_PERMISSIONS),
            ]
        );

        $kwarcabList = [
            ['code' => '0101', 'name' => 'Kota Banda Aceh', 'region_type' => 'kota'],
            ['code' => '0102', 'name' => 'Kab. Aceh Besar', 'region_type' => 'kabupaten'],
            ['code' => '0103', 'name' => 'Kota Sabang', 'region_type' => 'kota'],
            ['code' => '0104', 'name' => 'Kab. Pidie', 'region_type' => 'kabupaten'],
            ['code' => '0105', 'name' => 'Kab. Pidie Jaya', 'region_type' => 'kabupaten'],
            ['code' => '0106', 'name' => 'Kab. Bireuen', 'region_type' => 'kabupaten'],
            ['code' => '0107', 'name' => 'Kota Lhokseumawe', 'region_type' => 'kota'],
            ['code' => '0108', 'name' => 'Kab. Aceh Utara', 'region_type' => 'kabupaten'],
            ['code' => '0109', 'name' => 'Kab. Aceh Timur', 'region_type' => 'kabupaten'],
            ['code' => '0110', 'name' => 'Kota Langsa', 'region_type' => 'kota'],
            ['code' => '0111', 'name' => 'Kab. Aceh Tamiang', 'region_type' => 'kabupaten'],
            ['code' => '0112', 'name' => 'Kab. Bener Meriah', 'region_type' => 'kabupaten'],
            ['code' => '0113', 'name' => 'Kab. Aceh Tengah', 'region_type' => 'kabupaten'],
            ['code' => '0114', 'name' => 'Kab. Gayo Lues', 'region_type' => 'kabupaten'],
            ['code' => '0115', 'name' => 'Kab. Aceh Tenggara', 'region_type' => 'kabupaten'],
            ['code' => '0116', 'name' => 'Kab. Aceh Jaya', 'region_type' => 'kabupaten'],
            ['code' => '0117', 'name' => 'Kab. Aceh Barat', 'region_type' => 'kabupaten'],
            ['code' => '0118', 'name' => 'Kab. Nagan Raya', 'region_type' => 'kabupaten'],
            ['code' => '0119', 'name' => 'Kab. Aceh Barat Daya', 'region_type' => 'kabupaten'],
            ['code' => '0120', 'name' => 'Kab. Aceh Selatan', 'region_type' => 'kabupaten'],
            ['code' => '0121', 'name' => 'Kota Subulussalam', 'region_type' => 'kota'],
            ['code' => '0122', 'name' => 'Kab. Aceh Singkil', 'region_type' => 'kabupaten'],
            ['code' => '0123', 'name' => 'Kab. Simeulue', 'region_type' => 'kabupaten'],
        ];

        foreach ($kwarcabList as $idx => $item) {
            $kwarcab = Kwarcab::firstOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'region_type' => $item['region_type'],
                    'is_dummy_showcase' => false,
                ]
            );

            foreach (SyaratBerkasService::KONTINGEN_DOCS as $docType => $docLabel) {
                Document::firstOrCreate(
                    [
                        'documentable_type' => Kwarcab::class,
                        'documentable_id' => $kwarcab->id,
                        'doc_type' => $docType,
                    ],
                    [
                        'doc_label' => $docLabel,
                        'stage1_status' => 'menunggu',
                        'stage2_status' => 'belum_cek',
                    ]
                );
            }

            $orderNo = $idx + 1;

            foreach (['putra', 'putri'] as $gender) {
                $prefix = $gender === 'putra' ? 'PA' : 'PI';
                $secretCode = $prefix.'-'.str_pad((string) ($orderNo + 10), 3, '0', STR_PAD_LEFT);

                $team = Team::firstOrCreate(
                    [
                        'event_id' => $event->id,
                        'kwarcab_id' => $kwarcab->id,
                        'gender' => $gender,
                    ],
                    [
                        'code' => $secretCode,
                        'name' => '',
                        'registration_status' => 'draft',
                    ]
                );

                foreach (SyaratBerkasService::REGU_DOCS as $docType => $docLabel) {
                    Document::firstOrCreate(
                        [
                            'documentable_type' => Team::class,
                            'documentable_id' => $team->id,
                            'doc_type' => $docType,
                        ],
                        [
                            'doc_label' => $docLabel,
                            'stage1_status' => 'menunggu',
                            'stage2_status' => 'belum_cek',
                        ]
                    );
                }
            }
        }
    }
}
