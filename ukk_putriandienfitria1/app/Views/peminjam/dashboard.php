<?= $this->extend('peminjam/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-purple-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-gauge-high text-purple-600 mr-3"></i>
                Dashboard Peminjam
            </h1>
            <p class="text-gray-600">
                Ringkasan cepat peminjaman alat Anda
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

<!-- Notifikasi / Reminder -->
<?php if (!empty($notifikasi_hari_ini) || !empty($status_baru)): ?>
<div class="mb-6 space-y-3">
    <!-- Alat yang harus dikembalikan hari ini -->
    <?php if (!empty($notifikasi_hari_ini)): ?>
        <div class="bg-purple-50 border-l-4 border-purple-400 p-4 rounded-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-bell text-purple-400 text-xl"></i>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-sm font-medium text-purple-800">
                        Pengingat Pengembalian Hari Ini
                    </h3>
                    <div class="mt-2 text-sm text-purple-700">
                        <ul class="list-disc list-inside space-y-1">
                            <?php foreach ($notifikasi_hari_ini as $item): ?>
                                <li><?php foreach ($item['detail_alat'] as $alat): ?> <?= esc($alat['nama_alat']) ?> (<?= $alat['jumlah'] ?>)<br> <?php endforeach ?> - harus dikembalikan hari ini</li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Status peminjaman baru -->
    <?php if (!empty($status_baru)): ?>
        <?php foreach ($status_baru as $status): ?>
            <?php
            $bg_color = $status['status'] == 'Disetujui' ? 'bg-green-50 border-green-400' : 'bg-red-50 border-red-400';
            $text_color = $status['status'] == 'Disetujui' ? 'text-green-800' : 'text-red-800';
            $icon_color = $status['status'] == 'Disetujui' ? 'text-green-400' : 'text-red-400';
            $icon = $status['status'] == 'Disetujui' ? 'fa-check-circle' : 'fa-times-circle';
            ?>
            <div class="<?= $bg_color ?> border-l-4 p-4 rounded-lg shadow-sm">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas <?= $icon ?> <?= $icon_color ?> text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium <?= $text_color ?>">
                            Peminjaman <?= esc($status['status']) ?>
                        </h3>
                        <div class="mt-1 text-sm <?= $text_color ?>">
                            <p>Alat: <?php foreach ($status['detail_alat'] as $alat): ?> <?= esc($alat['nama_alat']) ?> (<?= $alat['jumlah'] ?>)<br> <?php endforeach ?></p>
                            <?php if (!empty($status['keterangan'])): ?>
                                <p class="mt-1">Keterangan: <?= esc($status['keterangan']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Statistik Ringkas (3 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
    <!-- Total Peminjaman Aktif -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Peminjaman Aktif</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $peminjaman_aktif ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Sedang dipinjam</p>
            </div>
            <div class="bg-purple-100 rounded-full p-4">
                <i class="fas fa-box-open text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Alat yang Harus Dikembalikan -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Harus Dikembalikan</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $harus_dikembalikan ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Segera kembalikan</p>
            </div>
            <div class="bg-indigo-100 rounded-full p-4">
                <i class="fas fa-clock text-indigo-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Denda -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-violet-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Denda</p>
                <h3 class="text-3xl font-bold text-gray-900">Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?></h3>
                <p class="text-xs text-gray-500 mt-1">Yang harus dibayar</p>
            </div>
            <div class="bg-violet-100 rounded-full p-4">
                <i class="fas fa-money-bill-wave text-violet-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <!-- Shortcut Daftar Alat -->
    <a href="<?= base_url('peminjam/alat') ?>" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white rounded-lg shadow-md p-6 transition-all transform hover:scale-105">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-1">Daftar Alat</h3>
                <p class="text-sm text-purple-100">Lihat alat tersedia</p>
            </div>
            <i class="fas fa-arrow-right text-3xl"></i>
        </div>
    </a>

    <!-- Shortcut Ajukan Peminjaman -->
    <a href="<?= base_url('peminjam/peminjaman/create') ?>" class="bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white rounded-lg shadow-md p-6 transition-all transform hover:scale-105">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-1">Ajukan Peminjaman</h3>
                <p class="text-sm text-indigo-100">Pinjam alat baru</p>
            </div>
            <i class="fas fa-arrow-right text-3xl"></i>
        </div>
    </a>

    <!-- Shortcut Riwayat Peminjaman -->
    <a href="<?= base_url('peminjam/peminjaman') ?>" class="bg-gradient-to-r from-violet-500 to-violet-600 hover:from-violet-600 hover:to-violet-700 text-white rounded-lg shadow-md p-6 transition-all transform hover:scale-105">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-1">Riwayat</h3>
                <p class="text-sm text-violet-100">Lihat riwayat peminjaman</p>
            </div>
            <i class="fas fa-arrow-right text-3xl"></i>
        </div>
    </a>
</div>

<!-- Tabel Peminjaman Aktif -->
<div class="bg-white rounded-lg shadow-md mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list-alt text-purple-600 mr-2"></i>Peminjaman Saya
            </h2>
            <a href="<?= base_url('peminjam/peminjaman') ?>" class="text-sm text-purple-600 hover:text-purple-700 font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">Alat</th>
                    <th scope="col" class="px-6 py-3">Tanggal Pinjam</th>
                    <th scope="col" class="px-6 py-3">Tanggal Kembali</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($peminjaman_saya)): ?>
                    <?php foreach ($peminjaman_saya as $item): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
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
                        <td class="px-6 py-4">
                            <i class="far fa-calendar text-gray-400 mr-1"></i>
                            <?= date('d/m/Y', strtotime($item['waktu_mulai'])) ?>
                        </td>
                        <td class="px-6 py-4">
                            <i class="far fa-calendar-check text-gray-400 mr-1"></i>
                            <?= date('d/m/Y', strtotime($item['waktu_selesai'])) ?>
                            <?php
                            // Cek jika hampir jatuh tempo (1-2 hari lagi)
                            $hari_tersisa = ceil((strtotime($item['waktu_selesai']) - time()) / (60 * 60 * 24));
                            if ($hari_tersisa >= 0 && $hari_tersisa <= 2 && $item['status'] == 'Dipinjam'):
                            ?>
                                <span class="block text-xs text-purple-600 font-medium mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <?= $hari_tersisa == 0 ? 'Hari ini!' : $hari_tersisa . ' hari lagi' ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($item['status'] === 'menunggu'): ?>
                                <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-xs font-medium">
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
                            <?php if (!empty($item['total_denda']) && $item['total_denda'] > 0): ?>
                                <span class="text-red-600 font-semibold">
                                    Rp <?= number_format($item['total_denda'], 0, ',', '.') ?>
                                </span>
                            <?php else: ?>
                                <span class="text-gray-400">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Anda belum memiliki peminjaman</p>
                            <a href="<?= base_url('peminjam/peminjaman/create') ?>" class="text-purple-600 hover:text-purple-700 font-medium mt-2 inline-block">
                                Ajukan peminjaman pertama Anda
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>