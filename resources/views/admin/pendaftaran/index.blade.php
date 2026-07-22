<x-admin-layout title="Daftar Antrean & Pendaftaran" subtitle="Manajemen antrean pasien dari Kiosk">

    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">

        {{-- Header Filter --}}
        <div
            style="padding: 1rem 1.5rem; border-bottom: 1px solid #F0F0F0; display: flex; flex-wrap: wrap; gap: 1rem; justify-content: space-between; align-items: center;">
            <form method="GET" action="{{ route('admin.pendaftaran.index') }}"
                style="display: flex; gap: 0.5rem; flex: 1; max-width: 600px;">
                <input type="text" name="search" class="form-control" placeholder="Cari No RM / Nama / Kode Antrean..."
                    value="{{ request('search') }}" style="flex: 2;">

                @if (!auth()->user()->isRuangan())
                    <select name="layanan" class="form-control" style="flex: 1;">
                        <option value="">Semua Layanan</option>
                        <option value="sehat_jasmani" {{ request('layanan') == 'sehat_jasmani' ? 'selected' : '' }}>
                            Sehat Jasmani</option>
                        <option value="sehat_rohani" {{ request('layanan') == 'sehat_rohani' ? 'selected' : '' }}>Sehat
                            Rohani</option>
                        <option value="bebas_napza" {{ request('layanan') == 'bebas_napza' ? 'selected' : '' }}>Bebas
                            NAPZA</option>
                    </select>
                @endif

                <select name="status" class="form-control" style="flex: 1;">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Bayar
                    </option>
                    <option value="diperiksa" {{ request('status') == 'diperiksa' ? 'selected' : '' }}>Diperiksa
                    </option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <button type="submit" class="btn-primary" style="padding: 0 1.2rem;">Cari</button>
                @if (request()->anyFilled(['search', 'layanan', 'status']))
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn-secondary"
                        style="padding: 0 1.2rem; display: flex; align-items: center;">Reset</a>
                @endif
            </form>
        </div>

        {{-- Tabel --}}
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="background: #FAFAFA; border-bottom: 1px solid #E0E0E0;">
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">Waktu Daftar</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">Jadwal Tes</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">Kode Antrean</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">No. RM / Pasien</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">Layanan</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600;">Status</th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600; text-align: center;">Aksi Kasir
                        </th>
                        <th style="padding: 12px 16px; color: #5C5C5C; font-weight: 600; text-align: center;">Kehadiran
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $pendaftaran)
                        <tr style="border-bottom: 1px solid #F0F0F0; transition: background 0.2s;"
                            onmouseover="this.style.background='#F9FAFB'"
                            onmouseout="this.style.background='transparent'">
                            <td style="padding: 12px 16px; color: #5C5C5C;">
                                {{ $pendaftaran->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td style="padding: 12px 16px; color: #1A1A1A;">
                                @if ($pendaftaran->jadwal)
                                    <div style="font-weight: 600;">
                                        {{ \Carbon\Carbon::parse($pendaftaran->jadwal->tanggal)->format('d/m/Y') }}
                                    </div>
                                    <div style="font-size: 11px; color: #5C5C5C;">
                                        {{ \Carbon\Carbon::parse($pendaftaran->jadwal->jam_mulai)->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($pendaftaran->jadwal->jam_selesai)->format('H:i') }}
                                    </div>
                                @else
                                    <span style="color: #999; font-style: italic;">Tidak ada</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px;">
                                <span
                                    style="background: #FFF3E8; color: #F47920; padding: 4px 8px; border-radius: 4px; font-weight: 700; font-family: monospace; font-size: 14px;">
                                    {{ $pendaftaran->kode_antrean }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;">
                                <div style="font-weight: 600; color: #1A1A1A;">{{ $pendaftaran->nama_lengkap }}</div>
                                <div style="font-size: 11px; color: #5C5C5C; margin-top: 2px;">RM:
                                    {{ $pendaftaran->no_rm }}</div>
                            </td>
                            <td style="padding: 12px 16px; color: #5C5C5C;">
                                {{ $pendaftaran->jenis_layanan == 'sehat_jasmani' ? 'Jasmani' : ($pendaftaran->jenis_layanan == 'sehat_rohani' ? 'Rohani' : 'NAPZA') }}
                            </td>
                            <td style="padding: 12px 16px;">
                                @if ($pendaftaran->status == 'menunggu')
                                    <span
                                        style="background: #FEF3C7; color: #D97706; padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: 600;">Menunggu
                                        Bayar</span>
                                @elseif($pendaftaran->status == 'diperiksa')
                                    <span
                                        style="background: #DBEAFE; color: #1D4ED8; padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: 600;">Diperiksa</span>
                                @else
                                    <span
                                        style="background: #D1FAE5; color: #047857; padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: 600;">Selesai</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px; text-align: center;">
                                @if (!$pendaftaran->status_bayar)
                                    @if ($pendaftaran->bukti_bayar)
                                        <div style="margin-bottom: 8px;">
                                            <a href="{{ Storage::url($pendaftaran->bukti_bayar) }}" target="_blank"
                                                style="background: #FEF3C7; color: #D97706; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M15 8h.01" />
                                                    <path
                                                        d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z" />
                                                    <path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" />
                                                    <path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" />
                                                </svg>
                                                Lihat Bukti
                                            </a>
                                        </div>
                                    @endif
                                    <form action="{{ route('admin.pendaftaran.bayar', $pendaftaran->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin pasien ini telah membayar biaya pendaftaran?');">
                                        @csrf
                                        <button type="submit"
                                            style="background: #2EA84F; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: opacity 0.2s;"
                                            onmouseover="this.style.opacity=0.9" onmouseout="this.style.opacity=1">
                                            Verifikasi Bayar
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #2EA84F; font-size: 12px; font-weight: 600;">✅ Lunas</span>
                                @endif
                            </td>
                            {{-- Kehadiran --}}
                            <td style="padding: 12px 16px; text-align: center;">
                                @if ($pendaftaran->status_kehadiran === 'tidak_hadir')
                                    <span
                                        style="background: #FEE2E2; color: #B91C1C; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">❌
                                        Tidak Hadir</span>
                                @elseif ($pendaftaran->status_kehadiran === 'hadir')
                                    <span
                                        style="background: #D1FAE5; color: #047857; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">✅
                                        Hadir</span>
                                @elseif ($pendaftaran->status_bayar)
                                    <div
                                        style="display: flex; gap: 4px; justify-content: center; flex-direction: column;">
                                        <form action="{{ route('admin.pendaftaran.hadir', $pendaftaran->id) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit"
                                                style="background: #D1FAE5; color: #047857; border: none; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; cursor: pointer; width: 100%;">✅
                                                Hadir</button>
                                        </form>
                                        <form action="{{ route('admin.pendaftaran.tidak-hadir', $pendaftaran->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Tandai peserta ini tidak hadir? Slot antrean akan hangus.');">
                                            @csrf
                                            <button type="submit"
                                                style="background: #FEE2E2; color: #B91C1C; border: none; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; cursor: pointer; width: 100%;">❌
                                                Tidak Hadir</button>
                                        </form>
                                    </div>
                                @else
                                    <span style="color: #9CA3AF; font-size: 11px;">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 2rem; text-align: center; color: #999;">
                                Tidak ada data pendaftaran ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($pendaftarans->hasPages())
            <div style="padding: 1rem 1.5rem; border-top: 1px solid #F0F0F0;">
                {{ $pendaftarans->links() }}
            </div>
        @endif
    </div>

</x-admin-layout>
