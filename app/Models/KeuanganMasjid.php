<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeuanganMasjid extends Model
{
    protected $fillable = [
        'periode', 'infaq_jumat', 'donasi_lain', 'pengeluaran', 'saldo_akhir',
    ];

    protected $casts = [
        'periode' => 'date',
        'infaq_jumat' => 'float',
        'donasi_lain' => 'float',
        'pengeluaran' => 'float',
        'saldo_akhir' => 'float',
    ];
}
