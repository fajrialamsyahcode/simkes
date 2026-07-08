<x-admin-layout>
    <x-slot name="title">Laporan Data Pendaftaran</x-slot>
    <x-slot name="subtitle">Filter dan Rekapitulasi</x-slot>

    {{-- Filter Form --}}
    <div class="card" style="margin-bottom: 20px;">
        <form method="GET" action="{{ route('admin.laporan.index') }}"
            style="display: flex; flex-direction: column; gap: 15px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div class="form-group">
                    <label class="form-label" for="tgl_mulai">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" id="tgl_mulai" class="form-control"
                        value="{{ request('tgl_mulai') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="tgl_sampai">Tanggal Sampai</label>
                    <input type="date" name="tgl_sampai" id="tgl_sampai" class="form-control"
                        value="{{ request('tgl_sampai') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="jenis_layanan">Jenis Layanan</label>
                    <select name="jenis_layanan" id="jenis_layanan" class="form-control">
                        <option value="semua" {{ request('jenis_layanan') === 'semua' ? 'selected' : '' }}>Semua
                            Layanan</option>
                        <option value="sehat_jasmani"
                            {{ request('jenis_layanan') === 'sehat_jasmani' ? 'selected' : '' }}>Berbadan Sehat</option>
                        <option value="sehat_rohani"
                            {{ request('jenis_layanan') === 'sehat_rohani' ? 'selected' : '' }}>Kesehatan Jiwa/Rohani
                        </option>
                        <option value="bebas_napza" {{ request('jenis_layanan') === 'bebas_napza' ? 'selected' : '' }}>
                            Bebas NAPZA</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="parameter_narkoba">Parameter Narkoba</label>
                    <select name="parameter_narkoba" id="parameter_narkoba" class="form-control">
                        <option value="semua" {{ request('parameter_narkoba') === 'semua' ? 'selected' : '' }}>Semua /
                            Bukan Narkoba</option>
                        <option value="3" {{ request('parameter_narkoba') === '3' ? 'selected' : '' }}>3 Parameter
                        </option>
                        <option value="6" {{ request('parameter_narkoba') === '6' ? 'selected' : '' }}>6 Parameter
                        </option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="status_pemeriksaan">Status Pemeriksaan</label>
                    <select name="status_pemeriksaan" id="status_pemeriksaan" class="form-control">
                        <option value="semua" {{ request('status_pemeriksaan') === 'semua' ? 'selected' : '' }}>Semua
                        </option>
                        <option value="menunggu" {{ request('status_pemeriksaan') === 'menunggu' ? 'selected' : '' }}>
                            Menunggu</option>
                        <option value="diperiksa"
                            {{ request('status_pemeriksaan') === 'diperiksa' ? 'selected' : '' }}>Diperiksa</option>
                        <option value="selesai" {{ request('status_pemeriksaan') === 'selesai' ? 'selected' : '' }}>
                            Selesai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="status_bayar">Status Bayar</label>
                    <select name="status_bayar" id="status_bayar" class="form-control">
                        <option value="semua" {{ request('status_bayar') === 'semua' ? 'selected' : '' }}>Semua
                        </option>
                        <option value="belum" {{ request('status_bayar') === 'belum' ? 'selected' : '' }}>Belum /
                            Menunggu Verifikasi</option>
                        <option value="sudah" {{ request('status_bayar') === 'sudah' ? 'selected' : '' }}>
                            Terverifikasi</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" for="keyword">Pencarian Keyword</label>
                    <input type="text" name="keyword" id="keyword" class="form-control"
                        value="{{ request('keyword') }}" placeholder="Ketik Nama / No. RM / Kode Antrean / No WA...">
                </div>
            </div>

            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="submit" class="btn-primary" style="padding: 10px 20px;">Terapkan Filter</button>
                <a href="{{ route('admin.laporan.index') }}" class="btn-secondary"
                    style="padding: 10px 20px;">Reset</a>
                <div style="flex-grow: 1;"></div>
                <a href="{{ route('admin.laporan.export', request()->all()) }}" class="btn-primary"
                    style="background-color: #059669; padding: 10px 20px;">
                    Export CSV
                </a>
            </div>
        </form>
    </div>

    {{-- Stat Cards --}}
    @php
        $cards = [
            ['value' => $stats['total'] ?? 0, 'label' => 'Total Data', 'class' => 'stat-icon-primary'],
            ['value' => $stats['sehat'] ?? 0, 'label' => 'Suket Sehat', 'class' => 'stat-icon-info'],
            ['value' => $stats['rohani'] ?? 0, 'label' => 'Suket Rohani', 'class' => 'stat-icon-warning'],
            ['value' => $stats['narkoba_3'] ?? 0, 'label' => 'Narkoba 3 Param', 'class' => 'stat-icon-success'],
            ['value' => $stats['narkoba_6'] ?? 0, 'label' => 'Narkoba 6 Param', 'class' => 'stat-icon-primary'],
            ['value' => $stats['menunggu'] ?? 0, 'label' => 'Menunggu', 'class' => 'stat-icon-warning'],
            ['value' => $stats['diperiksa'] ?? 0, 'label' => 'Diperiksa', 'class' => 'stat-icon-info'],
            ['value' => $stats['selesai'] ?? 0, 'label' => 'Selesai', 'class' => 'stat-icon-success'],
            ['value' => $stats['dok_tersedia'] ?? 0, 'label' => 'Dokumen Tersedia', 'class' => 'stat-icon-success'],
            [
                'value' => $stats['rohani_sudah_bfi'] ?? 0,
                'label' => 'Isi Big Five (Rohani)',
                'class' => 'stat-icon-primary',
            ],
        ];
    @endphp

    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 20px;">
        @foreach ($cards as $card)
            <div class="stat-card" style="padding: 15px;">
                <div class="stat-icon {{ $card['class'] }}" style="width: 32px; height: 32px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    </svg>
                </div>
                <div>
                    <div class="stat-value" style="font-size: 18px;">{{ $card['value'] }}</div>
                    <div class="stat-label" style="font-size: 11px;">{{ $card['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Tabel Pendaftaran --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table" style="min-width: 1200px;">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Tanggal</th>
                        <th>Kode & RM</th>
                        <th>Nama Peserta</th>
                        <th>Layanan</th>
                        <th>Bayar</th>
                        <th>Status</th>
                        <th>Dokumen</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $index => $item)
                        @php
                            $suket = $item->hasilSuket();
                            $hasDokumen = $suket && $suket->file_surat;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $pendaftarans->firstItem() + $index }}</td>
                            <td>{{ $item->tanggal_pemeriksaan?->format('d M Y') ?? '-' }}</td>
                            <td>
                                <div style="font-weight: 600; color: #111827;">{{ $item->kode_antrean }}</div>
                                <div style="font-size: 12px; color: #6B7280;">{{ $item->no_rm }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #111827;">{{ $item->nama_lengkap }}</div>
                                <div style="font-size: 12px; color: #6B7280;">
                                    {{ $item->jenis_kelamin_label }} • {{ $item->no_hp }}
                                </div>
                            </td>
                            <td>
                                <div>{{ $item->label_layanan }}</div>
                                @if ($item->jenis_layanan === 'bebas_napza' && $item->suketNarkoba)
                                    <div style="font-size: 11px; color: #6B7280;">{{ $item->suketNarkoba->parameter }}
                                        Parameter</div>
                                @endif
                            </td>
                            <td>
                                @if ($item->status_bayar)
                                    <span
                                        style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #D1FAE5; color: #065F46; font-size: 12px; font-weight: 500;">Ya</span>
                                @else
                                    <span
                                        style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #FEF3C7; color: #92400E; font-size: 12px; font-weight: 500;">Belum</span>
                                @endif
                            </td>
                            <td>
                                <span
                                    style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #E5E7EB; color: #374151; font-size: 12px; font-weight: 500;">
                                    {{ $item->label_status }}
                                </span>
                            </td>
                            <td>
                                @if ($hasDokumen)
                                    <span
                                        style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #DBEAFE; color: #1E40AF; font-size: 12px; font-weight: 500;">Ada
                                        File</span>
                                @else
                                    <span
                                        style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #F3F4F6; color: #6B7280; font-size: 12px; font-weight: 500;">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.laporan.show', $item->id) }}" class="btn-secondary btn-sm"
                                    style="padding: 4px 10px; font-size: 12px;">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 2rem; color: #6B7280;">
                                Tidak ada data pendaftaran yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pendaftarans->hasPages())
            <div style="padding: 1rem; border-top: 1px solid #E5E7EB;">
                {{ $pendaftarans->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>

</x-admin-layout>
