<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Slider;
use Illuminate\Database\Seeder;

class sliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bersihkan data lama jika perlu
        Slider::truncate();

        $sliders = [
            [
                'badge' => 'Program Pelatihan',
                'title' => 'Pelatihan Manajemen Kandang Broiler Modern',
                'caption' => 'Pelajari pengelolaan sistem kandang tertutup (closed house), biosecurity, dan standar kebersihan untuk hasil panen optimal.',
                'button_text' => 'Daftar Pelatihan Sekarang',
                'button_url' => '/pelatihan',
                'image' => 'sliders/pelatihan-1.jpg',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'badge' => 'Workshop Teknis',
                'title' => 'Pelatihan Pakan Berkualitas & Nutrisi Seimbang',
                'caption' => 'Kuasai strategi pemberian pakan, efisiensi FCR, dan pengaturan nutrisi bertahap agar pertumbuhan ayam lebih sehat dan cepat.',
                'button_text' => 'Lihat Jadwal Workshop',
                'button_url' => '/pelatihan',
                'image' => 'sliders/pelatihan-2.jpg',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'badge' => 'Kelas Praktik',
                'title' => 'Pelatihan Pemeliharaan & Kontrol Kesehatan Ternak',
                'caption' => 'Praktik langsung pemantauan kondisi harian, pencegahan penyakit, dan jadwal vaksinasi bersama praktisi peternakan berpengalaman.',
                'button_text' => 'Pelajari Selengkapnya',
                'button_url' => '/pelatihan',
                'image' => 'sliders/pelatihan-3.jpg',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'badge' => 'Bootcamp Modern',
                'title' => 'Pelatihan Teknologi Kandang Otomatis & IoT',
                'caption' => 'Tingkatkan keterampilan mengoperasikan sistem kontrol suhu, kelembapan, dan ventilasi otomatis demi kenyamanan kandang maksimal.',
                'button_text' => 'Daftar Sekarang',
                'button_url' => '/pelatihan',
                'image' => 'sliders/pelatihan-4.jpg',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::create($slider);
        }
    }
}
