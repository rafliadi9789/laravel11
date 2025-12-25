<x-layout>
    <x-slot:title>{{ $title }}</x-slot>
    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6">{{ $title }}</h2>
        <form action="{{ route('admin.jenis-mesin.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="namaJenisMesin" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Jenis Mesin</label>
                <input type="text" name="namaJenisMesin" id="namaJenisMesin" value="{{ old('namaJenisMesin') }}" required class="mt-1 block w-full border-gray-300 rounded-md ...">
                @error('namaJenisMesin') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="deskripsiJenisMesin" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi (Opsional)</label>
                <textarea name="deskripsiJenisMesin" id="deskripsiJenisMesin" rows="3" class="mt-1 block w-full border-gray-300 rounded-md ...">{{ old('deskripsiJenisMesin') }}</textarea>
                @error('deskripsiJenisMesin') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.jenis-mesin.index') }}" class="px-4 py-2 bg-gray-200 ...">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 ...">Simpan</button>
            </div>
        </form>
    </div>
</x-layout>