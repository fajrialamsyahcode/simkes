<?php

namespace App\Services;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class LaporanService
{
    /**
     * Dapatkan base query pendaftaran dengan filter
     */
    public function getFilteredQuery(Request $request): Builder
    {
        $query = Pendaftaran::with(['suketSehat', 'suketRohani', 'suketNarkoba', 'bigFiveResult'])
            ->orderBy('created_at', 'desc');

        // Filter Tanggal
        if ($request->filled('tgl_mulai')) {
            $query->whereDate('tanggal_pemeriksaan', '>=', $request->tgl_mulai);
        }
        if ($request->filled('tgl_sampai')) {
            $query->whereDate('tanggal_pemeriksaan', '<=', $request->tgl_sampai);
        }

        // Filter Jenis Layanan
        if ($request->filled('jenis_layanan') && $request->jenis_layanan !== 'semua') {
            $query->where('jenis_layanan', $request->jenis_layanan);
        }

        // Filter Parameter Narkoba (hanya jalan jika layanan = narkoba atau semua)
        if ($request->filled('parameter_narkoba') && $request->parameter_narkoba !== 'semua') {
            $param = $request->parameter_narkoba;
            $query->whereHas('suketNarkoba', function ($q) use ($param) {
                $q->where('parameter', $param);
            });
        }

        // Filter Status Pemeriksaan
        if ($request->filled('status_pemeriksaan') && $request->status_pemeriksaan !== 'semua') {
            $query->where('status', $request->status_pemeriksaan);
        }

        // Filter Status Bayar
        if ($request->filled('status_bayar') && $request->status_bayar !== 'semua') {
            $query->where('status_bayar', $request->status_bayar === 'sudah' ? 1 : 0);
        }

        // Filter Search Keyword
        if ($request->filled('keyword')) {
            $kw = '%' . strtolower($request->keyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->whereRaw('LOWER(nama_lengkap) LIKE ?', [$kw])
                    ->orWhereRaw('LOWER(no_rm) LIKE ?', [$kw])
                    ->orWhereRaw('LOWER(kode_antrean) LIKE ?', [$kw])
                    ->orWhereRaw('LOWER(no_hp) LIKE ?', [$kw]);
            });
        }

        return $query;
    }

    /**
     * Hitung statistik dari query filter
     */
    public function getStatistics(Request $request): array
    {
        // Panggil query baru untuk agregasi
        $query = $this->getFilteredQuery($request);

        // Kita butuh clone untuk multiple count agar tidak menimpa query builder
        $total = (clone $query)->count();
        $sehat = (clone $query)->where('jenis_layanan', 'sehat_jasmani')->count();
        $rohani = (clone $query)->where('jenis_layanan', 'sehat_rohani')->count();
        $narkoba_3 = (clone $query)->whereHas('suketNarkoba', fn($q) => $q->where('parameter', '3'))->count();
        $narkoba_6 = (clone $query)->whereHas('suketNarkoba', fn($q) => $q->where('parameter', '6'))->count();

        $menunggu = (clone $query)->where('status', 'menunggu')->count();
        $diperiksa = (clone $query)->where('status', 'diperiksa')->count();
        $selesai = (clone $query)->where('status', 'selesai')->count();

        // Dokumen tersedia
        $dokTersedia = (clone $query)->get()->filter(function ($p) {
            $suket = $p->hasilSuket();
            return $suket && $suket->file_surat;
        })->count();
        $dokBelum = $total - $dokTersedia;

        // Khusus rohani (Big Five)
        $rohaniSudahBfi = (clone $query)->where('jenis_layanan', 'sehat_rohani')->has('bigFiveResult')->count();
        $rohaniBelumBfi = $rohani - $rohaniSudahBfi;

        return [
            'total' => $total,
            'sehat' => $sehat,
            'rohani' => $rohani,
            'narkoba_3' => $narkoba_3,
            'narkoba_6' => $narkoba_6,
            'menunggu' => $menunggu,
            'diperiksa' => $diperiksa,
            'selesai' => $selesai,
            'dok_tersedia' => $dokTersedia,
            'dok_belum' => $dokBelum,
            'rohani_sudah_bfi' => $rohaniSudahBfi,
            'rohani_belum_bfi' => $rohaniBelumBfi,
        ];
    }
}
