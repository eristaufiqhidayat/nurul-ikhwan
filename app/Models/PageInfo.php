<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageInfo extends Model
{
    use HasFactory;

    protected $table = 'pageinfo'; // Sesuai dengan tabel di database
    protected $primaryKey = 'id'; // Primary key
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'title',
        'description',
        'image',
        'icon',
        'category'
    ];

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
