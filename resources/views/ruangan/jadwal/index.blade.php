<x-admin-layout>
    <x-slot name="title">Manajemen Jadwal</x-slot>
    <x-slot name="subtitle">Atur ketersediaan jadwal peserta untuk
        {{ auth()->user()->layanan_ruangan == 'sehat_jasmani' ? 'Tes Kesehatan Jasmani' : 'Tes Bebas NAPZA' }}</x-slot>

    @if (session('success'))
        <div class="alert alert-success"
            style="background: #D1FAE5; color: #047857; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger"
            style="background: #FEE2E2; color: #B91C1C; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid" style="grid-template-columns: 1fr 2fr; gap: 2rem;">
        {{-- Form Tambah Jadwal --}}
        <div>
            <div class="admin-card">
                <h3 style="font-size: 16px; font-weight: 700; color: #1A1A1A; margin-bottom: 1.5rem;">Tambah Jadwal Baru
                </h3>
                <form action="{{ route('admin.jadwal.store') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1rem;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required min="{{ date('Y-m-d') }}">
                        @error('tanggal')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">Jam
                                Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" required>
                            @error('jam_mulai')
                                <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label
                                style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">Jam
                                Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" required>
                            @error('jam_selesai')
                                <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #5C5C5C; margin-bottom: 6px;">Kuota
                            Peserta</label>
                        <input type="number" name="kuota" class="form-control" required min="1"
                            value="50">
                        @error('kuota')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Simpan
                        Jadwal</button>
                </form>
            </div>
        </div>

        {{-- Daftar Jadwal --}}
        <div>
            <div class="admin-card">
                <h3 style="font-size: 16px; font-weight: 700; color: #1A1A1A; margin-bottom: 1.5rem;">Daftar Jadwal</h3>

                <div style="overflow-x: auto;">
                    <table class="table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #F9FAFB; text-align: left; border-bottom: 2px solid #E0E0E0;">
                                <th style="padding: 12px; font-size: 13px; font-weight: 600; color: #5C5C5C;">Tanggal
                                </th>
                                <th style="padding: 12px; font-size: 13px; font-weight: 600; color: #5C5C5C;">Waktu</th>
                                <th style="padding: 12px; font-size: 13px; font-weight: 600; color: #5C5C5C;">Kuota</th>
                                <th style="padding: 12px; font-size: 13px; font-weight: 600; color: #5C5C5C;">Status
                                </th>
                                <th
                                    style="padding: 12px; font-size: 13px; font-weight: 600; color: #5C5C5C; text-align: right;">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwals as $jadwal)
                                <tr style="border-bottom: 1px solid #E0E0E0;">
                                    <td style="padding: 12px; font-size: 14px; font-weight: 600; color: #1A1A1A;">
                                        {{ \Carbon\Carbon::parse($jadwal->tanggal)->isoFormat('D MMM Y') }}
                                    </td>
                                    <td style="padding: 12px; font-size: 14px; color: #5C5C5C;">
                                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                    </td>
                                    <td style="padding: 12px; font-size: 14px; color: #5C5C5C;">
                                        {{ $jadwal->terisi }} / {{ $jadwal->kuota }}
                                    </td>
                                    <td style="padding: 12px;">
                                        @if ($jadwal->status == 'tersedia')
                                            <span
                                                style="background: #D1FAE5; color: #047857; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">Tersedia</span>
                                        @else
                                            <span
                                                style="background: #FEE2E2; color: #B91C1C; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">Penuh/Tutup</span>
                                        @endif
                                    </td>
                                    <td
                                        style="padding: 12px; text-align: right; display: flex; gap: 8px; justify-content: flex-end;">
                                        <form action="{{ route('admin.jadwal.toggle', $jadwal->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-secondary"
                                                style="padding: 6px 10px; font-size: 12px; background: white;">
                                                {{ $jadwal->status == 'tersedia' ? 'Tutup' : 'Buka' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-secondary"
                                                style="padding: 6px 10px; font-size: 12px; background: #FEF2F2; color: #B91C1C; border-color: #FECACA;">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 2rem; text-align: center; color: #999;">Belum ada
                                        jadwal yang ditambahkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 1rem;">
                    {{ $jadwals->links() }}
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
