<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Surat Peminjaman Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- NAVBAR -->
<nav class="bg-white shadow-md fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="flex items-center">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo SIPAB" style="height: 60px; width: auto;">
        </a>
        <div class="space-x-4">
            <a href="#fitur" class="text-gray-600 hover:text-blue-600">Fitur</a>
            <a href="#alur" class="text-gray-600 hover:text-blue-600">Alur</a>
            <a href="/login" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Login
            </a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="min-h-screen flex items-center bg-gradient-to-br from-blue-600 to-blue-800 text-white pt-24">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <h2 class="text-4xl md:text-5xl font-bold leading-tight mb-5">
                Sistem Surat Peminjaman Barang Digital
            </h2>
            <p class="text-lg text-blue-100 mb-6">
                Kelola surat peminjaman barang secara online, cepat, rapi, dan terarsip otomatis.
            </p>
            <a href="/register" class="bg-white text-blue-700 px-6 py-3 rounded-lg font-semibold shadow hover:bg-blue-100 transition">
                Mulai Sekarang
            </a>
        </div>

        <div>
            <img src="{{ asset('assets/ilustrasi.jpeg') }}" alt="Ilustrasi Dokumen Online" class="w-full">
        </div>
    </div>
</section>

<!-- FITUR -->
<section id="fitur" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6 text-center mb-12">
        <h3 class="text-3xl font-bold mb-4">Fitur Unggulan</h3>
        <p class="text-gray-600">Semua kebutuhan surat peminjaman dalam satu sistem</p>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-8">

        <div class="bg-gray-100 p-6 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold mb-2">📝 Buat Surat</h4>
            <p class="text-gray-600">Ajukan peminjaman barang dengan format surat resmi otomatis.</p>
        </div>

        <div class="bg-gray-100 p-6 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold mb-2">✅ Persetujuan</h4>
            <p class="text-gray-600">Admin menyetujui atau menolak permohonan secara online.</p>
        </div>

        <div class="bg-gray-100 p-6 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold mb-2">📦 Data Barang</h4>
            <p class="text-gray-600">Daftar barang tersimpan lengkap dan rapi.</p>
        </div>

        <div class="bg-gray-100 p-6 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold mb-2">📄 Arsip Digital</h4>
            <p class="text-gray-600">Surat tersimpan dan bisa diunduh kapan saja.</p>
        </div>

    </div>
</section>

<!-- ALUR -->
<section id="alur" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 text-center mb-12">
        <h3 class="text-3xl font-bold mb-4">Alur Penggunaan</h3>
        <p class="text-gray-600">Langkah mudah membuat surat peminjaman</p>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-6">

        <div class="bg-white p-6 rounded-lg shadow text-center">
            <div class="text-2xl font-bold text-blue-600 mb-2">1</div>
            <p>Login ke sistem</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow text-center">
            <div class="text-2xl font-bold text-blue-600 mb-2">2</div>
            <p>Isi formulir peminjaman</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow text-center">
            <div class="text-2xl font-bold text-blue-600 mb-2">3</div>
            <p>Menunggu persetujuan</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow text-center">
            <div class="text-2xl font-bold text-blue-600 mb-2">4</div>
            <p>Surat siap diunduh</p>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="bg-blue-700 text-white py-6 text-center">
    <p>&copy; {{ date('Y') }} SIPAB - Sistem Peminjaman Barang</p>
</footer>

</body>
</html>
