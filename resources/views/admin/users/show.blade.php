<x-admin-layout>
    <x-slot name="title">Detail Pengguna</x-slot>
    <x-slot name="subtitle">Informasi lengkap tentang {{ $user->name }}</x-slot>

    <div style="margin-bottom: 20px; display: flex; gap: 10px;">
        <a href="{{ route('admin.users.index') }}" class="btn-secondary" style="padding: 8px 16px;">
            &larr; Kembali
        </a>
        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-primary" style="padding: 8px 16px;">
            Edit Pengguna
        </a>
    </div>

    <div class="card" style="max-width: 600px;">
        <div style="display: flex; flex-direction: column; gap: 15px; font-size: 14px;">

            <div
                style="display: flex; justify-content: space-between; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                <span style="color: #6B7280;">Nama Lengkap</span>
                <strong style="text-align: right;">{{ $user->name }}</strong>
            </div>

            <div
                style="display: flex; justify-content: space-between; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                <span style="color: #6B7280;">NIP</span>
                <strong style="text-align: right; font-family: monospace;">{{ $user->nip ?? '-' }}</strong>
            </div>

            <div
                style="display: flex; justify-content: space-between; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                <span style="color: #6B7280;">Alamat Email</span>
                <strong style="text-align: right;">{{ $user->email }}</strong>
            </div>

            <div
                style="display: flex; justify-content: space-between; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                <span style="color: #6B7280;">Role / Akses</span>
                <strong style="text-align: right; text-transform: capitalize;">{{ $user->role }}</strong>
            </div>

            <div
                style="display: flex; justify-content: space-between; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                <span style="color: #6B7280;">Jabatan / Posisi</span>
                <strong style="text-align: right;">{{ $user->jabatan ?? '-' }}</strong>
            </div>

            <div
                style="display: flex; justify-content: space-between; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                <span style="color: #6B7280;">Status Akun</span>
                <strong style="text-align: right;">
                    @if ($user->is_active)
                        <span style="color: #059669;">Aktif (Bisa Login)</span>
                    @else
                        <span style="color: #DC2626;">Nonaktif</span>
                    @endif
                </strong>
            </div>

            <div
                style="display: flex; justify-content: space-between; border-bottom: 1px solid #E5E7EB; padding-bottom: 10px;">
                <span style="color: #6B7280;">Terakhir Diperbarui</span>
                <strong
                    style="text-align: right;">{{ $user->updated_at ? $user->updated_at->format('d M Y H:i:s') : '-' }}</strong>
            </div>

            <div style="display: flex; justify-content: space-between;">
                <span style="color: #6B7280;">Tanggal Dibuat</span>
                <strong
                    style="text-align: right;">{{ $user->created_at ? $user->created_at->format('d M Y H:i:s') : '-' }}</strong>
            </div>

        </div>
    </div>
</x-admin-layout>
