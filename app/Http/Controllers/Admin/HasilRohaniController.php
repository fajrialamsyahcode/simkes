<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\SuketRohani;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HasilRohaniController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::where('jenis_layanan', 'sehat_rohani')
            ->where('status_bayar', true);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_rm', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $pendaftarans = $query->orderBy('updated_at', 'desc')->paginate(15);
        return view('admin.rohani.index', compact('pendaftarans'));
    }

    public function create(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->jenis_layanan !== 'sehat_rohani' || !$pendaftaran->status_bayar) {
            return redirect()->route('admin.rohani.index')->with('error', 'Pasien tidak valid untuk pemeriksaan kesehatan jiwa.');
        }

        $suket = SuketRohani::where('pendaftaran_id', $pendaftaran->id)->first();

        return view('admin.rohani.form', compact('pendaftaran', 'suket'));
    }

    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->jenis_layanan !== 'sehat_rohani') {
            return redirect()->route('admin.rohani.index')->with('error', 'Layanan tidak valid.');
        }

        $request->validate([
            'nama_dokter' => 'required|string',
            'psikopatologi' => 'required|string',
            'kepribadian' => 'required|string',
            'kecerdasan' => 'required|string',
            'fungsi_eksekutif' => 'required|string',
            'status_hasil' => 'required|in:sehat_jiwa,tidak_sehat_jiwa',
            'catatan' => 'nullable|string'
        ]);

        $suket = SuketRohani::firstOrNew(['pendaftaran_id' => $pendaftaran->id]);
        $suket->fill([
            'no_rm' => $pendaftaran->no_rm,
            'nama_dokter' => $request->nama_dokter,
            'psikopatologi' => $request->psikopatologi,
            'kepribadian' => $request->kepribadian,
            'kecerdasan' => $request->kecerdasan,
            'fungsi_eksekutif' => $request->fungsi_eksekutif,
            'status_hasil' => $request->status_hasil,
            'catatan' => $request->catatan,
        ]);

        if (! $suket->token_verifikasi) {
            $suket->token_verifikasi = Str::random(32);
        }

        $suket->save();

        // Update status pendaftaran menjadi diperiksa
        // Status 'selesai' hanya diset oleh DokumenHasilController setelah file suket diupload
        if ($pendaftaran->status !== 'selesai') {
            $pendaftaran->update(['status' => 'diperiksa']);
        }

        return redirect()->route('admin.rohani.index')->with('success', 'Hasil pemeriksaan kesehatan jiwa berhasil disimpan.');
    }
}
