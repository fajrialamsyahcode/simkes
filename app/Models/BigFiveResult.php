<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BigFiveResult extends Model
{
    protected $fillable = [
        'pendaftaran_id',
        'extraversion_score',
        'extraversion_avg',
        'extraversion_level',
        'agreeableness_score',
        'agreeableness_avg',
        'agreeableness_level',
        'conscientiousness_score',
        'conscientiousness_avg',
        'conscientiousness_level',
        'neuroticism_score',
        'neuroticism_avg',
        'neuroticism_level',
        'openness_score',
        'openness_avg',
        'openness_level',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}
