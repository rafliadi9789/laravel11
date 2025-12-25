<x-layout>
    <x-slot:title>{{ $title ?? 'Detail Laporan Kerusakan' }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('me.laporanKerusakan.list') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Laporan
        </a>
    </div>

    <div class="md:flex md:space-x-6">
        {{-- KOLOM KIRI --}}
        <div class="md:w-1/3 lg:w-2/5 space-y-6 mb-6 md:mb-0">
            
            {{-- Card: Info Laporan Utama --}}
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <div class="flex justify-between items-start mb-3">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Info Laporan</h3>
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        @if($laporan->statusLaporan == 'Baru') bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-100
                        @elseif(Str::contains(strtolower($laporan->statusLaporan), ['tunggu', 'proses'])) bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100
                        @elseif(Str::contains(strtolower($laporan->statusLaporan), 'selesai')) bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100
                        @else bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200 @endif">
                        {{ $laporan->statusLaporan }}
                    </span>
                </div>
                <dl class="space-y-2 text-sm">
                    <div class="grid grid-cols-3 gap-1">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">ID Laporan:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">{{ $laporan->laporanID }}</dd>
                    </div>
                    <div class="grid grid-cols-3 gap-1">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">Tgl Laporan:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">{{ \Carbon\Carbon::parse($laporan->tanggalLaporan)->isoFormat('D MMM YY, HH:mm') }}</dd>
                    </div>
                    <div class="grid grid-cols-3 gap-1">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">Pelapor:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">{{ $laporan->pelapor->name ?? 'N/A' }} ({{ $laporan->pelapor->role ?? 'N/A' }})</dd>
                    </div>
                    @if($laporan->maintenanceEngineerID)
                    <div class="grid grid-cols-3 gap-1">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">Ditangani ME:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">{{ $laporan->maintenanceEngineer->name ?? 'N/A' }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- Card: Info Mesin --}}
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Info Mesin Terkait</h3>
                <dl class="space-y-2 text-sm">
                    <div class="grid grid-cols-3 gap-1">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">Nama Mesin:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">{{ $laporan->mesin->namaMesin ?? 'N/A' }}</dd>
                    </div>
                    <div class="grid grid-cols-3 gap-1">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">Kode Mesin:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">{{ $laporan->mesin->kodeMesin ?? 'N/A' }}</dd>
                    </div>
                    <div class="grid grid-cols-3 gap-1">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">Lokasi:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">{{ $laporan->mesin->lokasiMesin->namaLokasi ?? 'N/A' }}</dd>
                    </div>
                    <div class="grid grid-cols-3 gap-1">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">Jenis Mesin:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">{{ $laporan->mesin->jenisMesin->namaJenisMesin ?? 'N/A' }}</dd>
                    </div>
                     <div class="grid grid-cols-3 gap-1 items-center">
                        <dt class="font-medium text-gray-500 dark:text-gray-400 col-span-1">Status Aktual:</dt>
                        <dd class="text-gray-900 dark:text-white col-span-2">
                            <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($laporan->mesin->statusAktual == 'Normal') bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100
                                @elseif(Str::contains(strtolower($laporan->mesin->statusAktual), 'rusak')) bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100
                                @elseif(Str::contains(strtolower($laporan->mesin->statusAktual), 'tidak normal')) bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100
                                @else bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200 @endif">
                                {{ $laporan->mesin->statusAktual ?? 'N/A' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Aksi untuk Maintenance Engineer --}}
<div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Tindakan Lanjutan</h3>
    <div class="space-y-4">
        {{-- Form untuk Update Status Laporan --}}
        <form action="{{ route('me.laporanKerusakan.updateStatus', ['laporanKerusakan' => $laporan->laporanID]) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="sm:flex sm:items-end sm:space-x-3 space-y-3 sm:space-y-0">
                <div class="flex-grow">
                    <label for="status_laporan_baru" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ubah Status Laporan:</label>
                    <select id="status_laporan_baru" name="status_laporan_baru" 
                            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200" 
                            required>
                        <option value="">-- Pilih Status Baru --</option>
                        <option value="Sedang Ditinjau ME" {{ $laporan->statusLaporan == 'Sedang Ditinjau ME' ? 'selected' : '' }}>Sedang Ditinjau ME</option>
                        <option value="Menunggu Spare Part" {{ $laporan->statusLaporan == 'Menunggu Spare Part' ? 'selected' : '' }}>Menunggu Spare Part</option>
                        <option value="Perbaikan Dijadwalkan" {{ $laporan->statusLaporan == 'Perbaikan Dijadwalkan' ? 'selected' : '' }}>Perbaikan Dijadwalkan</option>
                        <option value="Selesai Diperbaiki - Tunggu Verifikasi Teknisi" {{ $laporan->statusLaporan == 'Selesai Diperbaiki - Tunggu Verifikasi Teknisi' ? 'selected' : '' }}>Selesai Diperbaiki - Tunggu Verifikasi Teknisi</option>
                        <option value="Selesai (Ditutup)" {{ $laporan->statusLaporan == 'Selesai (Ditutup)' ? 'selected' : '' }}>Selesai (Ditutup)</option>
                        <option value="Ditolak/Tidak Valid" {{ $laporan->statusLaporan == 'Ditolak/Tidak Valid' ? 'selected' : '' }}>Ditolak/Tidak Valid</option>
                        {{-- Tambahkan status lain jika perlu --}}
                    </select>
                </div>
                <button type="submit"
                        class="w-full sm:w-auto px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                    Update Status
                </button>
            </div>
             @error('status_laporan_baru')
                <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
            @enderror
        </form>

        @if(!in_array($laporan->statusLaporan, ['Selesai (Ditutup)', 'Ditolak/Tidak Valid', 'Perbaikan Dijadwalkan']))
            {{-- Hanya tampilkan tombol jika laporan belum dijadwalkan atau belum selesai/ditolak --}}
                <a href="{{ route('me.jadwalPerbaikan.create', ['laporanKerusakan' => $laporan->laporanID]) }}" 
                    class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:focus:ring-offset-gray-800">
                    Buat Jadwal Perbaikan
                </a>
        @else
            <p class="text-sm text-gray-500 dark:text-gray-400">Jadwal perbaikan sudah dibuat atau laporan ini sudah ditutup/ditolak.</p>
        @endif
    </div>
