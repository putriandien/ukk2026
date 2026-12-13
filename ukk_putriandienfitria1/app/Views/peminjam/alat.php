<?= $this->extend('peminjam/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-purple-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-toolbox text-purple-600 mr-3"></i>
                Daftar Alat
            </h1>
            <p class="text-gray-600">
                Lihat dan pilih alat yang ingin Anda pinjam
            </p>
        </div>
        <a href="<?= base_url('peminjam/peminjaman') ?>" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg shadow-md transition-all transform hover:scale-105 font-medium">
            <i class="fas fa-plus mr-2"></i>
            Ajukan Peminjaman
        </a>
    </div>
</div>

<!-- Filter & Search -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form method="GET" action="<?= base_url('peminjam/alat') ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Search -->
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-search text-purple-600 mr-1"></i>
                Cari Alat
            </label>
            <input type="text" name="search" value="<?= esc($search ?? '') ?>" 
                   placeholder="Cari nama alat..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>

        <!-- Filter Kategori -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-filter text-purple-600 mr-1"></i>
                Kategori
            </label>
            <select name="kategori" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <option value="">Semua Kategori</option>
                <?php if (!empty($kategori_list)): ?>
                    <?php foreach ($kategori_list as $kat): ?>
                        <option value="<?= esc($kat) ?>" <?= ($kategori ?? '') == $kat ? 'selected' : '' ?>>
                            <?= esc($kat) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Tombol Filter & Reset -->
        <div class="md:col-span-4 flex gap-2">
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-search mr-2"></i>
                Terapkan Filter
            </button>
            <a href="<?= base_url('peminjam/alat') ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-redo mr-2"></i>
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Info Ringkasan -->


<!-- Tabel Daftar Alat -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-800">
            <i class="fas fa-list text-purple-600 mr-2"></i>
            Katalog Alat
            <span class="text-sm font-normal text-gray-500 ml-2">
                (Menampilkan <?= count($alat_list ?? []) ?> alat)
            </span>
        </h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">ID Alat</th>
                    <th scope="col" class="px-6 py-3">Nama Alat</th>
                    <th scope="col" class="px-6 py-3">Kategori</th>
                    <th scope="col" class="px-6 py-3 text-center">Stok</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($alat_list)): ?>
                    <?php $no = 1 + (($pager->getCurrentPage() - 1) * 10); ?>
                    <?php foreach ($alat_list as $alat): ?>
                    <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-600"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <span class="font-mono text-purple-600 font-semibold">
                                <?= esc($alat['id_alat']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-toolbox text-purple-500 mr-2"></i>
                                <span class="font-medium text-gray-900">
                                    <?= esc($alat['nama_alat']) ?>
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                <?= esc($alat['kategori']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full <?= $alat['stok_baik'] > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-400' ?> font-bold">
                                <?= esc($alat['stok_baik']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php if (strtolower($alat['status']) === 'tersedia' && $alat['stok_baik'] > 0): ?>                                
                                <a href="<?= base_url('peminjam/peminjaman?alat=' . $alat['id_alat']) ?>"
                                class="inline-flex items-center bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg text-xs font-medium transition-all transform hover:scale-105 shadow-sm">
                                    <i class="fas fa-hand-holding-heart mr-1"></i>
                                    Ajukan Peminjaman
                                </a>
                            <?php else: ?>
                                <span class="inline-flex items-center bg-gray-100 text-gray-400 px-4 py-2 rounded-lg text-xs font-medium cursor-not-allowed">
                                    <i class="fas fa-ban mr-1"></i>
                                    Tidak Tersedia
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-inbox text-6xl mb-4"></i>
                                <p class="text-lg font-medium text-gray-500">Tidak ada alat ditemukan</p>
                                <p class="text-sm text-gray-400 mt-1">Coba ubah filter atau pencarian Anda</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (!empty($alat_list) && $pager): ?>
    <div class="px-6 py-4 border-t border-gray-200">
        <?= $pager->links('default', 'custom_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>