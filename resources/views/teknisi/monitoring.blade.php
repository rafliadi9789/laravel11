<x-layout>
    <x-slot:title>Pemantauan Status Peralatan</x-slot>

    {{-- Kontainer Utama dengan Logika AlpineJS --}}
    <div x-data="{ 
            search: '',
            filter: 'semua',
            machines: {{ json_encode($daftarMesin) }} 
        }" 
        class="space-y-6">

        {{-- Header dan Kontrol --}}
        <div class="md:flex md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Pemantauan Status Peralatan</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Menampilkan semua mesin di lokasi Anda: <span class="font-medium">{{ auth()->user()->lokasiMesin->namaLokasi ?? 'N/A' }}</span>
                </p>
            </div>
        </div>

        {{-- Filter dan Bar Pencarian - Versi Tombol Reset di Kanan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Kolom Kiri: Hanya berisi tombol-tombol filter --}}
            <div class="md:col-span-2 flex flex-wrap items-center gap-2">
                <button @click="filter = 'semua'" :class="{ 'bg-blue-600 text-white': filter === 'semua', 'bg-white dark:bg-gray-800': filter !== 'semua' }"
                        class="px-4 py-2 text-sm font-medium border border-gray-300 dark:border-gray-600 rounded-md shadow-sm transition">Semua</button>
                <button @click="filter = 'bermasalah'" :class="{ 'bg-red-600 text-white': filter === 'bermasalah', 'bg-white dark:bg-gray-800': filter !== 'bermasalah' }"
                        class="px-4 py-2 text-sm font-medium border border-gray-300 dark:border-gray-600 rounded-md shadow-sm transition">Bermasalah</button>
                <button @click="filter = 'normal'" :class="{ 'bg-green-600 text-white': filter === 'normal', 'bg-white dark:bg-gray-800': filter !== 'normal' }"
                        class="px-4 py-2 text-sm font-medium border border-gray-300 dark:border-gray-600 rounded-md shadow-sm transition">Normal</button>
            </div>

            {{-- Kolom Kanan: Berisi kotak pencarian DAN tombol Reset --}}
            <div class="flex items-end gap-2">
                {{-- Kotak Pencarian --}}
                <div class="flex-grow">
                    <label for="search" class="sr-only">Cari</label>
                    <input x-model.debounce.300ms="search" type="text" id="search" placeholder="Cari nama atau kode mesin..."
                        class="w-full block border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                </div>

                {{-- Tombol Reset --}}
                <div class="flex-shrink-0">
                    <button x-show="filter !== 'semua' || search !== ''"
                            x-transition
                            @click="filter = 'semua'; search = ''"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600"
                            title="Reset Filter">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 01-9.201-4.42 5.5 5.5 0 017.48-5.022.75.75 0 01.974.045l.323.376a.75.75 0 01-.258 1.11-3.998 3.998 0 00-5.132 4.133 3.998 3.998 0 005.824 2.81.75.75 0 01.545 1.003l-.13.33a.75.75 0 01-1.03-.444z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M4.688 8.576a5.5 5.5 0 019.201 4.42 5.5 5.5 0 01-7.48 5.022.75.75 0 01-.974-.045l-.323-.376a.75.75 0 01.258-1.11 3.998 3.998 0 005.132-4.133 3.998 3.998 0 00-5.824-2.81.75.75 0 01-.545-1.003l.13-.33a.75.75 0 011.03-.444z" clip-rule="evenodd" />
                        </svg>
                        <span class="sm:inline sm:ml-2">Reset</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Grid Kartu Mesin --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <template x-for="machine in machines.filter(m => {
                const searchMatch = search === '' || m.namaMesin.toLowerCase().includes(search.toLowerCase()) || m.kodeMesin.toLowerCase().includes(search.toLowerCase());
                const statusBermasalah = m.statusAktual !== 'Normal';
                const filterMatch = filter === 'semua' || (filter === 'normal' && !statusBermasalah) || (filter === 'bermasalah' && statusBermasalah);
                return searchMatch && filterMatch;
            })" :key="machine.mesinID">
                
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 border-l-4"
                     :class="{
                        'border-green-500': machine.statusAktual === 'Normal',
                        'border-yellow-500': machine.statusAktual.toLowerCase().includes('tidak normal'),
                        'border-red-500': machine.statusAktual.toLowerCase().includes('rusak') || machine.statusAktual.toLowerCase().includes('butuh me'),
                        'border-blue-500': machine.statusAktual.toLowerCase().includes('verifikasi'),
                        'border-purple-500': machine.statusAktual.toLowerCase().includes('dijadwalkan'),
                        'border-gray-400': !['Normal'].includes(machine.statusAktual) && !machine.statusAktual.toLowerCase().includes('tidak normal') && !machine.statusAktual.toLowerCase().includes('rusak')
                     }">
                    
                    <div class="p-4 flex flex-col h-full">
                        <div>
                            <h4 class="font-bold text-lg text-gray-900 dark:text-white" x-text="machine.namaMesin"></h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-2" x-text="`Kode: ${machine.kodeMesin}`"></p>
                            
                            <span class="px-2 py-1 text-xs font-semibold rounded-full"
                                  :class="{
                                    'bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100': machine.statusAktual === 'Normal',
                                    'bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100': machine.statusAktual.toLowerCase().includes('tidak normal'),
                                    'bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100': machine.statusAktual.toLowerCase().includes('rusak'),
                                    'bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-100': machine.statusAktual.toLowerCase().includes('verifikasi'),
                                    'bg-purple-100 text-purple-800 dark:bg-purple-700 dark:text-purple-100': machine.statusAktual.toLowerCase().includes('dijadwalkan'),
                                  }"
                                  x-text="machine.statusAktual">
                            </span>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 text-sm text-gray-600 dark:text-gray-400 space-y-1">
                            <p><strong>Pemeriksaan Terakhir:</strong> <span x-text="machine.pemeriksaan_terakhir ? new Date(machine.pemeriksaan_terakhir.tanggalInput).toLocaleDateString('id-ID', {day: '2-digit', month: 'short', year: 'numeric'}) : '-'"></span></p>
                            <p><strong>Oleh Operator:</strong> <span x-text="machine.pemeriksaan_terakhir ? machine.pemeriksaan_terakhir.operator.name : '-'"></span></p>
                        </div>
                        
                        <div class="mt-auto pt-4 text-right">
                            <a x-show="machine.pemeriksaan_terakhir" :href="`/operator/inspeksi/riwayat-saya/${machine.pemeriksaan_terakhir?.pemeriksaanID}`" 
                               class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                Lihat Detail Terakhir
                            </a>
                            <span x-show="!machine.pemeriksaan_terakhir" class="text-xs text-gray-400">Belum ada riwayat</span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</x-layout>