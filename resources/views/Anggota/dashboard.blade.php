@extends('Anggota.layout')

@section('content')
    {{-- Content --}}
    <div class="max-w-7xl mx-auto mt-6 p-4">

        <h1 class="text-2xl font-bold mb-4">
            Dashboard Anggota
        </h1>

        <p class="mb-6 text-gray-600">
            Daftar buku yang tersedia di perpustakaan
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($datas as $book)
                <div class="bg-white rounded-lg shadow p-5">
                    <h2 class="text-lg font-bold mb-1">
                        {{ $book->title }}
                    </h2>

                    <p class="text-sm text-gray-600 mb-2">
                        Penulis: {{ $book->author }}
                    </p>

                    <p class="text-sm mb-2">
                        Tahun Terbit: {{ $book->year }}
                    </p>

                    {{-- Status Stok --}}
                    @if ($book->stock > 0)
                        <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded">
                            Tersedia
                        </span>
                    @else
                        <span class="bg-red-100 text-red-800 text-sm font-medium px-3 py-1 rounded">
                            Tidak Tersedia
                        </span>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('anggota.show', $book->id) }}"
                            class="inline-block text-blue-600 hover:underline text-sm">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
