<?php

namespace App\Http\Controllers\Ruangan;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Tampilkan daftar jadwal milik ruangan ini.
     */
    public function index()
    {
        $layanan = auth()->user()->layanan_ruangan;

        // Hanya yang layanannya punya jadwal fisik (Jasmani & Narkoba)
        if (!in_array($layanan, ['sehat_jasmani', 'bebas_napza'])) {
            return redirect()->route('admin.dashboard')->with('error', 'Ruangan Anda tidak memerlukan pengaturan jadwal.');
        }

        $jadwals = Jadwal::where('jenis_layanan', $layanan)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'asc')
            ->paginate(20);

        return view('ruangan.jadwal.index', compact('jadwals'));
    }

    /**
     * Simpan jadwal baru.
     */
    public function store(Request $request)
    {
        $layanan = auth()->user()->layanan_ruangan;

        if (!in_array($layanan, ['sehat_jasmani', 'bebas_napza'])) {
            abort(403);
        }

        $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'kuota' => 'required|integer|min:1',
        ]);

        // Cek duplikasi jadwal
        $exists = Jadwal::where('jenis_layanan', $layanan)
            ->where('tanggal', $request->tanggal)
            ->where('jam_mulai', $request->jam_mulai)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Jadwal pada tanggal dan jam tersebut sudah ada.');
        }

        Jadwal::create([
            'jenis_layanan' => $layanan,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kuota' => $request->kuota,
            'status' => 'tersedia',
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Jadwal baru berhasil ditambahkan.');
    }

    /**
     * Ubah status jadwal (tutup/buka).
     */
    public function toggleStatus(Jadwal $jadwal)
    {
        if ($jadwal->jenis_layanan !== auth()->user()->layanan_ruangan) {
            abort(403);
        }

        $jadwal->status = $jadwal->status === 'tersedia' ? 'penuh' : 'tersedia';
        $jadwal->save();

        return back()->with('success', 'Status jadwal berhasil diubah.');
    }

    /**
     * Hapus jadwal.
     */
    public function destroy(Jadwal $jadwal)
    {
        if ($jadwal->jenis_layanan !== auth()->user()->layanan_ruangan) {
            abort(403);
        }

        if ($jadwal->terisi > 0) {
            return back()->with('error', 'Jadwal tidak bisa dihapus karena sudah ada peserta yang mendaftar.');
        }

        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
