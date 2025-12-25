<table>
    <tr>
        <td colspan="8" style="text-align: center; font-weight: bold; font-size: 16px;">
            Laporan Pemeriksaan Harian Mesin
        </td>
    </tr>
    <tr>
        <td colspan="8" style="text-align: center;">
            Periode: {{ $start ?? '-' }} s/d {{ $end ?? '-' }}
        </td>
    </tr>

    <tr style="background-color: #f0f0f0; font-weight: bold;">
        <td>No</td>
        <td>Tanggal</td>
        <td>Mesin</td>
        <td>Lokasi</td>
        <td>Operator</td>
        <td>Teknisi</td>
        <td>Status</td>
        <td>Catatan</td>
    </tr>

    @foreach($data as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggalInput)->format('d-m-Y H:i') }}</td>
            <td>{{ optional($item->mesin)->namaMesin ?? '-' }}</td>
            <td>{{ optional(optional($item->mesin)->lokasiMesin)->namaLokasi ?? '-' }}</td>
            <td>{{ optional($item->operator)->name ?? '-' }}</td>
            <td>{{ optional($item->teknisi)->name ?? '-' }}</td>
            <td>{{ $item->statusVerifikasi ?? '-' }}</td>
            <td>{{ $item->catatan_teknisi ?? '-' }}</td> {{-- pastikan field ini ada --}}
        </tr>
    @endforeach
</table>
