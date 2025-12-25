<x-layout>
    <x-slot:title>{{ $title }}</x-slot>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">{{ $title }}</h2>
        <a href="{{ route('admin.template-checklist.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm">Tambah Baru</a>
    </div>
    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Template</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Untuk Jenis Mesin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($templates as $template)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $template->namaTemplate }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($template->deskripsi, 80) ?: '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $template->jenisMesin ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-700 dark:text-indigo-100' : 'bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200' }}">
                                {{ $template->jenisMesin?->namaJenisMesin ?? 'Template Umum' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.template-checklist.items.index', $template->templateID) }}" 
                               class="inline-block px-3 py-1 border border-green-500 text-green-600 dark:border-green-400 dark:text-green-400 text-xs font-medium rounded-full hover:bg-green-500 hover:text-white dark:hover:bg-green-400 dark:hover:text-gray-900 transition-colors duration-150">
                                Atur Item
                            </a>
                            <a href="{{ route('admin.template-checklist.edit', $template->templateID) }}" class="inline-block px-3 py-1 border border-indigo-500 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400 text-xs font-medium rounded-full hover:bg-indigo-500 hover:text-white dark:hover:bg-indigo-400 dark:hover:text-gray-900 transition-colors duration-150">
                                Edit
                            </a>
                            <form action="{{ route('admin.template-checklist.destroy', $template->templateID) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus template ini? Semua item di dalamnya akan ikut terhapus.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-block px-3 py-1 border border-red-500 text-red-600 dark:border-red-400 dark:text-red-400 text-xs font-medium rounded-full hover:bg-red-500 hover:text-white dark:hover:bg-red-400 dark:hover:text-gray-900 transition-colors duration-150">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4 text-gray-500">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($templates->hasPages())
        <div class="p-6 border-t border-gray-200 dark:border-gray-700">{{ $templates->links() }}</div>
        @endif
    </div>
</x-layout>