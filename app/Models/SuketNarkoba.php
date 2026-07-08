<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuketNarkoba extends Model
{
    protected $fillable = [
        'pendaftaran_id',
        'no_rm',
        'parameter',
        'amp_met',
        'thc',
        'mop_opi',
        'bzo',
        'coc',
        'bar_mdma',
        'status_hasil',
        'catatan',
        'file_surat',
        'token_verifikasi',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    /**
     * Daftar zat berdasarkan parameter yang dipilih.
     */
    public function getZatList(): array
    {
        $param3 = [
            'amp_met' => 'AMP/MET (Amphetamine/Methamphetamine)',
            'thc'     => 'THC (Ganja)',
            'mop_opi' => 'MOP/OPI (Morfin/Opiat)',
        ];

        $param6 = [
            'bzo'     => 'BZO (Benzodiazepine)',
            'coc'     => 'COC (Cocaine)',
            'bar_mdma' => 'BAR/MDMA (Barbiturat/Ekstasi)',
        ];

        return $this->parameter === '6'
            ? array_merge($param3, $param6)
            : $param3;
    }
}
