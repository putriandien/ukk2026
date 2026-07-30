<?= $this->extend('petugas/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-pink-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-file-pdf text-pink-600 mr-3"></i>
                Cetak Laporan Peminjaman
            </h1>
            <p class="text-gray-600">
                Generate dan export laporan peminjaman dalam format PDF atau Excel
            </p>
        </div>
    </div>
</div>

<!-- Filter Laporan -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="border-l-4 border-pink-500 pl-4 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-1">
            <i class="fas fa-filter text-pink-600 mr-2"></i>Filter Laporan
        </h2>
        <p class="text-sm text-gray-600">Pilih kriteria laporan yang ingin ditampilkan</p>
    </div>

    <form id="filterForm" action="<?= base_url('petugas/laporan') ?>" method="GET">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
            <!-- Tanggal Mulai -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="far fa-calendar text-pink-600 mr-1"></i>Tanggal Mulai
                </label>
                <input type="date" name="tanggal_mulai" value="<?= $filter['tanggal_mulai'] ?? '' ?>" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
            </div>

            <!-- Tanggal Selesai -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="far fa-calendar-check text-pink-600 mr-1"></i>Tanggal Selesai
                </label>
                <input type="date" name="tanggal_selesai" value="<?= $filter['tanggal_selesai'] ?? '' ?>" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
            </div>

            <!-- Status Peminjaman -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-info-circle text-pink-600 mr-1"></i>Status Peminjaman
                </label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" <?= ($filter['status'] ?? '') == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                    <option value="Disetujui" <?= ($filter['status'] ?? '') == 'Disetujui' ? 'selected' : '' ?>>Disetujui</option>
                    <option value="Ditolak" <?= ($filter['status'] ?? '') == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    <option value="Dipinjam" <?= ($filter['status'] ?? '') == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                    <option value="Selesai" <?= ($filter['status'] ?? '') == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>

            <!-- Nama Peminjam -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-user text-pink-600 mr-1"></i>Nama Peminjam
                </label>
                <input type="text" name="nama_peminjam" value="<?= $filter['nama_peminjam'] ?? '' ?>" 
                       placeholder="Cari nama peminjam..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
            </div>

            <!-- Nama Alat -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-tools text-pink-600 mr-1"></i>Nama Alat
                </label>
                <input type="text" name="nama_alat" value="<?= $filter['nama_alat'] ?? '' ?>" 
                       placeholder="Cari nama alat..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
            </div>

            <!-- Status Pengembalian -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-clock text-pink-600 mr-1"></i>Status Pengembalian
                </label>
                <select name="status_pengembalian" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <option value="">Semua</option>
                    <option value="Tepat Waktu" <?= ($filter['status_pengembalian'] ?? '') == 'Tepat Waktu' ? 'selected' : '' ?>>Tepat Waktu</option>
                    <option value="Terlambat" <?= ($filter['status_pengembalian'] ?? '') == 'Terlambat' ? 'selected' : '' ?>>Terlambat</option>
                </select>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex flex-wrap gap-3">
            <button type="submit" class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-6 py-2 rounded-lg transition-all font-medium">
                <i class="fas fa-search mr-2"></i>Tampilkan Laporan
            </button>
            <a href="<?= base_url('petugas/laporan/peminjaman') ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg transition-all font-medium">
                <i class="fas fa-redo mr-2"></i>Reset Filter
            </a>
        </div>
    </form>
</div>

<!-- Statistik Ringkasan -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <!-- Total Data -->
    <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500">
        <p class="text-sm text-gray-600 mb-1">Total Data</p>
        <p class="text-2xl font-bold text-gray-900"><?= count($data_laporan ?? []) ?></p>
    </div>

    <!-- Total Peminjaman -->
    <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-pink-500">
        <p class="text-sm text-gray-600 mb-1">Total Peminjaman</p>
        <p class="text-2xl font-bold text-gray-900"><?= $stat_peminjaman ?? 0 ?></p>
    </div>

    <!-- Tepat Waktu -->
    <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-green-500">
        <p class="text-sm text-gray-600 mb-1">Tepat Waktu</p>
        <p class="text-2xl font-bold text-gray-900"><?= $stat_tepat_waktu ?? 0 ?></p>
    </div>

    <!-- Terlambat -->
    <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-red-500">
        <p class="text-sm text-gray-600 mb-1">Terlambat</p>
        <p class="text-2xl font-bold text-gray-900"><?= $stat_terlambat ?? 0 ?></p>
        <p class="text-xs text-red-600 font-semibold mt-1">Denda: Rp <?= number_format($stat_total_denda ?? 0, 0, ',', '.') ?></p>
    </div>
</div>

<!-- Tombol Export -->
<div class="bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg shadow-md p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">
                <i class="fas fa-download text-pink-600 mr-2"></i>Export Laporan
            </h3>
            <p class="text-sm text-gray-600">Unduh laporan dalam format PDF atau Excel</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <!-- Export PDF -->
            <button onclick="exportPDF()" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg transition-all font-medium shadow-md flex items-center">
                <i class="fas fa-file-pdf text-xl mr-2"></i>
                <div class="text-left">
                    <div class="text-sm font-bold">Export PDF</div>
                    <div class="text-xs opacity-90">Format Dokumen</div>
                </div>
            </button>

            <!-- Export Excel -->
            <button onclick="exportExcel()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg transition-all font-medium shadow-md flex items-center">
                <i class="fas fa-file-excel text-xl mr-2"></i>
                <div class="text-left">
                    <div class="text-sm font-bold">Export Excel</div>
                    <div class="text-xs opacity-90">Format Spreadsheet</div>
                </div>
            </button>

            <!-- Print -->
            <button onclick="printLaporan()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-all font-medium shadow-md flex items-center">
                <i class="fas fa-print text-xl mr-2"></i>
                <div class="text-left">
                    <div class="text-sm font-bold">Print</div>
                    <div class="text-xs opacity-90">Cetak Langsung</div>
                </div>
            </button>
        </div>
    </div>
</div>

<!-- Preview Tabel Laporan -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-purple-50">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-table text-pink-600 mr-2"></i>Preview Laporan
            </h2>
            <span class="bg-pink-100 text-pink-800 text-xs font-medium px-3 py-1 rounded-full">
                <?= count($data_laporan ?? []) ?> Data
            </span>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left" id="laporanTable">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Nama Peminjam</th>
                    <th scope="col" class="px-6 py-3">Nama Alat</th>
                    <th scope="col" class="px-6 py-3">Waktu Mulai</th>
                    <th scope="col" class="px-6 py-3">Waktu Selesai</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Tanggal Kembali</th>
                    <th scope="col" class="px-6 py-3">Terlambat</th>
                    <th scope="col" class="px-6 py-3">Total Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_laporan)): ?>
                    <?php foreach ($data_laporan as $index => $item): ?>
                        <?php
                        $is_terlambat = !empty($item['terlambat_jam']) && $item['terlambat_jam'] > 0;
                        ?>
                        <tr class="<?= $is_terlambat ? 'bg-red-50' : 'bg-white' ?> border-b hover:bg-gray-50">
                            <td class="px-6 py-4"><?= $index + 1 ?></td>

                            <td class="px-6 py-4 font-medium">
                                <span class="bg-gray-100 px-2 py-1 rounded text-xs font-mono">
                                    #<?= esc($item['id']) ?>
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                <i class="fas fa-user-circle text-pink-600 mr-2"></i>
                                <?= esc($item['nama_peminjam']) ?>
                            </div>
                            </td>
                            <td class="px-6 py-4">
                                <?php if (!empty($item['detail_alat'])): ?>
                                    <div class="space-y-2">
                                        <?php foreach ($item['detail_alat'] as $detail): ?>
                                            <div class="flex items-center justify-between bg-purple-50 px-3 py-2 rounded-lg">
                                                <span class="font-medium text-gray-900">
                                                    <i class="fas fa-tools text-purple-600 mr-2"></i>
                                                    <?= esc($detail['nama_alat']) ?>
                                                </span>
                                                <span class="bg-purple-100 text-purple-800 text-xs font-medium px-3 py-1 rounded-full">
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
                            <td class="px-6 py-4">
                                <i class="far fa-calendar-check text-blue-400 mr-1"></i>
                                <?= !empty($item['waktu_kembali'])
                                    ? date('d/m/Y', strtotime($item['waktu_kembali']))
                                    : '<span class="text-gray-400 text-xs">Belum kembali</span>' ?>
                            </td>

                            <td class="px-6 py-4">
                                <?php if ($is_terlambat): ?>
                                    <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded">
                                        <?= $item['terlambat_jam'] ?> Jam
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">-</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4">
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded">
                                    Rp <?= number_format($item['total_denda'] ?? 0, 0, ',', '.') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Tidak ada data laporan</p>
                            <p class="text-xs mt-2">Silakan pilih filter dan klik "Tampilkan Laporan"</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>

<!-- JavaScript -->
<script>
// Export PDF
function exportPDF() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData).toString();
    
    window.open('<?= base_url('petugas/laporan/export-pdf') ?>?' + params, '_blank');
}

// Export Excel
function exportExcel() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData).toString();
    
    window.location.href = '<?= base_url('petugas/laporan/export-excel') ?>?' + params;
}

// Print Laporan
function printLaporan() {
    window.print();
}
</script>

<!-- Print Styles -->
<style>
@media print {
    /* Hide sidebar and header */
    aside, nav, .no-print {
        display: none !important;
    }
    
    /* Full width for print */
    main {
        margin-left: 0 !important;
        width: 100% !important;
    }
    
    /* Hide buttons saat print */
    button, .bg-gradient-to-r.from-pink-50 {
        display: none !important;
    }
    
    /* Styling untuk print */
    body {
        background: white !important;
    }
    
    .bg-white {
        box-shadow: none !important;
    }
}
</style>

<?= $this->endSection() ?>