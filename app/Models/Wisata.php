<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori',
        'nama',
        'slug', 
        'alamat',
        'deskripsi',
        'harga_weekday',
        'harga_weekend',
        'latitude',
        'longitude',
        'foto',
        'jam_buka',
        'jam_tutup',
        'rating',
        'rating_count',
    ];

    /**
     * Auto generate slug saat wisata dibuat atau diperbarui.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($wisata) {
            $wisata->slug = Str::slug($wisata->nama);
        });

        static::updating(function ($wisata) {
            $wisata->slug = Str::slug($wisata->nama);
        });
    }

    /**
     * Relasi ke tabel wisata_reviews
     * Satu wisata bisa memiliki banyak ulasan.
     */
    public function reviews()
    {
        return $this->hasMany(WisataReview::class, 'wisata_id');
    }
}
