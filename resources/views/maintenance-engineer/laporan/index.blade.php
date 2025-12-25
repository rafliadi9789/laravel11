<x-layout>
    <x-slot:title>{{ $title ?? 'Daftar Laporan Kerusakan' }}</x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        {{-- Header & Tombol --}}
        <div class="mb-6 border-b pb-4 border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-start sm:items-center">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-2 sm:mb-0">
                {{ $title ?? 'Daftar Laporan Kerusakan' }}
            </h2>
            <div class="flex flex-col sm:flex-row gap-2">
                {{-- Tombol Export Riwayat --}}
                <button @click="$dispatch('open-modal', { name: 'export-laporan-riwayat' })"
                    class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v6m0 0l-3-3m3 3l3-3m0-9v6" />
                    </svg>
                    Export Riwayat
                </button>

                {{-- Tombol Export Diproses --}}
                <button @click="$dispatch('open-modal', { name: 'export-laporan-diproses' })"
                    class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-md shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v6m0 0l-3-3m3 3l3-3m0-9v6" />
                    </svg>
                    Export Diproses
                </button>
            </div>
        </div>

        {{-- Filter jika diproses --}}
        @if($kategoriAktif === 'diproses')
        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/30 rounded-md">
            <form method="GET" action="{{ route('me.laporanKerusakan.list', ['kategori' => 'diproses']) }}">
                <input type="hidden" name="kategori" value="diproses">
                <label for="status_filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Filter berdasarkan status:</label>
                <div class="mt-1 flex rounded-md shadow-sm">
                    <select name="status_filter" id="status_filter" class="block w-full sm:w-auto sm:text-sm border-gray-300 rounded-l-md dark:bg-gray-900 dark:border-gray-600 dark:text-gray-300">
                        <option value="">Semua Status Diproses</option>
                        @foreach($statusUntukFilter as $status)
                            <option value="{{ $status }}" {{ $selectedStatusFilter == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-4 py-2 border border-l-0 border-gray-300 dark:border-gray-600 rounded-r-md bg-gray-50 dark:bg-gray-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600">
                        Filter
                    </button>
                </div>
            </form>
        </div>
        @endif

        {{-- Table --}}
        @if($daftarLaporan->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Mesin</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Lokasi</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Pelapor</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Deskripsi</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($daftarLaporan as $laporan)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($laporan->tanggalLaporan)->isoFormat('D MMM YY, HH:mm') }}
                                </td>
                                <td class="px-4 py-2 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $laporan->mesin->namaMesin ?? '-' }}
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $laporan->mesin->kodeMesin ?? '' }}</div>
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $laporan->mesin->lokasiMesin->namaLokasi ?? '-' }}
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $laporan->pelapor->name ?? '-' }}
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400">
                                    {{ \Illuminate\Support\Str::limit($laporan->deskripsiKerusakan, 60) }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">
                                        {{ $laporan->statusLaporan }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-sm font-medium">
                                    <a href="{{ route('me.laporanKerusakan.show', ['laporanKerusakan' => $laporan->laporanID]) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $daftarLaporan->links() }}
            </div>
        @else
            <div class="text-center text-gray-500 dark:text-gray-400 py-10">
                Tidak ada data laporan ditemukan.
            </div>
        @endif
    </div>

    {{-- Modal Export Riwayat --}}
    <x-modal name="export-laporan-riwayat" :show="false" focusable>
        <form method="GET" action="{{ route('me.laporan.riwayat.export') }}" class="p-6 dark:bg-gray-800" x-data="{ exportType: 'excel' }">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Export Riwayat</h2>
            <div class="mt-4 space-y-4">
                <div>
                    <label for="mesin_id" class="block text-sm font-medium">Mesin</label>
                    <select name="mesin_id" id="mesin_id" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-700">
                        <option value="">Semua Mesin</option>
                        @foreach ($mesins as $mesin)
                            <option value="{{ $mesin->mesinID }}">{{ $mesin->namaMesin }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium">Dari Tanggal</label>
                        <input type="date" name="start_date" class="mt-1 block w-full rounded-md dark:bg-gray-900 dark:border-gray-700">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="mt-1 block w-full rounded-md dark:bg-gray-900 dark:border-gray-700">
                    </div>
                </div>

                {{-- Kirim jenis export sebagai hidden --}}
                <input type="hidden" name="type" :value="exportType">
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button @click="$dispatch('close')">Batal</x-secondary-button>
                <button type="submit"
                    @click.prevent="exportType = 'excel'; $nextTick(() => $el.form.submit())"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md">
                    Excel
                </button>
                <button type="submit"
                    @click.prevent="exportType = 'pdf'; $nextTick(() => $el.form.submit())"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md">
                    PDF
                </button>
            </div>
        </form>
    </x-modal>


    {{-- Modal Export Diproses --}}
    <x-modal name="export-laporan-diproses" :show="false" focusable>
        <form method="GET" action="{{ route('me.laporan.diproses.export') }}" class="p-6 dark:bg-gray-800" x-data="{ exportType: 'excel' }">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Export Diproses</h2>
            <div class="mt-4 space-y-4">
                <div>
                    <label for="mesin_id" class="block text-sm font-medium">Mesin</label>
                    <select name="mesin_id" id="mesin_id" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-700">
                        <option value="">Semua Mesin</option>
                        @foreach ($mesins as $mesin)
                            <option value="{{ $mesin->mesinID }}">{{ $mesin->namaMesin }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium">Dari Tanggal</label>
                        <input type="date" name="start_date" class="mt-1 block w-full rounded-md dark:bg-gray-900 dark:border-gray-700">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="mt-1 block w-full rounded-md dark:bg-gray-900 dark:border-gray-700">
                    </div>
                </div>

                {{-- Kirim jenis export sebagai hidden --}}
                <input type="hidden" name="type" :value="exportType">
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button @click="$dispatch('close')">Batal</x-secondary-button>
                <button type="submit"
                    @click.prevent="exportType = 'excel'; $nextTick(() => $el.form.submit())"
                    class="px-4 py-2 bg-green-600 hover:bg-yellow-700 text-white rounded-md">
                    Excel
                </button>
                <button type="submit"
                    @click.prevent="exportType = 'pdf'; $nextTick(() => $el.form.submit())"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md">
                    PDF
                </button>
            </div>
        </form>
    </x-modal>
</x-layout>
