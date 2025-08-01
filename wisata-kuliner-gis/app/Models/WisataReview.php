<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WisataReview extends Model
{
    // Ubah ke nama tabel yang benar sesuai migrasi
    protected $table = 'wisata_reviews';

    protected $fillable = [
        'wisata_id',
        'nama',
        'rating',
        'komentar',
    ];

    // Relasi ke model Wisata
    public function wisata()
    {
        return $this->belongsTo(Wisata::class);
    }
}