</div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="md:w-2/3 lg:w-3/5 space-y-6">
            {{-- Card: Deskripsi Kerusakan --}}
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Deskripsi Kerusakan</h3>
                <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $laporan->deskripsiKerusakan }}</p>
            </div>

            {{-- Card: Detail Pemeriksaan Harian Terkait --}}
            @if($laporan->pemeriksaanHarian)
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Rincian Pemeriksaan Operator Terkait</h3>
                <div class="space-y-3 text-sm mb-4">
                    <p><strong class="text-gray-500 dark:text-gray-400">ID Pemeriksaan:</strong> {{ $laporan->pemeriksaanHarian->pemeriksaanID }}</p>
                    <p><strong class="text-gray-500 dark:text-gray-400">Diinput Operator:</strong> {{ $laporan->pemeriksaanHarian->operator->name ?? 'N/A' }}</p>
                    <p><strong class="text-gray-500 dark:text-gray-400">Tgl Input Operator:</strong> {{ \Carbon\Carbon::parse($laporan->pemeriksaanHarian->tanggalInput)->isoFormat('D MMM YY, HH:mm') }}</p>
                    <div class="flex items-center">
                        <strong class="text-gray-500 dark:text-gray-400 mr-2">Status Verifikasi Teknisi:</strong>
                        @if(in_array($laporan->pemeriksaanHarian->statusVerifikasi, ['Normal', 'Diverifikasi Normal', 'Ditemukan Normal', 'Diperbaiki Teknisi - Normal']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100">{{ $laporan->pemeriksaanHarian->statusVerifikasi }}</span>
                        @elseif(in_array($laporan->pemeriksaanHarian->statusVerifikasi, ['Rusak-DilaporkanME', 'Eskalasi Rusak ke ME', 'Diverifikasi Rusak']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100">{{ $laporan->pemeriksaanHarian->statusVerifikasi }}</span>
                        @elseif(in_array($laporan->pemeriksaanHarian->statusVerifikasi, ['BelumDiverifikasi', 'Eskalasi Tidak Normal ke ME', 'Diverifikasi Tidak Normal']))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100">{{ $laporan->pemeriksaanHarian->statusVerifikasi }}</span>
                        @else 
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">{{ $laporan->pemeriksaanHarian->statusVerifikasi }}</span>
                        @endif
                    </div>
                    @if($laporan->pemeriksaanHarian->teknisiID)
                        <p><strong class="text-gray-500 dark:text-gray-400">Diverifikasi Teknisi:</strong> {{ $laporan->pemeriksaanHarian->teknisi->name ?? 'N/A' }} ({{ \Carbon\Carbon::parse($laporan->pemeriksaanHarian->tanggalVerifikasi)->isoFormat('D MMM YY, HH:mm') }})</p>
                        <p><strong class="text-gray-500 dark:text-gray-400">Catatan Teknisi:</strong> {{ $laporan->pemeriksaanHarian->catatan_teknisi ?: '-' }}</p>
                    @endif
                </div>
                        
                @if($laporan->pemeriksaanHarian->detailPemeriksaanHarians->isNotEmpty())
                    <h4 class="text-md font-medium text-gray-700 dark:text-gray-300 mb-2 mt-4">Item Checklist dari Pemeriksaan Operator:</h4>
                    <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-md">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-600"> {{-- Sedikit menggelapkan a_gray-600 untuk thead dark mode --}}
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Item</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Standar</th>
                                    <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kondisi Op.</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Catatan Op.</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-600">
                                @foreach ($laporan->pemeriksaanHarian->detailPemeriksaanHarians as $detail)
                                <tr>
                                    <td class="px-3 py-2 text-sm text-gray-800 dark:text-gray-200">{{ $detail->itemChecklistTemplate->namaItemPemeriksaan ?? 'N/A' }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-600 dark:text-gray-400">{{ $detail->itemChecklistTemplate->standarAcuan ?? 'N/A' }}</td>
                                    <td class="px-3 py-2 text-sm text-center font-semibold
                                        @if($detail->kondisiDilaporkan == 'OK') text-green-600 dark:text-green-400
                                        @elseif($detail->kondisiDilaporkan == 'NG') text-red-600 dark:text-red-400
                                        @else text-gray-700 dark:text-gray-300 @endif">
                                        {{ $detail->kondisiDilaporkan }}
                                    </td>
                                    <td class="px-3 py-2 text-sm text-gray-600 dark:text-gray-400">{{ $detail->catatan ?: '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</x-layout>