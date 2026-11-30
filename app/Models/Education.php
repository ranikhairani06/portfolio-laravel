<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    // Pastikan model mengarah ke tabel educations.
    protected $table = 'educations';

    // Kolom yang diizinkan untuk mass assignment pada model Education.
    protected $fillable = [
        'label',
        'level',
        'institution',
        'period',
        'description',
        'sort_order',
    ];
}
