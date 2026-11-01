<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSholat extends Model
{
    protected $fillable = [
        'tanggal', 'imsak', 'subuh', 'terbit', 'dzuhur', 'ashar', 'maghrib', 'isya',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
