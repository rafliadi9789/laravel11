<x-layout>
    <x-slot:title>{{ $title ?? 'Update Status Pengerjaan Jadwal' }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('me.jadwalPerbaikan.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Jadwal Perbaikan
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-2">
            Update Status Pengerjaan Jadwal
        </h2>
        <div class="text-sm text-gray-600 dark:text-gray-400 mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            <p>Jadwal ID: <span class="font-medium">{{ $jadwalPerbaikan->jadwalID }}</span></p>
            <p>Untuk Mesin: <span class="font-medium">{{ $jadwalPerbaikan->laporanKerusakan->mesin->namaMesin ?? 'N/A' }} ({{ $jadwalPerbaikan->laporanKerusakan->mesin->kodeMesin ?? 'N/A' }})</span></p>
            <p>Tanggal Jadwal Mulai: <span class="font-medium">{{ \Carbon\Carbon::parse($jadwalPerbaikan->tanggalJadwalMulai)->isoFormat('dddd, D MMMM D YYYY, HH:mm') }}</span></p>
        </div>

        {{-- Pindahkan x-data ke elemen pembungkus form atau bagian yang relevan --}}
        <form action="{{ route('me.jadwalPerbaikan.updateStatusPengerjaan', ['jadwalPerbaikan' => $jadwalPerbaikan->jadwalID]) }}" 
              method="POST" 
              class="space-y-6" 
              x-data="{ statusPengerjaan: '{{ old('statusPengerjaanME', $jadwalPerbaikan->statusPengerjaanME) }}' }">
            @csrf
            @method('PATCH')

            <div>
                <label for="statusPengerjaanME" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status Pengerjaan Baru</label>
                <select id="statusPengerjaanME" name="statusPengerjaanME" required 
                       class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                       @change="statusPengerjaan = $event.target.value"> {{-- Update variabel saat berubah --}}
                    <option value="">-- Pilih Status --</option>
                    @foreach($statusPengerjaanOptions as $status)
                        <option value="{{ $status }}" {{ $jadwalPerbaikan->statusPengerjaanME == $status ? 'selected' : '' }}> {{-- Gunakan nilai dari database untuk selected awal --}}
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
                @error('statusPengerjaanME')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Field Tanggal Aktual Selesai, hanya tampil jika status SelesaiOlehME dipilih --}}
            <div x-show="statusPengerjaan === 'SelesaiOlehME'" class="mt-4 transition-all duration-500 ease-in-out" x-collapse>
                <label for="tanggalAktualSelesaiOlehME" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal & Waktu Aktual Selesai</label>
                <input type="datetime-local" name="tanggalAktualSelesaiOlehME" id="tanggalAktualSelesaiOlehME" 
                       value="{{ old('tanggalAktualSelesaiOlehME', $jadwalPerbaikan->tanggalAktualSelesaiOlehME ? \Carbon\Carbon::parse($jadwalPerbaikan->tanggalAktualSelesaiOlehME)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                       class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                @error('tanggalAktualSelesaiOlehME')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="catatanHasilPerbaikanME" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Catatan Hasil Perbaikan (Opsional)</label>
                <textarea name="catatanHasilPerbaikanME" id="catatanHasilPerbaikanME" rows="4"
                          class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                          placeholder="Deskripsikan hasil perbaikan atau alasan penundaan/pembatalan...">{{ old('catatanHasilPerbaikanME', $jadwalPerbaikan->catatanHasilPerbaikanME) }}</textarea>
                @error('catatanHasilPerbaikanME')
                    <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-5">
                <div class="flex justify-end">
                    <a href="{{ route('me.jadwalPerbaikan.index') }}" class="bg-white dark:bg-gray-700 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Batal
                    </a>
                    <button type="submit"
                            class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Update Status Pengerjaan
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layout>