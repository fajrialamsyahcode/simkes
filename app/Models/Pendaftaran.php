<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    protected $fillable = [
        'user_id',
        'jadwal_id',
        'kode_antrean',
        'token_pendaftaran',
        'no_rm',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'nama_jalan',
        'kelurahan',
        'kecamatan',
        'kabupaten_kota',
        'provinsi',
        'pekerjaan',
        'no_hp',
        'jenis_layanan',
        'keperluan',
        'tanggal_pemeriksaan',
        'foto',
        'status',
        'status_bayar',
        'bukti_bayar',
        'batas_bayar_at',
        'status_kehadiran',
        'nomor_surat',
    ];

    protected $casts = [
        'tanggal_lahir'       => 'date',
        'tanggal_pemeriksaan' => 'date',
        'status_bayar'        => 'boolean',
        'batas_bayar_at'      => 'datetime',
    ];

    // ─── Relasi ─────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    public function suketSehat(): HasOne
    {
        return $this->hasOne(SuketSehat::class, 'pendaftaran_id');
    }

    public function suketRohani(): HasOne
    {
        return $this->hasOne(SuketRohani::class, 'pendaftaran_id');
    }

    public function suketNarkoba(): HasOne
    {
        return $this->hasOne(SuketNarkoba::class, 'pendaftaran_id');
    }

    public function bigFiveAnswers()
    {
        return $this->hasMany(BigFiveAnswer::class, 'pendaftaran_id');
    }

    public function bigFiveResult(): HasOne
    {
        return $this->hasOne(BigFiveResult::class, 'pendaftaran_id');
    }

    // ─── Helper ─────────────────────────────────────────────────────

    public function getLabelLayananAttribute(): string
    {
        return match ($this->jenis_layanan) {
            'sehat_jasmani' => 'Surat Keterangan Berbadan Sehat',
            'sehat_rohani'  => 'Surat Keterangan Kesehatan Jiwa',
            'bebas_napza'   => 'Surat Keterangan Bebas NAPZA',
            default         => $this->jenis_layanan,
        };
    }

    public function getLabelStatusAttribute(): string
    {
        return match ($this->status) {
            'draft'     => 'Draft / Belum Diisi',
            'menunggu'  => 'Menunggu Pemeriksaan',
            'diperiksa' => 'Sedang Diperiksa',
            'selesai'   => 'Selesai',
            default     => $this->status,
        };
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Cek apakah batas waktu pembayaran sudah lewat dan peserta belum bayar.
     */
    public function isExpired(): bool
    {
        if ($this->status_bayar) {
            return false; // Sudah bayar, tidak expired
        }

        if (!$this->batas_bayar_at) {
            return false; // Tidak ada batas waktu
        }

        return now()->isAfter($this->batas_bayar_at);
    }

    /**
     * Sisa waktu pembayaran dalam detik. Null jika tidak ada batas.
     */
    public function getSisaWaktuBayarAttribute(): ?int
    {
        if (!$this->batas_bayar_at || $this->status_bayar) {
            return null;
        }

        $sisa = now()->diffInSeconds($this->batas_bayar_at, false);

        return max(0, $sisa);
    }

    public function hasilSuket(): ?\Illuminate\Database\Eloquent\Model
    {
        return match ($this->jenis_layanan) {
            'sehat_jasmani' => $this->suketSehat()->first(),
            'sehat_rohani'  => $this->suketRohani()->first(),
            'bebas_napza'   => $this->suketNarkoba()->first(),
            default         => null,
        };
    }

    public function ensureHasilSuket(): \Illuminate\Database\Eloquent\Model
    {
        return match ($this->jenis_layanan) {
            'sehat_jasmani' => $this->suketSehat()->firstOrCreate([], [
                'no_rm' => $this->no_rm,
            ]),
            'sehat_rohani' => $this->suketRohani()->firstOrCreate([], [
                'no_rm' => $this->no_rm,
            ]),
            'bebas_napza' => $this->suketNarkoba()->firstOrCreate([], [
                'no_rm' => $this->no_rm,
                'parameter' => '3',
            ]),
            default => throw new \InvalidArgumentException('Jenis layanan tidak valid.'),
        };
    }

    /**
     * Generate No. RM otomatis.
     * Format: RM-YYYYMMDD-XXXXX (contoh: RM-20260616-00001)
     */
    public static function generateNoRm(): string
    {
        $today  = now()->format('Ymd');
        $prefix = "RM-{$today}-";

        $last = static::where('no_rm', 'like', $prefix . '%')
            ->orderByDesc('no_rm')
            ->value('no_rm');

        if ($last) {
            $lastNumber = (int) substr($last, -5);
            $newNumber  = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad((string) $newNumber, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Generate Kode Antrean (Sesi Kiosk).
     * Format: JAS/ROH/NAP-YYMMDD-XXX
     */
    public static function generateKodeAntrean(string $layanan): string
    {
        $prefixMap = [
            'sehat_jasmani' => 'JAS',
            'sehat_rohani'  => 'ROH',
            'bebas_napza'   => 'NAP',
        ];

        $prefix = $prefixMap[$layanan] ?? 'REG';
        $today  = now()->format('ymd');
        $base   = "{$prefix}-{$today}-";

        $last = static::where('kode_antrean', 'like', $base . '%')
            ->orderByDesc('kode_antrean')
            ->value('kode_antrean');

        if ($last) {
            $lastNumber = (int) substr($last, -3);
            $newNumber  = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $base . str_pad((string) $newNumber, 3, '0', STR_PAD_LEFT);
    }
}
