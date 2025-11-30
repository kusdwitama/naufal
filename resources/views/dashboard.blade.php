<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard SIPAB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-blue-700 text-white px-6 py-4 shadow-md flex justify-between items-center">
    <h1 class="text-xl font-bold">SIPAB - Dashboard</h1>

    <div>
        <span class="mr-4">Halo, {{ Auth::user()->name ?? 'User' }}</span>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button class="bg-red-500 px-4 py-1 rounded hover:bg-red-600">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="p-8">

    <h2 class="text-2xl font-bold mb-6 text-gray-800">Menu Surat Peminjaman</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
            <h3 class="font-semibold text-lg mb-2">Peminjaman Barang Fakultas</h3>
            <p class="text-sm text-gray-600 mb-4">
                Surat peminjaman alat atau barang milik fakultas.
            </p>
            <a href="{{ route('pengajuan.barangfakultas') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Ajukan Surat
            </a>
        </div>
        <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
            <h3 class="font-semibold text-lg mb-2">Peminjaman Kelas</h3>
            <p class="text-sm text-gray-600 mb-4">
                Permohonan peminjaman ruang kelas.
            </p>
            <a href="{{ route('pengajuan.kelas') }}" class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Ajukan Surat
            </a>
        </div>
        <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
            <h3 class="font-semibold text-lg mb-2">Barang Universitas</h3>
            <p class="text-sm text-gray-600 mb-4">
                Surat peminjaman barang tingkat universitas.
            </p>
            <a href="{{ route('pengajuan.baranguniversitas') }}" class="inline-block bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                Ajukan Surat
            </a>
        </div>
        <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
            <h3 class="font-semibold text-lg mb-2">Armada Universitas</h3>
            <p class="text-sm text-gray-600 mb-4">
                Pengajuan peminjaman kendaraan dinas kampus.
            </p>
            <a href="{{ route('pengajuan.armadauniversitas') }}" class="inline-block bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">
                Ajukan Surat
            </a>
        </div>
    </div>

    <hr class="my-10">

    <h2 class="text-2xl font-bold mb-6 text-gray-800">Histori Pengajuan Peminjaman Anda 🧾</h2>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam & Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($historiPeminjaman ?? [] as $peminjaman) 
                    @php
                        $detail = $peminjaman->detail_peminjaman ?? [];
                        $nama = $detail['nama_peminjam'] ?? 'N/A';
                        $nim = $detail['nim'] ?? 'N/A';
                        $jenis = $detail['jenis'] ?? 'N/A';
                        
                        // Siapkan data JSON yang akan dikirim ke modal
                        $detailJson = json_encode($detail, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
                    @endphp
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <p class="font-bold">{{ $nama }}</p>
                            <p class="text-xs text-gray-500">{{ $nim }}</p>
                            <span class="text-xs font-semibold uppercase text-blue-700">{{ str_replace(' ', '', $jenis) }}</span>
                        </td>
                        
                        <td class="px-6 py-4 max-w-xs truncate text-sm text-gray-900">
                            {{ $peminjaman->deskripsi_singkat ?? 'Detail tidak tersedia' }}
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <p>Pinjam: {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</p>
                            <p>Kembali: {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d/m/Y') }}</p>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusText = $peminjaman->status ?? 'Menunggu Persetujuan';
                                $statusClass = [
                                    'Menunggu Persetujuan' => 'bg-yellow-100 text-yellow-800',
                                    'Disetujui' => 'bg-green-100 text-green-800',
                                    'Ditolak' => 'bg-red-100 text-red-800',
                                    'Selesai' => 'bg-gray-100 text-gray-800',
                                ][$statusText] ?? 'bg-blue-100 text-blue-800'; 
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                {{ $statusText }}
                            </span>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="showDetail('{{ $peminjaman->deskripsi_singkat }}', '{{ $detailJson }}', '{{ $peminjaman->tanggal_pinjam }}', '{{ $peminjaman->tanggal_kembali }}')"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Lihat Detail</button>
                                
                            @if (($peminjaman->status ?? 'Menunggu Persetujuan') === 'Menunggu Persetujuan')
                                <form action="{{ route('peminjaman.destroy', $peminjaman->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?');">
                                    @csrf
                                    @method('DELETE') 
                                    <button type="submit" class="text-red-600 hover:text-red-900">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            Belum ada riwayat pengajuan peminjaman yang Anda buat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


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
                            
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 sm:mt-0 sm:w-auto" onclick="hideModal()">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    function showDetail(deskripsiSingkat, detailJson, tglPinjam, tglKembali) {
        const modal = document.getElementById('detailModal');
        const content = document.getElementById('modalContent');
        const detail = JSON.parse(detailJson);

        let html = '<div class="font-bold text-gray-800 capitalize mb-3 text-base">Jenis Peminjaman: ' + detail.jenis + '</div>';

        html += '<p><strong>Nama Peminjam:</strong> ' + detail.nama_peminjam + '</p>';
        html += '<p><strong>NIM:</strong> ' + detail.nim + '</p>';
        html += '<p><strong>Tanggal Pinjam:</strong> ' + new Date(tglPinjam).toLocaleDateString('id-ID') + '</p>';
        html += '<p><strong>Tanggal Kembali:</strong> ' + new Date(tglKembali).toLocaleDateString('id-ID') + '</p>';
        html += '<hr class="my-3">';
        
        // Informasi Khusus Berdasarkan Jenis
        if (detail.jenis === 'fakultas' || detail.jenis === 'universitas') {
            html += '<p class="font-bold text-gray-800">Barang yang Dipinjam:</p>';
            html += '<ul class="list-disc list-inside ml-4">';
            if (Array.isArray(detail.barang)) {
                detail.barang.forEach(item => {
                    html += '<li>' + item + '</li>';
                });
            } else {
                html += '<li>' + detail.barang + '</li>';
            }
            html += '</ul>';
            
        } else if (detail.jenis === 'kelas') {
            html += '<p><strong>Kapasitas:</strong> ' + detail.kapasitas + ' Orang</p>';
            html += '<p><strong>Tujuan:</strong> ' + detail.tujuan + '</p>';
            
        } else if (detail.jenis === 'armada') {
            html += '<p><strong>Total Biaya:</strong> Rp ' + new Intl.NumberFormat('id-ID').format(detail.biaya_total) + '</p>';
            html += '<p><strong>Lama Pinjam:</strong> ' + detail.jumlah_hari + ' Hari</p>';
            html += '<p class="text-xs text-red-500 mt-2">* Biaya ini adalah estimasi dan dapat berubah sesuai kebijakan.</p>';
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