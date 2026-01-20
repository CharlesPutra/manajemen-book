@extends('Admin.layout')

@section('content')
    <div class="max-w-7xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

        {{-- Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-500">Total Buku</p>
                <h2 class="text-3xl font-bold text-blue-600">{{ $totalBooks }}</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-500">Buku Tersedia</p>
                <h2 class="text-3xl font-bold text-green-600">{{ $availableBooks }}</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-500">Buku Habis</p>
                <h2 class="text-3xl font-bold text-red-600">{{ $outOfStockBooks }}</h2>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-500">Buku Terbaru</p>
                <h2 class="text-3xl font-bold text-purple-600">{{ $latestBooks->count() }}</h2>
            </div>

        </div>

        {{-- Chart --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            {{-- Stok Chart --}}
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-semibold mb-4">Statistik Stok Buku</h3>
                <canvas id="stockChart"></canvas>
            </div>

            {{-- Tahun Terbit Chart --}}
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-semibold mb-4">Buku Berdasarkan Tahun Terbit</h3>
                <canvas id="yearChart"></canvas>
            </div>

        </div>

        {{-- Buku Terbaru --}}
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="font-semibold mb-4">Buku Terbaru</h3>

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestBooks as $book)
                        <tr class="border-b">
                            <td class="py-2">{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->year }}</td>
                            <td>
                                @if ($book->stock > 0)
                                    <span class="text-green-600 font-semibold">Tersedia</span>
                                @else
                                    <span class="text-red-600 font-semibold">Habis</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <script>
        new Chart(document.getElementById('stockChart'), {
            type: 'pie',
            data: {
                labels: ['Tersedia', 'Habis'],
                datasets: [{
                    data: [{{ $availableBooks }}, {{ $outOfStockBooks }}]
                }]
            }
        });

        new Chart(document.getElementById('yearChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($booksByYear->pluck('year')) !!},
                datasets: [{
                    label: 'Jumlah Buku',
                    data: {!! json_encode($booksByYear->pluck('total')) !!}
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
