<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Surat Peminjaman Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-blue-700 text-white px-6 py-4 shadow-md flex justify-between items-center">
    <h1 class="text-xl font-bold">SIPAB - Pengajuan Kelas</h1>
</nav>

<div class="p-8 max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-2">
        Formulir Peminjaman Kelas
    </h2>

    <form action="/proses-pengajuan-kelas" method="POST" class="bg-white p-8 rounded-xl shadow-lg">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap Ketua Kegiatan</label>
                <input type="text" id="nama" name="nama" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500" placeholder="Masukkan Nama Anda">
            </div>
            <div>
                <label for="nim" class="block text-sm font-medium text-gray-700 mb-2">Nomor Induk Mahasiswa (NIM)</label>
                <input type="text" id="nim" name="nim" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500" placeholder="Masukkan NIM Anda">
            </div>
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-3">Kapasitas Kelas yang Dibutuhkan</label>
            <div class="flex flex-wrap gap-4">
                @php
                    $kapasitasList = [20, 30, 40, 50];
                @endphp
                
                @foreach ($kapasitasList as $kapasitas)
                    <div class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg">
                        <input id="kapasitas_{{ $kapasitas }}" 
                               name="kapasitas_kelas" 
                               type="radio" 
                               value="{{ $kapasitas }}" 
                               required
                               class="h-4 w-4 text-green-600 border-gray-300 focus:ring-green-500">
                        <label for="kapasitas_{{ $kapasitas }}" 
                               class="ml-3 text-sm font-medium text-gray-700">
                            {{ $kapasitas }} Orang
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai Peminjaman</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
            </div>
            <div>
                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai Peminjaman</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
            </div>
        </div>

        <div class="mb-8">
            <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-2">Tujuan Peminjaman (Kegiatan)</label>
            <textarea id="tujuan" name="tujuan" rows="3" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500" placeholder="Contoh: Rapat persiapan acara Dies Natalis"></textarea>
        </div>

        <div class="mb-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 rounded-lg">
            <h3 class="text-base font-bold mb-2">Syarat & Ketentuan Peminjaman Kelas:</h3>
            <ul class="list-disc list-inside text-sm space-y-1">
                <li>Peminjam wajib menjaga kebersihan dan fasilitas kelas.</li>
                <li>Dilarang merusak inventaris atau mengubah tata letak kelas tanpa izin.</li>
                <li>Kelas harus dikosongkan tepat waktu.</li>
                <li>Pengajuan harus disetujui minimal 3 hari kerja sebelum tanggal pemakaian.</li>
            </ul>
        </div>

        <div>
            <button type="submit" class="w-full bg-green-600 text-white font-semibold py-3 rounded-lg hover:bg-green-700 transition duration-200 shadow-md">
                Ajukan Peminjaman Kelas
            </button>
        </div>

    </form>
</div>

</body>
</html>