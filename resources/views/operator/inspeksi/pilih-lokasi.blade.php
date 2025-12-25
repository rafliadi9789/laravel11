<x-layout>
    {{-- Slot untuk judul halaman, akan di-render oleh komponen <x-header> di dalam layout Anda --}}
    <x-slot:title>{{ $title ?? 'Pilih Lokasi Inspeksi' }}</x-slot>

    {{-- Konten utama halaman ini akan masuk ke dalam slot default komponen <x-layout> --}}
    
    {{-- Deskripsi singkat halaman --}}
    <div class="mb-8 text-center">
        <p class="text-lg text-gray-600 dark:text-gray-400">Silakan pilih lokasi mesin yang akan Anda inspeksi.</p>
    </div>

    {{-- Daftar Lokasi Mesin --}}
    @if($daftarLokasi->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($daftarLokasi as $lokasi)
                <a href="{{ route('operator.inspeksi.pilihMesinForLocation', ['lokasiMesin' => $lokasi->lokasiID]) }}"
                   class="block p-6 bg-white rounded-xl border border-gray-200 shadow-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition duration-150 ease-in-out dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                    <h5 class="mb-2 text-xl font-semibold tracking-tight text-gray-900 dark:text-white">
                        {{ $lokasi->namaLokasi }}
                    </h5>
                    @if($lokasi->deskripsiLokasi)
                    <p class="font-normal text-sm text-gray-700 dark:text-gray-400">
                        {{ Str::limit($lokasi->deskripsiLokasi, 100) }} {{-- Batasi panjang deskripsi jika perlu --}}
                    </p>
                    @endif
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Tidak Ada Lokasi</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Belum ada data lokasi mesin yang tersedia.</p>
        </div>
    @endif

</x-layout>