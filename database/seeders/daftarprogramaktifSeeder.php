<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Daftarprogramaktif;

class daftarprogramaktifSeeder extends Seeder
{
public function run(): void
    {
        $data = [
            [
                'judul_program' => 'Pelatihan Ahli K3 Umum Sertifikasi Kemnaker',
                'tempat_pelatihan' => 'Jakarta Pusat',
                'tanggal_pelatihan' => '2026-12-15',
                'kelompok_program' => 'Manajemen Keselamatan',
                'tipe' => 'Offline',
            ],
            [
                'judul_program' => 'K3 Konstruksi Bangunan & Keselamatan Kerja',
                'tempat_pelatihan' => 'Surabaya',
                'tanggal_pelatihan' => '2026-12-18',
                'kelompok_program' => 'Manajemen Keselamatan',
                'tipe' => 'Online',
            ],
            [
                'judul_program' => 'Penerapan Sistem Manajemen K3 (SMK3)',
                'tempat_pelatihan' => 'Bandung',
                'tanggal_pelatihan' => '2026-12-21',
                'kelompok_program' => 'Manajemen Keselamatan',
                'tipe' => 'Offline',
            ],
            [
                'judul_program' => 'Tanggap Darurat Kebakaran & Evakuasi',
                'tempat_pelatihan' => 'Medan',
                'tanggal_pelatihan' => '2026-12-24',
                'kelompok_program' => 'Manajemen Keselamatan',
                'tipe' => 'Online',
            ],
            [
                'judul_program' => 'Keselamatan Kerja Pertambangan & Migas',
                'tempat_pelatihan' => 'Balikpapan',
                'tanggal_pelatihan' => '2026-12-28',
                'kelompok_program' => 'Manajemen Keselamatan',
                'tipe' => 'Offline',
            ],
            [
                'judul_program' => 'Ergonomi Kerja & Pencegahan Penyakit Akibat Kerja',
                'tempat_pelatihan' => 'Makassar',
                'tanggal_pelatihan' => '2027-01-05',
                'kelompok_program' => 'Manajemen Keselamatan',
                'tipe' => 'Online',
            ],
        ];

        foreach ($data as $item) {
            Daftarprogramaktif::create($item);
        }
    }
}
