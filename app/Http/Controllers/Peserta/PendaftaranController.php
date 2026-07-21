<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    public function pilihLayanan()
    {
        // Reset sesi pendaftaran jika ada yang lama
        session()->forget('daftar_baru');
        return view('peserta.daftar.layanan');
    }

    public function formBiodata(Request $request)
    {
        $layanan = $request->layanan;
        if (!in_array($layanan, ['sehat_jasmani', 'sehat_rohani', 'bebas_napza'])) {
            return redirect()->route('peserta.daftar.layanan')->with('error', 'Silakan pilih layanan terlebih dahulu.');
        }

        session(['daftar_baru.layanan' => $layanan]);

        // Jika user pernah daftar sebelumnya, ambil data lama sbg default
        $lastPendaftaran = auth()->user()->pendaftarans()->latest()->first();

        return view('peserta.daftar.biodata', compact('layanan', 'lastPendaftaran'));
    }

    public function simpanBiodata(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'kelurahan' => 'required|string|max:100',
            'kecamatan' => 'required|string|max:100',
            'kabupaten_kota' => 'required|string|max:100',
            'pekerjaan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'keperluan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'parameter' => 'nullable|in:3,5,6',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto_peserta', 'public');
        } elseif ($request->foto_lama) {
            $validated['foto'] = $request->foto_lama;
        }

        $sessionData = session('daftar_baru', []);
        $sessionData = array_merge($sessionData, $validated);
        session(['daftar_baru' => $sessionData]);

        // Lanjut pilih jadwal jika layanan fisik
        if (in_array($sessionData['layanan'], ['sehat_jasmani', 'bebas_napza'])) {
            return redirect()->route('peserta.daftar.jadwal');
        }

        // Tes Jiwa tidak butuh jadwal, langsung simpan
        return $this->simpanPendaftaran(null);
    }

    public function pilihJadwal()
    {
        $layanan = session('daftar_baru.layanan');
        if (!$layanan) {
            return redirect()->route('peserta.daftar.layanan');
        }

        // Ambil jadwal yang tersedia untuk layanan ini, dari besok ke depan (1 bulan)
        $jadwals = Jadwal::where('jenis_layanan', $layanan)
            ->where('status', 'tersedia')
            ->where('tanggal', '>=', now()->toDateString())
            ->where('tanggal', '<=', now()->addDays(30)->toDateString())
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get()
            ->filter(fn($j) => $j->isTersedia());

        return view('peserta.daftar.jadwal', compact('jadwals', 'layanan'));
    }

    public function simpanJadwal(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
        ]);

        $jadwal = Jadwal::findOrFail($request->jadwal_id);

        if (!$jadwal->isTersedia()) {
            return back()->with('error', 'Maaf, jadwal ini sudah penuh atau ditutup.');
        }

        return $this->simpanPendaftaran($jadwal);
    }

    private function simpanPendaftaran(?Jadwal $jadwal)
    {
        $data = session('daftar_baru');
        if (!$data || !isset($data['layanan'])) {
            return redirect()->route('peserta.daftar.layanan');
        }

        $pendaftaran = Pendaftaran::create([
            'user_id' => auth()->id(),
            'jadwal_id' => $jadwal?->id,
            'kode_antrean' => Pendaftaran::generateKodeAntrean(),
            'token_pendaftaran' => null,
            'no_rm' => Pendaftaran::generateNoRm(),
            'jenis_layanan' => $data['layanan'],
            'nama_lengkap' => $data['nama_lengkap'],
            'tempat_lahir' => $data['tempat_lahir'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'alamat' => $data['alamat'],
            'kelurahan' => $data['kelurahan'],
            'kecamatan' => $data['kecamatan'],
            'kabupaten_kota' => $data['kabupaten_kota'],
            'pekerjaan' => $data['pekerjaan'],
            'no_hp' => $data['no_hp'],
            'keperluan' => $data['keperluan'],
            'foto' => $data['foto'] ?? null,
            'tanggal_pemeriksaan' => $jadwal ? $jadwal->tanggal : now()->toDateString(),
            'status' => 'menunggu',
            'status_bayar' => false,
        ]);

        // Generate data suket sesuai layanan
        if ($data['layanan'] === 'bebas_napza') {
            $pendaftaran->suketNarkoba()->create([
                'no_rm' => $pendaftaran->no_rm,
                'parameter' => $data['parameter'] ?? '3',
            ]);
        } elseif ($data['layanan'] === 'sehat_jasmani') {
            $pendaftaran->suketSehat()->create([
                'no_rm' => $pendaftaran->no_rm,
            ]);
        } elseif ($data['layanan'] === 'sehat_rohani') {
            $pendaftaran->suketRohani()->create([
                'no_rm' => $pendaftaran->no_rm,
            ]);
        }

        session()->forget('daftar_baru');

        return redirect()->route('peserta.daftar.pembayaran', $pendaftaran->id);
    }

    public function pembayaran(Pendaftaran $pendaftaran)
    {
        // Pastikan hanya pemilik yang bisa melihat
        if ($pendaftaran->user_id !== auth()->id()) {
            abort(403);
        }

        return view('peserta.daftar.pembayaran', compact('pendaftaran'));
    }
}
