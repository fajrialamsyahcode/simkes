<x-admin-layout>
    <x-slot name="title">Tambah Pengguna</x-slot>
    <x-slot name="subtitle">Buat akun admin atau petugas baru</x-slot>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.users.index') }}" class="btn-secondary" style="padding: 8px 16px;">
            &larr; Kembali
        </a>
    </div>

    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="form-group" style="margin-bottom: 15px;">
                <label class="form-label" for="name">Nama Lengkap *</label>
                <input type="text" name="name" id="name"
                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')
                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label class="form-label" for="email">Alamat Email *</label>
                <input type="email" name="email" id="email"
                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')
                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label class="form-label" for="password">Kata Sandi * (minimal 8 karakter)</label>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div class="form-group">
                    <label class="form-label" for="role">Role / Hak Akses *</label>
                    <select name="role" id="role" class="form-control @error('role') is-invalid @enderror"
                        required>
                        <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="jabatan">Jabatan (Opsional)</label>
                    <input type="text" name="jabatan" id="jabatan"
                        class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan') }}"
                        placeholder="Mis: Dokter Umum">
                    @error('jabatan')
                        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label
                    style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; color: #374151;">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', true) ? 'checked' : '' }} style="width: 16px; height: 16px;">
                    Akun Aktif (Bisa Login)
                </label>
                <div style="font-size: 12px; color: #6B7280; margin-left: 24px; margin-top: 4px;">Hapus centang jika
                    ingin membuat akun namun belum bisa digunakan untuk login.</div>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-primary">Simpan Pengguna</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
