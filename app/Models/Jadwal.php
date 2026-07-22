<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $fillable = [
        'jenis_layanan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'status',
        'keterangan',
        'nama_dokter',
        'harga',
        'created_by',
    ];

    protected $casts = [
        'tanggal'    => 'date',
        'jam_mulai'  => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
        'kuota'      => 'integer',
        'harga'      => 'decimal:2',
    ];

    // ─── Relasi ──────────────────────────────────────────────────

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'jadwal_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Helper ──────────────────────────────────────────────────

    public function getSisaKuotaAttribute(): int
    {
        return max(0, $this->kuota - $this->pendaftarans()->count());
    }

    public function isTersedia(): bool
    {
        return $this->status === 'tersedia' && $this->sisa_kuota > 0;
    }

    public function getLabelLayananAttribute(): string
    {
        return match ($this->jenis_layanan) {
            'sehat_jasmani' => 'Tes Kesehatan',
            'bebas_napza'   => 'Lab Narkoba',
            default         => $this->jenis_layanan,
        };
    }

    public function getLabelJamAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' – ' . substr($this->jam_selesai, 0, 5) . ' WITA';
    }
}
