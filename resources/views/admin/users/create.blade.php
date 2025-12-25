<x-layout>
    <x-slot:title>{{ $title ?? 'Tambah Pengguna Baru' }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-colors duration-150">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Manajemen Pengguna
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-lg p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
            {{ $title }}
        </h2>

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6" x-data="{ selectedRole: '{{ old('role', '') }}' }">
            @csrf

            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                       placeholder="Masukkan nama lengkap pengguna">
                @error('name') <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                       placeholder="Masukkan alamat email yang valid">
                @error('email') <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- NRP Karyawan --}}
            <div>
                <label for="nrp" class="block text-sm font-medium text-gray-700 dark:text-gray-300">NRP Karyawan</label>
                <input type="text" name="nrp" id="nrp" value="{{ old('nrp') }}" required
                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                       placeholder="Masukkan NRP Karyawan">
                @error('nrp') <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input type="password" name="password" id="password" required
                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                       placeholder="Masukkan password yang kuat">
                @error('password') <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                       placeholder="Konfirmasi password yang telah dimasukkan">
            </div>

            {{-- Role --}}
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Role</label>
                <select name="role" id="role" required x-model="selectedRole"
                        class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                    <option value="" disabled>-- Pilih Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                    @endforeach
                </select>
                @error('role') <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Dropdown Mesin Tugas (Untuk Operator) --}}
            <div x-show="selectedRole === 'Operator'" x-transition>
                <label for="machine_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mesin Tugas (Untuk Operator)</label>
                <select id="machine_id" name="machine_id"
                        class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                    <option value="">-- Pilih Mesin --</option>
                    @foreach ($mesins as $mesin)
                        <option value="{{ $mesin->mesinID }}" {{ old('machine_id') == $mesin->mesinID ? 'selected' : '' }}>
                            {{ $mesin->namaMesin }} ({{ $mesin->kodeMesin }}) - Lokasi: {{ $mesin->lokasiMesin->namaLokasi }}
                        </option>
                    @endforeach
                </select>
                @error('machine_id') <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Dropdown Lokasi untuk Teknisi --}}
            <div x-show="selectedRole === 'Teknisi'" x-transition>
                <label for="lokasi_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lokasi Tugas (untuk Teknisi)</label>
                <select name="lokasi_id" id="lokasi_id"
                        class="mt-1 block w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach ($lokasiMesins as $lokasi)
                        <option value="{{ $lokasi->lokasiID }}" {{ old('lokasi_id') == $lokasi->lokasiID ? 'selected' : '' }}>
                            {{ $lokasi->namaLokasi }}
                        </option>
                    @endforeach
                </select>
                @error('lokasi_id') <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Nomor Telepon (Opsional) --}}
            <div>
                <label for="nomorTelepon" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Telepon (Opsional)</label>
                <input type="text" name="nomorTelepon" id="nomorTelepon" value="{{ old('nomorTelepon') }}"
                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                       placeholder="Masukkan nomor telepon (jika ada)">
                @error('nomorTelepon') <p class="mt-1 text-sm text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="pt-5">
                <div class="flex justify-end">
                    <a href="{{ route('admin.users.index') }}" class="bg-white dark:bg-gray-700 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Batal
                    </a>
                    <button type="submit"
                            class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Simpan Pengguna
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layout>