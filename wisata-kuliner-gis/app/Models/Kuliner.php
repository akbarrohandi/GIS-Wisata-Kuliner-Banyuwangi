<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kuliner extends Model
{
    use HasFactory;

    protected $fillable = [
        'foto',
        'kategori',
        'nama',
        'slug',
        'alamat',
        'menu',
        'deskripsi',
        'harga_min',
        'harga_max',
        'latitude',
        'longitude',
        'jam_buka',
        'jam_tutup',
        'rating',
        'rating_count',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($kuliner) {
            $kuliner->slug = Str::slug($kuliner->nama);
        });

        static::updating(function ($kuliner) {
            $kuliner->slug = Str::slug($kuliner->nama);
        });
    }

    public function reviews()
    {
        return $this->hasMany(KulinerReview::class, 'kuliner_id');
    }
}
