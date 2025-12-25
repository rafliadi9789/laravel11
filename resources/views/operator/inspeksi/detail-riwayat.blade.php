<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Riwayat Inspeksi' }}</x-slot>

<div class="mb-6">
    @php
        $userRole = Auth::user()->role;
        $kembaliRoute = route('home'); // Default fallback
        $kembaliText = 'Kembali';

        if ($userRole == 'Operator') {
            $kembaliRoute = route('operator.inspeksi.riwayatSaya');
            $kembaliText = 'Kembali ke Riwayat Saya';
        } elseif ($userRole == 'Teknisi') {
            $kembaliRoute = route('teknisi.verifikasi.riwayatSaya');
            $kembaliText = 'Kembali ke Riwayat Verifikasi';
        } elseif ($userRole == 'MaintenanceEngineer') {
            // Jika ME melihat detail PemeriksaanHarian ini, kemungkinan besar melalui LaporanKerusakan.
            // Idealnya kembali ke detail LaporanKerusakan atau daftar LaporanKerusakan.
            if ($pemeriksaan && $pemeriksaan->laporanKerusakan) {
                $kembaliRoute = route('me.laporanKerusakan.show', $pemeriksaan->laporanKerusakan->laporanID);
                $kembaliText = 'Kembali ke Detail Laporan Kerusakan';
            } else {
                // Fallback jika tidak ada laporan kerusakan terkait, arahkan ke daftar umum ME
                $kembaliRoute = route('me.laporanKerusakan.list'); // Asumsi default ke kategori 'baru' atau sesuai kebutuhan
                $kembaliText = 'Kembali ke Daftar Laporan';
            }
        }
    @endphp
    <a href="{{ $kembaliRoute }}"
       class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-colors duration-150">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
        </svg>
        {{ $kembaliText }}
    </a>
