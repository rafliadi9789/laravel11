<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">
            {{ $title }}
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Gunakan filter di bawah ini untuk mencari riwayat aktivitas spesifik.</p>

        {{-- ==================== --}}
        {{-- == FORM FILTER == --}}
        {{-- ==================== --}}
        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/30 rounded-lg border dark:border-gray-700">
            <form method="GET" action="{{ route('admin.history.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">

                    {{-- Filter Pengguna --}}
                    <div>
                        <label for="user_id" class="text-sm font-medium text-gray-700 dark:text-gray-300">Pengguna (Operator/Teknisi)</label>
                        <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Semua Pengguna</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{$user->role}})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Lokasi --}}
                    <div>
                        <label for="lokasi_id" class="text-sm font-medium text-gray-700 dark:text-gray-300">Lokasi</label>
                        <select name="lokasi_id" id="lokasi_id" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Semua Lokasi</option>
                            @foreach($lokasi as $l)
                                <option value="{{ $l->lokasiID }}" {{ request('lokasi_id') == $l->lokasiID ? 'selected' : '' }}>{{ $l->namaLokasi }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Mesin --}}
                    <div>
                        <label for="mesin_id" class="text-sm font-medium text-gray-700 dark:text-gray-300">Mesin</label>
                        <select name="mesin_id" id="mesin_id" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Semua Mesin</option>
                            @foreach($mesin as $m)
                                <option value="{{ $m->mesinID }}" {{ request('mesin_id') == $m->mesinID ? 'selected' : '' }}>{{ $m->namaMesin }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Status --}}
                    <div>
                        <label for="status" class="text-sm font-medium text-gray-700 dark:text-gray-300">Status Verifikasi</label>
                        <select name="status" id="status" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Semua Status</option>
                             @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                     {{-- Filter Tanggal Mulai --}}
                    <div>
                        <label for="start_date" class="text-sm font-medium text-gray-700 dark:text-gray-300">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm">
                    </div>

                    {{-- Filter Tanggal Selesai --}}
                    <div>
                        <label for="end_date" class="text-sm font-medium text-gray-700 dark:text-gray-300">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm">
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="col-span-1 sm:col-span-2 flex items-end space-x-2">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md shadow-sm text-sm">Filter</button>
                        <a href="{{ route('admin.history.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-gray-200 text-gray-700 font-medium rounded-md shadow-sm text-sm">Reset</a>
                        <button 
                            type="button"
                            @click="$dispatch('open-modal', { name: 'export-riwayat-admin' })"
                            class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow-sm"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Export Riwayat
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- ==================== --}}
        {{-- == TABEL RIWAYAT == --}}
        {{-- ==================== --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal Input</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Mesin & Lokasi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Operator</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Teknisi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status Terakhir</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($daftarRiwayat as $riwayat)
                        <tr>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ \Carbon\Carbon::parse($riwayat->tanggalInput)->isoFormat('D MMM YY, HH:mm') }}
                            </td>
                            <td class="px-4 py-4 whitespace-normal text-sm font-medium text-gray-900 dark:text-white">
                                {{ $riwayat->mesin->namaMesin ?? 'N/A' }}
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $riwayat->mesin->lokasiMesin->namaLokasi ?? '' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ $riwayat->operator->name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ $riwayat->teknisi->name ?? '-' }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if(Str::contains($riwayat->statusVerifikasi, ['Normal'])) bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100
                                    @elseif(Str::contains($riwayat->statusVerifikasi, ['Rusak', 'Gagal'])) bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100
                                    @elseif(Str::contains($riwayat->statusVerifikasi, ['Belum', 'Eskalasi'])) bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100
                                    @else bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200 @endif">
                                    {{ $riwayat->statusVerifikasi }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('operator.inspeksi.detailRiwayat', $riwayat->pemeriksaanID) }}" 
                                   class="inline-block px-3 py-1 border border-indigo-500 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400 text-xs font-medium rounded-full hover:bg-indigo-500 hover:text-white dark:hover:bg-indigo-400 dark:hover:text-gray-900 transition-colors duration-150">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-gray-500 dark:text-gray-400">
                                Tidak ada data yang cocok dengan filter Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $daftarRiwayat->links() }}
        </div>
    </div>
</x-layout>

<x-modal name="export-riwayat-admin" :show="false" focusable>
    <form action="{{ route('admin.history.export.excel') }}" method="GET" class="p-6 dark:bg-gray-800" x-data="{ exportType: 'excel' }">
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Export Riwayat Pemeriksaan Harian
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Pilih kriteria untuk export data ke Excel atau PDF.
        </p>

        <div class="mt-6 space-y-4">
            <div>
                <label for="mesin_id" class="block text-sm font-medium">Pilih Mesin</label>
                <select name="mesin_id" id="mesin_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white">
                    <option value="">Semua Mesin</option>
                    @foreach ($mesin as $m)
                        <option value="{{ $m->mesinID }}">{{ $m->namaMesin }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="block text-sm font-medium">Dari Tanggal</label>
                    <input type="date" name="start_date" id="start_date" class="mt-1 block w-full dark:bg-gray-700 dark:text-white border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium">Sampai Tanggal</label>
                    <input type="date" name="end_date" id="end_date" class="mt-1 block w-full dark:bg-gray-700 dark:text-white border-gray-300 rounded-md shadow-sm">
                </div>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium">Status Verifikasi</label>
                <select name="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <input type="hidden" name="type" x-model="exportType">
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <x-secondary-button @click="$dispatch('close')">
                Batal
            </x-secondary-button>
            <button type="submit" @click="exportType = 'excel'"
                class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-md">
                Export ke Excel
            </button>
            <button type="submit" formaction="{{ route('admin.history.export.pdf') }}" @click="exportType = 'pdf'"
                class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md">
                Export ke PDF
            </button>
        </div>
    </form>
</x-modal>
