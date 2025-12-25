<x-layout>
    <x-slot:title>{{ $title ?? 'Tugas Verifikasi Inspeksi' }}</x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <div class="mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">
                Daftar Tugas Verifikasi Inspeksi
            </h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">Lokasi Anda: <span class="font-medium">{{ $namaLokasiTeknisi }}</span></p>
        </div>

        @if($daftarPemeriksaan->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tgl Input Operator</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Mesin</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kode Mesin</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Diinput Oleh (Operator)</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status Saat Ini</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($daftarPemeriksaan as $pemeriksaan)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($pemeriksaan->tanggalInput)->isoFormat('D MMM YY, HH:mm') }}
                                </td>
                                <td class="px-4 py-4 whitespace-normal text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $pemeriksaan->mesin->namaMesin ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $pemeriksaan->mesin->kodeMesin ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ $pemeriksaan->operator->name ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    @if($pemeriksaan->statusVerifikasi == 'BelumDiverifikasi')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100">
                                            Belum Diverifikasi
                                        </span>
                                    @elseif($pemeriksaan->statusVerifikasi == 'Rusak-DilaporkanME')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100">
                                            Rusak Dilaporkan
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">
                                            {{ $pemeriksaan->statusVerifikasi }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    {{-- Nanti link ini akan ke halaman form verifikasi teknisi --}}
                                    {{-- <a href="{{ route('teknisi.verifikasi.form', ['pemeriksaanHarian' => $pemeriksaan->pemeriksaanID]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Verifikasi</a> --}}
                                    <a href="{{ route('teknisi.verifikasi.edit', ['pemeriksaanHarian' => $pemeriksaan->pemeriksaanID]) }}" 
                                        class="inline-block px-3 py-1 border border-indigo-500 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400 text-xs font-medium rounded-full hover:bg-indigo-500 hover:text-white dark:hover:bg-indigo-400 dark:hover:text-gray-900 transition-colors duration-150">
                                        Verifikasi
                                    </a>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Link Pagination --}}
            <div class="mt-6">
                {{ $daftarPemeriksaan->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Tidak Ada Tugas Verifikasi</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Saat ini tidak ada laporan inspeksi yang memerlukan verifikasi di lokasi Anda ({{ $namaLokasiTeknisi }}).</p>
            </div>
        @endif
    </div>
</x-layout>