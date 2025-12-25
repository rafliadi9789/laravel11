<x-layout>
    <x-slot:title>{{ $title ?? 'Form Verifikasi Inspeksi' }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('teknisi.tugas.verifikasi') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Tugas Verifikasi
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        {{-- Informasi Ringkas Pemeriksaan Dari Operator --}}
        <div class="mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">Verifikasi Inspeksi</h2>
            <div class="mt-2 text-sm text-gray-600 dark:text-gray-400 md:flex md:space-x-6">
                <div class="md:w-1/2 space-y-1 mb-3 md:mb-0">
                    <p><strong class="font-semibold text-gray-700 dark:text-gray-300">Mesin:</strong> {{ $pemeriksaan->mesin->namaMesin ?? 'N/A' }} ({{ $pemeriksaan->mesin->kodeMesin ?? 'N/A' }})</p>
                    <p><strong class="font-semibold text-gray-700 dark:text-gray-300">Lokasi:</strong> {{ $pemeriksaan->mesin->lokasiMesin->namaLokasi ?? 'N/A' }}</p>
                </div>
                <div class="md:w-1/2 space-y-1">
                    <p><strong class="font-semibold text-gray-700 dark:text-gray-300">Diinput oleh Operator:</strong> {{ $pemeriksaan->operator->name ?? 'N/A' }}</p>
                    <p><strong class="font-semibold text-gray-700 dark:text-gray-300">Tanggal Input Operator:</strong> {{ \Carbon\Carbon::parse($pemeriksaan->tanggalInput)->isoFormat('dddd, D MMMM YYYY, HH:mm') }}</p>
                    <p><strong class="font-semibold text-gray-700 dark:text-gray-300">Status Awal:</strong> 
                        @if(in_array($pemeriksaan->statusVerifikasi, ['Normal', 'Diverifikasi Normal', 'Ditemukan Normal', 'Diperbaiki Teknisi - Normal', 'Verifikasi Pasca-Perbaikan OK - Mesin Normal']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100">{{ $pemeriksaan->statusVerifikasi }}</span>
                        @elseif(in_array($pemeriksaan->statusVerifikasi, ['Rusak-DilaporkanME', 'Eskalasi Rusak ke ME', 'Diverifikasi Rusak', 'Verifikasi Pasca-Perbaikan Gagal - Masih Bermasalah']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100">{{ $pemeriksaan->statusVerifikasi }}</span>
                        @elseif(in_array($pemeriksaan->statusVerifikasi, ['BelumDiverifikasi', 'Eskalasi Tidak Normal ke ME', 'Diverifikasi Tidak Normal', 'BelumDiverifikasi (Pasca Perbaikan ME)']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100">{{ $pemeriksaan->statusVerifikasi }}</span>
                        @else 
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">{{ $pemeriksaan->statusVerifikasi }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Detail Item Checklist yang Diinput Operator --}}
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Hasil Input Operator:</h3>
        @if($pemeriksaan->detailPemeriksaanHarians->isNotEmpty())
            <div class="overflow-x-auto mb-6 border border-gray-200 dark:border-gray-700 rounded-md">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Item Pemeriksaan</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Standar</th>
                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kondisi Dilaporkan</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Catatan Operator</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($pemeriksaan->detailPemeriksaanHarians as $index => $detail)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $detail->itemChecklistTemplate->urutanTampil ?? ($index + 1) }}</td>
                                <td class="px-4 py-3 whitespace-normal text-sm font-medium text-gray-900 dark:text-white">{{ $detail->itemChecklistTemplate->namaItemPemeriksaan ?? 'N/A' }}</td>
                                <td class="px-4 py-3 whitespace-normal text-sm text-gray-500 dark:text-gray-400">{{ $detail->itemChecklistTemplate->standarAcuan ?? 'N/A' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-center font-semibold
                                    @if($detail->kondisiDilaporkan == 'OK') text-green-600 dark:text-green-400
                                    @elseif($detail->kondisiDilaporkan == 'NG') text-red-600 dark:text-red-400
                                    @else text-gray-700 dark:text-gray-300 @endif">
                                    {{ $detail->kondisiDilaporkan }}
                                </td>
                                <td class="px-4 py-3 whitespace-normal text-sm text-gray-500 dark:text-gray-400">{{ $detail->catatan ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-gray-500 dark:text-gray-400 mb-6">Tidak ada detail item checklist untuk pemeriksaan ini.</p>
        @endif

        @if($jadwalTerkait)
            <hr class="my-6 border-gray-300 dark:border-gray-600">
            <div class="bg-amber-50 dark:bg-amber-800/20 border-l-4 border-amber-400 dark:border-amber-500 p-4 rounded-md shadow-sm mb-6">
                <div class="flex items-start">
                    <div class="shrink-0">
                        <svg class="h-6 w-6 text-amber-500 dark:text-amber-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <h3 class="text-lg font-semibold text-amber-700 dark:text-amber-300 mb-2">
                            Informasi Perbaikan dari Maintenance Engineer
                        </h3>
                        <div class="space-y-3 text-sm">
                            <div>
                                <strong class="font-medium text-gray-700 dark:text-gray-300">Status Pengerjaan ME:</strong> 
                                <span class="font-semibold px-2 py-0.5 rounded-full text-xs
                                    @if($jadwalTerkait->statusPengerjaanME == 'SelesaiOlehME') bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200
                                    @else bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-200 @endif">
                                    {{ $jadwalTerkait->statusPengerjaanME }}
                                </span>
                                @if($jadwalTerkait->tanggalAktualSelesaiOlehME)
                                    <span class="text-gray-500 dark:text-gray-400">(Selesai: {{ \Carbon\Carbon::parse($jadwalTerkait->tanggalAktualSelesaiOlehME)->isoFormat('D MMM YY, HH:mm') }})</span>
                                @endif
                            </div>

                            @if($jadwalTerkait->personelLapangan)
                                <p><strong class="font-medium text-gray-700 dark:text-gray-300">Personel Lapangan (ME):</strong> <span class="text-gray-800 dark:text-gray-100">{{ $jadwalTerkait->personelLapangan }}</span></p>
                            @endif

                            @if($jadwalTerkait->instruksiPerbaikan)
                                <div>
                                    <strong class="font-medium text-gray-700 dark:text-gray-300">Instruksi Perbaikan dari ME:</strong>
                                    <div class="mt-1 pl-4 border-l-2 border-amber-300 dark:border-amber-600">
                                        <p class="text-gray-700 dark:text-gray-200 whitespace-pre-wrap">{{ $jadwalTerkait->instruksiPerbaikan }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($jadwalTerkait->catatanHasilPerbaikanME)
                                <div>
                                    <strong class="font-medium text-gray-700 dark:text-gray-300">Catatan Hasil Perbaikan dari ME:</strong>
                                    <div class="mt-1 pl-4 border-l-2 border-amber-300 dark:border-amber-600">
                                        <p class="text-gray-700 dark:text-gray-200 whitespace-pre-wrap">{{ $jadwalTerkait->catatanHasilPerbaikanME }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Form untuk Input Verifikasi Teknisi --}}
        <hr class="my-6 border-gray-300 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Form Input Verifikasi Teknisi:</h3>
        <form action="{{ route('teknisi.verifikasi.update', ['pemeriksaanHarian' => $pemeriksaan->pemeriksaanID]) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="status_verifikasi_teknisi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status Hasil Verifikasi Teknisi</label>
                <select id="status_verifikasi_teknisi" name="status_verifikasi_teknisi" required
                        class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                    <option value="">-- Pilih Status --</option>
                    @foreach($statusVerifikasiOptions as $status)
                        <option value="{{ $status }}" {{ old('status_verifikasi_teknisi') == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
                @error('status_verifikasi_teknisi')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="catatan_teknisi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Catatan Teknisi</label>
                <textarea id="catatan_teknisi" name="catatan_teknisi" rows="3" required
                          class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300">{{ old('catatan_teknisi') }}</textarea>
                @error('catatan_teknisi')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 pt-5 border-t border-gray-200 dark:border-gray-700">
                <div class="flex justify-end">
                    <a href="{{ route('teknisi.tugas.verifikasi') }}" class="bg-white dark:bg-gray-700 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Batal
                    </a>
                    <button type="submit"
                            class="ml-3 inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Simpan Verifikasi
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layout>