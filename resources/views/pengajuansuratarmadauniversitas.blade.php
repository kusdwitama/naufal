<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Surat Armada Universitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-blue-700 text-white px-6 py-4 shadow-md flex justify-between items-center">
    <h1 class="text-xl font-bold">SIPAB - Pengajuan Armada</h1>
</nav>

<div class="p-8 max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-2">
        Formulir Peminjaman Armada Universitas
    </h2>

    <form action="/proses-pengajuan-armada" method="POST" class="bg-white p-8 rounded-xl shadow-lg">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap Penanggung Jawab</label>
                <input type="text" id="nama" name="nama" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="Masukkan Nama Anda">
            </div>
            <div>
                <label for="nim" class="block text-sm font-medium text-gray-700 mb-2">Nomor Induk Mahasiswa (NIM)</label>
                <input type="text" id="nim" name="nim" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" placeholder="Masukkan NIM Anda">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-3">Pilih Jenis Armada</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @php
                    $armadaList = [
                        ['nama' => 'Bus', 'harga' => 1500000],
                        ['nama' => 'Shuttle Bus', 'harga' => 800000],
                        ['nama' => 'Pickup', 'harga' => 300000],
                    ];
                @endphp
                
                @foreach ($armadaList as $armada)
                    <div class="flex flex-col items-start p-3 bg-gray-50 border border-gray-200 rounded-lg">
                        <div class="flex items-center mb-1">
                            <input id="armada_{{ strtolower(str_replace(' ', '_', $armada['nama'])) }}" 
                                   name="armada_dipinjam" 
                                   type="radio" 
                                   value="{{ $armada['harga'] }}" 
                                   data-armada-nama="{{ $armada['nama'] }}"
                                   required
                                   onchange="hitungTotal()"
                                   class="h-4 w-4 text-orange-600 border-gray-300 focus:ring-orange-500">
                            <label for="armada_{{ strtolower(str_replace(' ', '_', $armada['nama'])) }}" 
                                   class="ml-2 text-sm font-bold text-gray-700">
                                {{ $armada['nama'] }}
                            </label>
                        </div>
                        <span class="text-xs text-gray-500 ml-5">Rp {{ number_format($armada['harga'], 0, ',', '.') }}/Hari</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai Peminjaman</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required onchange="hitungTotal()" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>
            <div>
                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai Peminjaman</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" required onchange="hitungTotal()" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
            </div>
        </div>
        
        <div class="mb-6 p-4 bg-orange-100 border-l-4 border-orange-500 rounded-lg">
            <div class="flex justify-between items-center">
                <span class="text-base font-bold text-gray-800">Total Biaya Peminjaman:</span>
                <span id="total_harga" class="text-xl font-extrabold text-orange-700">Rp 0</span>
                <input type="hidden" name="biaya_total" id="biaya_total_input">
            </div>
            <p class="text-xs text-gray-600 mt-1">* Biaya ini belum termasuk biaya bahan bakar dan pengemudi.</p>
        </div>

        <div class="mb-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 rounded-lg">
            <h3 class="text-base font-bold mb-2">Syarat & Ketentuan Peminjaman Armada:</h3>
            <ul class="list-disc list-inside text-sm space-y-1">
                <li>Harga yang tercantum adalah biaya sewa unit per hari (belum termasuk BBM dan sopir).</li>
                <li>Pengajuan wajib menyertakan surat izin dari atasan unit/fakultas.</li>
                <li>Pembatalan kurang dari 24 jam dikenakan biaya administrasi.</li>
                <li>Penggunaan armada hanya untuk keperluan dinas kampus.</li>
            </ul>
        </div>

        <div>
            <button type="submit" class="w-full bg-orange-600 text-white font-semibold py-3 rounded-lg hover:bg-orange-700 transition duration-200 shadow-md">
                Ajukan Peminjaman Armada
            </button>
        </div>

    </form>
</div>

<script>
    function hitungTotal() {
        const tglMulai = document.getElementById('tanggal_mulai').value;
        const tglSelesai = document.getElementById('tanggal_selesai').value;
        const armadaTerpilih = document.querySelector('input[name="armada_dipinjam"]:checked');
        
        let totalHarga = 0;
        let jumlahHari = 0;
        let hargaPerHari = 0;

        if (armadaTerpilih) {
            hargaPerHari = parseInt(armadaTerpilih.value);
        }

        if (tglMulai && tglSelesai) {
            const date1 = new Date(tglMulai);
            const date2 = new Date(tglSelesai);
            
            // Hitung selisih dalam milidetik
            const timeDiff = date2.getTime() - date1.getTime();
            
            // Hitung jumlah hari (tambahkan 1 hari agar tanggal mulai dan tanggal selesai ikut terhitung)
            jumlahHari = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;
            
            if (jumlahHari > 0) {
                totalHarga = hargaPerHari * jumlahHari;
            } else {
                // Jika tanggal selesai sebelum tanggal mulai, reset hari dan harga
                jumlahHari = 0;
                totalHarga = 0;
            }
        }

        // Tampilkan hasil
        const formatter = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        });

        document.getElementById('total_harga').innerText = formatter.format(totalHarga);
        document.getElementById('biaya_total_input').value = totalHarga; // Simpan nilai total di input hidden
    }

    // Panggil hitungTotal saat halaman dimuat untuk inisialisasi (jika ada nilai default)
    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>

</body>
</html>