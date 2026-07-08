<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BigFiveQuestion extends Model
{
    protected $fillable = [
        'nomor',
        'pernyataan',
        'dimensi',
        'is_reverse',
        'is_active',
    ];

    protected $casts = [
        'is_reverse' => 'boolean',
        'is_active' => 'boolean',
    ];
}
