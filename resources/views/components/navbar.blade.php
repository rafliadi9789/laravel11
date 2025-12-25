<nav class="bg-gray-800" x-data="{ 
    isOpen: false, 
    profileMenuOpen: false,
    notificationMenuOpen: false,
    notifications: [],
    unreadCount: 0,
    initNotifications() {
        fetch('{{ route('notifications.get') }}')
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok.');
                return response.json();
            })
            .then(data => {
                if (data.unread && data.read) {
                    this.notifications = [...data.unread, ...data.read];
                    this.unreadCount = data.unread.length;
                }
            })
            .catch(error => {
                console.error('Gagal mengambil notifikasi:', error);
                // Mungkin tampilkan pesan error kecil di UI jika diperlukan
            });
    },
    markAsRead() {
        if (this.unreadCount > 0) {
            const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
            fetch('{{ route('notifications.markAsRead') }}', {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            }).then(response => {
                if (response.ok) {
                    this.unreadCount = 0; // Set 0 hanya jika berhasil
                }
            }).catch(error => console.error('Gagal menandai notifikasi:', error));
        }
    },
    handleNotificationClick() {
        this.notificationMenuOpen = !this.notificationMenuOpen;
        if(this.notificationMenuOpen) {
            this.markAsRead();
        }
    }
}" x-init="initNotifications()">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <div class="shrink-0">
                    <img class="h-10 w-auto" src="{{ asset('img/logo_honda.png') }}" alt="PT Astra Honda Motor">
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-6">
                        @auth
                            <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">Dashboard</x-nav-link>
                            @if(auth()->user()->role == 'Admin')
                                <x-nav-link href="{{ route('admin.users.index') }}" :active="request()->is('admin/users*')">Manajemen Pengguna</x-nav-link>
                                <x-nav-link href="{{ route('admin.jenis-mesin.index') }}" :active="request()->is('admin/jenis-mesin*')">Manajemen Jenis Mesin</x-nav-link>
                                <x-nav-link href="{{ route('admin.template-checklist.index') }}" :active="request()->is('admin/template-checklist*')">Manajemen Template</x-nav-link>
                                <x-nav-link href="{{ route('admin.history.index') }}" :active="request()->routeIs('admin.history.index')">Riwayat Aktivitas</x-nav-link>
                            @elseif(auth()->user()->role == 'Teknisi')
                                <x-nav-link href="{{ route('teknisi.monitoring') }}" :active="request()->routeIs('teknisi.monitoring')">Monitoring Mesin</x-nav-link>
                                <x-nav-link href="{{ route('teknisi.tugas.verifikasi') }}" :active="request()->is('teknisi/verifikasi*') && !request()->routeIs('teknisi.verifikasi.riwayatSaya')">Tugas Verifikasi</x-nav-link>
                                <x-nav-link href="{{ route('teknisi.verifikasi.riwayatSaya') }}" :active="request()->routeIs('teknisi.verifikasi.riwayatSaya')">Riwayat Verifikasi</x-nav-link>
                            @elseif(auth()->user()->role == 'Operator')
                                <x-nav-link href="{{ route('operator.inspeksi.pilihLokasi') }}" :active="request()->is('operator/inspeksi*') && !request()->routeIs('operator.inspeksi.riwayatSaya')">Input Pemeriksaan</x-nav-link>
                                <x-nav-link href="{{ route('operator.inspeksi.riwayatSaya') }}" :active="request()->is('operator/inspeksi/riwayat-saya*')">Riwayat Saya</x-nav-link>
                            @elseif(auth()->user()->role == 'MaintenanceEngineer')
                                <x-nav-link href="{{ route('me.laporanKerusakan.list', ['kategori' => 'baru']) }}" 
                                    :active="request()->routeIs('me.laporanKerusakan.list') && (request()->query('kategori', 'baru') == 'baru')">
                                        Laporan Baru
                                </x-nav-link>
                                <x-nav-link href="{{ route('me.laporanKerusakan.list', ['kategori' => 'diproses']) }}" 
                                    :active="request()->routeIs('me.laporanKerusakan.list') && request()->query('kategori') == 'diproses'">
                                        Laporan Diproses
                                </x-nav-link>
                                <x-nav-link href="{{ route('me.laporanKerusakan.list', ['kategori' => 'selesai']) }}" 
                                    :active="request()->routeIs('me.laporanKerusakan.list') && request()->query('kategori') == 'selesai'">
                                        Riwayat Laporan
                                </x-nav-link>
                                <x-nav-link href="{{ route('me.jadwalPerbaikan.index') }}" 
                                    :active="request()->is('maintenance-engineer/jadwal-perbaikan*')">
                                        Jadwal Perbaikan
                                </x-nav-link>
                            @endif
                            <x-nav-link href="{{ route('kontak') }}" :active="request()->routeIs('kontak')">Kontak</x-nav-link>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="hidden md:block">
                @auth
                <div class="ml-4 flex items-center md:ml-6">
                    <div class="relative" @click.away="notificationMenuOpen = false">
                        <button @click="handleNotificationClick()" type="button" class="relative rounded-full bg-gray-800 p-1 text-gray-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800">
                            <span class="sr-only">View notifications</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                            <span x-show="unreadCount > 0" x-transition class="absolute -top-1 -right-1 flex h-3 w-3"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span><span class="relative inline-flex h-3 w-3 rounded-full bg-red-500"></span></span>
                        </button>
                        <div x-show="notificationMenuOpen" x-transition class="absolute right-0 z-10 mt-2 w-80 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none dark:bg-gray-800 dark:ring-gray-700" style="display: none;">
                            <div class="flex justify-between items-center p-2 border-b dark:border-gray-700">
                                <span class="font-semibold text-sm text-gray-800 dark:text-gray-200">Notifikasi</span>
                            </div>
                            <div class="py-1 max-h-80 overflow-y-auto">
                                <template x-for="notification in notifications" :key="notification.id">
                                    <a :href="notification.data.url" class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700" :class="!notification.read_at ? 'bg-blue-50 dark:bg-blue-900/20' : ''">
                                        <p class="font-medium" x-text="notification.data.message"></p>
                                        <p class="text-xs text-gray-400 mt-1" x-text="new Date(notification.created_at).toLocaleString('id-ID', {day:'numeric', month:'short', hour:'2-digit', minute:'2-digit'})"></p>
                                    </a>
                                </template>
                                <template x-if="notifications.length === 0">
                                    <p class="px-4 py-8 text-center text-sm text-gray-500">Tidak ada notifikasi.</p>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- x-data untuk profileMenuOpen sudah diinisialisasi di tag <nav> utama --}}
                    <div class="relative ml-3" @click.away="profileMenuOpen = false"> 
                        <div>
                            <button type="button" @click="profileMenuOpen = !profileMenuOpen" class="relative flex max-w-xs items-center rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                <span class="sr-only">Open user menu</span>
                                <img class="h-8 w-8 rounded-full" src="{{ Auth::user()->profile_photo_url ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80' }}" alt="{{ Auth::user()->name ?? 'User' }}">
                            </button>
                        </div>

                        <div x-show="profileMenuOpen"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none dark:bg-gray-700 dark:ring-gray-600" 
                            role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1"
                            style="display: none;">
                            <div class="px-4 py-3">
                                <p class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                                <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->role }} | NRP: {{ Auth::user()->nrp }}</p>
                            </div>
                            <hr class="border-gray-200 dark:border-gray-600">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600" role="menuitem" tabindex="-1">Your Profile</a>
                            
                            <form method="POST" action="{{ route('logout') }}" tabindex="-1">
                                @csrf
                                <a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); this.closest('form').submit();"
                                   class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600" role="menuitem">
                                    Logout
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>

            {{-- Tombol Menu Mobile (Hamburger) --}}
            <div class="-mr-2 flex md:hidden">
                <button type="button" @click="isOpen = !isOpen" class="relative inline-flex items-center justify-center rounded-md bg-gray-800 p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg :class="{'hidden': isOpen, 'block': !isOpen }" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg :class="{'block': isOpen, 'hidden': !isOpen }" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu Mobile --}}
