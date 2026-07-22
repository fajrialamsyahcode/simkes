<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanPembayaran extends Model
{
    protected $table = 'pengaturan_pembayarans';

    protected $fillable = [
        'nama_bank',
        'no_rekening',
        'atas_nama',
        'gambar_qris',
        'keterangan',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    /**
     * Ambil pengaturan pembayaran yang aktif.
     */
    public static function aktif(): ?self
    {
        return static::where('is_aktif', true)->first();
    }
}
