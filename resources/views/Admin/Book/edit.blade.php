@extends('Admin.layout')

@section('content')
    <div class="max-w-xl mx-auto mt-6 bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Buku</h1>

        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 text-sm font-medium">Judul Buku</label>
                <input type="text" name="title" value="{{ $book->title }}" required class="w-full p-2 border rounded-lg">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Penulis</label>
                <input type="text" name="author" value="{{ $book->author }}" required
                    class="w-full p-2 border rounded-lg">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Tahun Terbit</label>
                <input type="number" name="year" value="{{ $book->year }}" required
                    class="w-full p-2 border rounded-lg">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Stok</label>
                <input type="number" name="stock" value="{{ $book->stock }}" required
                    class="w-full p-2 border rounded-lg">
            </div>

            <div class="flex justify-between">
                <a href="{{ route('admin.books.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg">
                    Kembali
                </a>
                <button class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                    Update
                </button>
            </div>
        </form>
    </div>
@endsection
