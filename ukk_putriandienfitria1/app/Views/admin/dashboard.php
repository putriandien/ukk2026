<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-cyan-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-gauge-high text-cyan-600 mr-3"></i>
                Dashboard Admin
            </h1>
            <p class="text-gray-600">
                Ringkasan aktivitas sistem, data pengguna, dan status peminjaman alat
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

<!-- Ringkasan Cepat (4 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 lg:grid-cols-4">
    <!-- Total User -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total User</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_user ?? 0 ?></h3>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-users text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Alat -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-cyan-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Alat</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_alat ?? 0 ?></h3>
            </div>
            <div class="bg-cyan-100 rounded-full p-4">
                <i class="fas fa-tools text-cyan-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Peminjaman -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Peminjaman</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_peminjaman ?? 0 ?></h3>
            </div>
            <div class="bg-indigo-100 rounded-full p-4">
                <i class="fas fa-clipboard-list text-indigo-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Pengembalian Hari Ini -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-sky-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Pengembalian Hari Ini</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $pengembalian_hari_ini ?? 0 ?></h3>
            </div>
            <div class="bg-sky-100 rounded-full p-4">
                <i class="fas fa-undo text-sky-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Peminjaman Aktif -->
<div class="bg-white rounded-lg shadow-md mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list-alt text-cyan-600 mr-2"></i>Peminjaman Aktif
            </h2>
            <span class="bg-cyan-100 text-blue-800 text-xs font-medium px-3 py-1 rounded-full">
                <?= count($peminjaman_aktif ?? []) ?> Aktif
            </span>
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
                <?php if (!empty($peminjaman_aktif)): ?>
                    <?php foreach ($peminjaman_aktif as $item): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-bold"><?= strtoupper(substr($item['nama_peminjam'], 0, 1)) ?></span>
                                </div>
                                <span class="font-medium text-gray-900"><?= $item['nama_peminjam'] ?></span>
                            </div>
                        </td>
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
                            <div class="text-gray-600">
                                <i class="far fa-calendar text-blue-500 mr-1"></i>
                                <?= date('d/m/Y', strtotime($item['tanggal_pinjam'])) ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-600">
                                <i class="far fa-calendar-check text-cyan-500 mr-1"></i>
                                <?= date('d/m/Y', strtotime($item['tanggal_kembali'])) ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                            $status_color = '';
                            $status_icon = '';
                            switch($item['status']) {
                                case 'Dipinjam':
                                    $status_color = 'bg-blue-100 text-blue-800';
                                    $status_icon = 'fa-hourglass-half';
                                    break;
                                case 'Terlambat':
                                    $status_color = 'bg-red-100 text-red-800';
                                    $status_icon = 'fa-exclamation-circle';
                                    break;
                                default:
                                    $status_color = 'bg-green-100 text-green-800';
                                    $status_icon = 'fa-check-circle';
                            }
                            ?>
                            <span class="<?= $status_color ?> text-xs font-medium px-3 py-1 rounded-full">
                                <i class="fas <?= $status_icon ?> mr-1"></i>
                                <?= $item['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Tidak ada peminjaman aktif</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Log Aktivitas Terakhir -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-800">
            <i class="fas fa-history text-cyan-600 mr-2"></i>Log Aktivitas Terakhir
        </h2>
    </div>
    <div class="p-6">
        <?php if (!empty($log_aktivitas)): ?>
            <div class="flow-root">
                <ul class="-mb-8">
                    <?php foreach ($log_aktivitas as $index => $log): ?>
                    <li>
                        <div class="relative pb-8">
                            <?php if ($index < count($log_aktivitas) - 1): ?>
                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <?php endif; ?>
                            <div class="relative flex space-x-3">
                                <div>
                                    <?php
                                        $icon_color = 'bg-gray-500';
                                        $icon = 'fa-info';

                                        $aktivitas = strtolower($log['aktivitas']);

                                        if (str_contains($aktivitas, 'create')) {
                                            $icon_color = 'bg-green-500';
                                            $icon = 'fa-plus';
                                        } elseif (str_contains($aktivitas, 'delete')) {
                                            $icon_color = 'bg-red-500';
                                            $icon = 'fa-trash';
                                        } elseif (str_contains($aktivitas, 'update') || str_contains($aktivitas, 'edit')) {
                                            $icon_color = 'bg-blue-500';
                                            $icon = 'fa-edit';
                                        } elseif (str_contains($aktivitas, 'login')) {
                                            $icon_color = 'bg-indigo-500';
                                            $icon = 'fa-sign-in-alt';
                                        } elseif (str_contains($aktivitas, 'logout')) {
                                            $icon_color = 'bg-red-500';
                                            $icon = 'fa-sign-out-alt';
                                        } elseif (str_contains($aktivitas, 'register')) {
                                            $icon_color = 'bg-green-500';
                                            $icon = 'fa-user-plus';
                                        } elseif (str_contains($aktivitas, 'approve')) {
                                            $icon_color = 'bg-blue-500';
                                            $icon = 'fa-check';
                                        }
                                    ?>
                                    <span class="h-8 w-8 rounded-full <?= $icon_color ?> flex items-center justify-center ring-8 ring-white">
                                        <i class="fas <?= $icon ?> text-white text-xs"></i>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div>
                                        <p class="text-sm text-gray-900"><?= $log['keterangan'] ?></p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <i class="fas fa-user mr-1"></i>
                                            <?= esc($log['nama_user'] ?? 'System') ?>
                                        </p>
                                    </div>
                                    <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                        <i class="far fa-clock mr-1"></i><?= esc($log['waktu'] ?? '') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-clipboard text-4xl mb-2 text-gray-300"></i>
                <p>Belum ada aktivitas</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>