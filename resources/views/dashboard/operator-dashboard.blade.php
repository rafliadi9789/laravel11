<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    {{-- Salam Sambutan --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Dashboard Operator</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400">Selamat Datang, {{ $user->name }}!</p>
        @if($user->lokasiMesin) {{-- Tampilkan lokasi jika user adalah Operator/Teknisi yang punya lokasi_id --}}
            <p class="text-md text-gray-500 dark:text-gray-400">Lokasi Tugas Anda: <span class="font-semibold">{{ $user->lokasiMesin->namaLokasi }}</span></p>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        {{-- Kartu 1: Status Mesin Terakhir Diperiksa (Contoh menempati 2 kolom di layar lg) --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
            <div class="flex items-center mb-4">
                <svg class="h-7 w-7 text-blue-500 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Status Mesin Terakhir Diperiksa</h3>
            </div>

            @if($pemeriksaanTerakhir && $pemeriksaanTerakhir->mesin)
                <div class="space-y-1 text-sm mb-3">
                    <p><strong class="font-medium text-gray-500 dark:text-gray-400">Mesin:</strong> <span class="text-gray-800 dark:text-gray-100">{{ $pemeriksaanTerakhir->mesin->namaMesin }} ({{ $pemeriksaanTerakhir->mesin->kodeMesin }})</span></p>
                    <p><strong class="font-medium text-gray-500 dark:text-gray-400">Lokasi:</strong> <span class="text-gray-800 dark:text-gray-100">{{ $pemeriksaanTerakhir->mesin->lokasiMesin->namaLokasi ?? 'N/A' }}</span></p>
                    <p><strong class="font-medium text-gray-500 dark:text-gray-400">Diperiksa pada:</strong> <span class="text-gray-800 dark:text-gray-100">{{ \Carbon\Carbon::parse($pemeriksaanTerakhir->tanggalInput)->isoFormat('dddd, D MMMM YYYY, HH:mm') }}</span></p>
                </div>
                {{-- Indikator Status Mesin Lingkaran --}}
            <div class="my-6 flex flex-col items-center justify-center">
                @php
                    $statusAktual = $pemeriksaanTerakhir->mesin->statusAktual;
                    $bgColor = 'bg-gray-400'; // Default
                    $textColor = 'text-white';
                    $statusText = $statusAktual;

                    if ($statusAktual == 'Normal') {
                        $bgColor = 'bg-green-500';
                    } elseif (Str::contains(strtolower($statusAktual), 'tidak normal')) {
                        $bgColor = 'bg-yellow-400';
                        $textColor = 'text-yellow-800'; // Kontras lebih baik dengan kuning terang
                        $statusText = 'Tidak Normal'; // Ringkas
                    } elseif (Str::contains(strtolower($statusAktual), 'rusak')) {
                        $bgColor = 'bg-red-500';
                        $statusText = 'Rusak'; // Ringkas
                    } elseif (Str::contains(strtolower($statusAktual), 'dijadwalkan')) {
                        $bgColor = 'bg-purple-500';
                        $statusText = 'Dijadwalkan';
                    } elseif (Str::contains(strtolower($statusAktual), 'menunggu verifikasi')) {
                        $bgColor = 'bg-blue-500';
                        $statusText = 'Verifikasi';
                    }
                @endphp

                <div class="w-32 h-32 rounded-full flex items-center justify-center {{ $bgColor }} shadow-lg">
                    <span class="text-xl font-bold {{ $textColor }}">{{ $statusText }}</span>
                </div>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Status Aktual Mesin</p>
            </div>
            @else
                <div class="py-10 text-center">
                    <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" > <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /> </svg>
                    <p class="mt-3 text-md font-medium text-gray-700 dark:text-gray-300">Belum ada data pemeriksaan terbaru.</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Silakan lakukan input pemeriksaan.</p>
                </div>
            @endif
            
           {{-- Kartu Progres/Pengingat (diganti dengan grafik) --}}
            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                <h4 class="text-md font-semibold text-gray-700 dark:text-gray-300 mb-3 text-center">Tren Status Mesin (7 Hari Terakhir)</h4>
                @if($pemeriksaanTerakhir && $pemeriksaanTerakhir->mesin)
                    <div class="bg-gray-50 dark:bg-gray-700/30 p-4 rounded-lg">
                        <canvas id="statusMesinChart"></canvas>
                    </div>
                @else
                    <p class="text-sm text-center text-gray-500 dark:text-gray-400">Data tidak cukup untuk menampilkan grafik.</p>
                @endif
            </div>
        </div>

        {{-- Kartu 2: Aksi Cepat (Menempati 1 kolom di layar lg) --}}
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <div class="flex items-center mb-3">
                    <svg class="h-7 w-7 text-green-500 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Aksi Cepat</h3>
                </div>
                <div class="space-y-3">
                    {{-- Tombol 1: Input Pemeriksaan Rutin --}}
                    <a href="{{ route('operator.inspeksi.pilihLokasi') }}" class="w-full flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-md transition-colors duration-150">
                        {{-- Ikon Clipboard/Checklist --}}
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd" d="M10.5 3.75a.75.75 0 01.75.75v1.5h1.5a.75.75 0 010 1.5h-1.5v1.5a.75.75 0 01-1.5 0v-1.5h-1.5a.75.75 0 010-1.5h1.5v-1.5a.75.75 0 01.75-.75z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M4.5 1.5A2.25 2.25 0 002.25 3.75v16.5A2.25 2.25 0 004.5 22.5h15A2.25 2.25 0 0021.75 20.25V3.75A2.25 2.25 0 0019.5 1.5h-15zm13.5 1.5H6a.75.75 0 000 1.5h12a.75.75 0 000-1.5zm-12 3.75a.75.75 0 01.75-.75h10.5a.75.75 0 010 1.5H6.75a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
                        </svg>
                        <span class="ml-2">Input Pemeriksaan Rutin</span>
                    </a>
                    
                    {{-- Tombol 2: Layout Mesin Produksi (S) --}}
                    <a href="#" class="w-full flex items-center justify-center px-4 py-3 bg-teal-500 hover:bg-teal-600 text-white font-medium rounded-lg shadow-md transition-colors duration-150">
                        {{-- Ikon Layout/Kolom --}}
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd" d="M3 6a3 3 0 013-3h12a3 3 0 013 3v12a3 3 0 01-3 3H6a3 3 0 01-3-3V6zm4.5 9a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM15 15a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM7.5 9a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM15 9a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" clip-rule="evenodd" />
                        </svg>
                        <span class="ml-2">Layout Mesin Produksi (S)</span>
                    </a>

                    {{-- Tombol 3: Riwayat Pemeriksaan Saya --}}
                    <a href="{{ route('operator.inspeksi.riwayatSaya') }}" class="w-full flex items-center justify-center px-4 py-3 bg-indigo-500 hover:bg-indigo-600 text-white font-medium rounded-lg shadow-md transition-colors duration-150">
                        {{-- Ikon Jam/Riwayat --}}
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd" />
                        </svg>
                        <span class="ml-2">Riwayat Pemeriksaan Saya</span>
                    </a>
                </div>
            </div>

            {{-- ========================================================== --}}
            {{-- == KARTU BARU: PROGRESS HARIAN (TAMBAHKAN BLOK INI) == --}}
            {{-- ========================================================== --}}
            {{-- Kartu Progress Harian - Versi Final (1 Operator 1 Mesin) --}}
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <div class="flex items-center mb-3">
                     <svg class="h-7 w-7 text-purple-500 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-1.148 0-2.092.944-2.092 2.092v15.316c0 1.148.944 2.092 2.092 2.092h10.5c1.148 0 2.092-.944 2.092-2.092V10.125M10.125 2.25h4.5M10.125 2.25v4.5M10.125 6.75h4.5M16.875 11.625c.398 0 .75.324.75.75v3.375c0 .426-.352.75-.75.75h-3.375a.75.75 0 01-.75-.75v-3.375c0-.426.352-.75.75-.75h3.375z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Tugas Harian Anda
                    </h3>
                </div>
                
                {{-- Cek apakah operator sudah ditugaskan sebuah mesin --}}
                @if($mesinTugas)
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">
                        Mesin: <span class="font-bold text-gray-700 dark:text-gray-200">{{ $mesinTugas->namaMesin }}</span>
                    </p>

                    <div class="flex justify-between items-baseline mb-1">
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            @if($sudahInspeksiHariIni)
                                1 dari 1 Mesin Selesai
                            @else
                                0 dari 1 Mesin Selesai
                            @endif
                        </p>
                        <p class="text-sm font-bold text-blue-600 dark:text-blue-400">
                            {{ $persentaseSelesai }}%
                        </p>
                    </div>
                    
                    {{-- Progress Bar --}}
                    <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                        <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $persentaseSelesai }}%"></div>
                    </div>
                @else
                    {{-- Pesan jika operator belum ditugaskan mesin sama sekali --}}
                    <p class="text-sm text-center text-gray-500 dark:text-gray-400">Anda belum ditugaskan ke mesin manapun. Hubungi Admin.</p>
                @endif
            </div>
            {{-- ========================================================== --}}
        </div>
    </div>
    @push('scripts')
@if($pemeriksaanTerakhir && $pemeriksaanTerakhir->mesin && !empty($chartData['labels']))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctxStatusMesin = document.getElementById('statusMesinChart');
        if (ctxStatusMesin) {
            new Chart(ctxStatusMesin, {
                type: 'line', // Jenis grafik: line, bar, pie, dll.
                data: {
                    labels: @json($chartData['labels']),
                    datasets: @json($chartData['datasets'])
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // Biarkan chart mengisi kontainer
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1 // Agar sumbu Y hanya menampilkan angka bulat jika datanya count
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        }
                    }
                }
            });
        }
    });
</script>
@endif
@endpush
</x-layout>