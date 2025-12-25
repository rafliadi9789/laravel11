<x-layout>
    <x-slot:title>{{ $title ?? 'Dashboard' }}</x-slot> 

    @auth
        {{--<p class="text-lg">Selamat datang kembali, {{ Auth::user()->name }}!</p>//
        //<p class="text-md">Peran Anda: {{ Auth::user()->role }}</p>
        {{-- Tampilkan konten dashboard umum atau pesan "Dashboard untuk peran Anda sedang dikembangkan." --}}

        @if(isset($posts) && count($posts) > 0) {{-- Hanya tampilkan jika $posts ada dan tidak kosong --}}
            @foreach ($posts as $post)
            <article class="py-2 max-w-screen-md border-b border-gray-500">
                <h2 class="text-xl tracking-tighter font-bold text-red-900">{{ $post ['title'] }}</h2>
                <div>
                    <a href="#" class="text-base text-gray-900 hover:underline">{{ $post ['perusahaan'] }} | {{ $post ['plant'] }}</a>
                </div>
                <p class="my-2 font-light">{{ $post ['body'] }}</p>
                <a href="#" class=" font-medium text-blue-500 hover:underline ">Read More &raquo;</a>
            </article>
            @endforeach
        @elseif(!isset($pemeriksaanTerakhir) && Auth::user()->role != 'Operator') {{-- Jika bukan operator dan tidak ada data spesifik lain --}}
            {{--<p class="mt-4">Konten dashboard untuk peran Anda akan segera hadir.</p>--}}
        @endif

    @else
        <p>Silakan login untuk melanjutkan.</p>
    @endauth
</x-layout>