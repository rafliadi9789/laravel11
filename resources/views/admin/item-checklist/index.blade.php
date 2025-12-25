<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.template-checklist.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Manajemen Template
        </a>
    </div>

    <div class="flex justify-between items-start mb-6">
        <div>
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">{{ $template->namaTemplate }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Manajemen Item Checklist (Soal)</p>
        </div>
        {{-- Tombol ini akan kita fungsikan di langkah selanjutnya --}}
        <a href="{{ route('admin.template-checklist.items.create', $template->templateID) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm">
            Tambah Item Baru
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Urutan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kategori Utama</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Sub Kategori</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Item Pemeriksaan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Standar Acuan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($items as $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $item->urutanTampil }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $item->kategori_utama }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $item->sub_kategori }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm font-medium text-gray-900 dark:text-white">{{ $item->namaItemPemeriksaan }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500 dark:text-gray-400">{{ $item->standarAcuan ?: '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            {{-- Tombol Edit dan Hapus akan kita fungsikan nanti --}}
                            <a href="{{ route('admin.items.edit', $item->itemChecklistID) }}" class="inline-block px-3 py-1 border border-indigo-500 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400 text-xs font-medium rounded-full hover:bg-indigo-500 hover:text-white dark:hover:bg-indigo-400 dark:hover:text-gray-900 transition-colors duration-150">
                                Edit
                            </a>
                            <form action="{{ route('admin.items.destroy', $item->itemChecklistID) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus item ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-block px-3 py-1 border border-red-500 text-red-600 dark:border-red-400 dark:text-red-400 text-xs font-medium rounded-full hover:bg-red-500 hover:text-white dark:hover:bg-red-400 dark:hover:text-gray-900 transition-colors duration-150">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-gray-500 dark:text-gray-400">
                            Belum ada item checklist untuk template ini. Silakan klik "Tambah Item Baru".
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
        <div class="p-6 border-t border-gray-200 dark:border-gray-700">
            {{ $items->links() }}
        </div>
        @endif
    </div>
</x-layout>