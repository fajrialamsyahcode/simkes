<x-admin-layout>
    <x-slot name="title">Edit Pengguna</x-slot>
    <x-slot name="subtitle">Perbarui data atau reset sandi untuk {{ $user->name }}</x-slot>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.users.index') }}" class="btn-secondary" style="padding: 8px 16px;">
            &larr; Kembali
        </a>
    </div>

    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ route('admin.users.update', $user->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group" style="margin-bottom: 15px;">
                <label class="form-label" for="name">Nama Lengkap *</label>
                <input type="text" name="name" id="name"
                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}"
                    required>
                @error('name')
                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label class="form-label" for="nip">NIP (Nomor Induk Pegawai)</label>
                <input type="text" name="nip" id="nip"
                    class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $user->nip) }}"
                    placeholder="Kosongkan jika tidak ada" inputmode="numeric" pattern="[0-9 ]*"
                    oninput="this.value = this.value.replace(/[^0-9 ]/g, '')">
                @error('nip')
                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label class="form-label" for="email">Alamat Email *</label>
                <input type="email" name="email" id="email"
                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}"
                    required>
                @error('email')
                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group"
                style="margin-bottom: 15px; background: #F9FAFB; padding: 15px; border-radius: 8px; border: 1px solid #E5E7EB;">
                <label class="form-label" for="password">Ganti Kata Sandi (Opsional)</label>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Biarkan kosong jika tidak ingin mengubah sandi">
                <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">Isi hanya jika Anda ingin mereset
                    password pengguna ini. Minimal 8 karakter.</div>
                @error('password')
                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div class="form-group">
                    <label class="form-label" for="role">Role / Hak Akses *</label>
                    <select name="role" id="role" class="form-control @error('role') is-invalid @enderror"
                        required>
                        <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas
                        </option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin
                        </option>
                    </select>
                    @error('role')
                        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="jabatan">Jabatan (Opsional)</label>
                    <input type="text" name="jabatan" id="jabatan"
                        class="form-control @error('jabatan') is-invalid @enderror"
                        value="{{ old('jabatan', $user->jabatan) }}">
                    @error('jabatan')
                        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- ─── Penugasan Dokter ─────────────────────────────── --}}
            <div class="form-group"
                style="margin-bottom: 20px; background: #F0F9FF; border: 1px solid #BAE6FD; border-radius: 10px; padding: 16px;">
                <label class="form-label"
                    style="font-weight: 700; color: #0369A1; margin-bottom: 10px; display: block;">
                    🩺 Penugasan Dokter / Layanan
                    <span style="font-size: 11px; font-weight: 400; color: #6B7280; margin-left: 4px;">(centang layanan
                        yang ditangani)</span>
                </label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                    @php
                        $penugasanOptions = [
                            'sehat_jasmani' => ['label' => 'Tes Kesehatan Jasmani', 'icon' => '🏃'],
                            'sehat_jiwa' => ['label' => 'Tes Kesehatan Jiwa', 'icon' => '🧠'],
                            'bebas_napza' => ['label' => 'Lab Bebas NAPZA', 'icon' => '🧪'],
                        ];
                        $currentPenugasan = old('penugasan_dokter', $user->penugasan_dokter ?? []);
                    @endphp
                    @foreach ($penugasanOptions as $value => $opt)
                        <label
                            style="display: flex; align-items: center; gap: 8px; cursor: pointer; background: white; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; font-size: 13px;">
                            <input type="checkbox" name="penugasan_dokter[]" value="{{ $value }}"
                                {{ in_array($value, $currentPenugasan ?: []) ? 'checked' : '' }}
                                style="width: 15px; height: 15px; accent-color: #F47920;">
                            <span>{{ $opt['icon'] }} {{ $opt['label'] }}</span>
                        </label>
                    @endforeach
                </div>
                @error('penugasan_dokter')
                    <div style="color: #DC2626; font-size: 12px; margin-top: 6px;">{{ $message }}</div>
                @enderror
                <div style="font-size: 11px; color: #6B7280; margin-top: 8px;">
                    💡 Penugasan ini menentukan pilihan dokter yang tampil saat peserta memilih jadwal atau mengisi
                    hasil tes.
                </div>

                <div style="margin-top: 16px; padding-top: 16px; border-top: 1px dashed #BAE6FD;">
                    <label class="form-label" for="signature_image"
                        style="font-weight: 600; color: #374151; font-size: 13px;">
                        Upload TTD / QR Code Dokter (Opsional)
                    </label>

                    @if ($user->signature_image)
                        <div style="margin-bottom: 10px;">
                            <img src="{{ asset('storage/' . $user->signature_image) }}" alt="TTD Saat Ini"
                                style="max-height: 80px; border: 1px solid #E5E7EB; border-radius: 4px; padding: 4px; background: white;">
                            <div style="font-size: 11px; color: #059669; margin-top: 4px;">✓ TTD / QR Code sudah
                                terunggah</div>
                        </div>
                    @endif

                    <input type="file" name="signature_image" id="signature_image" class="form-control"
                        accept="image/*" style="font-size: 13px; padding: 6px;">
                    <div style="font-size: 11px; color: #6B7280; margin-top: 4px;">Biarkan kosong jika tidak ingin
                        mengubah. Format: JPG, PNG. Maks 2MB.</div>
                    @error('signature_image')
                        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label
                    style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; color: #374151;">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $user->is_active) ? 'checked' : '' }} style="width: 16px; height: 16px;">
                    Akun Aktif (Bisa Login)
                </label>
                @if (auth()->id() === $user->id)
                    <div style="font-size: 12px; color: #D97706; margin-left: 24px; margin-top: 4px;">* Anda tidak bisa
                        menonaktifkan akun Anda sendiri saat sedang login.</div>
                @endif
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-primary">Perbarui Pengguna</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
