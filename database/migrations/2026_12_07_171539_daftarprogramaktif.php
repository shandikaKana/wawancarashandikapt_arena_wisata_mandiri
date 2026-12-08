<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daftarprogramaktifs', function (Blueprint $table) {$table->id();
            $table->string('judul_program');$table->string('tempat_pelatihan'); // Nama kota di Indonesia atau lokasi
            $table->date('tanggal_pelatihan');$table->string('kelompok_program')->default('Manajemen Keselamatan');
            $table->enum('tipe', ['Online', 'Offline'])->default('Offline');$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftarprogramaktifs');
    }
};
