<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuketSehat extends Model
{
    protected $fillable = [
        'pendaftaran_id',
        'no_rm',
        'tekanan_darah',
        'tinggi_badan',
        'berat_badan',
        'suhu',
        'nadi',
        'status_hasil',
        'catatan',
        'file_surat',
        'token_verifikasi',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}
