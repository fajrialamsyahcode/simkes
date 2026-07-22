<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi massal.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'jabatan',
        'no_hp',
        'no_rm',
        'penugasan_dokter',
        'nip',
        'signature_image',
    ];

    // Role yang tersedia:
    // admin, petugas, r_jiwa, r_kesehatan, lab_narkoba, peserta

    /**
     * Sembunyikan dari serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting kolom.
     */
    protected $casts = [
        'email_verified_at'  => 'datetime',
        'password'           => 'hashed',
        'is_active'          => 'boolean',
        'penugasan_dokter'   => 'array',
    ];

    // ─── Helper Role ───────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isPeserta(): bool
    {
        return $this->role === 'peserta';
    }

    public function isRJiwa(): bool
    {
        return $this->role === 'r_jiwa';
    }

    public function isRKesehatan(): bool
    {
        return $this->role === 'r_kesehatan';
    }

    public function isLabNarkoba(): bool
    {
        return $this->role === 'lab_narkoba';
    }

    /**
     * Apakah user adalah salah satu staf ruangan (bukan admin/petugas umum).
     */
    public function isRuangan(): bool
    {
        return in_array($this->role, ['r_jiwa', 'r_kesehatan', 'lab_narkoba']);
    }

    /**
     * Semua role yang bisa akses panel (bukan peserta).
     */
    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'petugas', 'r_jiwa', 'r_kesehatan', 'lab_narkoba']);
    }

    /**
     * Jenis layanan yang menjadi tanggung jawab ruangan ini.
     */
    public function getLayananRuanganAttribute(): ?string
    {
        return match ($this->role) {
            'r_kesehatan' => 'sehat_jasmani',
            'lab_narkoba' => 'bebas_napza',
            'r_jiwa'      => 'sehat_rohani',
            default       => null,
        };
    }

    // ─── Relasi ────────────────────────────────────────────────────

    public function pendaftarans()
    {
        return $this->hasMany(\App\Models\Pendaftaran::class, 'user_id');
    }

    public function jadwals()
    {
        return $this->hasMany(\App\Models\Jadwal::class, 'created_by');
    }
}