</div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        {{-- BAGIAN INFORMASI RINGKAS --}}
        <div class="mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">Detail Inspeksi</h2>
            <div class="mt-2 text-sm text-gray-600 dark:text-gray-400 md:flex md:space-x-6">
                {{-- Kolom Kiri --}}
                <div class="md:w-1/2 space-y-1 mb-4 md:mb-0">
                    <p>
                        <strong class="font-semibold text-gray-700 dark:text-gray-300">Mesin:</strong> 
                        {{ $pemeriksaan->mesin->namaMesin ?? 'N/A' }} ({{ $pemeriksaan->mesin->kodeMesin ?? 'N/A' }})
                    </p>
                    <p>
                        <strong class="font-semibold text-gray-700 dark:text-gray-300">Lokasi:</strong> 
                        {{ $pemeriksaan->mesin->lokasiMesin->namaLokasi ?? 'N/A' }}
                    </p>
                    <p>
                        <strong class="font-semibold text-gray-700 dark:text-gray-300">Operator:</strong> 
                        {{ $pemeriksaan->operator->name ?? 'N/A' }}
                    </p>
                </div>

                {{-- Kolom Kanan --}}
                <div class="md:w-1/2 space-y-1">
                    <p>
                        <strong class="font-semibold text-gray-700 dark:text-gray-300">Tanggal Input:</strong> 
                        {{ \Carbon\Carbon::parse($pemeriksaan->tanggalInput)->isoFormat('dddd, D MMMM YYYY, HH:mm') }}
                    </p>
                    <div class="flex items-center py-1">
                        <strong class="font-semibold text-gray-700 dark:text-gray-300 mr-2">Status Verifikasi:</strong> 
                        {{-- === BLOK STATUS YANG DIPERBAIKI === --}}
                        @if(in_array($pemeriksaan->statusVerifikasi, ['Normal', 'Diverifikasi Normal', 'Ditemukan Normal', 'Diperbaiki Teknisi - Normal']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100">
                                {{ $pemeriksaan->statusVerifikasi }}
                            </span>
                        @elseif(in_array($pemeriksaan->statusVerifikasi, ['Rusak-DilaporkanME', 'Eskalasi Rusak ke ME', 'Diverifikasi Rusak']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100">
                                {{ $pemeriksaan->statusVerifikasi }}
                            </span>
                        @elseif(in_array($pemeriksaan->statusVerifikasi, ['BelumDiverifikasi', 'Eskalasi Tidak Normal ke ME', 'Diverifikasi Tidak Normal']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100">
                                {{ $pemeriksaan->statusVerifikasi }}
                            </span>
                        @else 
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">
                                {{ $pemeriksaan->statusVerifikasi }}
                            </span>
                        @endif
                        {{-- === AKHIR BLOK STATUS YANG DIPERBAIKI === --}}
                    </div>
                    @if($pemeriksaan->laporanKerusakan)
                        <div class="flex items-center py-1">
                            <strong class="font-semibold text-gray-700 dark:text-gray-300 mr-2">Status Laporan ME:</strong>
                            {{-- Logika badge warna untuk $pemeriksaan->laporanKerusakan->statusLaporan (sama seperti di atas) --}}
                            @if($pemeriksaan->laporanKerusakan->statusLaporan == 'Baru')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-100">{{ $pemeriksaan->laporanKerusakan->statusLaporan }}</span>
                                {{-- ... kondisi lain ... --}}
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">{{ $pemeriksaan->laporanKerusakan->statusLaporan }}</span>
                            @endif
                        </div>
                    @endif
                    @if($pemeriksaan->teknisiID && $pemeriksaan->tanggalVerifikasi)
                        <p class="mt-1">
                            <strong class="font-semibold text-gray-700 dark:text-gray-300">Diverifikasi oleh:</strong> 
                            {{ $pemeriksaan->teknisi->name ?? 'N/A' }} 
                            <span class="text-xs text-gray-500 dark:text-gray-400">({{ \Carbon\Carbon::parse($pemeriksaan->tanggalVerifikasi)->isoFormat('D MMM YY, HH:mm') }})</span>
                        </p>
                    @endif
                    @if($pemeriksaan->laporanKerusakan && $pemeriksaan->laporanKerusakan->jadwalPerbaikans->isNotEmpty())
                    @php
                            $jadwalAktif = $pemeriksaan->laporanKerusakan->jadwalPerbaikans->sortByDesc('created_at')->first();
                    @endphp
                    <hr class="my-2 dark:border-gray-600">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-2">Info Penjadwalan ME:</h4>
                                <p class="text-gray-900 dark:text-white">
                                    Status Pengerjaan: 
                                    <span class="font-semibold 
                                        @if($jadwalAktif->statusPengerjaanME == 'Dijadwalkan') text-blue-600 dark:text-blue-400
                                        @elseif($jadwalAktif->statusPengerjaanME == 'SedangDikerjakan') text-yellow-600 dark:text-yellow-400
                                        @elseif($jadwalAktif->statusPengerjaanME == 'SelesaiOlehME') text-green-600 dark:text-green-400
                                        @else text-gray-600 dark:text-gray-300 @endif">
                                        {{ $jadwalAktif->statusPengerjaanME }}
                                    </span>
                                </p>
                                <p class="text-gray-900 dark:text-white">Dijadwalkan Mulai: {{ \Carbon\Carbon::parse($jadwalAktif->tanggalJadwalMulai)->isoFormat('dddd, D MMMM YYYY, HH:mm') }}</p>
                                <p class="text-gray-900 dark:text-white">Target Selesai: {{ \Carbon\Carbon::parse($jadwalAktif->tanggalJadwalSelesaiTarget)->isoFormat('dddd, D MMMM YYYY, HH:mm') }}</p>
                                @if($jadwalAktif->personelLapangan)
                                    <p class="text-gray-900 dark:text-white">Personel: {{ $jadwalAktif->personelLapangan }}</p>
                                @endif
                            </div>
                        @elseif($pemeriksaan->laporanKerusakan)
                            <hr class="my-2 dark:border-gray-600">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-2">Status Laporan ME:</h4>
                                <p class="font-semibold 
                                    @if($pemeriksaan->laporanKerusakan->statusLaporan == 'Baru') text-blue-600 dark:text-blue-400
                                    @elseif(Str::contains(strtolower($pemeriksaan->laporanKerusakan->statusLaporan), ['tunggu', 'proses', 'dijadwalkan', 'ditinjau'])) text-yellow-600 dark:text-yellow-400
                                    @elseif(Str::contains(strtolower($pemeriksaan->laporanKerusakan->statusLaporan), 'selesai')) text-green-600 dark:text-green-400
                                    @else text-gray-600 dark:text-gray-300 @endif">
                                    {{ $pemeriksaan->laporanKerusakan->statusLaporan }}
                                </p>
                            </div>
                        @endif   
                     @if($pemeriksaan->catatan_teknisi)
                        <p class="mt-1">
                            <strong class="font-semibold text-gray-700 dark:text-gray-300">Catatan Teknisi:</strong> 
                            {{ $pemeriksaan->catatan_teknisi }} 
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- BAGIAN TABEL DETAIL ITEM CHECKLIST --}}
        <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Detail Item Checklist:</h3>
        @if($pemeriksaan->detailPemeriksaanHarians->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border border-gray-200 dark:border-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Item Pemeriksaan</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Standar</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kondisi Dilaporkan</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Catatan Operator</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($pemeriksaan->detailPemeriksaanHarians as $index => $detail)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $detail->itemChecklistTemplate->urutanTampil ?? ($index + 1) }}</td>
                                <td class="px-4 py-4 whitespace-normal text-sm font-medium text-gray-900 dark:text-white">{{ $detail->itemChecklistTemplate->namaItemPemeriksaan ?? 'N/A' }}</td>
                                <td class="px-4 py-4 whitespace-normal text-sm text-gray-500 dark:text-gray-400">{{ $detail->itemChecklistTemplate->standarAcuan ?? 'N/A' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-center font-semibold
                                    @if($detail->kondisiDilaporkan == 'OK') text-green-600 dark:text-green-400
                                    @elseif($detail->kondisiDilaporkan == 'NG') text-red-600 dark:text-red-400
                                    @else text-gray-700 dark:text-gray-300
                                    @endif">
                                    {{ $detail->kondisiDilaporkan }}
                                </td>
                                <td class="px-4 py-4 whitespace-normal text-sm text-gray-500 dark:text-gray-400">{{ $detail->catatan ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-gray-500 dark:text-gray-400">Tidak ada detail item checklist untuk pemeriksaan ini.</p>
        @endif
    </div>
</x-layout>