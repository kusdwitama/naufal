<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - SIPAB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Tambahkan Alpine.js untuk fungsionalitas tab dan modal -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-red-700 text-white px-6 py-4 shadow-md flex justify-between items-center">
    <h1 class="text-xl font-bold">SIPAB - ADMIN PANEL 🛠️</h1>

    <div>
        <span class="mr-4">Halo, {{ Auth::user()->name ?? 'Admin' }} (Role: {{ Auth::user()->role ?? 'admin' }})</span>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button class="bg-red-500 px-4 py-1 rounded hover:bg-red-600">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="p-8" x-data="{ activeTab: 'pending' }">

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    
    <h2 class="text-3xl font-extrabold mb-6 text-gray-800">Administrator Dashboard</h2>

    <!-- TABS NAVIGATION -->
    <div class="mb-6">
        <div class="border-b border-gray-300">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <a href="#" @click.prevent="activeTab = 'pending'" :class="{'border-red-500 text-red-600 font-bold': activeTab === 'pending', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'pending'}" class="whitespace-nowrap py-3 px-1 border-b-2 text-sm transition duration-150 ease-in-out">
                    Surat Pending ({{ $pendingPeminjamans->count() }})
                </a>
                <a href="#" @click.prevent="activeTab = 'history'" :class="{'border-red-500 text-red-600 font-bold': activeTab === 'history', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'history'}" class="whitespace-nowrap py-3 px-1 border-b-2 text-sm transition duration-150 ease-in-out">
                    History Seluruh Peminjaman ({{ $historyPeminjamans->count() }})
                </a>
            </nav>
        </div>

        <!-- TAB CONTENT: PENDING -->
        <div x-show="activeTab === 'pending'" class="mt-8 bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Daftar Pengajuan Menunggu Persetujuan</h3>
            
            @if ($pendingPeminjamans->isEmpty())
                <p class="text-gray-500 italic">Tidak ada pengajuan peminjaman yang menunggu tindakan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Saat Ini</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($pendingPeminjamans as $peminjaman)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap">{{ $peminjaman->id }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $peminjaman->user->name ?? 'User Dihapus' }}
                                    <span class="block text-xs text-gray-500 font-normal">({{ $peminjaman->user->email ?? 'N/A' }})</span>
                                </td>
                                <td class="px-4 py-4 max-w-sm truncate text-sm text-gray-900">
                                    {{ $peminjaman->deskripsi_singkat ?? 'N/A' }}
                                    <button onclick="showDetail('{{ $peminjaman->deskripsi_singkat }}', '{{ json_encode($peminjaman->detail_peminjaman, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) }}', '{{ $peminjaman->tanggal_pinjam }}', '{{ $peminjaman->tanggal_kembali }}')"
                                        class="text-xs text-indigo-600 hover:text-indigo-900 block mt-1">Lihat Detail Lengkap</button>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @php
                                        $statusText = $peminjaman->status ?? 'pending';
                                        $statusClass = [
                                            'menunggu persetujuan' => 'bg-yellow-100 text-yellow-800',
                                            'disetujui' => 'bg-green-100 text-green-800',
                                            'ditolak' => 'bg-red-100 text-red-800',
                                        ][$statusText] ?? 'bg-blue-100 text-blue-800'; 
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }} capitalize">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <!-- Aksi Setujui -->
                                    <form action="{{ route('admin.peminjaman.updateStatus', $peminjaman->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="disetujui">
                                        <button type="submit" class="bg-green-500 text-white px-3 py-1 text-xs rounded-lg hover:bg-green-600 transition">Setujui</button>
                                    </form>
                                    
                                    <!-- Aksi Tolak -->
                                    <form action="{{ route('admin.peminjaman.updateStatus', $peminjaman->id) }}" method="POST" class="inline ml-2">
                                        @csrf
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 text-xs rounded-lg hover:bg-red-600 transition">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- TAB CONTENT: HISTORY -->
        <div x-show="activeTab === 'history'" class="mt-8 bg-white p-6 rounded-xl shadow-lg" style="display: none;">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">History Seluruh Peminjaman</h3>
            
            @if ($historyPeminjamans->isEmpty())
                <p class="text-gray-500 italic">Belum ada riwayat peminjaman.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pengajuan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi Cek</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($historyPeminjamans as $peminjaman)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap">{{ $peminjaman->id }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $peminjaman->user->name ?? 'User Dihapus' }}
                                </td>
                                <td class="px-4 py-4 max-w-sm truncate text-sm text-gray-900">
                                    {{ $peminjaman->deskripsi_singkat ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($peminjaman->created_at)->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @php
                                        $statusText = $peminjaman->status ?? 'pending';
                                        $statusClass = [
                                            'menunggu persetujuan' => 'bg-yellow-100 text-yellow-800',
                                            'disetujui' => 'bg-green-100 text-green-800',
                                            'ditolak' => 'bg-red-100 text-red-800',
                                        ][$statusText] ?? 'bg-blue-100 text-blue-800'; 
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }} capitalize">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="showDetail('{{ $peminjaman->deskripsi_singkat }}', '{{ json_encode($peminjaman->detail_peminjaman, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) }}', '{{ $peminjaman->tanggal_pinjam }}', '{{ $peminjaman->tanggal_kembali }}')"
                                        class="text-indigo-600 hover:text-indigo-900">Lihat Detail</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Anda bisa menambahkan pagination di sini jika data terlalu banyak -->
            @endif
        </div>
    </div>
