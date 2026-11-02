<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriKegiatan extends Model
{
    protected $fillable = ['caption', 'kategori', 'image', 'urutan', 'aktif', 'page_info_id'];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function pageInfo()
    {
        return $this->belongsTo(PageInfo::class, 'page_info_id');
    }
}
