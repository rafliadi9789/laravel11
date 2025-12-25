<x-layout>
    <x-slot:title>{{ $title }}</x-slot>
    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6">{{ $title }}</h2>
        <form action="{{ route('admin.template-checklist.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="namaTemplate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Template</label>
                <input type="text" name="namaTemplate" id="namaTemplate" value="{{ old('namaTemplate') }}" required class="mt-1 block w-full border-gray-300 rounded-md ...">
                @error('namaTemplate') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="mt-1 block w-full border-gray-300 rounded-md ...">{{ old('deskripsi') }}</textarea>
            </div>
            <div>
                <label for="jenisMesinID" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tugaskan ke Jenis Mesin (Opsional)</label>
                <select name="jenisMesinID" id="jenisMesinID" class="mt-1 block w-full border-gray-300 rounded-md ...">
                    <option value="">-- Template Umum (Tidak untuk jenis spesifik) --</option>
                    @foreach($jenisMesins as $jenis)
                        <option value="{{ $jenis->jenisMesinID }}" {{ old('jenisMesinID') == $jenis->jenisMesinID ? 'selected' : '' }}>{{ $jenis->namaJenisMesin }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.template-checklist.index') }}" class="px-4 py-2 bg-gray-200 ...">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 ...">Simpan</button>
            </div>
        </form>
    </div>
</x-layout>