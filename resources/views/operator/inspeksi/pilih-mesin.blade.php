<x-layout>
    {{-- Slot untuk judul halaman --}}
    <x-slot:title>{{ $title ?? 'Pilih Mesin' }}</x-slot>

    {{-- Tombol Kembali ke Pemilihan Lokasi --}}
    <div class="mb-6">
        <a href="{{ route('operator.inspeksi.pilihLokasi') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 text-sm font-medium rounded-md dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Pilih Lokasi
        </a>
    </div>
    
    {{-- Deskripsi singkat halaman --}}
    <div class="mb-8 text-center">
        <p class="text-lg text-gray-600 dark:text-gray-400">
            Anda berada di lokasi: <span class="font-semibold text-blue-600 dark:text-blue-400">{{ $lokasiSekarang->namaLokasi }}</span>.
            <br>Silakan pilih mesin yang akan diinspeksi.
        </p>
    </div>

    {{-- Daftar Mesin --}}
    @if($daftarMesin->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($daftarMesin as $mesin)
                <a href="{{ route('operator.inspeksi.buat', ['mesin' => $mesin->mesinID]) }}"
                   class="block p-6 bg-white rounded-xl border border-gray-200 shadow-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition duration-150 ease-in-out dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                    <h5 class="mb-1 text-lg font-semibold tracking-tight text-gray-900 dark:text-white">
                        {{ $mesin->namaMesin }}
                    </h5>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Kode: {{ $mesin->kodeMesin }}</p>
                    @if($mesin->deskripsi)
                    <p class="font-normal text-sm text-gray-700 dark:text-gray-400">
                        {{ Str::limit($mesin->deskripsi, 80) }}
                    </p>
                    @endif
                    <span class="mt-3 inline-block px-2 py-1 text-xs font-semibold 
                        @if($mesin->statusAktual == 'Normal') bg-green-200 text-green-800 dark:bg-green-700 dark:text-green-200
                        @elseif($mesin->statusAktual == 'Rusak') bg-red-200 text-red-800 dark:bg-red-700 dark:text-red-200
                        @elseif(Str::contains($mesin->statusAktual, 'Perbaikan')) bg-yellow-200 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-200
                        @else bg-gray-200 text-gray-800 dark:bg-gray-600 dark:text-gray-200 
                        @endif 
                        rounded-full">
                        Status: {{ $mesin->statusAktual }}
                    </span>
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Tidak Ada Mesin</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tidak ada data mesin yang tersedia untuk lokasi <span class="font-semibold">{{ $lokasiSekarang->namaLokasi }}</span>.</p>
            <div class="mt-6">
                <a href="{{ route('operator.inspeksi.pilihLokasi') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
                    Kembali ke pemilihan lokasi
                </a>
            </div>
        </div>
    @endif

</x-layout>