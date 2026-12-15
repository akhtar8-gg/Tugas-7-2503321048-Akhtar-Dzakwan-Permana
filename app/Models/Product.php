<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'gambar_url',
        'deskripsi',
    ];

    public function getImageSrcAttribute(): ?string
    {
        if (!$this->gambar_url) {
            return null;
        }

        if (str_starts_with($this->gambar_url, 'http://') || str_starts_with($this->gambar_url, 'https://')) {
            return $this->gambar_url;
        }

        if (str_starts_with($this->gambar_url, 'images/')) {
            return file_exists(public_path($this->gambar_url)) ? asset($this->gambar_url) : null;
        }

        return asset('storage/' . $this->gambar_url);
    }
}