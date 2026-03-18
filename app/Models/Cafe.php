<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cafe extends Model
{
    protected $fillable = [
        'name',
        'address',
        'visited_at',
        'rating',
        'notes',
    ];

    protected $casts = [
        'visited_at' => 'date',
    ];
}
