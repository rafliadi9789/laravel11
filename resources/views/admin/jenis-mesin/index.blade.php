<x-layout>
    <x-slot:title>{{ $title }}</x-slot>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">{{ $title }}</h2>
        <a href="{{ route('admin.jenis-mesin.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm">Tambah Baru</a>
    </div>
    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Jenis Mesin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($jenisMesins as $jenis)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $jenis->namaJenisMesin }}</td>
                        <td class="px-6 py-4 whitespace-normal text-sm text-gray-500 dark:text-gray-400">{{ $jenis->deskripsiJenisMesin ?: '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.jenis-mesin.edit', $jenis->jenisMesinID) }}" 
                               class="inline-block px-3 py-1 border border-indigo-500 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400 text-xs font-medium rounded-full hover:bg-indigo-500 hover:text-white dark:hover:bg-indigo-400 dark:hover:text-gray-900 transition-colors duration-150 mr-2">
                                Edit
                            </a>
                            <form action="{{ route('admin.jenis-mesin.destroy', $jenis->jenisMesinID) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-block px-3 py-1 border border-red-500 text-red-600 dark:border-red-400 dark:text-red-400 text-xs font-medium rounded-full hover:bg-red-500 hover:text-white dark:hover:bg-red-400 dark:hover:text-gray-900 transition-colors duration-150">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center py-4 text-gray-500">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jenisMesins->hasPages())
        <div class="p-6 border-t border-gray-200 dark:border-gray-700">{{ $jenisMesins->links() }}</div>
        @endif
    </div>
</x-layout>