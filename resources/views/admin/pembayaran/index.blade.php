<x-admin-layout>
    <x-slot name="title">Pengaturan Pembayaran</x-slot>
    <x-slot name="subtitle">Kelola informasi QRIS dan rekening transfer untuk peserta</x-slot>

    @if (session('success'))
        <div
            style="background: #D1FAE5; color: #047857; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 14px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div
            style="background: #FEE2E2; color: #B91C1C; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 14px;">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start;">

        {{-- Form Edit --}}
        <div class="admin-card">
            <h3 style="font-size: 16px; font-weight: 700; color: #1A1A1A; margin-bottom: 1.5rem;">
                💳 Atur Informasi Pembayaran
            </h3>

            <form action="{{ route('admin.pembayaran-info.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="margin-bottom: 1rem;">
                    <label
                        style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">
                        Nama Bank / Dompet Digital <span style="color: red;">*</span>
                    </label>
                    <input type="text" name="nama_bank" class="form-control"
                        placeholder="Contoh: BRI, BNI, BCA, ShopeePay" value="{{ old('nama_bank', $info?->nama_bank) }}"
                        required>
                    @error('nama_bank')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 1rem;">
                    <label
                        style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">
                        Nomor Rekening / Nomor HP <span style="color: red;">*</span>
                    </label>
                    <input type="text" name="no_rekening" class="form-control" placeholder="Contoh: 1234567890"
                        value="{{ old('no_rekening', $info?->no_rekening) }}" required>
                    @error('no_rekening')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 1rem;">
                    <label
                        style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">
                        Atas Nama <span style="color: red;">*</span>
                    </label>
                    <input type="text" name="atas_nama" class="form-control" placeholder="Contoh: RSUD Andi Makkasau"
                        value="{{ old('atas_nama', $info?->atas_nama) }}" required>
                    @error('atas_nama')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 1rem;">
                    <label
                        style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">
                        Gambar QRIS
                        @if ($info?->gambar_qris)
                            <span style="color: #059669; font-weight: 400;">(sudah ada, upload baru untuk
                                mengganti)</span>
                        @endif
                    </label>
                    <input type="file" name="gambar_qris" class="form-control"
                        accept="image/jpeg,image/png,image/jpg">
                    @error('gambar_qris')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label
                        style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">
                        Keterangan Tambahan
                    </label>
                    <textarea name="keterangan" class="form-control" rows="3"
                        placeholder="Contoh: Transfer ke rekening di atas, lalu upload bukti transfer">{{ old('keterangan', $info?->keterangan) }}</textarea>
                </div>

                <button type="submit" class="btn-primary"
                    style="width: 100%; padding: 12px; font-size: 15px; border-radius: 10px;">
                    💾 Simpan Pengaturan Pembayaran
                </button>
            </form>
        </div>

        {{-- Preview --}}
        <div>
            <div class="admin-card" style="text-align: center;">
                <h3 style="font-size: 16px; font-weight: 700; color: #1A1A1A; margin-bottom: 1rem;">
                    👁️ Preview Tampilan Peserta
                </h3>

                @if ($info)
                    <div
                        style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; text-align: left;">
                        <div
                            style="font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
                            Informasi Pembayaran
                        </div>

                        @if ($info->gambar_qris)
                            <div style="text-align: center; margin-bottom: 1rem;">
                                <img src="{{ Storage::url($info->gambar_qris) }}" alt="QRIS"
                                    style="max-width: 200px; border-radius: 8px; border: 1px solid #E5E7EB;">
                                <div style="font-size: 11px; color: #9CA3AF; margin-top: 6px;">Scan QRIS untuk bayar
                                </div>
                            </div>
                        @endif

                        <div style="background: white; border: 1px solid #E5E7EB; border-radius: 8px; padding: 12px;">
                            <div style="font-size: 12px; color: #6B7280; margin-bottom: 4px;">Transfer Bank</div>
                            <div style="font-size: 20px; font-weight: 800; color: #1F2937; letter-spacing: 0.05em;">
                                {{ $info->nama_bank }}
                            </div>
                            <div style="font-size: 18px; font-weight: 700; color: #F47920; margin: 4px 0;">
                                {{ $info->no_rekening }}
                            </div>
                            <div style="font-size: 13px; color: #374151;">a/n {{ $info->atas_nama }}</div>
                        </div>

                        @if ($info->keterangan)
                            <div style="margin-top: 10px; font-size: 12px; color: #6B7280; font-style: italic;">
                                {{ $info->keterangan }}
                            </div>
                        @endif
                    </div>
                @else
                    <div style="padding: 2rem; color: #9CA3AF; font-size: 14px;">
                        <div style="font-size: 32px; margin-bottom: 8px;">💡</div>
                        Belum ada informasi pembayaran.<br>
                        Isi form di sebelah kiri untuk mulai.
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-admin-layout>
