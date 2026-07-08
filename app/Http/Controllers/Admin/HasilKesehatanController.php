<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\SuketSehat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HasilKesehatanController extends Controller
{
    public function index(Request $request)
    {
        // Tampilkan hanya pasien dengan jenis layanan sehat_jasmani yang sudah bayar
        $query = Pendaftaran::where('jenis_layanan', 'sehat_jasmani')
            ->where('status_bayar', true);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_rm', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $pendaftarans = $query->orderBy('updated_at', 'desc')->paginate(15);
        return view('admin.kesehatan.index', compact('pendaftarans'));
    }

    public function create(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->jenis_layanan !== 'sehat_jasmani' || !$pendaftaran->status_bayar) {
            return redirect()->route('admin.kesehatan.index')->with('error', 'Pasien tidak valid untuk pemeriksaan kesehatan jasmani.');
        }

        // Cek jika sudah pernah diisi
        $suket = SuketSehat::where('pendaftaran_id', $pendaftaran->id)->first();

        return view('admin.kesehatan.form', compact('pendaftaran', 'suket'));
    }

    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->jenis_layanan !== 'sehat_jasmani') {
            return redirect()->route('admin.kesehatan.index')->with('error', 'Layanan tidak valid.');
        }

        $request->validate([
            'tekanan_darah' => 'required|string|max:20',
            'tinggi_badan' => 'required|numeric|min:50|max:300',
            'berat_badan' => 'required|numeric|min:10|max:300',
            'suhu' => 'required|numeric|min:30|max:45',
            'nadi' => 'required|numeric|min:40|max:200',
            'status_hasil' => 'required|in:sehat,tidak_sehat',
            'catatan' => 'nullable|string'
        ]);

        $suket = SuketSehat::firstOrNew(['pendaftaran_id' => $pendaftaran->id]);
        $suket->fill([
            'no_rm' => $pendaftaran->no_rm,
            'tekanan_darah' => $request->tekanan_darah,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'suhu' => $request->suhu,
            'nadi' => $request->nadi,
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

        return redirect()->route('admin.kesehatan.index')->with('success', 'Hasil pemeriksaan fisik berhasil disimpan.');
    }
}
