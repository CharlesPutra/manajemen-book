<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet"/>
</head>
<body class="bg-gray-100">

{{-- NAVBAR --}}
<nav class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-600">Perpustakaan</h1>
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Login</a>
            <a href="{{ route('register') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Daftar
            </a>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
    <div class="max-w-7xl mx-auto px-6 py-20 text-center">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-6">
            Selamat Datang di Perpustakaan Digital
        </h2>
        <p class="text-lg md:text-xl text-blue-100 max-w-2xl mx-auto">
            Jelajahi koleksi buku terbaik dan kelola informasi dengan mudah dan cepat
        </p>

        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('login') }}"
               class="px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100">
                Masuk
            </a>
            <a href="{{ route('register') }}"
               class="px-6 py-3 border border-white rounded-lg hover:bg-white hover:text-blue-600">
                Daftar
            </a>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section class="max-w-7xl mx-auto px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <div class="bg-white rounded-xl shadow p-6 text-center hover:shadow-lg transition">
            <div class="text-4xl mb-4">📚</div>
            <h3 class="text-xl font-semibold mb-2">Koleksi Lengkap</h3>
            <p class="text-gray-600">
                Berbagai buku dari berbagai kategori tersedia untuk Anda.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center hover:shadow-lg transition">
            <div class="text-4xl mb-4">⚡</div>
            <h3 class="text-xl font-semibold mb-2">Akses Cepat</h3>
            <p class="text-gray-600">
                Cari dan temukan buku hanya dalam beberapa detik.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center hover:shadow-lg transition">
            <div class="text-4xl mb-4">🔐</div>
            <h3 class="text-xl font-semibold mb-2">Aman & Terpercaya</h3>
            <p class="text-gray-600">
                Sistem berbasis Laravel dengan keamanan terjamin.
            </p>
        </div>

    </div>
</section>

{{-- FOOTER --}}
<footer class="bg-white border-t">
    <div class="max-w-7xl mx-auto px-6 py-10 text-center text-gray-500">
        © {{ date('Y') }} Perpustakaan Digital • Laravel
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
</body>
</html>
