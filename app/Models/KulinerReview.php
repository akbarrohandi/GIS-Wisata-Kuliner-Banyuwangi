<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KulinerReview extends Model
{
    use HasFactory;

    protected $table = 'kuliner_reviews'; // sesuai migration

    protected $fillable = [
        'kuliner_id',
        'nama',
        'rating',
        'komentar',
    ];

    public function kuliner()
    {
        return $this->belongsTo(Kuliner::class, 'kuliner_id');
    }
}
