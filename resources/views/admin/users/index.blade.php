<x-admin-layout>
    <x-slot name="title">Manajemen Pengguna</x-slot>
    <x-slot name="subtitle">Kelola akun Admin dan Petugas</x-slot>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 10px;">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari nama/email..."
                    class="form-control" style="width: 250px;">
                <select name="role" class="form-control">
                    <option value="semua">Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                </select>
                <select name="status" class="form-control">
                    <option value="semua">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn-secondary">Filter</button>
            </form>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-primary">
            + Tambah Pengguna
        </a>
    </div>

    <div class="card" style="padding: 0; overflow: hidden;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Lengkap</th>
                    <th>NIP</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th style="text-align: center; width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                    <tr>
                        <td class="text-center">{{ $users->firstItem() + $index }}</td>
                        <td style="font-weight: 600;">{{ $user->name }}</td>
                        <td style="color: #6B7280; font-size: 13px; font-family: monospace;">{{ $user->nip ?? '-' }}
                        </td>
                        <td style="color: #6B7280; font-size: 13px;">{{ $user->email }}</td>
                        <td>
                            @if ($user->role === 'admin')
                                <span
                                    style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #DBEAFE; color: #1E40AF; font-size: 12px; font-weight: 500;">Admin</span>
                            @else
                                <span
                                    style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #E0E7FF; color: #3730A3; font-size: 12px; font-weight: 500;">Petugas</span>
                            @endif
                        </td>
                        <td>{{ $user->jabatan ?? '-' }}</td>
                        <td>
                            @if ($user->is_active)
                                <span
                                    style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #D1FAE5; color: #065F46; font-size: 12px; font-weight: 500;">Aktif</span>
                            @else
                                <span
                                    style="display: inline-block; padding: 2px 8px; border-radius: 999px; background: #FEE2E2; color: #991B1B; font-size: 12px; font-weight: 500;">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div style="display: flex; gap: 5px; justify-content: center;">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn-secondary btn-sm"
                                    style="font-size: 11px; padding: 4px 8px;">Detail</a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-secondary btn-sm"
                                    style="font-size: 11px; padding: 4px 8px; background: #FEF3C7; color: #92400E; border-color: #FBBF24;">Edit</a>

                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary btn-sm"
                                        style="font-size: 11px; padding: 4px 8px; background: #FEE2E2; color: #991B1B; border-color: #F87171;"
                                        {{ auth()->id() === $user->id ? 'disabled' : '' }}>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2rem; color: #6B7280;">
                            Tidak ada data pengguna yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($users->hasPages())
            <div style="padding: 1rem; border-top: 1px solid #E5E7EB;">
                {{ $users->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</x-admin-layout>
