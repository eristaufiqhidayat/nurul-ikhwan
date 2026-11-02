<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'shop_id',
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'imageJson',
        'status'
    ];

    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
        'imageJson' => 'array'
    ];

    /* ================= RELATIONS ================= */

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * URL gambar produk yang bisa langsung dipakai di <img src>.
     * Kode lama menyimpan 'image' dengan 2 cara berbeda: kadang hanya nama
     * file (disimpan ke storage/uploads/...) dan kadang path lengkap dengan
     * folder sendiri (mis. "products/xxx.jpg"). Keduanya ditangani di sini.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        $path = str_contains($this->image, '/') ? $this->image : 'uploads/' . $this->image;
        return asset('storage/' . $path);
    }
}
