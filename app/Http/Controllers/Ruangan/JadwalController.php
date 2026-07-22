<?php

namespace App\Http\Controllers\Ruangan;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Tampilkan daftar jadwal milik ruangan ini.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $jadwals = Jadwal::withCount('pendaftarans as terisi')
                ->orderBy('tanggal', 'desc')
                ->orderBy('jam_mulai', 'asc')
                ->paginate(20);
        } else {
            $layanan = $user->layanan_ruangan;
            // Hanya yang layanannya punya jadwal fisik (Jasmani & Narkoba)
            if (!in_array($layanan, ['sehat_jasmani', 'bebas_napza'])) {
                return redirect()->route('admin.dashboard')->with('error', 'Ruangan Anda tidak memerlukan pengaturan jadwal.');
            }
            $jadwals = Jadwal::withCount('pendaftarans as terisi')
                ->where('jenis_layanan', $layanan)
                ->orderBy('tanggal', 'desc')
                ->orderBy('jam_mulai', 'asc')
                ->paginate(20);
        }

        // Ambil semua user yang punya penugasan_dokter (admin & petugas)
        // Kelompokkan per nilai penugasan agar bisa difilter JS di modal
        $allUsers = User::whereIn('role', ['admin', 'petugas'])
            ->whereNotNull('penugasan_dokter')
            ->where('is_active', true)
            ->get(['id', 'name', 'jabatan', 'penugasan_dokter']);

        // Buat map: layanan => [ ['id'=>..,'label'=>..], ... ]
        $dokterPerLayanan = [];
        $layananList = ['sehat_jasmani', 'sehat_rohani', 'sehat_jiwa', 'bebas_napza'];
        foreach ($layananList as $lyr) {
            $dokterPerLayanan[$lyr] = $allUsers
                ->filter(function ($u) use ($lyr) {
                    if (!is_array($u->penugasan_dokter)) return false;
                    if ($lyr === 'sehat_rohani' || $lyr === 'sehat_jiwa') {
                        return in_array('sehat_rohani', $u->penugasan_dokter) || in_array('sehat_jiwa', $u->penugasan_dokter);
                    }
                    return in_array($lyr, $u->penugasan_dokter);
                })
                ->map(fn($u) => ['name' => $u->name, 'jabatan' => $u->jabatan])
                ->values()
                ->toArray();
        }

        return view('ruangan.jadwal.index', compact('jadwals', 'dokterPerLayanan'));
    }

    /**
     * Simpan jadwal baru.
     */
    public function store(Request $request)
    {
        // Auto-fix DB column on server if it's still ENUM
        try {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE jadwals MODIFY COLUMN jenis_layanan VARCHAR(50) NOT NULL");
        } catch (\Throwable $e) {
            // Ignore if alter is not permitted or already done
        }

        $user = auth()->user();
        $layanan = $user->role === 'admin' ? request('layanan', 'sehat_jasmani') : $user->layanan_ruangan;

        if (!in_array($layanan, ['sehat_jasmani', 'sehat_rohani', 'sehat_jiwa', 'bebas_napza'])) {
            abort(403);
        }

        // Normalisasi key layanan kesehatan jiwa ke 'sehat_rohani' agar konsisten
        if ($layanan === 'sehat_jiwa') {
            $layanan = 'sehat_rohani';
        }

        $request->validate([
            'tanggal'      => 'required|date|after_or_equal:today',
            'jam_mulai'    => 'required|date_format:H:i',
            'jam_selesai'  => 'required|date_format:H:i|after:jam_mulai',
            'kuota'        => 'required|integer|min:1',
            'nama_dokter'  => 'required|string|max:100',
            'harga'        => 'required|numeric|min:0',
        ]);

        // Cek duplikasi jadwal
        $exists = Jadwal::whereIn('jenis_layanan', [$layanan, 'sehat_jiwa', 'sehat_rohani'])
            ->where('tanggal', $request->tanggal)
            ->where('jam_mulai', $request->jam_mulai)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Jadwal pada tanggal dan jam tersebut sudah ada.');
        }

        Jadwal::create([
            'jenis_layanan' => $layanan,
            'tanggal'       => $request->tanggal,
            'jam_mulai'     => $request->jam_mulai,
            'jam_selesai'   => $request->jam_selesai,
            'kuota'         => $request->kuota,
            'nama_dokter'   => $request->nama_dokter,
            'harga'         => $request->harga,
            'status'        => 'tersedia',
            'created_by'    => auth()->id(),
        ]);

        return back()->with('success', 'Jadwal baru berhasil ditambahkan.');
    }

    /**
     * Ubah status jadwal (tutup/buka).
     */
    public function toggleStatus(Jadwal $jadwal)
    {
        $user = auth()->user();
        if ($jadwal->jenis_layanan !== $user->layanan_ruangan && $user->role !== 'admin') {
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
        $user = auth()->user();
        if ($jadwal->jenis_layanan !== $user->layanan_ruangan && $user->role !== 'admin') {
            abort(403);
        }

        if ($jadwal->terisi > 0) {
            return back()->with('error', 'Jadwal tidak bisa dihapus karena sudah ada peserta yang mendaftar.');
        }

        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
