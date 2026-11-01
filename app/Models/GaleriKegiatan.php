<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriKegiatan extends Model
{
    protected $fillable = ['caption', 'image', 'urutan', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
    ];
}
