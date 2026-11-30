<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    // Kolom yang diizinkan untuk mass assignment pada model Experience.
    protected $fillable = [
        'title',
        'organization',
        'period',
        'description',
        'sort_order',
    ];
}
