<x-layout>
    <x-slot:title>{{ $title ?? 'Daftar Jadwal Perbaikan' }}</x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <div class="mb-6 border-b pb-4 border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-start sm:items-center">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-2 sm:mb-0">
                {{ $title }}
            </h2>
            {{-- Tombol untuk kembali ke Daftar Laporan Kerusakan --}}
            <a href="{{ route('me.laporanKerusakan.list') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm">
                Lihat Laporan Kerusakan
            </a>
        </div>

        {{-- Filter Status Pengerjaan --}}
        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/30 rounded-md">
            <form method="GET" action="{{ route('me.jadwalPerbaikan.index') }}">
                <label for="status_pengerjaan_filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Filter berdasarkan status pengerjaan:</label>
                <div class="mt-1 flex rounded-md shadow-sm">
                    <select name="status_pengerjaan_filter" id="status_pengerjaan_filter" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-auto sm:text-sm border-gray-300 rounded-l-md dark:bg-gray-900 dark:border-gray-600 dark:text-gray-300">
                        <option value="">Semua Status Aktif</option>
                        @foreach($statusPengerjaanUntukFilter as $status)
                            <option value="{{ $status }}" {{ $selectedStatusFilter == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-l-0 border-gray-300 dark:border-gray-600 rounded-r-md bg-gray-50 dark:bg-gray-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 focus:z-10 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        @if($daftarJadwal->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">ID Jadwal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Mesin (Kode)</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tgl Mulai</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Target Selesai</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Personel</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status Pengerjaan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($daftarJadwal as $jadwal)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $jadwal->jadwalID }}</td>
                                <td class="px-4 py-4 whitespace-normal text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $jadwal->laporanKerusakan->mesin->namaMesin ?? 'N/A' }}
                                    <div class="text-xs text-gray-500 dark:text-gray-400">({{ $jadwal->laporanKerusakan->mesin->kodeMesin ?? 'N/A' }})</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($jadwal->tanggalJadwalMulai)->isoFormat('D MMM YY, HH:mm') }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($jadwal->tanggalJadwalSelesaiTarget)->isoFormat('D MMM YY, HH:mm') }}</td>
                                <td class="px-4 py-4 whitespace-normal text-sm text-gray-500 dark:text-gray-400">{{ $jadwal->personelLapangan ?: '-' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    {{-- Badge Status Pengerjaan ME --}}
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($jadwal->statusPengerjaanME == 'Dijadwalkan') bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-100
                                        @elseif($jadwal->statusPengerjaanME == 'SedangDikerjakan') bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100
                                        @elseif($jadwal->statusPengerjaanME == 'SelesaiOlehME') bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100
                                        @elseif($jadwal->statusPengerjaanME == 'Ditunda') bg-orange-100 text-orange-800 dark:bg-orange-700 dark:text-orange-100
                                        @elseif($jadwal->statusPengerjaanME == 'Dibatalkan') bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100
                                        @else bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200 @endif">
                                        {{ $jadwal->statusPengerjaanME }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('me.jadwalPerbaikan.editStatus', ['jadwalPerbaikan' => $jadwal->jadwalID]) }}" 
                                        class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                        Update Status
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $daftarJadwal->links() }}
            </div>
        @else
            <div class="text-center py-12">
                {{-- SVG Icon --}}
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Tidak Ada Jadwal Perbaikan</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Belum ada jadwal perbaikan yang dibuat atau sesuai filter.</p>
            </div>
        @endif
    </div>
</x-layout>