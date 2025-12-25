<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    {{-- Salam Sambutan --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Dashboard Administrator</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400">Selamat Datang, Super Admin!</p>
    </div>

    {{-- Kartu KPI 4 Kolom --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-100 dark:bg-blue-800/40 p-6 rounded-xl shadow-lg border border-blue-300 dark:border-blue-700">
            <p class="text-sm font-medium text-blue-800 dark:text-blue-300">Total Pengguna</p>
            <p class="text-3xl font-bold text-blue-900 dark:text-white">{{ $totalPengguna ?? 0 }}</p>
        </div>
        <div class="bg-green-100 dark:bg-green-800/40 p-6 rounded-xl shadow-lg border border-green-300 dark:border-green-700">
            <p class="text-sm font-medium text-green-800 dark:text-green-300">Total Mesin</p>
            <p class="text-3xl font-bold text-green-900 dark:text-white">{{ $totalMesin ?? 0 }}</p>
        </div>
        <div class="bg-purple-100 dark:bg-purple-800/40 p-6 rounded-xl shadow-lg border border-purple-300 dark:border-purple-700">
            <p class="text-sm font-medium text-purple-800 dark:text-purple-300">Total Lokasi</p>
            <p class="text-3xl font-bold text-purple-900 dark:text-white">{{ $totalLokasi ?? 0 }}</p>
        </div>
        <div class="bg-teal-100 dark:bg-teal-800/40 p-6 rounded-xl shadow-lg border border-teal-300 dark:border-teal-700">
            <p class="text-sm font-medium text-teal-800 dark:text-teal-300">Inspeksi Hari Ini</p>
            <p class="text-3xl font-bold text-teal-900 dark:text-white">{{ $inspeksiHariIni ?? 0 }}</p>
        </div>
    </div>

    {{-- Konten Utama: 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Kolom Kiri --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Grafik Aktivitas Inspeksi Mingguan --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Aktivitas Inspeksi (7 Hari Terakhir)</h3>
                <div class="h-80"><canvas id="aktivitasChart"></canvas></div>
            </div>
            {{-- Tabel Pengguna Terbaru --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Pengguna Baru Ditambahkan</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Nama</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Email</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Role</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($penggunaTerbaru as $p)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $p->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $p->email }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $p->role }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-10 text-center text-sm text-gray-500">Tidak ada pengguna baru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="lg:col-span-1 space-y-8">
            {{-- Grafik Distribusi Role --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Distribusi Pengguna</h3>
                {{-- PERBAIKAN: Tinggi kontainer diubah dari h-64 menjadi h-80 --}}
                <div class="h-80 relative"><canvas id="roleChart"></canvas></div>
            </div>
            {{-- Kartu Aksi Cepat --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.users.index') }}" class="w-full flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-gray-700 text-white font-medium rounded-lg shadow-md transition-colors duration-150">Manajemen Pengguna</a>
                    <a href="{{ route('admin.users.create') }}" class="w-full flex items-center justify-center px-4 py-3 bg-green-600 hover:bg-gray-700 text-white font-medium rounded-lg shadow-md transition-colors duration-150">Tambah Pengguna Baru</a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDarkMode = document.documentElement.classList.contains('dark');
            const textColor = isDarkMode ? '#d1d5db' : '#374151';

            // Data dari Controller
            const roleData = @json($chartRoleData);
            const aktivitasData = @json($chartAktivitasData);

            // 1. Render Grafik Distribusi Role (Doughnut Chart)
            if (document.getElementById('roleChart') && roleData && roleData.labels && roleData.labels.length > 0) {
                const roleCtx = document.getElementById('roleChart').getContext('2d');
                new Chart(roleCtx, {
                    type: 'doughnut',
                    data: {
                        labels: roleData.labels,
                        datasets: [{
                            label: 'Jumlah Pengguna',
                            data: roleData.data,
                            backgroundColor: ['#3b82f6', '#10b981', '#8b5cf6', '#6b7280'],
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom', // PERBAIKAN: Posisi legenda di bawah
                                labels: { color: textColor }
                            }
                        }
                    }
                });
            }

            // 2. Render Grafik Aktivitas Inspeksi (Line Chart)
            if (document.getElementById('aktivitasChart') && aktivitasData && aktivitasData.labels && aktivitasData.labels.length > 0) {
                const aktivitasCtx = document.getElementById('aktivitasChart').getContext('2d');
                new Chart(aktivitasCtx, {
                    type: 'line',
                    data: {
                        labels: aktivitasData.labels,
                        datasets: [{
                            label: 'Jumlah Inspeksi',
                            data: aktivitasData.data,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: { 
                        responsive: true, 
                        maintainAspectRatio: false, 
                        scales: { 
                            y: { beginAtZero: true, ticks: { stepSize: 1, color: textColor } },
                            x: { ticks: { color: textColor } }
                        },
                        plugins: {
                            legend: { labels: { color: textColor } }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-layout>