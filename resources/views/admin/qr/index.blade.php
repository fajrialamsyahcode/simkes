<x-admin-layout>
    <x-slot name="title">{{ $title }}</x-slot>
    <x-slot name="subtitle">{{ $subtitle }}</x-slot>

    <div class="card" style="max-width: 600px; margin: 0 auto; text-align: center; padding: 2.5rem 2rem;">
        <div style="font-size: 40px; margin-bottom: 1rem;">📱</div>
        <h2 style="font-size: 20px; font-weight: 700; color: #1A1A1A; margin: 0 0 8px;">Buat Sesi Pendaftaran Baru</h2>
        <p style="font-size: 14px; color: #5C5C5C; margin: 0 0 2rem; line-height: 1.6;">
            Pilih jenis layanan di bawah ini untuk membuat QR Code pendaftaran unik bagi pasien.
        </p>

        <form action="{{ route('admin.qr.generate') }}" method="POST">
            @csrf
            <div style="display: grid; gap: 1rem; text-align: left; margin-bottom: 2rem;">

                <label class="parameter-card" style="display: flex; align-items: center; gap: 12px; padding: 16px;">
                    <input type="radio" name="jenis_layanan" value="sehat_jasmani" required style="width: 18px; height: 18px;">
                    <div>
                        <div style="font-size: 15px; font-weight: 700; color: #1A1A1A;">Kesehatan Jasmani</div>
                        <div style="font-size: 12px; color: #5C5C5C;">Surat Berbadan Sehat (Pemeriksaan Fisik)</div>
                    </div>
                </label>

                <label class="parameter-card" style="display: flex; align-items: center; gap: 12px; padding: 16px;">
                    <input type="radio" name="jenis_layanan" value="sehat_rohani" style="width: 18px; height: 18px;">
                    <div>
                        <div style="font-size: 15px; font-weight: 700; color: #1A1A1A;">Kesehatan Jiwa (Rohani)</div>
                        <div style="font-size: 12px; color: #5C5C5C;">Pemeriksaan Psikiatrik & Kepribadian</div>
                    </div>
                </label>

                <label class="parameter-card" style="display: flex; align-items: center; gap: 12px; padding: 16px;">
                    <input type="radio" name="jenis_layanan" value="bebas_napza" style="width: 18px; height: 18px;">
                    <div>
                        <div style="font-size: 15px; font-weight: 700; color: #1A1A1A;">Bebas NAPZA</div>
                        <div style="font-size: 12px; color: #5C5C5C;">Tes Urine Narkoba (3 / 6 Parameter)</div>
                    </div>
                </label>

            </div>

            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; font-size: 16px; padding: 12px;">
                Generate QR Code →
            </button>
        </form>
    </div>

    <style>
        .parameter-card {
            border: 2px solid #E0E0E0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .parameter-card:has(input:checked) {
            border-color: #F47920;
            background: #FFF3E8;
        }
        .parameter-card input[type="radio"] { accent-color: #F47920; }
    </style>

</x-admin-layout>
