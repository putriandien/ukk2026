<?= $this->extend('petugas/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-pink-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-gauge-high text-pink-600 mr-3"></i>
                Dashboard Petugas
            </h1>
            <p class="text-gray-600">
                Ringkasan cepat aktivitas peminjaman dan pengembalian alat
            </p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-500">Selamat datang,</p>
            <p class="font-semibold text-gray-800">
                <?= session()->get('name') ?>
            </p>
        </div>
    </div>
</div>

<!-- Statistik Ringkas (4 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 lg:grid-cols-4">
    <!-- Total Peminjaman Masuk -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-pink-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Peminjaman Masuk</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $peminjaman_masuk ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Request baru</p>
            </div>
            <div class="bg-pink-100 rounded-full p-4">
                <i class="fas fa-inbox text-pink-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Sedang Dipinjam -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Sedang Dipinjam</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $sedang_dipinjam ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Alat masih dipinjam</p>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-box-open text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Pengembalian Terlambat -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Terlambat</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $pengembalian_terlambat ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Pengembalian terlambat</p>
            </div>
            <div class="bg-red-100 rounded-full p-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Denda -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Denda</p>
                <h3 class="text-3xl font-bold text-gray-900">Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?></h3>
                <p class="text-xs text-gray-500 mt-1">Denda terkumpul</p>
            </div>
            <div class="bg-yellow-100 rounded-full p-4">
                <i class="fas fa-money-bill-wave text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Link / Shortcut Button -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <!-- Shortcut Peminjaman -->
    <a href="<?= base_url('petugas/peminjaman') ?>" class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white rounded-lg shadow-md p-6 transition-all transform hover:scale-105">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-1">Peminjaman</h3>
                <p class="text-sm text-pink-100">Daftar Peminjaman Masuk</p>
            </div>
            <i class="fas fa-arrow-right text-3xl"></i>
        </div>
    </a>

    <!-- Shortcut Pengembalian -->
    <a href="<?= base_url('petugas/pengembalian') ?>" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-lg shadow-md p-6 transition-all transform hover:scale-105">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-1">Pengembalian</h3>
                <p class="text-sm text-green-100">Daftar Pengembalian</p>
            </div>
            <i class="fas fa-arrow-right text-3xl"></i>
        </div>
    </a>

    <!-- Shortcut Laporan -->
    <a href="<?= base_url('petugas/laporan/peminjaman') ?>" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-lg shadow-md p-6 transition-all transform hover:scale-105">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-1">Laporan</h3>
                <p class="text-sm text-blue-100">Cetak Laporan</p>
            </div>
            <i class="fas fa-arrow-right text-3xl"></i>
        </div>
    </a>
</div>

<!-- Grafik Section -->


<!-- Tabel Peminjaman Terbaru -->
<div class="bg-white rounded-lg shadow-md mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list-alt text-pink-600 mr-2"></i>Peminjaman Terbaru
            </h2>
            <a href="<?= base_url('petugas/peminjaman') ?>" class="text-sm text-pink-600 hover:text-pink-700 font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">Nama Peminjam</th>
                    <th scope="col" class="px-6 py-3">Alat</th>
                    <th scope="col" class="px-6 py-3">Tanggal Pinjam</th>
                    <th scope="col" class="px-6 py-3">Tanggal Kembali</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($peminjaman_terbaru)): ?>
                    <?php foreach ($peminjaman_terbaru as $item): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <div class="flex items-center">
                                <i class="fas fa-user-circle text-pink-600 mr-2"></i>
                                <?= esc($item['nama_peminjam']) ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if (!empty($item['detail_alat'])): ?>
                                <div class="space-y-2">
                                    <?php foreach ($item['detail_alat'] as $detail): ?>
                                        <div class="flex items-center justify-between bg-green-50 px-3 py-2 rounded-lg">
                                            <span class="font-medium text-gray-900">
                                                <i class="fas fa-tools text-green-600 mr-2"></i>
                                                <?= esc($detail['nama_alat']) ?>
                                            </span>
                                            <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">
                                                <i class="fas fa-hashtag mr-1"></i>
                                                <?= esc($detail['jumlah']) ?> unit
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-gray-400 italic">Data alat tidak ditemukan</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <i class="far fa-calendar text-gray-400 mr-1"></i>
                            <?= date('d/m/Y', strtotime($item['waktu_mulai'])) ?>
                        </td>
                        <td class="px-6 py-4">
                            <i class="far fa-calendar-check text-gray-400 mr-1"></i>
                            <?= date('d/m/Y', strtotime($item['waktu_selesai'])) ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($item['status'] === 'menunggu'): ?>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-clock mr-1"></i>Menunggu
                                </span>
                            <?php elseif($item['status'] === 'disetujui'): ?>
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-hourglass-half mr-1"></i>Disetujui
                                </span>
                            <?php elseif($item['status'] === 'ditolak'): ?>
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-times-circle mr-1"></i>Ditolak
                                </span>
                            <?php elseif($item['status'] === 'dipinjam'): ?>
                                <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-box-open mr-1"></i>Dipinjam
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-check-circle mr-1"></i>Selesai
                                </span>
                            <?php endif; ?>

                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Belum ada peminjaman</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data dari PHP (contoh data, sesuaikan dengan data dari controller)
const dataPeminjamanBulan = <?= json_encode($data_peminjaman_bulan ?? []) ?>;
const dataPengembalian = <?= json_encode($data_pengembalian ?? ['tepat_waktu' => 0, 'terlambat' => 0]) ?>;

// Grafik Peminjaman per Bulan
const ctxBulan = document.getElementById('chartPeminjamanBulan').getContext('2d');
new Chart(ctxBulan, {
    type: 'line',
    data: {
        labels: dataPeminjamanBulan.labels || ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Oct', 'Nov', 'Des'],
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: dataPeminjamanBulan.data || [12, 19, 15, 25, 22, 30, 28, 35, 32, 40, 38, 45],
            borderColor: 'rgb(236, 72, 153)',
            backgroundColor: 'rgba(236, 72, 153, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Grafik Pengembalian Tepat Waktu vs Terlambat
const ctxPengembalian = document.getElementById('chartPengembalian').getContext('2d');
new Chart(ctxPengembalian, {
    type: 'doughnut',
    data: {
        labels: ['Tepat Waktu', 'Terlambat'],
        datasets: [{
            data: [dataPengembalian.tepat_waktu || 75, dataPengembalian.terlambat || 25],
            backgroundColor: [
                'rgb(34, 197, 94)',
                'rgb(239, 68, 68)'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'bottom'
            }
        }
    }
});
</script>

<?= $this->endSection() ?>