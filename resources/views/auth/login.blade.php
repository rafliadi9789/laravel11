<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('img/logo_honda.png') }}" type="image/x-icon">
    <title>Login - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-gray-900 antialiased">
    <div class="flex min-h-full">
        {{-- =================================== --}}
        {{-- == SISI KIRI: PANEL GAMBAR & BRANDING == --}}
        {{-- =================================== --}}
        <div class="relative hidden w-0 flex-1 lg:block">
            <img class="absolute inset-0 h-full w-full object-cover" 
                 src="img/factory.jpg" 
                 alt="Factory background image">
            <div class="absolute inset-0 bg-gray-900 bg-opacity-60 flex items-end justify-start p-12">
                <div>
                    <h1 class="text-4xl font-bold tracking-tight text-white">Autonomous Maintenance System</h1>
                    <p class="mt-2 text-lg text-gray-300">Efisiensi dan keandalan dalam genggaman Anda.</p>
                </div>
            </div>
        </div>
        
        {{-- =================================== --}}
        {{-- == SISI KANAN: PANEL FORM LOGIN == --}}
        {{-- =================================== --}}
        <div class="flex flex-1 flex-col justify-center py-12 px-4 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                {{-- Logo dan Judul --}}
                <div>
                    <img class="h-12 w-auto" src="{{ asset('img/logo_honda.png') }}" alt="Your Company">
                    <h2 class="mt-6 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Sign in to your account</h2>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Selamat datang kembali! Silakan login.
                    </p>
                </div>

                <div class="mt-8">
                    {{-- Session Status --}}
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    {{-- Form Login dengan Peran + NRP --}}
                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="role" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">Peran Anda</label>
                            <div class="mt-2">
                                <select id="role" name="role" required autofocus
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600">
                                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Pilih Peran --</option>
                                    <option value="Operator" {{ old('role') == 'Operator' ? 'selected' : '' }}>Operator</option>
                                    <option value="Teknisi" {{ old('role') == 'Teknisi' ? 'selected' : '' }}>Teknisi</option>
                                    <option value="MaintenanceEngineer" {{ old('role') == 'MaintenanceEngineer' ? 'selected' : '' }}>Maintenance Engineer</option>
                                    <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                        <div>
                            <label for="nrp" class="block text-sm font-medium leading-6 text-gray-900 dark:text-gray-200">NRP / Nomor Karyawan</label>
                            <div class="mt-2">
                                <input id="nrp" name="nrp" type="password" required placeholder="Masukkan NRP Anda"
                                       class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 dark:bg-gray-700 dark:text-white dark:ring-gray-600">
                            </div>
                             <x-input-error :messages="$errors->get('nrp')" class="mt-2" />
                        </div>

                        <div>
                            <button type="submit"
                                    class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                Sign in
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>