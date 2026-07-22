<x-admin-layout>
    <x-slot name="title">Manajemen Soal Psikotes</x-slot>
    <x-slot name="header">Manajemen Soal Psikotes (BFI)</x-slot>

    <div style="background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">

        {{-- Header & Aksi --}}
        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="margin: 0; font-size: 18px; color: #1f2937;">Daftar Pertanyaan Psikotes</h3>
                <p style="margin: 4px 0 0; font-size: 14px; color: #6b7280;">Mengelola pertanyaan tes kepribadian Big
                    Five Inventory.</p>
            </div>

            <div style="display: flex; gap: 10px;">
                <button onclick="openModal()" class="btn-primary" style="display: flex; align-items: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 5l0 14" />
                        <path d="M5 12l14 0" />
                    </svg>
                    Tambah Soal
                </button>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <div style="background: #f8fafc; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem;">
            <form action="{{ route('admin.psikotes-soal.index') }}" method="GET"
                style="display: flex; gap: 15px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <input type="text" name="keyword" value="{{ request('keyword') }}"
                        placeholder="Cari pernyataan..." class="form-control" style="width: 100%;">
                </div>
                <div style="width: 200px;">
                    <select name="dimensi" class="form-control">
                        <option value="semua">Semua Dimensi</option>
                        <option value="Extraversion" {{ request('dimensi') == 'Extraversion' ? 'selected' : '' }}>
                            Extraversion</option>
                        <option value="Agreeableness" {{ request('dimensi') == 'Agreeableness' ? 'selected' : '' }}>
                            Agreeableness</option>
                        <option value="Conscientiousness"
                            {{ request('dimensi') == 'Conscientiousness' ? 'selected' : '' }}>Conscientiousness</option>
                        <option value="Neuroticism" {{ request('dimensi') == 'Neuroticism' ? 'selected' : '' }}>
                            Neuroticism</option>
                        <option value="Openness" {{ request('dimensi') == 'Openness' ? 'selected' : '' }}>Openness
                        </option>
                    </select>
                </div>
                <button type="submit" class="btn-secondary" style="padding: 0 20px;">Filter</button>
                @if (request('keyword') || request('dimensi'))
                    <a href="{{ route('admin.psikotes-soal.index') }}" class="btn-danger"
                        style="display: flex; align-items: center; text-decoration: none;">Reset</a>
                @endif
            </form>
        </div>

        {{-- Tabel Data --}}
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="background: #f3f4f6; text-align: left;">
                        <th
                            style="padding: 12px 16px; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb; width: 60px;">
                            No</th>
                        <th
                            style="padding: 12px 16px; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb;">
                            Pernyataan</th>
                        <th
                            style="padding: 12px 16px; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb; width: 150px;">
                            Dimensi</th>
                        <th
                            style="padding: 12px 16px; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb; width: 100px;">
                            Scoring</th>
                        <th
                            style="padding: 12px 16px; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb; width: 100px;">
                            Status</th>
                        <th
                            style="padding: 12px 16px; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb; width: 120px;">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $q)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 12px 16px;">{{ $q->nomor }}</td>
                            <td style="padding: 12px 16px; color: #111827;">{{ $q->pernyataan }}</td>
                            <td style="padding: 12px 16px;">
                                <span
                                    style="background: #e0f2fe; color: #0369a1; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                    {{ $q->dimensi }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;">
                                @if ($q->is_reverse)
                                    <span style="color: #ea580c; font-weight: 600; font-size: 12px;">🔄 Reverse</span>
                                @else
                                    <span style="color: #16a34a; font-weight: 600; font-size: 12px;">✅ Normal</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px;">
                                @if ($q->is_active)
                                    <span style="color: #16a34a; font-size: 12px;">Aktif</span>
                                @else
                                    <span style="color: #dc2626; font-size: 12px;">Nonaktif</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px;">
                                <div style="display: flex; gap: 8px;">
                                    <button type="button"
                                        onclick="editModal({{ $q->id }}, '{{ $q->nomor }}', '{{ addslashes($q->pernyataan) }}', '{{ $q->dimensi }}', {{ $q->is_reverse ? 'true' : 'false' }}, {{ $q->is_active ? 'true' : 'false' }})"
                                        class="btn-secondary" style="padding: 6px; border-radius: 6px;" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                            <path d="M13.5 6.5l4 4" />
                                        </svg>
                                    </button>

                                    <form action="{{ route('admin.psikotes-soal.destroy', $q->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger"
                                            style="padding: 6px; border-radius: 6px; background: white; color: #dc2626; border: 1px solid #fca5a5;"
                                            title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4 7l16 0" />
                                                <path d="M10 11l0 6" />
                                                <path d="M14 11l0 6" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 2rem; text-align: center; color: #6b7280;">
                                Tidak ada data soal ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $questions->links() }}
        </div>
    </div>

    {{-- Modal Tambah / Edit --}}
    <div id="modal-form"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div
            style="background: white; width: 90%; max-width: 600px; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
            <div
                style="padding: 16px 24px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
                <h3 id="modal-title" style="margin: 0; font-size: 18px; color: #1f2937; font-weight: 700;">Tambah Soal
                    Psikotes</h3>
                <button type="button" onclick="closeModal()"
                    style="background: none; border: none; font-size: 20px; cursor: pointer; color: #9ca3af;">&times;</button>
            </div>

            <form id="soal-form" method="POST" action="{{ route('admin.psikotes-soal.store') }}">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <div style="padding: 24px;">
                    <div style="margin-bottom: 15px;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Nomor
                            Urut <span style="color: red;">*</span></label>
                        <input type="number" name="nomor" id="input-nomor" class="form-control" required>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Pernyataan
                            <span style="color: red;">*</span></label>
                        <textarea name="pernyataan" id="input-pernyataan" class="form-control" rows="3" required></textarea>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Dimensi
                            <span style="color: red;">*</span></label>
                        <select name="dimensi" id="input-dimensi" class="form-control" required>
                            <option value="Extraversion">Extraversion</option>
                            <option value="Agreeableness">Agreeableness</option>
                            <option value="Conscientiousness">Conscientiousness</option>
                            <option value="Neuroticism">Neuroticism</option>
                            <option value="Openness">Openness</option>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="margin-bottom: 15px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="is_reverse" id="input-reverse" value="1"
                                    style="width: 16px; height: 16px;">
                                <span style="font-size: 14px; font-weight: 600; color: #374151;">Reverse Scoring</span>
                            </label>
                            <div style="font-size: 11px; color: #6b7280; margin-top: 4px;">Centang jika pernyataan
                                bernilai negatif.</div>
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="is_active" id="input-active" value="1" checked
                                    style="width: 16px; height: 16px;">
                                <span style="font-size: 14px; font-weight: 600; color: #374151;">Status Aktif</span>
                            </label>
                            <div style="font-size: 11px; color: #6b7280; margin-top: 4px;">Centang agar soal
                                ditampilkan.</div>
                        </div>
                    </div>
                </div>

                <div
                    style="padding: 16px 24px; border-top: 1px solid #e5e7eb; background: #f9fafb; display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="closeModal()" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>

    @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                openModal();
            });
        </script>
    @endif

    <script>
        const modal = document.getElementById('modal-form');
        const form = document.getElementById('soal-form');
        const methodInput = document.getElementById('form-method');
        const title = document.getElementById('modal-title');

        function openModal() {
            modal.style.display = 'flex';
            form.action = "{{ route('admin.psikotes-soal.store') }}";
            methodInput.value = 'POST';
            title.textContent = 'Tambah Soal Psikotes';

            if (!@json($errors->any())) {
                form.reset();
                document.getElementById('input-active').checked = true;
            }
        }

        function editModal(id, nomor, pernyataan, dimensi, isReverse, isActive) {
            modal.style.display = 'flex';
            form.action = "/admin/psikotes-soal/" + id;
            methodInput.value = 'PUT';
            title.textContent = 'Edit Soal Psikotes';

            document.getElementById('input-nomor').value = nomor;
            document.getElementById('input-pernyataan').value = pernyataan;
            document.getElementById('input-dimensi').value = dimensi;
            document.getElementById('input-reverse').checked = isReverse;
            document.getElementById('input-active').checked = isActive;
        }

        function closeModal() {
            modal.style.display = 'none';
        }

        // Tutup modal jika klik di luar
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</x-admin-layout>
