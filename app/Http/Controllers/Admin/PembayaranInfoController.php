<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranInfoController extends Controller
{
    public function index()
    {
        $info = PengaturanPembayaran::first();

        return view('admin.pembayaran.index', compact('info'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bank'   => 'required|string|max:100',
            'no_rekening' => 'required|string|max:50',
            'atas_nama'   => 'required|string|max:100',
            'gambar_qris' => 'nullable|image|mimes:jpeg,png,jpg|max:3000',
            'keterangan'  => 'nullable|string',
        ]);

        $info = PengaturanPembayaran::first();

        $data = [
            'nama_bank'   => $request->nama_bank,
            'no_rekening' => $request->no_rekening,
            'atas_nama'   => $request->atas_nama,
            'keterangan'  => $request->keterangan,
            'is_aktif'    => true,
        ];

        if ($request->hasFile('gambar_qris')) {
            // Hapus gambar lama jika ada
            if ($info && $info->gambar_qris) {
                Storage::disk('public')->delete($info->gambar_qris);
            }
            $data['gambar_qris'] = $request->file('gambar_qris')->store('qris', 'public');
        }

        if ($info) {
            $info->update($data);
        } else {
            PengaturanPembayaran::create($data);
        }

        return back()->with('success', 'Informasi pembayaran berhasil disimpan.');
    }
}
