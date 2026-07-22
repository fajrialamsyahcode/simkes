<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::whereIn('role', ['admin', 'petugas']);

        // Search
        if ($request->filled('keyword')) {
            $keyword = '%' . strtolower($request->keyword) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(jabatan) LIKE ?', [$keyword]);
            });
        }

        // Filter Role
        if ($request->filled('role') && $request->role !== 'semua') {
            $query->where('role', $request->role);
        }

        // Filter Status
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('is_active', $request->status === 'aktif');
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users',
            'password'          => 'required|string|min:8',
            'role'              => ['required', Rule::in(['admin', 'petugas'])],
            'jabatan'           => 'nullable|string|max:100',
            'is_active'         => 'boolean',
            'penugasan_dokter'  => 'nullable|array',
            'penugasan_dokter.*' => Rule::in(['sehat_jasmani', 'sehat_jiwa', 'bebas_napza']),
            'nip'               => 'nullable|string|max:50',
            'signature_image'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('signature_image')) {
            $validated['signature_image'] = $request->file('signature_image')->store('ttd', 'public');
        }

        $user = new User($validated);
        $user->penugasan_dokter = $request->input('penugasan_dokter', []);
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Hanya membatasi tampil admin/petugas saja
        if (!in_array($user->role, ['admin', 'petugas'])) {
            abort(404, 'User tidak ditemukan.');
        }

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        if (!in_array($user->role, ['admin', 'petugas'])) {
            abort(404, 'User tidak ditemukan.');
        }

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        if (!in_array($user->role, ['admin', 'petugas'])) {
            abort(404, 'User tidak ditemukan.');
        }

        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password'          => 'nullable|string|min:8',
            'role'              => ['required', Rule::in(['admin', 'petugas'])],
            'jabatan'           => 'nullable|string|max:100',
            'is_active'         => 'boolean',
            'penugasan_dokter'  => 'nullable|array',
            'penugasan_dokter.*' => Rule::in(['sehat_jasmani', 'sehat_jiwa', 'bebas_napza']),
            'nip'               => 'nullable|string|max:50',
            'signature_image'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Cek jika password diisi
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['penugasan_dokter'] = $request->input('penugasan_dokter', []);

        // Proteksi: Admin tidak boleh menonaktifkan dirinya sendiri
        if (auth()->id() === $user->id && !$validated['is_active']) {
            return back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri saat sedang login.');
        }

        // Proteksi: Admin tidak boleh mengubah rolenya sendiri menjadi petugas
        if (auth()->id() === $user->id && $validated['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri (demi mencegah kehilangan akses admin).');
        }

        // Proteksi: Cegah menghapus admin terakhir / menonaktifkan admin terakhir
        if ($user->role === 'admin' && ($validated['role'] !== 'admin' || !$validated['is_active'])) {
            $adminActiveCount = User::where('role', 'admin')->where('is_active', true)->where('id', '!=', $user->id)->count();
            if ($adminActiveCount === 0) {
                return back()->withInput()->with('error', 'Tidak dapat mengubah role atau menonaktifkan admin ini karena ini adalah satu-satunya admin aktif yang tersisa.');
            }
        }

        $oldName = $user->name;

        if ($request->hasFile('signature_image')) {
            // Hapus file lama jika ada
            if ($user->signature_image && Storage::disk('public')->exists($user->signature_image)) {
                Storage::disk('public')->delete($user->signature_image);
            }
            $validated['signature_image'] = $request->file('signature_image')->store('ttd', 'public');
        }

        $user->update($validated);

        // Jika nama dokter diubah di Manajemen Pengguna, update semua data Jadwal yang memakai nama lama
        if ($oldName !== $user->name) {
            \App\Models\Jadwal::where('nama_dokter', $oldName)->update(['nama_dokter' => $user->name]);
        }

        $user->penugasan_dokter = $request->input('penugasan_dokter', []);
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if (!in_array($user->role, ['admin', 'petugas'])) {
            abort(404, 'User tidak ditemukan.');
        }

        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->where('id', '!=', $user->id)->count();
            if ($adminCount === 0) {
                return back()->with('error', 'Tidak dapat menghapus satu-satunya administrator yang tersisa.');
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
