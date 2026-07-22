<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Bebas Narkoba - {{ $pendaftaran->nama_lengkap }}</title>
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
            text-align: center;
        }
    </style>
</head>

<body>

    @include('pdf.partials.kop')

    <div class="text-center mb-4">
        <div class="title">SURAT KETERANGAN HASIL PEMERIKSAAN NARKOTIKA</div>
        <div class="subtitle">Nomor: {{ $pendaftaran->nomor_surat ?? '................................' }}</div>
    </div>

    <p style="text-align: justify; text-indent: 30px;">
        Yang bertanda tangan di bawah ini, Dokter Pemeriksa pada RSUD Andi Makkasau Parepare, menerangkan bahwa telah
        melakukan pemeriksaan zat / obat terlarang terhadap:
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
            <td>{{ $pendaftaran->tempat_lahir }}, {{ $pendaftaran->tanggal_lahir->format('d F Y') }}</td>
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
        Berdasarkan pemeriksaan Rapid Test spesimen urin yang dilakukan pada tanggal
        {{ $pendaftaran->tanggal_pemeriksaan->format('d F Y') }} dengan {{ $suket->parameter }} Parameter, didapatkan
        hasil sebagai berikut:
    </p>

    <table class="result-table">
        <tr>
            <th style="width: 10%;">No</th>
            <th style="width: 60%;">Jenis Parameter Zat</th>
            <th style="width: 30%;">Hasil</th>
        </tr>
        @php $no = 1; @endphp
        @foreach ($zatList as $key => $label)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $label }}</td>
                <td class="text-center font-bold">
                    {{ $suket->$key ? strtoupper($suket->$key) : '–' }}
                </td>
            </tr>
        @endforeach
    </table>

    <div class="mb-4" style="border: 1px solid #000; padding: 10px; font-size: 14px; text-align: center;">
        KESIMPULAN:
        <strong>{{ strtoupper($suket->status_hasil === 'bebas_napza' ? 'Tidak Ditemukan Indikasi Penggunaan Narkotika (Negatif)' : 'Ditemukan Indikasi Penggunaan Narkotika (Positif)') }}</strong>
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
