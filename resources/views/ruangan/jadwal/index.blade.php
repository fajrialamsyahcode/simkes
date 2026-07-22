<x-admin-layout>
    <x-slot name="title">Manajemen Jadwal</x-slot>
    <x-slot name="subtitle">Atur ketersediaan jadwal peserta untuk semua layanan</x-slot>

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

    {{-- ─── Header + Tombol Tambah ─────────────────────────────── --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <div style="font-size: 13px; color: #6B7280;">Total: <strong>{{ $jadwals->total() }}</strong> jadwal</div>
        </div>
        <button onclick="document.getElementById('modal-tambah').style.display='flex'" class="btn-primary"
            style="gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14m-7-7h14" />
            </svg>
            Tambah Jadwal Baru
        </button>
    </div>

    {{-- ─── Tabel Jadwal ──────────────────────────────────────── --}}
    <div class="admin-card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                <thead>
                    <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB;">
                        <th
                            style="padding: 14px 16px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Tanggal</th>
                        <th
                            style="padding: 14px 16px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Waktu</th>
                        <th
                            style="padding: 14px 16px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Dokter</th>
                        <th
                            style="padding: 14px 16px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Layanan</th>
                        <th
                            style="padding: 14px 16px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Harga</th>
                        <th
                            style="padding: 14px 16px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Kuota</th>
                        <th
                            style="padding: 14px 16px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Status</th>
                        <th
                            style="padding: 14px 16px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; text-align: right;">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.15s;"
                            onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='white'">
                            <td style="padding: 14px 16px; font-weight: 600; color: #111827;">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->isoFormat('D MMM Y') }}
                                <div style="font-size: 11px; color: #9CA3AF; font-weight: 400;">
                                    {{ \Carbon\Carbon::parse($jadwal->tanggal)->isoFormat('dddd') }}
                                </div>
                            </td>
                            <td style="padding: 14px 16px; color: #374151;">
                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} –
                                {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                            </td>
                            <td style="padding: 14px 16px; color: #111827; font-weight: 500;">
                                {{ $jadwal->nama_dokter ?? '<span style="color:#9CA3AF;font-style:italic">—</span>' }}
                            </td>
                            <td style="padding: 14px 16px;">
                                <span
                                    style="background: #EFF6FF; color: #1D4ED8; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                    {{ $jadwal->label_layanan }}
                                </span>
                            </td>
                            <td style="padding: 14px 16px; font-weight: 700; color: #F47920;">
                                Rp {{ number_format($jadwal->harga ?? 0, 0, ',', '.') }}
                            </td>
                            <td style="padding: 14px 16px;">
                                <div style="font-weight: 700; color: #111827;">{{ $jadwal->terisi }} /
                                    {{ $jadwal->kuota }}</div>
                                <div
                                    style="background: #E5E7EB; border-radius: 4px; height: 4px; margin-top: 4px; overflow: hidden;">
                                    @php $pct = $jadwal->kuota > 0 ? min(100, ($jadwal->terisi / $jadwal->kuota) * 100) : 0; @endphp
                                    <div
                                        style="background: {{ $pct >= 100 ? '#EF4444' : '#10B981' }}; width: {{ $pct }}%; height: 100%; border-radius: 4px;">
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 14px 16px;">
                                @if ($jadwal->status == 'tersedia')
                                    <span
                                        style="background: #D1FAE5; color: #047857; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">●
                                        Tersedia</span>
                                @elseif ($jadwal->status == 'penuh')
                                    <span
                                        style="background: #FEE2E2; color: #B91C1C; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">●
                                        Penuh</span>
                                @else
                                    <span
                                        style="background: #F3F4F6; color: #6B7280; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">●
                                        Ditutup</span>
                                @endif
                            </td>
                            <td style="padding: 14px 16px; text-align: right;">
                                <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                    <form action="{{ route('admin.jadwal.toggle', $jadwal->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            style="background: white; border: 1px solid #E5E7EB; color: #374151; padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer; white-space: nowrap;">
                                            {{ $jadwal->status == 'tersedia' ? '🔒 Tutup' : '🔓 Buka' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer;">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding: 3rem; text-align: center; color: #9CA3AF;">
                                <div style="font-size: 32px; margin-bottom: 8px;">📅</div>
                                Belum ada jadwal. Klik <strong>Tambah Jadwal Baru</strong> untuk mulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jadwals->hasPages())
            <div style="padding: 1rem 1.5rem; border-top: 1px solid #F3F4F6;">
                {{ $jadwals->links() }}
            </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════════
         MODAL — Tambah Jadwal Baru
    ══════════════════════════════════════════════════════ --}}
    <div id="modal-tambah"
        style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; padding: 1rem;"
        onclick="if(event.target===this)this.style.display='none'">

        <div
            style="background: white; border-radius: 16px; padding: 2rem; width: 100%; max-width: 520px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">

            {{-- Header Modal --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 style="font-size: 18px; font-weight: 800; color: #111827; margin: 0;">📅 Tambah Jadwal Baru</h2>
                <button onclick="document.getElementById('modal-tambah').style.display='none'"
                    style="background: #F3F4F6; border: none; color: #6B7280; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center;">✕</button>
            </div>

            <form action="{{ route('admin.jadwal.store') }}" method="POST">
                @csrf

                {{-- Layanan selector (admin saja, ruangan sudah terkunci) --}}
                @if (auth()->user()->isAdmin())
                    <div style="margin-bottom: 1rem;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Layanan <span style="color: red;">*</span>
                        </label>
                        <select name="layanan" id="select-layanan" class="form-control" required
                            onchange="filterDokter(this.value)">
                            <option value="sehat_jasmani">🏃 Tes Kesehatan Jasmani</option>
                            <option value="sehat_jiwa">🧠 Tes Kesehatan Jiwa</option>
                            <option value="bebas_napza">🧪 Lab Bebas NAPZA</option>
                        </select>
                    </div>
                @endif

                {{-- Nama Dokter — select berdasar penugasan --}}
                <div style="margin-bottom: 1rem;">
                    <label
                        style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Nama Dokter <span style="color: red;">*</span>
                    </label>
                    <select name="nama_dokter" id="select-dokter" class="form-control" required>
                        <option value="">— Pilih Dokter —</option>
                        {{-- Opsi diisi oleh JS, dikelompokkan per layanan --}}
                    </select>
                    <div id="no-dokter-msg" style="display:none; font-size: 12px; color: #D97706; margin-top: 5px;">
                        ⚠️ Tidak ada dokter yang ditugaskan untuk layanan ini. Silakan atur dulu di Manajemen Pengguna.
                    </div>
                    @error('nama_dokter')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Data dokter per layanan (JSON, dibaca JS) --}}
                <script id="data-dokter" type="application/json">
                    @json($dokterPerLayanan)
                </script>

                <div style="margin-bottom: 1rem;">
                    <label
                        style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Tanggal <span style="color: red;">*</span>
                    </label>
                    <input type="date" name="tanggal" class="form-control" required min="{{ date('Y-m-d') }}"
                        value="{{ old('tanggal') }}">
                    @error('tanggal')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Jam Mulai <span style="color: red;">*</span>
                        </label>
                        <input type="time" name="jam_mulai" class="form-control" required
                            value="{{ old('jam_mulai') }}">
                        @error('jam_mulai')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Jam Selesai <span style="color: red;">*</span>
                        </label>
                        <input type="time" name="jam_selesai" class="form-control" required
                            value="{{ old('jam_selesai') }}">
                        @error('jam_selesai')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Kuota Peserta <span style="color: red;">*</span>
                        </label>
                        <input type="number" name="kuota" class="form-control" required min="1"
                            value="{{ old('kuota', 20) }}">
                        @error('kuota')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Harga (Rp) <span style="color: red;">*</span>
                        </label>
                        <input type="number" name="harga" class="form-control" required min="0"
                            step="1000" placeholder="150000" value="{{ old('harga') }}">
                        @error('harga')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn-primary"
                        style="flex: 1; padding: 12px; font-size: 15px; justify-content: center;">
                        💾 Simpan Jadwal
                    </button>
                    <button type="button" onclick="document.getElementById('modal-tambah').style.display='none'"
                        class="btn-secondary" style="padding: 12px 20px;">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Buka modal otomatis jika ada error validasi --}}
    @if ($errors->any())
        <script>
            document.getElementById('modal-tambah').style.display = 'flex';
        </script>
    @endif

    <script>
        function filterDokter(layananValue) {
            const data = JSON.parse(document.getElementById('data-dokter').textContent);
            const select = document.getElementById('select-dokter');
            const noMsg = document.getElementById('no-dokter-msg');

            // Kumpulkan dokter unik dari layanan tersebut
            const seen = new Set();
            const dokters = [];
            (data[layananValue] || []).forEach(d => {
                if (!seen.has(d.name)) {
                    seen.add(d.name);
                    dokters.push(d);
                }
            });

            // Reset options
            select.innerHTML = '<option value="">— Pilih Dokter —</option>';
            if (dokters.length === 0) {
                noMsg.style.display = 'block';
                select.required = false;
            } else {
                noMsg.style.display = 'none';
                select.required = true;
                dokters.forEach(d => {
                    const opt = document.createElement('option');
                    opt.value = d.name;
                    opt.textContent = d.name + (d.jabatan ? ' — ' + d.jabatan : '');
                    select.appendChild(opt);
                });
            }
        }

        // Jalankan saat halaman dimuat (default layanan pertama)
        document.addEventListener('DOMContentLoaded', function() {
            const layananSelect = document.getElementById('select-layanan');
            if (layananSelect) {
                filterDokter(layananSelect.value);
            } else {
                // Ruangan: tidak ada pilihan layanan, gunakan layanan ruangan saat ini
                @php
                    $userLayanan = auth()->user()->layanan_ruangan ?? 'sehat_jasmani';
                @endphp
                filterDokter('{{ $userLayanan }}');
            }
        });

        // Jika modal dibuka, pastikan opsi terisi
        document.getElementById('modal-tambah').addEventListener('click', function(e) {
            if (e.target === this) return; // klik luar modal tutup
        });
    </script>

</x-admin-layout>
