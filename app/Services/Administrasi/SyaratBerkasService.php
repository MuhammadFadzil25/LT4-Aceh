<?php

namespace App\Services\Administrasi;

use App\Models\ContingentLeader;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;

class SyaratBerkasService
{
    public const KONTINGEN_DOCS = [
        'form_kesediaan_kwarcab' => 'Form Kesediaan Kwarcab',
        'surat_mandat_kwarcab' => 'Surat Pengantar / Mandat Resmi Kwarcab',
    ];

    public const REGU_DOCS = [
        'sk_juara_lt3' => 'SK / Piagam Juara 1 LT-III',
        'surat_tugas_gudep' => 'Surat Tugas Gugusdepan / Sekolah',
    ];

    public const BINDAMPING_DOCS = [
        'surat_tugas_bindamping' => 'Surat Tugas Pembina Pendamping',
        'kta_bindamping' => 'KTA Pramuka Bindamping',
        'ijazah_kmd_kml' => 'Ijazah / Sertifikat KMD atau KML',
        'bpjs_sehat_bindamping' => 'Kartu BPJS & Surat Sehat Bindamping',
    ];

    public const PINKONCAB_DOCS = [
        'surat_tugas_pinkoncab' => 'Surat Tugas Pimpinan Kontingen',
        'kta_pinkoncab' => 'KTA Pramuka Pimpinan Kontingen',
        'bpjs_sehat_pinkoncab' => 'Kartu BPJS & Surat Sehat Pinkoncab',
    ];

    public const PARTICIPANT_DOCS = [
        'pas_foto' => 'Pas Foto Berseragam Pramuka',
        'akta_lahir' => 'Akta Kelahiran / Kartu Keluarga',
        'kartu_pelajar' => 'Kartu Pelajar / Bukti NISN',
        'kta_pramuka' => 'KTA Pramuka / Surat Aktif Gudep',
        'sku_tku' => 'Fotokopi SKU / TKU Penggalang',
        'bpjs' => 'Kartu BPJS Kesehatan / JKN Aktif',
        'surat_sehat' => 'Surat Keterangan Sehat Dokter',
        'surat_izin_ortu' => 'Surat Izin Orang Tua / Wali',
    ];

    public const KIT_ITEMS = [
        'id_card' => 'ID Card Kontingen',
        'scarf' => 'Scarf / Hasduk LT-IV',
        'kaos' => 'Kaos Resmi LT-IV Aceh',
        'handbook' => 'Buku Panduan & Jadwal',
        'tanda_peserta' => 'Tanda Peserta & Nomor Dada',
        'simp_simt' => 'Lembar SIM-P & SIM-T',
    ];

    public function ensureDocumentsForKwarcab(Kwarcab $kwarcab): void
    {
        foreach (self::KONTINGEN_DOCS as $docType => $docLabel) {
            $kwarcab->documents()->firstOrCreate(
                ['doc_type' => $docType],
                [
                    'doc_label' => $docLabel,
                    'stage1_status' => 'menunggu',
                    'stage2_status' => 'belum_cek',
                ]
            );
        }
    }

    public function ensureDocumentsForTeam(Team $team): void
    {
        foreach (self::REGU_DOCS as $docType => $docLabel) {
            $team->documents()->firstOrCreate(
                ['doc_type' => $docType],
                [
                    'doc_label' => $docLabel,
                    'stage1_status' => 'menunggu',
                    'stage2_status' => 'belum_cek',
                ]
            );
        }
    }

    public function ensureDocumentsForAdvisor(TeamAdvisor $advisor): void
    {
        foreach (self::BINDAMPING_DOCS as $docType => $docLabel) {
            $advisor->documents()->firstOrCreate(
                ['doc_type' => $docType],
                [
                    'doc_label' => $docLabel,
                    'stage1_status' => 'menunggu',
                    'stage2_status' => 'belum_cek',
                ]
            );
        }
    }

    public function ensureDocumentsForPinkoncab(ContingentLeader $leader): void
    {
        foreach (self::PINKONCAB_DOCS as $docType => $docLabel) {
            $leader->documents()->firstOrCreate(
                ['doc_type' => $docType],
                [
                    'doc_label' => $docLabel,
                    'stage1_status' => 'menunggu',
                    'stage2_status' => 'belum_cek',
                ]
            );
        }
    }

    public function ensureDocumentsForParticipant(Participant $participant): void
    {
        foreach (self::PARTICIPANT_DOCS as $docType => $docLabel) {
            $participant->documents()->firstOrCreate(
                ['doc_type' => $docType],
                [
                    'doc_label' => $docLabel,
                    'stage1_status' => 'menunggu',
                    'stage2_status' => 'belum_cek',
                ]
            );
        }
    }
}
