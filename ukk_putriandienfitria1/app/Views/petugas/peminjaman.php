<?= $this->extend('petugas/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-pink-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-inbox text-pink-600 mr-3"></i>
                Daftar Peminjaman Masuk
            </h1>
            <p class="text-gray-600">
                Kelola persetujuan dan penolakan peminjaman alat
            </p>
        </div>
    </div>
</div>

<!-- Statistik Card (3 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
    <!-- Menunggu -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Menunggu</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $stat_menunggu ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Perlu review</p>
            </div>
            <div class="bg-yellow-100 rounded-full p-4">
                <i class="fas fa-clock text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Disetujui -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Disetujui</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $stat_disetujui ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Sudah disetujui</p>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Ditolak -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Ditolak</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $stat_ditolak ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Tidak disetujui</p>
            </div>
            <div class="bg-red-100 rounded-full p-4">
                <i class="fas fa-times-circle text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filter & Pencarian -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form action="<?= base_url('petugas/peminjaman') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <!-- Pencarian Nama Peminjam -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Peminjam</label>
            <input type="text" name="nama_peminjam" value="<?= $filter['nama_peminjam'] ?? '' ?>" 
                   placeholder="Cari nama..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
        </div>

        <!-- Pencarian Nama Alat -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Alat</label>
            <input type="text" name="nama_alat" value="<?= $filter['nama_alat'] ?? '' ?>" 
                   placeholder="Cari alat..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
        </div>

        <!-- Filter Tanggal -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
            <input type="date" name="tanggal" value="<?= $filter['tanggal'] ?? '' ?>" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
        </div>

        <!-- Filter Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                <option value="">Semua Status</option>
                <option value="Menunggu" <?= ($filter['status'] ?? '') == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                <option value="Disetujui" <?= ($filter['status'] ?? '') == 'Disetujui' ? 'selected' : '' ?>>Disetujui</option>
                <option value="Ditolak" <?= ($filter['status'] ?? '') == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                <option value="Dipinjam" <?= ($filter['status'] ?? '') == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                <option value="Selesai" <?= ($filter['status'] ?? '') == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>

        <!-- Tombol Filter & Reset -->
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 bg-gradient-to-r from-pink-500 to-pink-600 text-white px-4 py-2 rounded-lg hover:from-pink-600 hover:to-pink-700 transition-all">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
            <a href="<?= base_url('petugas/peminjaman') ?>" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-all">
                <i class="fas fa-redo"></i>
            </a>
        </div>
    </form>
</div>

<!-- Tabel Daftar Peminjaman -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list text-pink-600 mr-2"></i>Daftar Peminjaman
            </h2>
            <span class="bg-pink-100 text-pink-800 text-xs font-medium px-3 py-1 rounded-full">
                Total: <?= count($daftar_peminjaman ?? []) ?> Data
            </span>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">ID Peminjaman</th>
                    <th scope="col" class="px-6 py-3">Nama Peminjam</th>
                    <th scope="col" class="px-6 py-3">Alat yang Dipinjam</th>
                    <th scope="col" class="px-6 py-3">Waktu Mulai</th>
                    <th scope="col" class="px-6 py-3">Waktu Selesai</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($daftar_peminjaman)): ?>
                    <?php foreach ($daftar_peminjaman as $index => $item): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4"><?= $index + 1 ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <span class="bg-gray-100 px-2 py-1 rounded text-xs font-mono">
                                #<?= esc($item['id']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <i class="fas fa-user-circle text-pink-600 mr-2"></i>
                                <span class="font-medium"><?= esc($item['nama_peminjam']) ?></span>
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
                            <div class="flex items-center justify-center gap-2">
                                <!-- Tombol Detail -->
                                <button onclick="showDetailModal(<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>)" 
                                        class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg hover:bg-blue-200 transition-all text-xs font-medium"
                                        title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <?php if ($item['status'] == 'menunggu'): ?>
                                    <!-- Tombol Setujui -->
                                    <button onclick="confirmAction('approve', <?= $item['id'] ?>)" 
                                            class="bg-green-100 text-green-600 px-3 py-1 rounded-lg hover:bg-green-200 transition-all text-xs font-medium"
                                            title="Setujui">
                                        <i class="fas fa-check"></i>
                                    </button>

                                    <!-- Tombol Tolak -->
                                    <button onclick="confirmAction('reject', <?= $item['id'] ?>)" 
                                            class="bg-red-100 text-red-600 px-3 py-1 rounded-lg hover:bg-red-200 transition-all text-xs font-medium"
                                            title="Tolak">
                                        <i class="fas fa-times"></i>
                                    </button>

                                <?php elseif ($item['status'] == 'disetujui'): ?>
                                    <!-- Serahkan Alat (akan redirect ke bukti serah terima) -->
                                    <button onclick="confirmAction('serahkan', <?= $item['id'] ?>)" 
                                            class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-lg hover:bg-indigo-200 text-xs font-medium"
                                            title="Serahkan Alat & Cetak Bukti">
                                        <i class="fas fa-handshake mr-1"></i>
                                        Serahkan
                                    </button>

                                <?php elseif ($item['status'] == 'dipinjam'): ?>
                                    <!-- Tombol Cetak Bukti Serah Terima -->
                                    <a href="<?= base_url('petugas/peminjaman/bukti-serah-terima/' . $item['id']) ?>" 
                                       target="_blank"
                                       class="inline-flex items-center bg-pink-100 text-pink-600 px-3 py-1 rounded-lg hover:bg-pink-200 transition-all text-xs font-medium"
                                       title="Cetak Bukti Serah Terima">
                                        <i class="fas fa-file-contract mr-1"></i>
                                        Bukti
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Tidak ada data peminjaman</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail Peminjaman -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-green-50">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-info-circle text-pink-600 mr-2"></i>
                    Detail Peminjaman
                </h3>
                <button onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6" id="modalContent">
            <!-- Content will be inserted by JavaScript -->
        </div>
    </div>
</div>

<!-- Script JavaScript -->
<script>
// Show Detail Modal
function showDetailModal(data) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('modalContent');
    
    const statusMap = {
        menunggu: `
            <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-xs font-medium">
                <i class="fas fa-clock mr-1"></i>Menunggu
            </span>
        `,
        disetujui: `
            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                <i class="fas fa-hourglass-half mr-1"></i>Disetujui
            </span>
        `,
        ditolak: `
            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">
                <i class="fas fa-times-circle mr-1"></i>Ditolak
            </span>
        `,
        dipinjam: `
            <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium">
                <i class="fas fa-box-open mr-1"></i>Dipinjam
            </span>
        `,
        selesai: `
            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                <i class="fas fa-check-circle mr-1"></i>Selesai
            </span>
        `
    };

    const statusHTML = statusMap[data.status] ?? statusMap.selesai;


    content.innerHTML = `
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">ID Peminjaman</p>
                    <p class="text-lg font-bold">#${data.id}</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Nama Peminjam</p>
                    <p class="font-semibold text-gray-900">${data.nama_peminjam}</p>
                </div>

                
                <div class="bg-green-50 p-4 rounded-lg col-span-2">
                    <p class="text-sm text-gray-600 mb-2">Daftar Alat</p>

                    ${data.detail_alat.map(alat => `
                        <div class="flex justify-between items-center bg-white p-3 rounded-lg mb-2 shadow-sm">
                            <div class="font-semibold text-gray-900">
                                <i class="fas fa-tools text-green-600 mr-2"></i>
                                ${alat.nama_alat}
                            </div>
                            <div class="text-sm text-gray-700">
                                <i class="fas fa-cubes text-blue-600 mr-1"></i>
                                ${alat.jumlah} unit
                            </div>
                        </div>
                    `).join('')}
                </div>

                
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Waktu Mulai</p>
                    <p class="font-semibold text-gray-900">
                        <i class="far fa-calendar text-blue-600 mr-2"></i>
                        ${new Date(data.waktu_mulai).toLocaleDateString('id-ID')}
                    </p>
                </div>
                
                <div class="bg-purple-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Waktu Selesai</p>
                    <p class="font-semibold text-gray-900">
                        <i class="far fa-calendar-check text-purple-600 mr-2"></i>
                        ${new Date(data.waktu_selesai).toLocaleDateString('id-ID')}
                    </p>
                </div>
                
                <div class="col-span-2 bg-gray-50 p-4 rounded-lg">
        <p class="text-sm text-gray-600 mb-2">Status</p>
        ${statusHTML}
    </div>

            </div>
        </div>
    `;
    
    modal.classList.remove('hidden');
}

// Close Detail Modal
function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

// Confirm Action (Approve/Reject)
function confirmAction(action, id) {
    let actionText = '';
    
    switch(action) {
        case 'approve':
            actionText = 'menyetujui';
            break;
        case 'reject':
            actionText = 'menolak';
            break;
        case 'serahkan':
            actionText = 'menyerahkan alat ke peminjam';
            break;
    }

    if (confirm(`Apakah Anda yakin ingin ${actionText} peminjaman ini?`)) {
        window.location.href = `<?= base_url('petugas/peminjaman/') ?>${action}/${id}`;
    }
}


// Close modal when clicking outside
document.getElementById('detailModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDetailModal();
    }
});
</script>

<?= $this->endSection() ?>