</div>

<!-- Modal untuk Detail Peminjaman (Sama dengan versi user) -->
<div id="detailModal" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900 bg-opacity-50 hidden" onclick="hideModal()">
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0" onclick="event.stopPropagation()">
        <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                        <h3 class="text-lg font-bold leading-6 text-gray-900 mb-4 border-b pb-2" id="modalTitle">
                            Detail Pengajuan Peminjaman
                        </h3>
                        
                        <div class="mt-2 text-sm text-gray-500 space-y-3" id="modalContent">
                            <!-- Konten detail akan diinjeksi di sini oleh JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700 sm:mt-0 sm:w-auto" onclick="hideModal()">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    // Fungsi yang sama dengan dashboard user untuk menampilkan detail
    function showDetail(deskripsiSingkat, detailJson, tglPinjam, tglKembali) {
        const modal = document.getElementById('detailModal');
        const content = document.getElementById('modalContent');
        
        try {
            var detail = JSON.parse(detailJson);
        } catch (e) {
            console.error("Failed to parse detail JSON:", e);
            var detail = {};
        }

        let html = '<div class="font-bold text-gray-800 capitalize mb-3 text-base">Jenis Peminjaman: ' + (detail.jenis || 'N/A') + '</div>';

        html += '<p><strong>Nama Peminjam:</strong> ' + (detail.nama_peminjam || 'N/A') + '</p>';
        html += '<p><strong>NIM:</strong> ' + (detail.nim || 'N/A') + '</p>';
        
        // Konversi tanggal ke format lokal
        const formattedTglPinjam = tglPinjam ? new Date(tglPinjam).toLocaleDateString('id-ID') : 'N/A';
        const formattedTglKembali = tglKembali ? new Date(tglKembali).toLocaleDateString('id-ID') : 'N/A';
        
        html += '<p><strong>Tanggal Pinjam:</strong> ' + formattedTglPinjam + '</p>';
        html += '<p><strong>Tanggal Kembali:</strong> ' + formattedTglKembali + '</p>';
        html += '<hr class="my-3">';
        
        // Informasi Khusus Berdasarkan Jenis
        if (detail.jenis === 'fakultas' || detail.jenis === 'universitas') {
            html += '<p class="font-bold text-gray-800">Barang yang Dipinjam:</p>';
            html += '<ul class="list-disc list-inside ml-4">';
            if (Array.isArray(detail.barang)) {
                detail.barang.forEach(item => {
                    html += '<li>' + item + '</li>';
                });
            } else if (detail.barang) {
                html += '<li>' + detail.barang + '</li>';
            } else {
                 html += '<li>Tidak ada data barang.</li>';
            }
            html += '</ul>';
            
        } else if (detail.jenis === 'kelas') {
            html += '<p><strong>Kapasitas:</strong> ' + (detail.kapasitas || 'N/A') + ' Orang</p>';
            html += '<p><strong>Tujuan:</strong> ' + (detail.tujuan || 'N/A') + '</p>';
            
        } else if (detail.jenis === 'armada') {
            const totalBiaya = detail.biaya_total ? new Intl.NumberFormat('id-ID').format(detail.biaya_total) : 'N/A';
            html += '<p><strong>Total Biaya:</strong> Rp ' + totalBiaya + '</p>';
            html += '<p><strong>Lama Pinjam:</strong> ' + (detail.jumlah_hari || 'N/A') + ' Hari</p>';
            html += '<p class="text-xs text-red-500 mt-2">* Biaya ini adalah estimasi dan dapat berubah sesuai kebijakan.</p>';
        } else {
             html += '<p>Detail spesifik peminjaman tidak lengkap atau jenis tidak teridentifikasi.</p>';
        }

        content.innerHTML = html;
        modal.classList.remove('hidden');
    }

    function hideModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }
</script>

</body>
</html>