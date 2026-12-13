<?= $this->extend('peminjam/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-purple-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-undo text-purple-600 mr-3"></i>
                Pengembalian Alat
            </h1>
            <p class="text-gray-600">
                Daftar alat yang sedang Anda pinjam dan riwayat pengembalian
            </p>
        </div>
        <a href="<?= base_url('peminjam/peminjaman') ?>" class="text-purple-600 hover:text-purple-700 font-medium">
            <i class="fas fa-history mr-2"></i>
            Lihat Riwayat Lengkap
        </a>
    </div>
</div>

<!-- Info Banner -->
<div class="bg-gradient-to-r from-purple-50 to-indigo-50 border-l-4 border-purple-400 p-4 rounded-lg shadow-sm mb-6">
    <div class="flex items-start">
        <i class="fas fa-info-circle text-purple-500 text-xl mr-3 mt-0.5"></i>
        <div>
            <h3 class="text-sm font-medium text-purple-800 mb-1">Informasi Pengembalian</h3>
            <p class="text-sm text-purple-700">
                Halaman ini menampilkan alat yang sedang Anda pinjam dan riwayat pengembalian. Pengembalian akan diproses oleh petugas/admin. 
                Pastikan mengembalikan alat tepat waktu dan dalam kondisi baik untuk menghindari denda.
            </p>
        </div>
    </div>
</div>

<!-- Statistik Ringkas -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-purple-500">
        <div class="flex items-center">
            <div class="bg-purple-100 rounded-full p-3 mr-3">
                <i class="fas fa-box-open text-purple-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Sedang Dipinjam</p>
                <p class="text-2xl font-bold text-gray-900"><?= $total_dipinjam ?? 0 ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-amber-500">
        <div class="flex items-center">
            <div class="bg-amber-100 rounded-full p-3 mr-3">
                <i class="fas fa-exclamation-triangle text-amber-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Mendekati Jatuh Tempo</p>
                <p class="text-2xl font-bold text-gray-900"><?= $hampir_terlambat ?? 0 ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-rose-500">
        <div class="flex items-center">
            <div class="bg-rose-100 rounded-full p-3 mr-3">
                <i class="fas fa-money-bill-wave text-rose-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Total Denda</p>
                <p class="text-2xl font-bold text-gray-900">Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="bg-white rounded-lg shadow-md mb-6">
    <div class="border-b border-gray-200">
        <nav class="flex -mb-px">
            <button onclick="showTab('aktif')" id="tab-aktif" class="tab-button active px-6 py-4 text-sm font-medium border-b-2 border-purple-500 text-purple-600">
                <i class="fas fa-box-open mr-2"></i>
                Sedang Dipinjam (<?= count($peminjaman_aktif ?? []) ?>)
            </button>
            <button onclick="showTab('selesai')" id="tab-selesai" class="tab-button px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                <i class="fas fa-check-circle mr-2"></i>
                Sudah Dikembalikan (<?= count($peminjaman_selesai ?? []) ?>)
            </button>
        </nav>
    </div>
</div>

<!-- Tab Content: Peminjaman Aktif -->
<div id="content-aktif" class="tab-content">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list-check text-purple-600 mr-2"></i>
                Alat yang Sedang Dipinjam
            </h2>
        </div>

        <?php if (empty($peminjaman_aktif)): ?>
            <div class="p-12 text-center">
                <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500 text-lg">Tidak ada alat yang sedang dipinjam</p>
                <a href="<?= base_url('peminjam/peminjaman/create') ?>" class="mt-4 inline-block text-purple-600 hover:text-purple-700 font-medium">
                    <i class="fas fa-plus mr-2"></i>Ajukan Peminjaman Baru
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3">No</th>
                            <th scope="col" class="px-6 py-3">Nama Alat</th>
                            <th scope="col" class="px-6 py-3">Waktu Mulai</th>
                            <th scope="col" class="px-6 py-3">Waktu Selesai</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3">Denda (Estimasi)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $no = 1;
                    $sekarang = time();
                    foreach($peminjaman_aktif as $item): 
                        // Hitung keterlambatan / hampir telat
                        $waktu_selesai_item = strtotime($item['waktu_selesai']);
                        $is_terlambat = ($sekarang > $waktu_selesai_item);

                        // selisih jam (dibulatkan ke atas)
                        $selisih_jam = $is_terlambat
                            ? max(1, ceil(($sekarang - $waktu_selesai_item) / 3600))
                            : 0;

                        // hampir telat (2 jam sebelum habis)
                        $hampir_telat = (!$is_terlambat && ($waktu_selesai_item - $sekarang) <= 2 * 3600);

                        // denda per jam (Rp 500)
                        $denda_telat = $selisih_jam * 500;
                    ?>
                    <tr class="bg-white border-b hover:bg-gray-50 transition-colors <?= $is_terlambat ? 'bg-rose-50' : ($hampir_telat ? 'bg-amber-50' : '') ?>">
                        <td class="px-6 py-4 text-gray-600"><?= $no++ ?></td>
                        
                        <!-- Nama Alat -->
                        <td class="px-6 py-4">
                            <?php if (!empty($item['detail_alat'])): ?>
                                <div class="space-y-2">
                                    <?php foreach ($item['detail_alat'] as $detail): ?>
                                        <div class="flex items-center justify-between bg-purple-50 px-3 py-2 rounded-lg">
                                            <span class="font-medium text-gray-900">
                                                <i class="fas fa-toolbox text-purple-600 mr-2"></i>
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
                        
                        <!-- Waktu Mulai -->
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-medium text-gray-900">
                                    <i class="far fa-calendar text-gray-400 mr-1"></i>
                                    <?= date('d/m/Y', strtotime($item['waktu_mulai'])) ?>
                                </span>
                                <span class="text-xs text-gray-500">
                                    <i class="far fa-clock mr-1"></i>
                                    <?= date('H:i', strtotime($item['waktu_mulai'])) ?>
                                </span>
                            </div>
                        </td>
                        
                        <!-- Waktu Selesai -->
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-medium text-gray-900">
                                    <i class="far fa-calendar-check text-gray-400 mr-1"></i>
                                    <?= date('d/m/Y', strtotime($item['waktu_selesai'])) ?>
                                </span>
                                <span class="text-xs text-gray-500">
                                    <i class="far fa-clock mr-1"></i>
                                    <?= date('H:i', strtotime($item['waktu_selesai'])) ?>
                                </span>
                                
                                <!-- Warning Keterlambatan -->
                                <?php if ($is_terlambat): ?>
                                    <span class="mt-1 text-xs font-semibold text-rose-600">
                                        <i class="fas fa-exclamation-circle"></i>
                                        Terlambat <?= $selisih_jam ?> jam
                                    </span>
                                <?php elseif ($hampir_telat): ?>
                                    <span class="mt-1 text-xs font-semibold text-amber-600">
                                        <i class="fas fa-bell"></i>
                                        Segera dikembalikan!
                                    </span>
                                <?php else: ?>
                                    <?php
                                    $sisa_hari = ceil(($waktu_selesai_item - $sekarang) / (60 * 60 * 24));
                                    ?>
                                    <span class="mt-1 text-xs text-emerald-600">
                                        <i class="fas fa-check-circle"></i>
                                        Sisa <?= $sisa_hari ?> hari
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4">
                            <span class="bg-purple-100 text-purple-800 text-xs font-medium px-3 py-1 rounded-full inline-flex items-center">
                                <i class="fas fa-box-open mr-1"></i>
                                Sedang Dipinjam
                            </span>
                        </td>
                        
                        <!-- Denda -->
                        <td class="px-6 py-4">
                            <?php if ($denda_telat > 0): ?>
                                <div class="text-right">
                                    <p class="text-rose-600 font-bold">
                                        Rp <?= number_format($denda_telat, 0, ',', '.') ?>
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Keterlambatan
                                    </p>
                                </div>
                            <?php else: ?>
                                <span class="text-emerald-600 font-semibold">
                                    Rp 0
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Tab Content: Peminjaman Selesai -->
<div id="content-selesai" class="tab-content hidden">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-check-circle text-emerald-600 mr-2"></i>
                Riwayat Pengembalian
            </h2>
        </div>

        <?php if (empty($peminjaman_selesai)): ?>
            <div class="p-12 text-center">
                <i class="fas fa-history text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500 text-lg">Belum ada riwayat pengembalian</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3">No</th>
                            <th scope="col" class="px-6 py-3">Nama Alat</th>
                            <th scope="col" class="px-6 py-3">Waktu Peminjaman</th>
                            <th scope="col" class="px-6 py-3">Waktu Pengembalian</th>
                            <th scope="col" class="px-6 py-3">Keterangan</th>
                            <th scope="col" class="px-6 py-3">Total Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $no = 1;
                    foreach($peminjaman_selesai as $item): 
                    ?>
                    <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-600"><?= $no++ ?></td>
                        
                        <!-- Nama Alat -->
                        <td class="px-6 py-4">
                            <?php if (!empty($item['detail_alat'])): ?>
                                <div class="space-y-2">
                                    <?php foreach ($item['detail_alat'] as $detail): ?>
                                        <div class="flex items-center justify-between bg-purple-50 px-3 py-2 rounded-lg">
                                            <span class="font-medium text-gray-900">
                                                <i class="fas fa-toolbox text-purple-600 mr-2"></i>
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
                        
                        <!-- Waktu Peminjaman -->
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-500">Mulai:</span>
                                <span class="font-medium text-gray-900">
                                    <?= date('d/m/Y H:i', strtotime($item['waktu_mulai'])) ?>
                                </span>
                                <span class="text-xs text-gray-500 mt-1">Seharusnya selesai:</span>
                                <span class="font-medium text-gray-900">
                                    <?= date('d/m/Y H:i', strtotime($item['waktu_selesai'])) ?>
                                </span>
                            </div>
                        </td>
                        
                        <!-- Waktu Pengembalian Aktual -->
                        <td class="px-6 py-4">
                            <?php if (!empty($item['waktu_kembali'])): ?>
                                <div class="flex flex-col">
                                    <span class="font-medium text-gray-900">
                                        <i class="far fa-calendar-check text-gray-400 mr-1"></i>
                                        <?= date('d/m/Y', strtotime($item['waktu_kembali'])) ?>
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        <i class="far fa-clock mr-1"></i>
                                        <?= date('H:i', strtotime($item['waktu_kembali'])) ?>
                                    </span>
                                </div>
                            <?php else: ?>
                                <span class="text-gray-400 text-sm italic">-</span>
                            <?php endif; ?>
                        </td>
                        
                        
                        <!-- Keterangan -->
                        <td class="px-6 py-4">
                            <?php if (!empty($item['keterangan'])): ?>
                                <p class="text-sm text-gray-700">
                                    <?= esc($item['keterangan']) ?>
                                </p>
                            <?php else: ?>
                                <span class="text-gray-400 text-sm italic">-</span>
                            <?php endif; ?>
                        </td>
                        
                        <!-- Total Denda -->
                        <td class="px-6 py-4">
                            <?php if (!empty($item['total_denda']) && $item['total_denda'] > 0): ?>
                                <div class="text-right">
                                    <p class="text-rose-600 font-bold">
                                        Rp <?= number_format($item['total_denda'], 0, ',', '.') ?>
                                    </p>
                                </div>
                            <?php else: ?>
                                <span class="text-emerald-600 font-semibold">
                                    Rp 0
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Info Denda -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    <!-- Ketentuan Denda -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-file-invoice-dollar text-purple-600 mr-2"></i>
            Ketentuan Denda
        </h3>
        <div class="space-y-3">
            <div class="flex items-start p-3 bg-rose-50 rounded-lg">
                <i class="fas fa-calendar-times text-rose-600 mr-3 mt-0.5"></i>
                <div>
                    <p class="font-semibold text-gray-800">Keterlambatan Pengembalian</p>
                    <p class="text-sm text-gray-600 mt-1">Rp 12.000 per hari</p>
                </div>
            </div>
            <div class="flex items-start p-3 bg-amber-50 rounded-lg">
                <i class="fas fa-tools text-amber-600 mr-3 mt-0.5"></i>
                <div>
                    <p class="font-semibold text-gray-800">Kerusakan Ringan</p>
                    <p class="text-sm text-gray-600 mt-1">Rp 10.000 - Rp 50.000</p>
                </div>
            </div>
            <div class="flex items-start p-3 bg-red-50 rounded-lg">
                <i class="fas fa-exclamation-triangle text-red-600 mr-3 mt-0.5"></i>
                <div>
                    <p class="font-semibold text-gray-800">Kerusakan Berat</p>
                    <p class="text-sm text-gray-600 mt-1">Rp 100.000 - Sesuai harga alat</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Cara Pengembalian -->
    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-lg shadow-md p-6 border border-purple-200">
        <h3 class="text-lg font-bold text-purple-800 mb-4 flex items-center">
            <i class="fas fa-hands-helping mr-2"></i>
            Cara Pengembalian
        </h3>
        <ol class="space-y-3 text-sm text-purple-900">
            <li class="flex items-start">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-purple-600 text-white font-bold text-xs mr-3 flex-shrink-0">1</span>
                <span>Pastikan alat dalam kondisi baik dan bersih</span>
            </li>
            <li class="flex items-start">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-purple-600 text-white font-bold text-xs mr-3 flex-shrink-0">2</span>
                <span>Datang ke petugas dengan membawa alat</span>
            </li>
            <li class="flex items-start">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-purple-600 text-white font-bold text-xs mr-3 flex-shrink-0">3</span>
                <span>Petugas akan mengecek kondisi alat</span>
            </li>
            <li class="flex items-start">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-purple-600 text-white font-bold text-xs mr-3 flex-shrink-0">4</span>
                <span>Petugas akan memproses pengembalian di sistem</span>
            </li>
            <li class="flex items-start">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-purple-600 text-white font-bold text-xs mr-3 flex-shrink-0">5</span>
                <span>Jika ada denda, lakukan pembayaran</span>
            </li>
            <li class="flex items-start">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-purple-600 text-white font-bold text-xs mr-3 flex-shrink-0">6</span>
                <span>Selesai! Status berubah menjadi "Selesai"</span>
            </li>
        </ol>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active class from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active', 'border-purple-500', 'text-purple-600');
        button.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected tab content
    document.getElementById('content-' + tabName).classList.remove('hidden');
    
    // Add active class to selected tab
    const activeTab = document.getElementById('tab-' + tabName);
    activeTab.classList.add('active', 'border-purple-500', 'text-purple-600');
    activeTab.classList.remove('border-transparent', 'text-gray-500');
}
</script>

<style>
.tab-button {
    transition: all 0.3s ease;
}

.tab-button:hover {
    background-color: #f9fafb;
}

.tab-button.active {
    background-color: #faf5ff;
}
</style>

<?= $this->endSection() ?>