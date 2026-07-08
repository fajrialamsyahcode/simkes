<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BigFiveAnswer extends Model
{
    protected $fillable = [
        'pendaftaran_id',
        'big_five_question_id',
        'skor',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(BigFiveQuestion::class, 'big_five_question_id');
    }
}
