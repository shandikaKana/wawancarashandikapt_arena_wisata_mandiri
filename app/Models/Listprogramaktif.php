<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listprogramaktif extends Model
{
    use HasFactory;

    protected $table = 'listprogramaktifs';

    protected $fillable = ['icon', 'judul'];
}
