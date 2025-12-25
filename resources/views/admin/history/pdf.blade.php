<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Pemeriksaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .logo {
            height: 60px;
        }

        .info-kanan {
            text-align: right;
            font-size: 11px;
            line-height: 1.4;
        }

        h1 {
            font-size: 18px;
            text-align: center;
            margin-bottom: 5px;
        }

        h2 {
            font-size: 13px;
            text-align: center;
            margin: 0;
        }

        h3 {
            font-size: 11px;
            text-align: center;
            margin: 0 0 10px 0;
        }

        .date-range {
            font-size: 10px;
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 11px;
        }

        .ttd {
            margin-top: 60px;
            text-align: right;
            font-size: 11px;
        }

        .ttd div {
            border-top: 1px solid #000;
            display: inline-block;
            padding-top: 3px;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <img src="{{ public_path('img/logo_ahm.png') }}" class="logo" alt="Logo">
        <div class="info-kanan">
            <strong>PT. Astra Honda Motor Plant 3 Cikarang</strong><br>
            Formulir Checksheet AM<br>
            Dicetak: {{ now()->format('d F Y') }}
        </div>
    </div>

    {{-- Judul --}}
    <h1>Checksheet Autonomous Maintenance (Riwayat Pemeriksaan)</h1>
    <h2>Riwayat Pemeriksaan Harian Mesin</h2>

    <div class="date-range">
        Periode:
        {{ $start ? \Carbon\Carbon::parse($start)->format('d M Y') : '-' }}
        s/d
        {{ $end ? \Carbon\Carbon::parse($end)->format('d M Y') : '-' }}
    </div>

    {{-- Tabel --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Mesin</th>
                <th>Lokasi</th>
                <th>Operator</th>
                <th>Teknisi</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggalInput)->format('d-m-Y H:i') }}</td>
                    <td>{{ optional($p->mesin)->namaMesin ?? '-' }}</td>
                    <td>{{ optional($p->mesin->lokasiMesin)->namaLokasi ?? '-' }}</td>
                    <td>{{ optional($p->operator)->name ?? '-' }}</td>
                    <td>{{ optional($p->teknisi)->name ?? '-' }}</td>
                    <td>{{ $p->statusVerifikasi ?? '-' }}</td>
                    <td>{{ $p->catatan_teknisi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data pemeriksaan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        Dicetak oleh sistem AM | {{ now()->format('d M Y, H:i') }}
    </div>

    <div class="ttd">
        <div>Admin Maintenance</div>
    </div>

</body>
</html>
