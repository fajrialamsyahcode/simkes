<?php

namespace App\Http\Requests;

use App\Models\Pendaftaran;
use Illuminate\Foundation\Http\FormRequest;

class PendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nama_lengkap'        => ['required', 'string', 'max:100'],
            'tempat_lahir'        => ['required', 'string', 'max:100'],
            'tanggal_lahir'       => ['required', 'date', 'before:today'],
            'jenis_kelamin'       => ['required', 'in:L,P'],
            'alamat'              => ['required', 'string', 'max:500'],
            'kelurahan'           => ['required', 'string', 'max:100'],
            'kecamatan'           => ['required', 'string', 'max:100'],
            'kabupaten_kota'      => ['required', 'string', 'max:100'],
            'pekerjaan'           => ['required', 'string', 'max:100'],
            'no_hp'               => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'keperluan'           => ['required', 'string', 'max:500'],
            'tanggal_pemeriksaan' => ['required', 'date'],
            'foto'                => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];

        // Validasi khusus untuk layanan narkoba berdasarkan token QR pendaftaran.
        if ($this->isLayananBebasNapza()) {
            $rules['parameter'] = ['required', 'in:3,6'];
        }

        return $rules;
    }

    private function isLayananBebasNapza(): bool
    {
        $token = $this->route('token');

        if (! is_string($token) || $token === '') {
            return false;
        }

        return Pendaftaran::where('token_pendaftaran', $token)
            ->where('status', 'draft')
            ->where('jenis_layanan', 'bebas_napza')
            ->exists();
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required'        => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required'        => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required'       => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before'         => 'Tanggal lahir harus sebelum hari ini.',
            'jenis_kelamin.required'       => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'             => 'Jenis kelamin tidak valid.',
            'alamat.required'              => 'Alamat wajib diisi.',
            'kelurahan.required'           => 'Kelurahan wajib diisi.',
            'kecamatan.required'           => 'Kecamatan wajib diisi.',
            'kabupaten_kota.required'      => 'Kabupaten/Kota wajib diisi.',
            'pekerjaan.required'           => 'Pekerjaan wajib diisi.',
            'no_hp.required'               => 'Nomor WhatsApp wajib diisi.',
            'no_hp.regex'                  => 'Format nomor HP tidak valid.',
            'keperluan.required'           => 'Keperluan wajib diisi.',
            'tanggal_pemeriksaan.required' => 'Tanggal pemeriksaan wajib diisi.',
            'foto.required'                => 'Foto 3×4 wajib diunggah.',
            'foto.image'                   => 'File harus berupa gambar.',
            'foto.mimes'                   => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto.max'                     => 'Ukuran foto maksimal 2MB.',
            'parameter.required'           => 'Parameter tes narkoba wajib dipilih.',
            'parameter.in'                 => 'Parameter harus 3 atau 6.',
        ];
    }
}
