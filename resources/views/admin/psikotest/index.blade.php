<x-admin-layout title="Daftar Hasil Psikotes" subtitle="Daftar peserta yang mengikuti psikotes kepribadian">

    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">

        <div
            style="padding: 1rem 1.5rem; border-bottom: 1px solid #F0F0F0; display: flex; justify-content: space-between; align-items: center;">
            <form method="GET" action="{{ route('admin.psikotest.index') }}"
                style="display: flex; gap: 0.5rem; max-width: 400px; width: 100%;">
                <input type="text" name="search" class="form-control" placeholder="Cari No RM / Nama..."
                    value="{{ request('search') }}" style="flex: 1;">
                <button type="submit" class="btn-primary" style="padding: 0 1.2rem;">Cari</button>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="background: #FAFAFA; border-bottom: 1px solid #E0E0E0;">
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">Waktu</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">No. RM / Pasien</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">Status Psikotes</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $pendaftaran)
                        <tr style="border-bottom: 1px solid #F0F0F0; transition: background 0.2s;"
                            onmouseover="this.style.background='#F9FAFB'"
                            onmouseout="this.style.background='transparent'">
                            <td style="padding: 12px 16px; color: #5C5C5C;">
                                {{ $pendaftaran->updated_at->format('d/m/Y H:i') }}
                            </td>
                            <td style="padding: 12px 16px;">
                                <div style="font-weight: 600; color: #1A1A1A;">{{ $pendaftaran->nama_lengkap }}</div>
                                <div style="font-size: 11px; color: #5C5C5C; margin-top: 2px;">RM:
                                    {{ $pendaftaran->no_rm }}</div>
                            </td>
                            <td style="padding: 12px 16px;">
                                @if ($pendaftaran->bigFiveResult)
                                    <span
                                        style="background: #D1FAE5; color: #047857; padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: 600;">Sudah
                                        Mengerjakan</span>
                                @else
                                    <span
                                        style="background: #FEE2E2; color: #B91C1C; padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: 600;">Belum
                                        Mengerjakan</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px; text-align: center;">
                                @if ($pendaftaran->bigFiveResult)
                                    <a href="{{ route('admin.psikotest.show', $pendaftaran->id) }}"
                                        style="display: inline-block; background: #3B82F6; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; transition: opacity 0.2s;"
                                        onmouseover="this.style.opacity=0.9" onmouseout="this.style.opacity=1">
                                        Lihat Hasil
                                    </a>
                                @else
                                    <span style="color: #94A3B8; font-size: 12px; font-style: italic;">Menunggu
                                        Pasien</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 2rem; text-align: center; color: #999;">
                                Tidak ada data pasien untuk psikotes kepribadian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pendaftarans->hasPages())
            <div style="padding: 1rem 1.5rem; border-top: 1px solid #F0F0F0;">
                {{ $pendaftarans->links() }}
            </div>
        @endif

    </div>

</x-admin-layout>
