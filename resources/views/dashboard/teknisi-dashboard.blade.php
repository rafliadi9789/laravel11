<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    {{-- Salam Sambutan --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Dashboard Teknisi</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400">Selamat Datang, {{ $user->name }}!</p>
    </div>

    {{-- Konten Utama: Grid 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ============================================= --}}
        {{-- == KOLOM KIRI (GRAFIK UTAMA) == --}}
        {{-- ============================================= --}}
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 h-full">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Ringkasan Kondisi Mesin di {{ $user->lokasiMesin->namaLokasi ?? 'Area Anda' }}</h3>
                <div class="h-[450px]"><canvas id="kondisiMesinChart"></canvas></div>
            </div>
        </div>

        {{-- ============================================= --}}
        {{-- == KOLOM KANAN (AKSI & INFO PENTING) == --}}
        {{-- ============================================= --}}
        <div class="lg:col-span-1 space-y-8">
            
            {{-- Kartu Tugas Menunggu --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 text-center">
                <p class="text-base font-medium text-gray-500 dark:text-gray-400">Tugas Verifikasi Menunggu</p>
                <p class="text-6xl font-bold text-yellow-500 dark:text-yellow-400 my-2">{{ $tugasMenunggu ?? 0 }}</p>
                <a href="{{ route('teknisi.tugas.verifikasi') }}" class="mt-2 w-full inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition">
                    Lihat Detail Tugas
                </a>
            </div>

            {{-- Kartu Mesin Perlu Perhatian --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Mesin Perlu Perhatian</h3>
                <div class="space-y-3">
                    @forelse($mesinBermasalah as $mesin)
                        <div class="flex justify-between items-center text-sm p-2 rounded-md @if(Str::contains(strtolower($mesin->statusAktual), 'rusak')) bg-red-100 dark:bg-red-800/50 @else bg-yellow-100 dark:bg-yellow-800/50 @endif">
                            <div>
                                <p class="font-bold text-gray-800 dark:text-gray-200">{{ $mesin->namaMesin }}</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">{{ $mesin->statusAktual }}</p>
                            </div>
                            <span class="font-bold @if(Str::contains(strtolower($mesin->statusAktual), 'rusak')) text-red-600 dark:text-red-300 @else text-yellow-600 dark:text-yellow-300 @endif">
                                {{ $mesin->jumlah_rusak > 0 ? $mesin->jumlah_rusak . ' Lpr' : '' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-center text-gray-500 dark:text-gray-400 py-4">Semua mesin dalam kondisi normal. Kerja bagus!</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDarkMode = document.documentElement.classList.contains('dark');
            const textColor = isDarkMode ? '#d1d5db' : '#6b7280';
            
            // Grafik Kondisi Mesin (Horizontal Bar Chart)
            const kondisiData = @json($chartKondisiData);
            if (document.getElementById('kondisiMesinChart') && kondisiData.labels) {
                const kondisiCtx = document.getElementById('kondisiMesinChart').getContext('2d');
                new Chart(kondisiCtx, {
                    type: 'bar', // Menggunakan bar chart
                    data: {
                        labels: kondisiData.labels,
                        datasets: [{
                            label: 'Jumlah Mesin',
                            data: kondisiData.data,
                            backgroundColor: [
                                'rgba(34, 197, 94, 0.7)',  // Hijau untuk Normal
                                'rgba(234, 179, 8, 0.7)', // Kuning untuk Tidak Normal
                                'rgba(239, 68, 68, 0.7)'   // Merah untuk Rusak
                            ],
                            borderColor: [
                                'rgba(34, 197, 94, 1)',
                                'rgba(234, 179, 8, 1)',
                                'rgba(239, 68, 68, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        indexAxis: 'y', // MEMBUAT GRAFIK MENJADI HORIZONTAL
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { beginAtZero: true, ticks: { stepSize: 1, color: textColor } },
                            y: { ticks: { color: textColor } }
                        },
                        plugins: {
                            legend: { display: false } // Sembunyikan legenda karena sudah jelas dari label
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-layout>