<div x-show="isOpen" class="md:hidden" id="mobile-menu" @click.away="isOpen = false" style="display: none;">
    <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
         @auth
            {{-- Link yang tampil untuk semua role yang login --}}
            <a href="{{ route('home') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('home') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">Dashboard</a>
            
            {{-- Link khusus Admin --}}
            @if(auth()->user()->role == 'Admin')
                <a href="{{ route('admin.users.index') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->is('admin/users*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ request()->is('admin/users*') ? 'page' : 'false' }}">Manajemen Pengguna</a>
                <a href="{{ route('admin.jenis-mesin.index') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->is('admin/jenis-mesin*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ request()->is('admin/jenis-mesin*') ? 'page' : 'false' }}">Manajemen Jenis Mesin</a>
                <a href="{{ route('admin.template-checklist.index') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->is('admin/template-checklist*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ request()->is('admin/template-checklist*') ? 'page' : 'false' }}">Manajemen Jenis Mesin</a>
                <a href="{{ route('admin.history.index') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('admin.history.index') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ request()->routeIs('admin.history.index') ? 'page' : 'false' }}">Riwayat Aktivitas</a>

            {{-- Link khusus Operator --}}
            @elseif(auth()->user()->role == 'Operator')
                <a href="{{ route('operator.inspeksi.pilihLokasi') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ (request()->routeIs('operator.inspeksi.pilihLokasi') || request()->routeIs('operator.inspeksi.pilihMesinForLocation') || request()->routeIs('operator.inspeksi.buat')) ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ (request()->routeIs('operator.inspeksi.pilihLokasi') || request()->routeIs('operator.inspeksi.pilihMesinForLocation') || request()->routeIs('operator.inspeksi.buat')) ? 'page' : 'false' }}">Input Pemeriksaan Rutin</a>
                <a href="{{ route('operator.inspeksi.riwayatSaya') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('operator.inspeksi.riwayatSaya') || request()->is('operator/inspeksi/riwayat-saya*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ request()->routeIs('operator.inspeksi.riwayatSaya') ? 'page' : 'false' }}">Riwayat Saya</a>
            
            {{-- Link khusus Teknisi --}}
            @elseif(auth()->user()->role == 'Teknisi')
                <a href="{{ route('teknisi.monitoring') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('teknisi.monitoring') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ request()->routeIs('teknisi.monitoring') ? 'page' : 'false' }}">
                   Monitoring Mesin
                </a>
                <a href="{{ route('teknisi.tugas.verifikasi') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ (request()->routeIs('teknisi.tugas.verifikasi') || (request()->is('teknisi/verifikasi*') && !request()->routeIs('teknisi.verifikasi.riwayatSaya'))) ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ (request()->routeIs('teknisi.tugas.verifikasi') || (request()->is('teknisi/verifikasi*') && !request()->routeIs('teknisi.verifikasi.riwayatSaya'))) ? 'page' : 'false' }}">
                    Tugas Verifikasi
                </a>
                <a href="{{ route('teknisi.verifikasi.riwayatSaya') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('teknisi.verifikasi.riwayatSaya') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}" aria-current="{{ request()->routeIs('teknisi.verifikasi.riwayatSaya') ? 'page' : 'false' }}">
                    Riwayat Verifikasi
                </a>

            {{-- Link khusus Maintenance Engineer --}}
             @elseif(auth()->user()->role == 'MaintenanceEngineer')
                    <a href="{{ route('me.laporanKerusakan.list', ['kategori' => 'baru']) }}" class="block ...">Laporan Baru</a>
                    <a href="{{ route('me.laporanKerusakan.list', ['kategori' => 'diproses']) }}" class="block ...">Laporan Diproses</a>
                    <a href="{{ route('me.laporanKerusakan.list', ['kategori' => 'selesai']) }}" class="block ...">Riwayat Laporan</a>
                    <a href="{{ route('me.jadwalPerbaikan.index') }}" class="block ...">Jadwal Perbaikan</a>
                @endif

            {{-- Link Kontak untuk semua role yg login --}}
            <a href="{{ route('kontak') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('kontak') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Kontak</a>
         @else
            {{-- Link untuk Guest di Mobile --}}
            <a href="{{ route('home') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('home') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Home</a>
            <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('login') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Login</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('register') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Register</a>
            @endif
            <a href="{{ route('kontak') }}" class="block rounded-md px-3 py-2 text-base font-medium {{ request()->routeIs('kontak') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Kontak</a>
         @endauth
    </div>
    @auth
    {{-- Menu Profil di Mobile --}}
    <div class="border-t border-gray-700 pt-4 pb-3">
        <div class="flex items-center px-5">
            <div class="shrink-0">
                <img class="h-10 w-10 rounded-full" src="{{ Auth::user()->profile_photo_url ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80' }}" alt="{{ Auth::user()->name ?? '' }}">
            </div>
                <div class="ml-3">
                    <div class="text-base font-medium leading-none text-white">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium leading-none text-gray-400 mt-1">{{ Auth::user()->role }} | NRP: {{ Auth::user()->nrp }}</div>
                </div>
            <button type="button" class="relative ml-auto shrink-0 rounded-full bg-gray-800 p-1 text-gray-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800">
                <span class="sr-only">View notifications</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </button>
        </div>
        <div class="mt-3 space-y-1 px-2">
            <a href="{{ route('profile.edit') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white">Your Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600">
                        Logout
                    </button>
                </form>

            </form>
        </div>
    </div>
    @endauth
</div>
</nav>