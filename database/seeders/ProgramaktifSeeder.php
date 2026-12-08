<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Programaktif;
use Illuminate\Database\Seeder;

class ProgramaktifSeeder extends Seeder
{
     public function run(): void
    {
        $programs = [
            [
                'tipe'              => 'Online',
                'judul'             => 'Pelatihan Ahli K3 Umum',
                'kategori'          => 'Manajemen Keselamatan (K3)',
                'jenis_program'     => 'Sertifikasi',
                'tempat'            => 'Zoom Meeting',
                'kota'              => 'Kota Yogyakarta',
                'tanggal_pelatihan' => '2026-12-15',
                'gambar'            => null,
            ],
            [
                'tipe'              => 'Offline',
                'judul'             => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi',
                'kategori'          => 'K3 Konstruksi & Ketinggian',
                'jenis_program'     => 'Sertifikasi',
                'tempat'            => 'Training Center Fresh Consultant',
                'kota'              => 'Kota Jakarta Pusat',
                'tanggal_pelatihan' => '2027-01-10',
                'gambar'            => null,
            ],
            [
                'tipe'              => 'Online',
                'judul'             => 'Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3)',
                'kategori'          => 'Manajemen Keselamatan',
                'jenis_program'     => 'Non Sertifikasi',
                'tempat'            => 'Live Webinar',
                'kota'              => 'Kota Surabaya',
                'tanggal_pelatihan' => '2027-01-24',
                'gambar'            => null,
            ],
        ];

        foreach ($programs as $program) {
            Programaktif::create($program);
        }
    }
}
