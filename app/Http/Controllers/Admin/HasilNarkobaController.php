<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\SuketNarkoba;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HasilNarkobaController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::with('suketNarkoba')
            ->where('jenis_layanan', 'bebas_napza')
            ->where('status_bayar', true);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_rm', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $pendaftarans = $query->orderBy('updated_at', 'desc')->paginate(15);
        return view('admin.narkoba.index', compact('pendaftarans'));
    }

    public function create(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->jenis_layanan !== 'bebas_napza' || !$pendaftaran->status_bayar) {
            return redirect()->route('admin.narkoba.index')->with('error', 'Pasien tidak valid untuk pemeriksaan Narkoba.');
        }

        $suket = SuketNarkoba::firstOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'no_rm' => $pendaftaran->no_rm,
                'parameter' => '3',
            ]
        );
        $parameter = $suket->parameter;

        return view('admin.narkoba.form', compact('pendaftaran', 'suket', 'parameter'));
    }

    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->jenis_layanan !== 'bebas_napza') {
            return redirect()->route('admin.narkoba.index')->with('error', 'Layanan tidak valid.');
        }

        $suket = SuketNarkoba::where('pendaftaran_id', $pendaftaran->id)->first();
        $parameter = $suket?->parameter ?? '3';

        $rules = [
            'amp_met' => 'required|in:negatif,positif',
            'thc' => 'required|in:negatif,positif',
            'mop_opi' => 'required|in:negatif,positif',
            'status_hasil' => 'required|in:bebas_napza,terdeteksi_napza',
            'catatan' => 'nullable|string'
        ];

        // Jika pasien mendaftar parameter 6
        if ($parameter === '6') {
            $rules['bzo'] = 'required|in:negatif,positif';
            $rules['coc'] = 'required|in:negatif,positif';
            $rules['bar_mdma'] = 'required|in:negatif,positif';
        }

        $request->validate($rules);

        $data = [
            'no_rm' => $pendaftaran->no_rm,
            'parameter' => $parameter,
            'amp_met' => $request->amp_met,
            'thc' => $request->thc,
            'mop_opi' => $request->mop_opi,
            'bzo' => null,
            'coc' => null,
            'bar_mdma' => null,
            'status_hasil' => $request->status_hasil,
            'catatan' => $request->catatan,
        ];

        if ($parameter === '6') {
            $data['bzo'] = $request->bzo;
            $data['coc'] = $request->coc;
            $data['bar_mdma'] = $request->bar_mdma;
        }

        if (! $suket || ! $suket->token_verifikasi) {
            $data['token_verifikasi'] = Str::random(32);
        }

        SuketNarkoba::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            $data
        );

        // Update status pendaftaran menjadi diperiksa
        // Status 'selesai' hanya diset oleh DokumenHasilController setelah file suket diupload
        if ($pendaftaran->status !== 'selesai') {
            $pendaftaran->update(['status' => 'diperiksa']);
        }

        return redirect()->route('admin.narkoba.index')->with('success', 'Hasil pemeriksaan Lab Narkoba berhasil disimpan.');
    }
}
