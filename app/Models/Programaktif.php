<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programaktif extends Model
{
    use HasFactory;

    protected $table = 'programaktifs';

    protected $fillable = [
        'tipe',
        'judul',
        'kategori',
        'jenis_program',
        'tempat',
        'kota',
        'tanggal_pelatihan',
        'gambar',
    ];
}
