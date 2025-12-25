<table>
    {{-- Judul --}}
    <tr>
        <td colspan="8" style="font-weight: bold; font-size: 16px; text-align: center;">
            Checksheet Autonomous Maintenance (Laporan Kerusakan)
        </td>
    </tr>

    {{-- Periode --}}
    <tr>
        <td colspan="8" style="text-align: center;">
            Periode: {{ $start ? \Carbon\Carbon::parse($start)->format('d M Y') : '-' }}
            s/d {{ $end ? \Carbon\Carbon::parse($end)->format('d M Y') : '-' }}
        </td>
    </tr>

    {{-- Nama Mesin dan Lokasi (dari data pertama jika ada) --}}
    @php
        $first = $data->first();
        $mesin = optional($first?->mesin);
        $lokasi = optional($mesin?->lokasiMesin);
    @endphp
    <tr><td colspan="8"><strong>Nama Mesin:</strong> {{ $mesin->namaMesin ?? '-' }}</td></tr>
    <tr><td colspan="8"><strong>Nama Lokasi:</strong> {{ $lokasi->namaLokasi ?? '-' }}</td></tr>
    <tr></tr>

    {{-- Header Tabel --}}
    <tr style="background-color: #f2f2f2; font-weight: bold;">
        <td>No</td>
        <td>Tanggal</td>
        <td>Deskripsi Kerusakan</td>
        <td>Status</td>
        <td>Mesin</td>
        <td>Lokasi</td>
        <td>Teknisi</td>
        <td>Engineer</td>
    </tr>

    {{-- Isi Data --}}
    @forelse ($data as $index => $laporan)
        @if (!$laporan || !$laporan->mesin)
            @continue
        @endif

        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($laporan->tanggalLaporan)->format('d-m-Y H:i') }}</td>
            <td>{{ $laporan->deskripsiKerusakan ?? '-' }}</td>
            <td>{{ $laporan->statusLaporan ?? '-' }}</td>
            <td>{{ optional($laporan->mesin)->namaMesin ?? '-' }}</td>
            <td>{{ optional(optional($laporan->mesin)->lokasiMesin)->namaLokasi ?? '-' }}</td>
            <td>{{ optional($laporan->pelapor)->name ?? '-' }}</td>
            <td>{{ optional($laporan->maintenanceEngineer)->name ?? '-' }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="8" style="text-align: center;">Tidak ada data tersedia.</td>
        </tr>
    @endforelse
</table>
