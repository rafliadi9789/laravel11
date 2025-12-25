<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    {{-- Salam Sambutan --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Dashboard Maintenance Engineer</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400">Selamat Datang, {{ $user->name }}!</p>
    </div>

    {{-- Kartu KPI --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- KPI 1: Laporan Baru --}}
        <div class="bg-red-100 dark:bg-red-800/40 p-6 rounded-xl shadow-lg border border-red-300 dark:border-red-700">
            <div class="flex items-center">
                <div class="shrink-0 bg-red-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-red-800 dark:text-red-300">Laporan Kerusakan Baru</p>
                    <p class="text-2xl font-bold text-red-900 dark:text-white">{{ $laporanBaru ?? 0 }}</p>
                </div>
            </div>
        </div>
        {{-- KPI 2: Perbaikan Berlangsung --}}
        <div class="bg-yellow-100 dark:bg-yellow-800/40 p-6 rounded-xl shadow-lg border border-yellow-300 dark:border-yellow-700">
            <div class="flex items-center">
                <div class="shrink-0 bg-yellow-500 rounded-md p-3">
                     <svg class="h-6 w-6 text-gray" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-yellow-800 dark:text-yellow-300">Perbaikan Sedang Berlangsung</p>
                    <p class="text-2xl font-bold text-yellow-900 dark:text-white">{{ $perbaikanBerlangsung ?? 0 }}</p>
                </div>
            </div>
        </div>
        {{-- KPI 3: Selesai Bulan Ini --}}
        <div class="bg-green-100 dark:bg-green-800/40 p-6 rounded-xl shadow-lg border border-green-300 dark:border-green-700">
            <div class="flex items-center">
                <div class="shrink-0 bg-green-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-green-800 dark:text-green-300">Selesai Dikerjakan Bulan Ini</p>
                    <p class="text-2xl font-bold text-green-900 dark:text-white">{{ $perbaikanSelesaiBulanIni ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Konten Utama: Tabel & Grafik --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Kolom Kiri: Tabel Laporan Mendesak --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Laporan Terbaru Membutuhkan Perhatian</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    {{-- ... (kode thead tabel) ... --}}
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($daftarLaporanUrgent as $laporan)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($laporan->tanggalLaporan)->isoFormat('D MMM YY, HH:mm') }}
                                </td>
                                <td class="px-4 py-3 whitespace-normal text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $laporan->mesin->namaMesin ?? 'N/A' }}
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $laporan->mesin->lokasiMesin->namaLokasi ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ $laporan->pelapor->name ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('me.laporanKerusakan.show', ['laporanKerusakan' => $laporan->laporanID]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Lihat Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                                    Tidak ada laporan kerusakan baru. Kerja bagus!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan: Grafik Laporan per Lokasi --}}
        <div class="lg:col-span-1 bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Total Laporan per Lokasi</h3>
            <div class="h-80 w-full">
                <canvas id="laporanPerLokasiChart"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Data untuk Chart dari Controller
            const chartData = @json($chartLokasiData);

            if (chartData && chartData.labels && chartData.labels.length > 0) {
                const ctx = document.getElementById('laporanPerLokasiChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: 'Jumlah Laporan',
                            data: chartData.data,
                            backgroundColor: 'rgba(139, 92, 246, 0.6)', // Warna ungu
                            borderColor: 'rgba(139, 92, 246, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y', // Membuat bar menjadi horizontal agar nama lokasi mudah dibaca
                        scales: {
                            x: { beginAtZero: true, ticks: { stepSize: 1 } }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            } else {
                const canvas = document.getElementById('laporanPerLokasiChart');
                const ctx = canvas.getContext('2d');
                ctx.textAlign = 'center';
                ctx.fillStyle = '#9ca3af';
                ctx.fillText('Belum ada data laporan untuk ditampilkan.', canvas.width / 2, canvas.height / 2);
            }
        });
    </script>
    @endpush
</x-layout>