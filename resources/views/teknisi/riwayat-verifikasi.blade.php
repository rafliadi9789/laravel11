<x-layout>
    <x-slot:title>{{ $title ?? 'Riwayat Verifikasi Saya' }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('teknisi.tugas.verifikasi') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Tugas Verifikasi
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            {{ $title ?? 'Riwayat Verifikasi Saya' }}
        </h2>

        @if($daftarRiwayat->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tgl Verifikasi</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Mesin</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Operator Pelapor</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status Verifikasi Anda</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tindak Lanjut ME</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($daftarRiwayat as $riwayat)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ $riwayat->tanggalVerifikasi ? \Carbon\Carbon::parse($riwayat->tanggalVerifikasi)->isoFormat('D MMM YY, HH:mm') : '-' }}
                                </td>
                                <td class="px-4 py-4 whitespace-normal text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $riwayat->mesin->namaMesin ?? 'N/A' }}
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $riwayat->mesin->kodeMesin ?? '' }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ $riwayat->operator->name ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    {{-- Badge untuk statusVerifikasi dari Teknisi --}}
                                    @if(in_array($riwayat->statusVerifikasi, ['Normal', 'Diverifikasi Normal', 'Ditemukan Normal', 'Diperbaiki Teknisi - Normal']))
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100">
                                            {{ $riwayat->statusVerifikasi }}
                                        </span>
                                    @elseif(in_array($riwayat->statusVerifikasi, ['Rusak-DilaporkanME', 'Eskalasi Rusak ke ME', 'Diverifikasi Rusak']))
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100">
                                            {{ $riwayat->statusVerifikasi }}
                                        </span>
                                    @elseif(in_array($riwayat->statusVerifikasi, ['BelumDiverifikasi', 'Eskalasi Tidak Normal ke ME', 'Diverifikasi Tidak Normal']))
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100">
                                            {{ $riwayat->statusVerifikasi }}
                                        </span>
                                    @else 
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">
                                            {{ $riwayat->statusVerifikasi }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    @if($riwayat->laporanKerusakan)
                                        <div>
                                            Status Laporan: 
                                            <span class="font-semibold 
                                                @if($riwayat->laporanKerusakan->statusLaporan == 'Baru') text-blue-600 dark:text-blue-400
                                                @elseif(Str::contains(strtolower($riwayat->laporanKerusakan->statusLaporan), ['tunggu', 'proses', 'dijadwalkan', 'ditinjau'])) text-yellow-600 dark:text-yellow-400
                                                @elseif(Str::contains(strtolower($riwayat->laporanKerusakan->statusLaporan), 'selesai')) text-green-600 dark:text-green-400
                                                @else text-gray-600 dark:text-gray-300 @endif">
                                                {{ $riwayat->laporanKerusakan->statusLaporan }}
                                            </span>
                                        </div>
                                        @if($riwayat->laporanKerusakan->jadwalPerbaikans->isNotEmpty())
                                            @php
                                                $jadwalTerakhir = $riwayat->laporanKerusakan->jadwalPerbaikans->sortByDesc('created_at')->first();
                                            @endphp
                                            <div class="mt-1 text-xs">
                                                Pengerjaan ME: <span class="font-semibold 
                                                    @if($jadwalTerakhir->statusPengerjaanME == 'Dijadwalkan') text-blue-600 dark:text-blue-400
                                                    @elseif($jadwalTerakhir->statusPengerjaanME == 'SedangDikerjakan') text-yellow-600 dark:text-yellow-400
                                                    @elseif($jadwalTerakhir->statusPengerjaanME == 'SelesaiOlehME') text-green-600 dark:text-green-400
                                                    @else text-gray-600 dark:text-gray-300 @endif">
                                                    {{ $jadwalTerakhir->statusPengerjaanME }}
                                                </span>
                                                @if($jadwalTerakhir->tanggalJadwalMulai)
                                                    ({{ \Carbon\Carbon::parse($jadwalTerakhir->tanggalJadwalMulai)->isoFormat('D MMM') }})
                                                @endif
                                            </div>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    {{-- Nanti link ini akan ke halaman detail verifikasi/inspeksi --}}
                                    {{-- Kita bisa gunakan route detail operator jika kontennya sama, atau buat route detail khusus teknisi --}}
                                    <a href="{{ route('operator.inspeksi.detailRiwayat', ['pemeriksaanHarian' => $riwayat->pemeriksaanID]) }}" 
                                        class="inline-block px-3 py-1 border border-blue-500 text-blue-600 dark:border-blue-400 dark:text-blue-400 text-xs font-medium rounded-full hover:bg-blue-500 hover:text-white dark:hover:bg-blue-400 dark:hover:text-gray-900 transition-colors duration-150">
                                        Lihat Detail Inspeksi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $daftarRiwayat->links() }}
            </div>
        @else
            <div class="text-center py-12">
                 <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Tidak Ada Riwayat Verifikasi</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Anda belum memiliki riwayat verifikasi inspeksi.</p>
            </div>
        @endif
    </div>
</x-layout>