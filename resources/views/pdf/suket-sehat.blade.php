<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Berbadan Sehat - {{ $pendaftaran->nama_lengkap }}</title>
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
    </style>
</head>

<body>

    @include('pdf.partials.kop')

    <div class="text-center mb-4">
        <div class="title">SURAT KETERANGAN BERBADAN SEHAT</div>
        <div class="subtitle">Nomor: {{ $pendaftaran->nomor_surat ?? '................................' }}</div>
    </div>

    <p style="text-align: justify; text-indent: 30px;">
        Yang bertanda tangan di bawah ini, Dokter Pemeriksa pada RSUD Andi Makkasau Parepare, menerangkan bahwa telah
        melakukan pemeriksaan kesehatan terhadap:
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
        Berdasarkan hasil pemeriksaan fisik yang dilakukan pada tanggal
        {{ $pendaftaran->tanggal_pemeriksaan->format('d F Y') }}, didapatkan hasil sebagai berikut:
    </p>

    <table class="content-table mb-4" style="margin-left: 20px;">
        <tr>
            <td>Tinggi Badan</td>
            <td>:</td>
            <td>{{ $suket->tinggi_badan }} cm</td>
        </tr>
        <tr>
            <td>Berat Badan</td>
            <td>:</td>
            <td>{{ $suket->berat_badan }} kg</td>
        </tr>
        <tr>
            <td>Tekanan Darah</td>
            <td>:</td>
            <td>{{ $suket->tekanan_darah }} mmHg</td>
        </tr>
        <tr>
            <td>Suhu Tubuh</td>
            <td>:</td>
            <td>{{ $suket->suhu }} &deg;C</td>
        </tr>
        <tr>
            <td>Nadi</td>
            <td>:</td>
            <td>{{ $suket->nadi }} x/menit</td>
        </tr>
    </table>

    <div class="mb-4" style="border: 1px solid #000; padding: 10px; font-size: 14px; text-align: center;">
        KESIMPULAN:
        <strong>{{ strtoupper($suket->status_hasil === 'sehat' ? 'Berbadan Sehat' : 'Tidak Sehat') }}</strong>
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
