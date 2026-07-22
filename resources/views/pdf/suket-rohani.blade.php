<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Kesehatan Jiwa - {{ $pendaftaran->nama_lengkap }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            line-height: 1.5;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: bold;
        }

        .mb-2 {
            margin-bottom: 10px;
        }

        .mb-4 {
            margin-bottom: 20px;
        }

        .title {
            font-size: 16px;
            text-decoration: underline;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .subtitle {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .content-table td {
            padding: 4px;
            vertical-align: top;
        }

        .content-table td:first-child {
            width: 30%;
        }

        .content-table td:nth-child(2) {
            width: 3%;
            text-align: center;
        }

        .result-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .result-table th,
        .result-table td {
            border: 1px solid #000;
            padding: 6px;
        }

        .result-table th {
            background-color: #f0f0f0;
            text-align: left;
        }
    </style>
</head>

<body>

    @include('pdf.partials.kop')

    <div class="text-center mb-4">
        <div class="title">SURAT KETERANGAN KESEHATAN JIWA (ROHANI)</div>
        <div class="subtitle">Nomor:
            {{ $pendaftaran->nomor_surat ?? '440/RSUD/' . str_pad($pendaftaran->id, 4, '0', STR_PAD_LEFT) . '/' . date('Y') }}
        </div>
    </div>

    <p style="text-align: justify; text-indent: 30px;">
        Yang bertanda tangan di bawah ini, Dokter Pemeriksa pada RSUD Andi Makkasau Parepare, menerangkan bahwa telah
        melakukan pemeriksaan kesehatan jiwa (psikiatrik dan psikometrik) terhadap:
    </p>

    <table class="content-table mb-4">
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td class="font-bold">{{ $pendaftaran->nama_lengkap }}</td>
        </tr>
        <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $pendaftaran->tempat_lahir }},
                {{ $pendaftaran->tanggal_lahir ? $pendaftaran->tanggal_lahir->format('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>{{ $pendaftaran->jenis_kelamin_label }}</td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td>:</td>
            <td>{{ $pendaftaran->pekerjaan }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $pendaftaran->alamat }}, Kel. {{ $pendaftaran->kelurahan }}, Kec. {{ $pendaftaran->kecamatan }},
                {{ $pendaftaran->kabupaten_kota }}</td>
        </tr>
    </table>

    <p style="text-align: justify;">
        Berdasarkan hasil pemeriksaan yang dilakukan pada tanggal
        {{ $pendaftaran->tanggal_pemeriksaan ? $pendaftaran->tanggal_pemeriksaan->format('d F Y') : date('d F Y') }},
        didapatkan hasil sebagai berikut:
    </p>

    <table class="result-table">
        <tr>
            <th colspan="2" class="text-center">HASIL PEMERIKSAAN PSIKIATRIK</th>
        </tr>
        <tr>
            <td style="width: 30%;">Psikopatologi</td>
            <td>{{ $suket->psikopatologi ? ucfirst($suket->psikopatologi) : 'Dalam Batas Normal / Tidak Ditemukan Kelainan' }}
            </td>
        </tr>
        <tr>
            <td>Kepribadian</td>
            <td>{{ $suket->kepribadian ? ucfirst($suket->kepribadian) : 'Sesuai Profil Big Five' }}</td>
        </tr>
        <tr>
            <td>Kecerdasan</td>
            <td>{{ $suket->kecerdasan ? ucfirst($suket->kecerdasan) : 'Rata-rata (Normal)' }}</td>
        </tr>
        <tr>
            <td>Fungsi Eksekutif</td>
            <td>{{ $suket->fungsi_eksekutif ? ucfirst($suket->fungsi_eksekutif) : 'Baik' }}</td>
        </tr>
    </table>

    @if (isset($bigFive))
        <table class="result-table">
            <tr>
                <th colspan="2" class="text-center">PROFIL KEPRIBADIAN (BFI-44)</th>
            </tr>
            <tr>
                <td style="width: 30%;">Extraversion</td>
                <td>Tingkat: <strong>{{ $bigFive->extraversion_level }}</strong> (Skor:
                    {{ $bigFive->extraversion_avg }})</td>
            </tr>
            <tr>
                <td>Agreeableness</td>
                <td>Tingkat: <strong>{{ $bigFive->agreeableness_level }}</strong> (Skor:
                    {{ $bigFive->agreeableness_avg }})</td>
            </tr>
            <tr>
                <td>Conscientiousness</td>
                <td>Tingkat: <strong>{{ $bigFive->conscientiousness_level }}</strong> (Skor:
                    {{ $bigFive->conscientiousness_avg }})</td>
            </tr>
            <tr>
                <td>Neuroticism</td>
                <td>Tingkat: <strong>{{ $bigFive->neuroticism_level }}</strong> (Skor:
                    {{ $bigFive->neuroticism_avg }})</td>
            </tr>
            <tr>
                <td>Openness</td>
                <td>Tingkat: <strong>{{ $bigFive->openness_level }}</strong> (Skor: {{ $bigFive->openness_avg }})</td>
            </tr>
        </table>
    @else
        <p style="font-style: italic; color: #555;">Catatan: Profil kepribadian Big Five belum dilengkapi.</p>
    @endif

    <div class="mb-4" style="border: 1px solid #000; padding: 10px; font-size: 14px; text-align: center;">
        KESIMPULAN:
        <strong>{{ strtoupper($suket->status_hasil === 'sehat_jiwa' ? 'Sehat Secara Rohani / Jiwa' : 'Ditemukan Indikasi Gangguan') }}</strong>
    </div>

    <p style="text-align: justify; text-indent: 30px;">
        Surat keterangan ini diberikan untuk keperluan: <strong>{{ $pendaftaran->keperluan }}</strong>.
    </p>
    <p style="text-align: justify;">
        Demikian surat keterangan ini dibuat dengan sesungguhnya untuk dapat dipergunakan sebagaimana mestinya.
    </p>

    @include('pdf.partials.ttd-qr')

</body>

</html>
