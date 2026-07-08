<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    protected LaporanService $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    public function index(Request $request)
    {
        $query = $this->laporanService->getFilteredQuery($request);
        $stats = $this->laporanService->getStatistics($request);

        // Paginate data for view
        $pendaftarans = $query->paginate(15)->withQueryString();

        return view('admin.laporan.index', compact('pendaftarans', 'stats'));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        // Pastikan eager load data
        $pendaftaran->loadMissing(['suketSehat', 'suketRohani', 'suketNarkoba', 'bigFiveResult', 'bigFiveAnswers']);
        $suket = $pendaftaran->hasilSuket();

        return view('admin.laporan.detail', compact('pendaftaran', 'suket'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = $this->laporanService->getFilteredQuery($request);

        $fileName = 'laporan-simkes-' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'No',
            'No. RM',
            'Kode Antrean',
            'Nama Lengkap',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',
            'Kelurahan',
            'Kecamatan',
            'Kabupaten/Kota',
            'Pekerjaan',
            'Keperluan',
            'Nomor WhatsApp',
            'Jenis Layanan',
            'Parameter Narkoba',
            'Tanggal Pemeriksaan',
            'Status Bayar',
            'Status Pemeriksaan',
            'File Hasil',
            'Token Verifikasi',
            'Tanggal Daftar',
            // Kolom Sehat
            'Tensi',
            'Tinggi Badan',
            'Berat Badan',
            'Suhu',
            'Nadi',
            'Kesimpulan Sehat',
            // Kolom Rohani
            'Psikopatologi',
            'Kepribadian',
            'Kecerdasan',
            'Fungsi Eksekutif',
            'Kesimpulan Rohani',
            'BFI Extraversion',
            'BFI Agreeableness',
            'BFI Conscientiousness',
            'BFI Neuroticism',
            'BFI Openness',
            // Kolom Narkoba
            'AMP/MET',
            'THC',
            'MOP/OPI',
            'BZO',
            'COC',
            'BAR/MDMA',
            'Kesimpulan Narkoba'
        ];

        $callback = function () use ($query, $columns) {
            $file = fopen('php://output', 'w');

            // Tambahkan BOM untuk excel
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns, ';'); // Menggunakan titik koma agar otomatis kolom di Excel bahasa Indonesia

            $no = 1;
            $query->chunk(200, function ($pendaftarans) use ($file, &$no) {
                foreach ($pendaftarans as $p) {
                    $suket = $p->hasilSuket();
                    $bfi = $p->bigFiveResult;
                    $narkoba = $p->suketNarkoba;
                    $rohani = $p->suketRohani;
                    $sehat = $p->suketSehat;

                    $row = [
                        $no++,
                        $p->no_rm,
                        $p->kode_antrean,
                        $p->nama_lengkap,
                        $p->tempat_lahir,
                        $p->tanggal_lahir?->format('d/m/Y'),
                        $p->jenis_kelamin_label,
                        $p->alamat,
                        $p->kelurahan,
                        $p->kecamatan,
                        $p->kabupaten_kota,
                        $p->pekerjaan,
                        $p->keperluan,
                        $p->no_hp,
                        $p->label_layanan,
                        $narkoba ? $narkoba->parameter . ' Parameter' : '-',
                        $p->tanggal_pemeriksaan?->format('d/m/Y'),
                        $p->status_bayar ? 'Terverifikasi' : 'Belum Bayar',
                        $p->label_status,
                        $suket && $suket->file_surat ? 'Tersedia' : 'Belum',
                        $suket && $suket->token_verifikasi ? 'Tersedia' : 'Belum',
                        $p->created_at?->format('d/m/Y H:i:s'),

                        // Sehat
                        $sehat ? $sehat->tekanan_darah : '-',
                        $sehat ? $sehat->tinggi_badan : '-',
                        $sehat ? $sehat->berat_badan : '-',
                        $sehat ? $sehat->suhu : '-',
                        $sehat ? $sehat->nadi : '-',
                        $sehat ? $sehat->status_hasil : '-',

                        // Rohani
                        $rohani ? $rohani->psikopatologi : '-',
                        $rohani ? $rohani->kepribadian : '-',
                        $rohani ? $rohani->kecerdasan : '-',
                        $rohani ? $rohani->fungsi_eksekutif : '-',
                        $rohani ? $rohani->status_hasil : '-',
                        $bfi ? "{$bfi->extraversion_avg} ({$bfi->extraversion_level})" : '-',
                        $bfi ? "{$bfi->agreeableness_avg} ({$bfi->agreeableness_level})" : '-',
                        $bfi ? "{$bfi->conscientiousness_avg} ({$bfi->conscientiousness_level})" : '-',
                        $bfi ? "{$bfi->neuroticism_avg} ({$bfi->neuroticism_level})" : '-',
                        $bfi ? "{$bfi->openness_avg} ({$bfi->openness_level})" : '-',

                        // Narkoba
                        $narkoba ? $narkoba->amp_met : '-',
                        $narkoba ? $narkoba->thc : '-',
                        $narkoba ? $narkoba->mop_opi : '-',
                        $narkoba ? $narkoba->bzo : '-',
                        $narkoba ? $narkoba->coc : '-',
                        $narkoba ? $narkoba->bar_mdma : '-',
                        $narkoba ? $narkoba->status_hasil : '-',
                    ];

                    fputcsv($file, $row, ';');
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
