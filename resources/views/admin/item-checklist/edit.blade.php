<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.template-checklist.items.index', $template->templateID) }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Item
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-2">
            Edit Item Checklist
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            Untuk Template: <span class="font-medium">{{ $template->namaTemplate }}</span>
        </p>

        <form action="{{ route('admin.items.update', $item->itemChecklistID) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')
            
            {{-- Kategori Utama --}}
            <div>
                <label for="kategori_utama" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori Utama</label>
                <select name="kategori_utama" id="kategori_utama" required class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                    <option value="">-- Pilih Kategori Utama --</option>
                    @foreach ($kategoriUtamaOptions as $kategori)
                        <option value="{{ $kategori }}" {{ old('kategori_utama', $item->kategori_utama) == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                    @endforeach
                </select>
                @error('kategori_utama') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Sub Kategori --}}
            <div>
                <label for="sub_kategori" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sub Kategori</label>
                <select name="sub_kategori" id="sub_kategori" required class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                    <option value="">-- Pilih Sub Kategori --</option>
                    @foreach ($subKategoriOptions as $subKategori)
                        <option value="{{ $subKategori }}" {{ old('sub_kategori', $item->sub_kategori) == $subKategori ? 'selected' : '' }}>{{ $subKategori }}</option>
                    @endforeach
                </select>
                @error('sub_kategori') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            
            {{-- Nama Item Pemeriksaan (Soal) --}}
            <div>
                <label for="namaItemPemeriksaan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Item Pemeriksaan (Soal Checklist)</label>
                <textarea name="namaItemPemeriksaan" id="namaItemPemeriksaan" rows="3" required class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('namaItemPemeriksaan', $item->namaItemPemeriksaan) }}</textarea>
                @error('namaItemPemeriksaan') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Standar Acuan --}}
            <div>
                <label for="standarAcuan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Standar Acuan (Opsional)</label>
                <input type="text" name="standarAcuan" id="standarAcuan" value="{{ old('standarAcuan', $item->standarAcuan) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                @error('standarAcuan') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Urutan Tampil --}}
            <div>
                <label for="urutanTampil" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Urutan Tampil</label>
                <input type="number" name="urutanTampil" id="urutanTampil" value="{{ old('urutanTampil', $item->urutanTampil) }}" required class="mt-1 block w-1/4 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                @error('urutanTampil') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            
            <div class="flex justify-end space-x-4 pt-5 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.template-checklist.items.index', $template->templateID) }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update Perubahan</button>
            </div>
        </form>
    </div>
</x-layout>