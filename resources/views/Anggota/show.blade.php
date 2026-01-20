@extends('Anggota.layout')

@section('content')
    {{-- Content --}}
    <div class="max-w-4xl mx-auto mt-10 px-4">

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-8">

                {{-- Judul --}}
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    {{ $book->title }}
                </h1>

                {{-- Penulis --}}
                <p class="text-gray-600 text-lg mb-4">
                    oleh <span class="font-semibold">{{ $book->author }}</span>
                </p>

                {{-- Status --}}
                @if ($book->stock > 0)
                    <span
                        class="inline-flex items-center bg-green-100 text-green-800 text-sm font-medium px-4 py-1 rounded-full mb-6">
                        🟢 Tersedia
                    </span>
                @else
                    <span
                        class="inline-flex items-center bg-red-100 text-red-800 text-sm font-medium px-4 py-1 rounded-full mb-6">
                        🔴 Tidak Tersedia
                    </span>
                @endif

                <hr class="my-6">

                {{-- Informasi Buku --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700">

                    <div>
                        <p class="text-sm text-gray-500">Tahun Terbit</p>
                        <p class="text-lg font-semibold">
                            {{ $book->year }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Stok Buku</p>
                        <p class="text-lg font-semibold">
                            {{ $book->stock }}
                        </p>
                    </div>

                </div>

                {{-- Info tambahan --}}
                <div class="mt-8 bg-gray-50 p-5 rounded-lg">
                    @if ($book->stock > 0)
                        <p class="text-gray-600 text-sm">
                            Buku ini tersedia di perpustakaan dan dapat dibaca oleh anggota.
                        </p>
                    @else
                        <p class="text-gray-600 text-sm">
                            Mohon Maaf buku ini belum tersedia
                        </p>
                    @endif
                </div> <br>
                <a href="{{ route('anggota.dashboard') }}" class="text-blue-600 hover:underline">
                    ← Kembali
                </a>

            </div>
        </div>

    </div>
@endsection
