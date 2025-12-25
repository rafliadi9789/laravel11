<x-layout>
    <x-slot:title>{{ $title }}</x-slot>
    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6">Edit: {{ $template->namaTemplate }}</h2>
        <form action="{{ route('admin.template-checklist.update', $template->templateID) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')
            <div>
                <label for="namaTemplate" class="block ...">Nama Template</label>
                <input type="text" name="namaTemplate" id="namaTemplate" value="{{ old('namaTemplate', $template->namaTemplate) }}" required class="mt-1 block w-full ...">
                @error('namaTemplate') <p class="mt-1 ...">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="deskripsi" class="block ...">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="mt-1 block w-full ...">{{ old('deskripsi', $template->deskripsi) }}</textarea>
            </div>
            <div>
                <label for="jenisMesinID" class="block ...">Tugaskan ke Jenis Mesin (Opsional)</label>
                <select name="jenisMesinID" id="jenisMesinID" class="mt-1 block w-full ...">
                    <option value="">-- Template Umum (Tidak untuk jenis spesifik) --</option>
                    @foreach($jenisMesins as $jenis)
                        <option value="{{ $jenis->jenisMesinID }}" {{ old('jenisMesinID', $template->jenisMesinID) == $jenis->jenisMesinID ? 'selected' : '' }}>{{ $jenis->namaJenisMesin }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.template-checklist.index') }}" class="px-4 py-2 ...">Batal</a>
                <button type="submit" class="px-4 py-2 ...">Update</button>
            </div>
        </form>
    </div>
</x-layout>