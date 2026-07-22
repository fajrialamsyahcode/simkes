<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::query();

        // Fitur Pencarian & Filter (Bisa dikembangkan nanti, sementara search by No RM/Nama)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_rm', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('kode_antrean', 'like', "%{$search}%");
            });
        }

        // Jika user adalah admin ruangan, hanya tampilkan pendaftaran sesuai layanannya
        if (auth()->user()->isRuangan() && auth()->user()->layanan_ruangan) {
            $query->where('jenis_layanan', auth()->user()->layanan_ruangan);
        } else if ($request->has('layanan') && $request->layanan != '') {
            $query->where('jenis_layanan', $request->layanan);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        } else {
            // Default: Sembunyikan yang masih draft
            $query->where('status', '!=', 'draft');
        }

        $pendaftarans = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.pendaftaran.index', compact('pendaftarans'));
    }

    public function verifikasiBayar(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->status_bayar) {
            return back()->with('error', 'Pembayaran sudah diverifikasi sebelumnya.');
        }

        $pendaftaran->update([
            'status_bayar' => true,
            'status' => 'diperiksa' // Masuk ke antrean pemeriksaan
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi. Pasien dilanjutkan ke pemeriksaan.');
    }

    public function tandaiTidakHadir(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->status_kehadiran === 'tidak_hadir') {
            return back()->with('error', 'Peserta sudah ditandai tidak hadir.');
        }

        $pendaftaran->update([
            'status_kehadiran' => 'tidak_hadir',
            'status'           => 'selesai',
        ]);

        return back()->with('success', 'Peserta ditandai tidak hadir. Slot antrean hangus.');
    }

    public function tandaiHadir(Pendaftaran $pendaftaran)
    {
        $pendaftaran->update([
            'status_kehadiran' => 'hadir',
        ]);

        return back()->with('success', 'Peserta ditandai hadir.');
    }
}
