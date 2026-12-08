<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Programaktif;

return new class extends Migration
{
public function up(): void
    {
        Schema::create('programaktifs', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['Online', 'Offline'])->default('Online');
            $table->string('judul');
            $table->string('kategori'); // Contoh: Manajemen Keselamatan, Ahli K3 Umum, K3 Konstruksi, dll.
            $table->enum('jenis_program', ['Sertifikasi', 'Non Sertifikasi'])->default('Sertifikasi');
            $table->string('tempat')->nullable(); // Nama venue / gedung / platform Zoom
            $table->string('kota'); // Kota/Kabupaten di Indonesia
            $table->date('tanggal_pelatihan');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programaktifs');
    }
};
