<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    {{-- Header dengan Tombol Kembali dan Laporkan Rusak --}}
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('operator.inspeksi.pilihMesinForLocation', ['lokasiMesin' => $mesin->lokasiID]) }}"
           class="inline-flex items-center px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 text-sm font-medium rounded-md dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
            Kembali ke Pilih Mesin
        </a>
        
        <form action="{{ route('operator.inspeksi.store') }}" method="POST" id="formLaporkanRusak" class="inline">
            @csrf
            <input type="hidden" name="mesinID" value="{{ $mesin->mesinID }}">
            <input type="hidden" name="templateID" value="{{ $template->templateID }}">
            <input type="hidden" name="statusPemeriksaanKeseluruhan" value="Rusak">
           <button type="submit"
                onclick="return confirm('Anda yakin ingin melaporkan mesin ini sebagai RUSAK? Tindakan ini akan menyimpan checklist dengan semua item bertanda NG.')"
                class="px-4 py-2 border border-red-500 text-red-600 hover:bg-red-500 hover:text-white dark:border-red-400 dark:text-red-400 dark:hover:bg-red-500 dark:hover:text-white text-sm font-medium rounded-md shadow-sm transition">
                Laporkan Mesin Rusak
           </button>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        {{-- Info Mesin --}}
        <div class="mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">Form Checklist: {{ $template->namaTemplate }}</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">Untuk Mesin: <span class="font-medium">{{ $mesin->namaMesin }} ({{ $mesin->kodeMesin }})</span></p>
        </div>

        @if($groupedItems->isNotEmpty())
            <form action="{{ route('operator.inspeksi.store') }}" method="POST" id="formChecklistUtama">
                @csrf
                <input type="hidden" name="mesinID" value="{{ $mesin->mesinID }}">
                <input type="hidden" name="templateID" value="{{ $template->templateID }}">
                
                <div class="flex justify-end mb-4">
                    <button type="button" id="tombolSemuaOk" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-md shadow-sm">Tandai Semua OK</button>
                </div>

                {{-- Struktur Akordion --}}
                <div class="space-y-4">
                    @foreach ($groupedItems as $kategoriUtama => $subKategoriGroup)
                        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex justify-between items-center p-4 text-left">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $kategoriUtama }}</h3>
                                <svg class="w-6 h-6 text-gray-500 transform transition-transform" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div x-show="open" x-collapse class="px-4 pb-4 space-y-3">
                                @foreach ($subKategoriGroup as $subKategori => $items)
                                    <div class="border dark:border-gray-600 rounded-lg" x-data="{ open: true }">
                                        <button type="button" @click="open = !open" class="w-full flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-t-lg">
                                            <h4 class="font-semibold text-gray-700 dark:text-gray-200">{{ $subKategori }}</h4>
                                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                                        </button>
                                        <div x-show="open" x-collapse>
                                            <div class="overflow-x-auto">
                                                {{-- Tabel untuk Item Pemeriksaan --}}
                                                <table class="min-w-full">
                                                    <thead class="bg-gray-100 dark:bg-gray-700/50">
                                                        <tr>
                                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-2/5">Item Pemeriksaan</th>
                                                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-1/5">Standar</th>
                                                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-1/5">Kondisi</th>
                                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase w-1/5">Catatan</th>
                                                        </tr>
                                                    </thead>
                                                    @foreach ($items as $item)
                                                    <tr class="border-t dark:border-gray-700">
                                                        {{-- Kolom Item Pemeriksaan --}}
                                                        <td class="p-3 text-sm font-medium text-gray-900 dark:text-white">
                                                            {{ $item->namaItemPemeriksaan }}
                                                        </td>
                                                        {{-- Kolom Standar --}}
                                                        <td class="p-3 text-sm text-center text-gray-500 dark:text-gray-400">
                                                            {{ $item->standarAcuan ?: '-' }}
                                                        </td>
                                                        {{-- Kolom Kondisi OK/NG --}}
                                                        <td class="p-3 text-sm">
                                                            <div class="flex items-center justify-center space-x-4">
                                                                <label class="flex items-center cursor-pointer"><input type="radio" name="kondisi[{{ $item->itemChecklistID }}]" value="OK" class="form-radio h-4 w-4 text-green-600 ..." required><span class="ml-2 text-green-700 dark:text-green-400">OK</span></label>
                                                                <label class="flex items-center cursor-pointer"><input type="radio" name="kondisi[{{ $item->itemChecklistID }}]" value="NG" class="form-radio h-4 w-4 text-red-600 ..."><span class="ml-2 text-red-700 dark:text-red-400">NG</span></label>
                                                            </div>
                                                        </td>
                                                        {{-- Kolom Catatan --}}
                                                        <td class="p-3">
                                                            <input type="text" name="catatan[{{ $item->itemChecklistID }}]" placeholder="-" class="w-full text-sm border-gray-300 rounded-md shadow-sm ...">
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- Tombol Simpan --}}
                <div class="mt-8 pt-5 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex justify-end">
                        <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-lg transition">
                            Simpan Hasil Inspeksi
                        </button>
                    </div>
                </div>
            </form>
        @else
            <p class="text-center text-gray-500 dark:text-gray-400 py-8">Tidak ada item checklist yang ditemukan untuk template ini.</p>
        @endif
    </div>
</x-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tombolSemuaOk = document.getElementById('tombolSemuaOk');
        if (tombolSemuaOk) {
            tombolSemuaOk.addEventListener('click', function () {
                const semuaRadioKondisi = document.querySelectorAll('input[type="radio"][name^="kondisi["]');
                semuaRadioKondisi.forEach(function(radio) {
                    if (radio.value === 'OK') {
                        radio.checked = true;
                    }
                });
            });
        }
    });
</script>