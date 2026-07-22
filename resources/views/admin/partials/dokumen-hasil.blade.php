@php
    $hasFile = $suket && filled($suket->file_surat);
@endphp

<div
    style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-top: 20px;">
    <h3 style="font-size: 15px; font-weight: 700; margin: 0 0 1rem; color: #1A1A1A;">Dokumen Hasil Final</h3>

    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 1rem; font-size: 13px;">
        <div>
            <span style="color: #999; display: block; margin-bottom: 2px;">Jenis Layanan</span>
            <strong style="color: #1A1A1A;">{{ $pendaftaran->label_layanan }}</strong>
        </div>
        <div>
            <span style="color: #999; display: block; margin-bottom: 2px;">Status Bayar</span>
            <strong style="color: {{ $pendaftaran->status_bayar ? '#2EA84F' : '#D97706' }};">
                {{ $pendaftaran->status_bayar ? 'Terverifikasi' : 'Belum Terverifikasi' }}
            </strong>
        </div>
        <div>
            <span style="color: #999; display: block; margin-bottom: 2px;">Status Pemeriksaan</span>
            <strong style="color: #1A1A1A;">{{ $pendaftaran->label_status }}</strong>
        </div>
    </div>

    @if ($hasFile)
        <div
            style="background: #E8F7EC; border: 1px solid #BFE8CA; color: #1B6B38; padding: 12px; border-radius: 8px; font-size: 13px; margin-bottom: 1rem;">
            Dokumen hasil sudah tersedia. Anda dapat melihat, mengunduh, atau mengganti file hasil.
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 1.25rem;">
            <a href="{{ route('admin.dokumen.show', $pendaftaran->id) }}" target="_blank" class="btn-secondary btn-sm">
                Lihat File
            </a>
            <a href="{{ route('admin.dokumen.download', $pendaftaran->id) }}" class="btn-primary btn-sm">
                Download File
            </a>
        </div>
    @else
        <div
            style="background: #FFFAE0; border: 1px solid #F5C800; color: #7A5800; padding: 12px; border-radius: 8px; font-size: 13px; margin-bottom: 1rem;">
            Dokumen hasil belum diupload.
        </div>
    @endif

    {{-- Tombol Generate PDF Otomatis --}}
    @php
        $romans = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];
        $bulan = $romans[date('n')];
        $tahun = date('Y');
        $idPad = str_pad($pendaftaran->id, 3, '0', STR_PAD_LEFT);
        $autoNomor = "{$idPad}/RSUD-AM/SK/{$bulan}/{$tahun}";
        $currentNomor = old('nomor_surat', $pendaftaran->nomor_surat ?: $autoNomor);
    @endphp

    <form action="{{ route('admin.dokumen.generate-pdf', $pendaftaran->id) }}" method="POST"
        style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #E5E7EB;">
        @csrf

        <div class="form-group" style="margin-bottom: 1rem;">
            <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151;">Nomor Surat <span
                    style="color:red">*</span></label>
            <input type="text" name="nomor_surat" value="{{ $currentNomor }}" class="form-control" required
                style="max-width: 400px; font-family: monospace;">
            <p style="font-size: 11px; color: #6B7280; margin-top: 4px;">Sistem meng-generate nomor ini otomatis, namun
                Anda bisa mengubahnya jika diperlukan sebelum membuat PDF.</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            <label class="form-label">Buat PDF Otomatis</label>
            <p style="font-size: 13px; color: #5C5C5C; margin: 0 0 10px;">
                Sistem dapat membuatkan dokumen PDF secara otomatis berdasarkan hasil pemeriksaan yang telah diinput.
            </p>
            <button type="submit" class="btn-primary" style="background-color: #4F46E5; width: fit-content;"
                onclick="return confirm('Apakah Anda yakin ingin membuat/menimpa PDF dokumen hasil secara otomatis?')">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    style="margin-right: 5px; display: inline-block; vertical-align: middle;">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    <path d="M12 11v6" />
                    <path d="M9.5 13.5l2.5 -2.5l2.5 2.5" />
                </svg>
                {{ $hasFile ? 'Generate Ulang PDF' : 'Generate PDF Sekarang' }}
            </button>
        </div>
    </form>

    <form action="{{ route('admin.dokumen.upload', $pendaftaran->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label class="form-label" for="file_surat_{{ $pendaftaran->id }}">
                {{ $hasFile ? 'Ganti File Hasil' : 'Upload File Hasil' }}
            </label>
            <input type="file" id="file_surat_{{ $pendaftaran->id }}" name="file_surat"
                class="form-control @error('file_surat') is-invalid @enderror"
                accept="application/pdf,image/jpeg,image/jpg,image/png" required>
            @error('file_surat')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div style="font-size: 12px; color: #5C5C5C; margin-bottom: 1rem;">
            Format yang diizinkan: PDF, JPG, JPEG, PNG. Maksimal 10 MB.
        </div>

        <button type="submit" class="btn-primary">
            {{ $hasFile ? 'Ganti File Hasil' : 'Upload Dokumen Hasil' }}
        </button>
    </form>
</div>
