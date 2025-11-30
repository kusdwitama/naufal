<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Surat Barang Fakultas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-blue-700 text-white px-6 py-4 shadow-md flex justify-between items-center">
    <h1 class="text-xl font-bold">SIPAB - Pengajuan Peminjaman</h1>
</nav>

<div class="p-8 max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-2">
        Formulir Peminjaman Barang Fakultas
    </h2>

    <form action="/proses-pengajuan-fakultas" method="POST" class="bg-white p-8 rounded-xl shadow-lg">
        @csrf <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan Nama Anda">
            </div>
            <div>
                <label for="nim" class="block text-sm font-medium text-gray-700 mb-2">Nomor Induk Mahasiswa (NIM)</label>
                <input type="text" id="nim" name="nim" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan NIM Anda">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-3">Barang yang Dipinjam (Pilih Lebih Dari Satu)</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @php
                    $barangList = ['Kamera', 'Sound', 'Lighting', 'Proyektor', 'Screen Proyektor'];
                @endphp
                
                @foreach ($barangList as $barang)
                    <div class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg">
                        <input id="barang_{{ strtolower(str_replace(' ', '_', $barang)) }}" 
                               name="barang_dipinjam[]" 
                               type="checkbox" 
                               value="{{ $barang }}" 
                               class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="barang_{{ strtolower(str_replace(' ', '_', $barang)) }}" 
                               class="ml-3 text-sm font-medium text-gray-700">
                            {{ $barang }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai Peminjaman</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai Peminjaman</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <div class="mb-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 rounded-lg">
            <h3 class="text-base font-bold mb-2">Syarat & Ketentuan Peminjaman Barang Fakultas:</h3>
            <ul class="list-disc list-inside text-sm space-y-1">
                <li>Peminjam wajib mengisi formulir ini dengan data yang benar dan lengkap.</li>
                <li>Barang yang dipinjam harus digunakan sesuai dengan tujuan yang diajukan.</li>
                <li>Peminjam bertanggung jawab penuh atas kerusakan atau kehilangan barang. Jika terjadi kerusakan/kehilangan, peminjam wajib mengganti.</li>
                <li>Barang harus dikembalikan tepat waktu sesuai tanggal yang disepakati.</li>
                <li>Surat ini baru sah setelah disetujui oleh petugas berwenang.</li>
            </ul>
        </div>

        <div>
            <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition duration-200 shadow-md">
                Ajukan Peminjaman
            </button>
        </div>

    </form>
</div>

</body>
</html>