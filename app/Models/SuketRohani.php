<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuketRohani extends Model
{
    protected $fillable = [
        'pendaftaran_id',
        'nama_dokter',
        'no_rm',
        'psikopatologi',
        'kepribadian',
        'kecerdasan',
        'fungsi_eksekutif',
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
