<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Listprogramaktif;
use Illuminate\Database\Seeder;

class ListprogramaktifSeeder extends Seeder
{

public function run(): void
    {
        $items = [
            ['icon' => 'fa-solid fa-book',           'judul' => 'Program Belajar'],
            ['icon' => 'fa-solid fa-briefcase',      'judul' => 'Program Karier'],
            ['icon' => 'fa-solid fa-heart-pulse',    'judul' => 'Program Kesehatan'],
            ['icon' => 'fa-solid fa-users',          'judul' => 'Program Komunitas'],
        ];

        foreach ($items as $item) {
            Listprogramaktif::create($item);
        }
    }
}
