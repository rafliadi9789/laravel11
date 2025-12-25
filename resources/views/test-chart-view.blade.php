<x-layout> {{-- Menggunakan layout Anda yang sudah ada --}}
    <x-slot:title>{{ $title }}</x-slot>
    <h1>Halaman Tes Grafik</h1>
    <div style="width: 500px; height: 300px; border:1px solid black;">
        <canvas id="myTestChart"></canvas>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctxTest = document.getElementById('myTestChart');
            if (ctxTest) {
                const dataForTestChart = @json($chartData);
                console.log('Test Chart Data:', dataForTestChart);
                new Chart(ctxTest, {
                    type: 'bar',
                    data: dataForTestChart,
                    options: {}
                });
                console.log('Test chart initiated.');
            } else {
                console.error('Test chart canvas not found!');
            }
        });
    </script>
    @endpush
</x-layout>