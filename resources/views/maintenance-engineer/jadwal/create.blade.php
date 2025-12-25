<x-layout>
    <x-slot:title>{{ $title ?? 'Buat Jadwal Perbaikan' }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('me.laporanKerusakan.show', ['laporanKerusakan' => $laporanKerusakan->laporanID]) }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Detail Laporan Kerusakan
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-2">
            Buat Jadwal Perbaikan
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            Untuk Laporan ID: <span class="font-medium">{{ $laporanKerusakan->laporanID }}</span> - Mesin: <span class="font-medium">{{ $laporanKerusakan->mesin->namaMesin ?? 'N/A' }} ({{ $laporanKerusakan->mesin->kodeMesin ?? 'N/A' }})</span>
        </p>

        <form action="{{ route('me.jadwalPerbaikan.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="laporanKerusakanID" value="{{ $laporanKerusakan->laporanID }}">

            <div>
                <label for="tanggalJadwalMulai" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal & Waktu Mulai Perbaikan Direncanakan</label>
                <input type="datetime-local" name="tanggalJadwalMulai" id="tanggalJadwalMulai" value="{{ old('tanggalJadwalMulai') }}" required 
                       class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                @error('tanggalJadwalMulai')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggalJadwalSelesaiTarget" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Target Tanggal & Waktu Selesai Perbaikan</label>
                <input type="datetime-local" name="tanggalJadwalSelesaiTarget" id="tanggalJadwalSelesaiTarget" value="{{ old('tanggalJadwalSelesaiTarget') }}" required
                       class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                @error('tanggalJadwalSelesaiTarget')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="personelLapangan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Personel Lapangan Ditugaskan (Nama/Tim)</label>
                <input type="text" name="personelLapangan" id="personelLapangan" value="{{ old('personelLapangan') }}"
                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                       placeholder="Contoh: Tim Teknisi Alpha, Budi & Anto">
                @error('personelLapangan')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="instruksiPerbaikan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Instruksi Perbaikan</label>
                <textarea name="instruksiPerbaikan" id="instruksiPerbaikan" rows="4"
                          class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                          placeholder="Deskripsikan langkah-langkah atau instruksi khusus untuk perbaikan...">{{ old('instruksiPerbaikan') }}</textarea>
                @error('instruksiPerbaikan')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status Pengerjaan ME akan default 'Dijadwalkan' dari controller/migrasi, jadi tidak perlu input di form ini --}}

            <div class="pt-5">
                <div class="flex justify-end">
                    <button type="button" onclick="window.history.back()" class="bg-white dark:bg-gray-700 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Batal
                    </button>
                    <button type="submit"
                            class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Simpan Jadwal Perbaikan
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layout>