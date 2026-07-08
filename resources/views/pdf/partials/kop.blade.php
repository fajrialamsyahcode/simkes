<table style="width: 100%; border-bottom: 3px solid black; margin-bottom: 20px; padding-bottom: 10px;">
    <tr>
        <td style="width: 15%; text-align: center;">
            @php $logoPath = public_path('images/logo.jpg'); @endphp
            @if (file_exists($logoPath))
                <img src="{{ $logoPath }}" alt="Logo" style="width: 70px; height: 70px; object-fit: contain;">
            @else
                <div
                    style="width: 70px; height: 70px; background: #EEE; border-radius: 50%; border: 1px solid #CCC; margin: 0 auto; line-height: 70px; font-size: 10px; color: #666;">
                    LOGO</div>
            @endif
        </td>
        <td style="width: 85%; text-align: center;">
            <div style="font-size: 16px; font-weight: bold; text-transform: uppercase;">PEMERINTAH PROVINSI SULAWESI
                SELATAN</div>
            <div style="font-size: 18px; font-weight: bold; text-transform: uppercase;">DINAS KESEHATAN</div>
            <div style="font-size: 22px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px;">RSUD ANDI
                MAKKASAU</div>
            <div style="font-size: 11px;">Jl. Nurussamawati No.9, Bumi Harapan, Kec. Bacukiki Bar., Kota Parepare,
                Sulawesi Selatan 91122</div>
            <div style="font-size: 11px;">Telepon: (0421) 21823 | Email: rsudandimakkasau@gmail.com</div>
        </td>
    </tr>
</table>
