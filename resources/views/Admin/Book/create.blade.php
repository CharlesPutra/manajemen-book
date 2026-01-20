@extends('Admin.layout')

@section('content')
    <div class="max-w-xl mx-auto mt-6 bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Tambah Buku</h1>

        <form action="{{ route('admin.books.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1 text-sm font-medium">Judul Buku</label>
                <input type="text" name="title" required class="w-full p-2 border rounded-lg focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Penulis</label>
                <input type="text" name="author" required class="w-full p-2 border rounded-lg">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Tahun Terbit</label>
                <input type="number" name="year" required class="w-full p-2 border rounded-lg">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Stok</label>
                <input type="number" name="stock" required class="w-full p-2 border rounded-lg">
            </div>

            <div class="flex justify-between">
                <a href="{{ route('admin.books.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg">
                    Kembali
                </a>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection
