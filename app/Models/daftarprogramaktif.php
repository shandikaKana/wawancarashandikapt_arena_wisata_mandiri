<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class daftarprogramaktif extends Model
{
    use HasFactory;

    protected $table = 'daftarprogramaktifs';

    protected $fillable = [
        'judul_program',
        'tempat_pelatihan',
        'tanggal_pelatihan',
        'kelompok_program',
        'tipe',
    ];

    protected $casts = [
        'tanggal_pelatihan' => 'date:Y-m-d',
    ];

    /**
     * Menghasilkan link pendaftaran otomatis:
     * https://shandikaedu/{judul}/{tempat}/{tanggal}/{kelompok}.my.id
     */
    public function getLinkPendaftaranAttribute(): string
    {
        $judul = Str::slug($this->judul_program);
        $tempat = Str::slug($this->tempat_pelatihan);
        $tanggal = $this->tanggal_pelatihan ? $this->tanggal_pelatihan->format('Y-m-d') : now()->format('Y-m-d');
        $kelompok = Str::slug($this->kelompok_program);

        return "https://shandikaedu/{$judul}/{$tempat}/{$tanggal}/{$kelompok}.my.id";
    }
}
