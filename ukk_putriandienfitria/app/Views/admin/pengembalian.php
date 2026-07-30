<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-cyan-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-undo text-cyan-600 mr-3"></i>
                Pengembalian Alat
            </h1>
            <p class="text-gray-600">Kelola pengembalian alat, keterlambatan, dan denda</p>
        </div>
        <button onclick="openProsesModal()" 
                class="bg-cyan-600 hover:bg-cyan-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-md">
            <i class="fas fa-arrow-circle-left mr-2"></i>Proses Pengembalian
        </button>
    </div>
</div>

<!-- Statistik Pengembalian (4 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 lg:grid-cols-4">
    <!-- Total Pengembalian -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Pengembalian</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_pengembalian ?? 0 ?></h3>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-clipboard-check text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Tepat Waktu -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Tepat Waktu</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $tepat_waktu ?? 0 ?></h3>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Terlambat -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Terlambat</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $terlambat ?? 0 ?></h3>
            </div>
            <div class="bg-red-100 rounded-full p-4">
                <i class="fas fa-exclamation-circle text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Denda -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Denda</p>
                <h3 class="text-3xl font-bold text-gray-900">Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?></h3>
            </div>
            <div class="bg-orange-100 rounded-full p-4">
                <i class="fas fa-money-bill-wave text-orange-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alert -->
<div id="alert" class="hidden mb-6"></div>

<!-- Panel Pengaturan Denda & Info -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <!-- Pengaturan Denda -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fas fa-cog text-purple-600 mr-2"></i>Pengaturan Denda
        </h3>
        <form id="dendaForm">
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-money-bill mr-2"></i>Denda per Jam (Rp)
                </label>
                <input type="number" id="denda_per_jam" name="denda_per_jam" 
                       value="<?= $denda_per_jam ?? 2000 ?>" required min="0"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                <p class="text-xs text-gray-500 mt-2">
                    <i class="fas fa-info-circle mr-1"></i>Berlaku untuk semua pengembalian
                </p>
            </div>
            <button type="submit"
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium px-4 py-3 rounded-lg transition">
                <i class="fas fa-save mr-2"></i>Simpan Pengaturan
            </button>
        </form>
    </div>

    <!-- Info Denda Aktif -->
    <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-lg shadow-md p-6 border border-purple-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fas fa-info-circle text-blue-600 mr-2"></i>Informasi Denda
        </h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Denda per Jam:</span>
                <span class="font-bold text-purple-600 text-lg" id="displayDenda">
                    Rp <?= number_format($denda_per_jam ?? 2000, 0, ',', '.') ?>
                </span>
            </div>
            <div class="pt-3 border-t border-purple-200">
                <p class="text-xs text-gray-600">
                    <i class="fas fa-shield-alt text-green-600 mr-1"></i>
                    Hanya Admin yang dapat mengubah pengaturan denda
                </p>
            </div>
        </div>
    </div>

    <!-- Statistik Cepat -->
    <div class="bg-gradient-to-br from-cyan-50 to-green-50 rounded-lg shadow-md p-6 border border-cyan-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fas fa-chart-line text-cyan-600 mr-2"></i>Statistik Hari Ini
        </h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Pengembalian:</span>
                <span class="font-bold text-cyan-600"><?= $pengembalian_hari_ini ?? 0 ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Denda Hari Ini:</span>
                <span class="font-bold text-orange-600">Rp <?= number_format($denda_hari_ini ?? 0, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Pengembalian -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-history text-cyan-600 mr-2"></i>Riwayat Pengembalian
            </h2>
            <div class="relative">
                <input type="text" id="searchPengembalian" onkeyup="searchTable()" 
                       placeholder="Cari peminjam atau alat..."
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 w-full md:w-64">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left" id="pengembalianTable">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Nama Peminjam</th>
                    <th scope="col" class="px-6 py-3">Alat yang Dikembalikan</th>
                    <th scope="col" class="px-6 py-3">Waktu Mulai</th>
                    <th scope="col" class="px-6 py-3">Waktu Kembali</th>
                    <th scope="col" class="px-6 py-3">Total Denda</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="pengembalianTableBody">
                <?php if (!empty($pengembalian_list)): ?>
                    <?php $no = 1; foreach($pengembalian_list as $kembali): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-bold"><?= strtoupper(substr($kembali['nama_peminjam'], 0, 1)) ?></span>
                                </div>
                                <span class="font-medium text-gray-900"><?= esc($kembali['nama_peminjam']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if (!empty($kembali['detail_alat'])): ?>
                                <div class="space-y-2">
                                    <?php foreach ($kembali['detail_alat'] as $detail): ?>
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
                                <i class="far fa-calendar-alt text-blue-500 mr-1"></i>
                                <?= date('d/m/Y', strtotime($kembali['waktu_mulai'])) ?>
                                <br>
                                <i class="far fa-clock text-blue-500 mr-1"></i>
                                <?= date('H:i', strtotime($kembali['waktu_mulai'])) ?> WIB
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-600">
                                <i class="far fa-calendar-check text-cyan-500 mr-1"></i>
                                <?= date('d/m/Y', strtotime($kembali['waktu_kembali'])) ?>
                                <br>
                                <i class="far fa-clock text-cyan-500 mr-1"></i>
                                <?= date('H:i', strtotime($kembali['waktu_kembali'])) ?> WIB
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($kembali['total_denda'] > 0): ?>
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                    <i class="fas fa-money-bill-wave mr-1"></i>Rp <?= number_format($kembali['total_denda'], 0, ',', '.') ?>
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Rp 0
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <button onclick="editPengembalian(<?= $kembali['id_pengembalian'] ?>)"
                                        class="text-yellow-600 hover:text-yellow-800">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <button onclick="viewDetail(<?= $kembali['id_pengembalian'] ?>)" 
                                        class="text-blue-600 hover:text-blue-800 transition-colors" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="deletePengembalian(<?= $kembali['id_pengembalian'] ?>)" 
                                        class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Belum ada data pengembalian</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Proses Pengembalian -->
<div id="prosesModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white">
                <i class="fas fa-arrow-circle-left mr-2"></i>Proses Pengembalian
            </h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form id="pengembalianForm" class="p-6 space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
                <!-- Pilih Peminjaman -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-clipboard-list mr-2"></i>Peminjaman <span class="text-red-500">*</span>
                    </label>
                    <select id="id_peminjaman" name="id_peminjaman" required onchange="hitungDenda()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition">
                        <option value="">Pilih Peminjaman</option>
                            <?php if(!empty($peminjaman_aktif)): ?>
                                <?php foreach($peminjaman_aktif as $pinjam): ?>
                                    <?php
                                        $namaAlat = '-';

                                        if (!empty($pinjam['detail_alat'])) {
                                            $list = [];

                                            foreach ($pinjam['detail_alat'] as $alat) {
                                                $list[] = $alat['nama_alat'] . ' (' . $alat['jumlah'] . ' unit)';
                                            }

                                            $namaAlat = implode(', ', $list);
                                        }
                                        ?>

                                        <option value="<?= $pinjam['id_peminjaman'] ?>"
                                                data-batas="<?= $pinjam['waktu_selesai'] ?>"
                                                data-peminjam="<?= esc($pinjam['nama_peminjam']) ?>"
                                                data-alat="<?= esc($namaAlat) ?>">
                                            <?= esc($pinjam['nama_peminjam']) ?> - <?= esc($namaAlat) ?>
                                        </option>

                                <?php endforeach; ?>
                            <?php endif; ?>
                    </select>
                    <span class="text-red-500 text-sm hidden" id="error_id_peminjaman"></span>
                </div>

                <!-- Info Batas Waktu -->
                <div class="md:col-span-2 bg-blue-50 rounded-lg p-4" id="infoBatas" style="display: none;">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Batas Waktu:</strong> <span id="displayBatas">-</span>
                    </p>
                </div>

                <!-- Waktu Kembali (Otomatis) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="far fa-calendar-check mr-2"></i>Waktu Kembali
                    </label>
                    <input type="datetime-local" id="waktu_kembali" name="waktu_kembali" step="60" required readonly
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-lock mr-1"></i>Otomatis terisi waktu saat ini
                    </p>
                </div>

                <!-- Terlambat (Otomatis) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-clock mr-2"></i>Terlambat (Jam)
                    </label>
                    <input type="number" id="terlambat_jam" name="terlambat_jam" readonly
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                </div>

                <!-- Denda Terlambat (Otomatis) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Denda Terlambat
                    </label>
                    <input type="number" id="denda_terlambat" name="denda_terlambat" readonly
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                </div>

                <!-- Denda Rusak (Manual) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-wrench mr-2"></i>Denda Rusak
                    </label>
                    <input type="number" id="denda_rusak" name="denda_rusak" min="0" value="0" oninput="hitungTotalDenda()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition"
                           placeholder="0">
                    <p class="text-xs text-gray-500 mt-1">Isi jika alat rusak</p>
                </div>

                <!-- Total Denda (Otomatis) -->
                <div class="md:col-span-2 bg-orange-50 rounded-lg p-4">
                    <label class="block text-orange-800 font-bold mb-2">
                        <i class="fas fa-money-bill-wave mr-2"></i>Total Denda
                    </label>
                    <div class="text-3xl font-bold text-orange-600" id="displayTotalDenda">
                        Rp 0
                    </div>
                    <input type="hidden" id="total_denda" name="total_denda" value="0">
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-comment mr-2"></i>Keterangan
                    </label>
                    <textarea id="keterangan" name="keterangan" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition resize-none"
                              placeholder="Masukkan keterangan (opsional)"></textarea>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeModal()"
                        class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">
                    <i class="fas fa-times mr-2"></i>Batal
                </button>
                <button type="submit"
                        class="px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white font-medium rounded-lg transition">
                    <i class="fas fa-check mr-2"></i>Proses Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Pengembalian -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
        <div class="bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white">
                <i class="fas fa-info-circle mr-2"></i>Detail Pengembalian
            </h3>
            <button onclick="closeDetailModal()" class="text-white hover:text-gray-200 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <div class="p-6" id="detailContent">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

<!-- Modal Edit Pengembalian -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white">
                <i class="fas fa-edit mr-2"></i>Edit Pengembalian
            </h3>
            <button onclick="closeEditModal()" class="text-white hover:text-gray-200 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form id="editForm" class="p-6 space-y-4">
            <input type="hidden" id="edit_id_pengembalian" name="id_pengembalian">
            
            <div class="grid md:grid-cols-2 gap-4">
                <!-- Info Peminjam & Alat (Read-only) -->
                <div class="md:col-span-2 bg-blue-50 rounded-lg p-4">
                    <div class="grid md:grid-cols-2 gap-3">
                        <div>
                            <p class="text-sm text-blue-600 mb-1">
                                <i class="fas fa-user mr-1"></i>Peminjam
                            </p>
                            <p class="font-semibold text-blue-900" id="edit_peminjam">-</p>
                        </div>
                        <div>
                            <p class="text-sm text-blue-600 mb-1">
                                <i class="fas fa-toolbox mr-1"></i>Alat
                            </p>
                            <p class="font-semibold text-blue-900" id="edit_alat">-</p>
                        </div>
                    </div>
                </div>

                <!-- Waktu Mulai (Read-only) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="far fa-calendar-alt mr-2"></i>Waktu Mulai Pinjam
                    </label>
                    <input type="datetime-local" id="edit_waktu_mulai" readonly
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                </div>

                <!-- Waktu Selesai (Editable) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="far fa-calendar-check mr-2"></i>Waktu Kembali
                    </label>
                    <input type="datetime-local" id="edit_waktu_kembali" name="waktu_kembali" step="60" required onchange="hitungDendaEdit()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 transition">
                    <span class="text-red-500 text-sm hidden" id="error_edit_waktu_kembali"></span>
                </div>

                <!-- Terlambat (Otomatis) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-clock mr-2"></i>Terlambat (Jam)
                    </label>
                    <input type="number" id="edit_terlambat_jam" name="terlambat_jam" readonly
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                </div>

                <!-- Denda Terlambat (Otomatis) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Denda Terlambat
                    </label>
                    <input type="number" id="edit_denda_terlambat" name="denda_terlambat" readonly
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                </div>

                <!-- Denda Rusak (Editable) -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-wrench mr-2"></i>Denda Rusak
                    </label>
                    <input type="number" id="edit_denda_rusak" name="denda_rusak" min="0" value="0" oninput="hitungTotalDendaEdit()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 transition"
                           placeholder="0">
                </div>

                <!-- Total Denda (Otomatis) -->
                <div class="md:col-span-2 bg-orange-50 rounded-lg p-4">
                    <label class="block text-orange-800 font-bold mb-2">
                        <i class="fas fa-money-bill-wave mr-2"></i>Total Denda
                    </label>
                    <div class="text-3xl font-bold text-orange-600" id="edit_displayTotalDenda">
                        Rp 0
                    </div>
                    <input type="hidden" id="edit_total_denda" name="total_denda" value="0">
                </div>

                <!-- Keterangan (Editable) -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-comment mr-2"></i>Keterangan
                    </label>
                    <textarea id="edit_keterangan" name="keterangan" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 transition resize-none"
                              placeholder="Masukkan keterangan (opsional)"></textarea>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeEditModal()"
                        class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">
                    <i class="fas fa-times mr-2"></i>Batal
                </button>
                <button type="submit"
                        class="px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white font-medium rounded-lg transition">
                    <i class="fas fa-save mr-2"></i>Update Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Set waktu kembali otomatis saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    setWaktuKembali();
});

function setWaktuKembali() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    
    const datetime = `${year}-${month}-${day}T${hours}:${minutes}`;
    document.getElementById('waktu_kembali').value = datetime;
}

function hitungDenda() {
    const selectPinjam = document.getElementById('id_peminjaman');
    const selectedOption = selectPinjam.options[selectPinjam.selectedIndex];
    
    if (!selectedOption.value) {
        document.getElementById('infoBatas').style.display = 'none';
        document.getElementById('terlambat_jam').value = 0;
        document.getElementById('denda_terlambat').value = 0;
        hitungTotalDenda();
        return;
    }
    
    const batasWaktu = new Date(selectedOption.dataset.batas);
    const waktuKembali = new Date(document.getElementById('waktu_kembali').value);
    
    // Tampilkan info batas waktu
    document.getElementById('displayBatas').textContent = batasWaktu.toLocaleString('id-ID');
    document.getElementById('infoBatas').style.display = 'block';
    
    // Hitung keterlambatan dalam jam
    const diffMs = waktuKembali - batasWaktu;
    const diffHours = Math.max(0, Math.ceil(diffMs / (1000 * 60 * 60)));
    
    document.getElementById('terlambat_jam').value = diffHours;
    
    // Hitung denda terlambat
    const dendaPerJam = parseInt(document.getElementById('denda_per_jam').value) || 0;
    const dendaTerlambat = diffHours * dendaPerJam;
    
    document.getElementById('denda_terlambat').value = dendaTerlambat;
    
    hitungTotalDenda();
}

function hitungTotalDenda() {
    const dendaTerlambat = parseInt(document.getElementById('denda_terlambat').value) || 0;
    const dendaRusak = parseInt(document.getElementById('denda_rusak').value) || 0;
    const totalDenda = dendaTerlambat + dendaRusak;
    
    document.getElementById('total_denda').value = totalDenda;
    document.getElementById('displayTotalDenda').textContent = 'Rp ' + totalDenda.toLocaleString('id-ID');
}

function showAlert(message, type = 'success') {
    const alert = document.getElementById('alert');
    const bgColor = type === 'success' ? 'bg-green-100 border-green-500 text-green-700' : 'bg-red-100 border-red-500 text-red-700';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    alert.className = `${bgColor} border-l-4 px-4 py-3 rounded mb-6`;
    alert.innerHTML = `<i class="fas ${icon} mr-2"></i>${message}`;
    alert.classList.remove('hidden');
    
    setTimeout(() => {
        alert.classList.add('hidden');
    }, 3000);
}

function openProsesModal() {
    document.getElementById('pengembalianForm').reset(); // 1️⃣ reset dulu

    setWaktuKembali(); // 2️⃣ baru isi waktu sekarang

    document.getElementById('infoBatas').style.display = 'none';
    document.getElementById('terlambat_jam').value = 0;
    document.getElementById('denda_terlambat').value = 0;
    document.getElementById('denda_rusak').value = 0;
    document.getElementById('total_denda').value = 0;
    document.getElementById('displayTotalDenda').textContent = 'Rp 0';

    clearErrors();
    document.getElementById('prosesModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('prosesModal').classList.add('hidden');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

function clearErrors() {
    document.querySelectorAll('[id^="error_"]').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });
}

function searchTable() {
    const input = document.getElementById('searchPengembalian').value.toLowerCase();
    const table = document.getElementById('pengembalianTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const peminjamCell = rows[i].getElementsByTagName('td')[1];
        const alatCell = rows[i].getElementsByTagName('td')[2];
        if (peminjamCell && alatCell) {
            const peminjamText = peminjamCell.textContent || peminjamCell.innerText;
            const alatText = alatCell.textContent || alatCell.innerText;
            if (peminjamText.toLowerCase().indexOf(input) > -1 || alatText.toLowerCase().indexOf(input) > -1) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}

// Form Pengaturan Denda
document.getElementById('dendaForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const dendaPerJam = document.getElementById('denda_per_jam').value;
    const formData = new FormData();
    formData.append('denda_per_jam', dendaPerJam);
    
    try {
        const response = await fetch('<?= base_url('admin/pengembalian/update-denda') ?>', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert(result.message, 'success');
            document.getElementById('displayDenda').textContent = 'Rp ' + parseInt(dendaPerJam).toLocaleString('id-ID');
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert(result.message, 'error');
        }
    } catch (error) {
        showAlert('Gagal mengupdate pengaturan denda', 'error');
    }
});

// Form Proses Pengembalian
document.getElementById('pengembalianForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearErrors();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('<?= base_url('admin/pengembalian/store') ?>', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert(result.message, 'success');
            closeModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            if (result.errors) {
                for (let field in result.errors) {
                    const errorEl = document.getElementById(`error_${field}`);
                    if (errorEl) {
                        errorEl.textContent = result.errors[field];
                        errorEl.classList.remove('hidden');
                    }
                }
            } else {
                showAlert(result.message, 'error');
            }
        }
    } catch (error) {
        showAlert('Terjadi kesalahan sistem', 'error');
    }
});

document.getElementById('editForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const id = document.getElementById('edit_id_pengembalian').value;
    const formData = new FormData(this);

    try {
        const res = await fetch(`<?= base_url('admin/pengembalian/update') ?>/${id}`, {
            method: 'POST',
            body: formData
        });

        const result = await res.json();

        if (result.success) {
            showAlert(result.message, 'success');
            closeEditModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert(result.message, 'error');
        }
    } catch {
        showAlert('Gagal update data', 'error');
    }
});

async function viewDetail(id) {
    try {
        const response = await fetch(`<?= base_url('admin/pengembalian/detail') ?>/${id}`);
        const data = await response.json();
        
        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        const kembali = data;

        // Generate alat HTML
        let alatHtml = '';
        if (kembali.detail_alat && kembali.detail_alat.length > 0) {
            alatHtml = kembali.detail_alat.map(detail => `
                <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg mb-2">
                    <span class="font-semibold text-gray-900">${detail.nama_alat}</span>
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">
                        <i class="fas fa-hashtag mr-1"></i>${detail.jumlah} unit
                    </span>
                </div>
            `).join('');
        } else {
            alatHtml = '<p class="text-gray-500 italic">Data alat tidak ditemukan</p>';
        }

        let content = `
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-2xl">${kembali.nama_peminjam.charAt(0).toUpperCase()}</span>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-900">${kembali.nama_peminjam}</h4>
                            <p class="text-gray-600">Peminjam</p>
                        </div>
                    </div>
                </div>

                <div class="bg-green-50 rounded-lg p-4">
                    <p class="text-green-600 text-sm mb-2 font-medium">
                        <i class="fas fa-toolbox mr-1"></i>Alat yang Dikembalikan
                    </p>
                    ${alatHtml}
                </div>


                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <p class="text-blue-600 text-sm mb-2">
                            <i class="far fa-calendar-alt mr-1"></i>Waktu Mulai Pinjam
                        </p>
                        <p class="text-blue-900 font-semibold">${new Date(kembali.waktu_mulai).toLocaleDateString('id-ID', {day: '2-digit', month: '2-digit', year: 'numeric'})}</p>
                        <p class="text-blue-700 text-sm">${new Date(kembali.waktu_mulai).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} WIB</p>
                    </div>

                    <div class="bg-cyan-50 rounded-lg p-4">
                        <p class="text-cyan-600 text-sm mb-2">
                            <i class="far fa-calendar-check mr-1"></i>Waktu Dikembalikan
                        </p>
                        <p class="text-cyan-900 font-semibold">${new Date(kembali.waktu_kembali).toLocaleDateString('id-ID', {day: '2-digit', month: '2-digit', year: 'numeric'})}</p>
                        <p class="text-cyan-700 text-sm">${new Date(kembali.waktu_kembali).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} WIB</p>
                    </div>
                    
                    <div class="bg-purple-50 rounded-lg p-4">
                        <p class="text-purple-600 text-sm mb-2">
                            <i class="far fa-calendar-alt mr-1"></i>Batas Waktu
                        </p>
                        <p class="text-purple-900 font-semibold">${new Date(kembali.waktu_selesai).toLocaleDateString('id-ID', {day: '2-digit', month: '2-digit', year: 'numeric'})}</p>
                        <p class="text-purple-700 text-sm">${new Date(kembali.waktu_selesai).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} WIB</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-200">
                    <h5 class="text-lg font-semibold text-gray-800 mb-3">
                        <i class="fas fa-money-bill-wave mr-2"></i>Rincian Denda
                    </h5>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center bg-gray-50 rounded-lg p-3">
                            <span class="text-gray-600">Keterlambatan:</span>
                            <span class="font-semibold ${kembali.terlambat_jam > 0 ? 'text-red-600' : 'text-green-600'}">
                                ${kembali.terlambat_jam} Jam
                            </span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 rounded-lg p-3">
                            <span class="text-gray-600">Denda Terlambat:</span>
                            <span class="font-semibold text-orange-600">Rp ${(kembali.denda_terlambat || 0).toLocaleString('id-ID')}</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 rounded-lg p-3">
                            <span class="text-gray-600">Denda Rusak:</span>
                            <span class="font-semibold text-orange-600">Rp ${(kembali.denda_rusak || 0).toLocaleString('id-ID')}</span>
                        </div>
                        <div class="flex justify-between items-center bg-orange-100 rounded-lg p-4 border-2 border-orange-300">
                            <span class="text-orange-800 font-bold text-lg">Total Denda:</span>
                            <span class="font-bold text-orange-600 text-2xl">Rp ${kembali.total_denda.toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                </div>

                ${kembali.keterangan ? `
                <div class="pt-4 border-t border-gray-200">
                    <h5 class="text-lg font-semibold text-gray-800 mb-2">
                        <i class="fas fa-comment mr-2"></i>Keterangan
                    </h5>
                    <p class="text-gray-600 bg-gray-50 rounded-lg p-3">${kembali.keterangan}</p>
                </div>
                ` : ''}
            </div>
        `;

        document.getElementById('detailContent').innerHTML = content;
        document.getElementById('detailModal').classList.remove('hidden');

    } catch (error) {
        showAlert('Gagal memuat detail pengembalian', 'error');
    }
}
async function editPengembalian(id) {
    try {
        const res = await fetch(`<?= base_url('admin/pengembalian/detail') ?>/${id}`);
        const data = await res.json();

        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        const p = data;
        batasWaktuEdit = p.waktu_selesai;

        document.getElementById('edit_id_pengembalian').value = p.id_pengembalian;
        document.getElementById('edit_peminjam').textContent = p.nama_peminjam;
        
        // Tampilkan detail alat
        let alatText = '-';
        if (p.detail_alat && p.detail_alat.length > 0) {
            alatText = p.detail_alat.map(a => `${a.nama_alat} (${a.jumlah} unit)`).join(', ');
        }
        document.getElementById('edit_alat').textContent = alatText;
        
        document.getElementById('edit_waktu_mulai').value = p.waktu_mulai.replace(' ', 'T');
        document.getElementById('edit_waktu_kembali').value = p.waktu_kembali.substring(0,16).replace(' ', 'T');

        document.getElementById('edit_terlambat_jam').value = p.terlambat_jam || 0;
        document.getElementById('edit_denda_terlambat').value = p.denda_terlambat || 0;
        document.getElementById('edit_denda_rusak').value = p.denda_rusak || 0;
        document.getElementById('edit_total_denda').value = p.total_denda || 0;
        document.getElementById('edit_displayTotalDenda').textContent =
            'Rp ' + (p.total_denda || 0).toLocaleString('id-ID');

        document.getElementById('edit_keterangan').value = p.keterangan || '';

        document.getElementById('editModal').classList.remove('hidden');
    } catch (error) {
        console.error('Error:', error);
        showAlert('Gagal memuat data edit', 'error');
    }
}

async function deletePengembalian(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus data pengembalian ini?')) {
        return;
    }

    try {
        const response = await fetch(`<?= base_url('admin/pengembalian/delete') ?>/${id}`, {
            method: 'POST'
        });

        const result = await response.json();

        if (result.success) {
            showAlert(result.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert(result.message, 'error');
        }
    } catch (error) {
        showAlert('Gagal menghapus data pengembalian', 'error');
    }
}

let batasWaktuEdit = null; // simpan global

function hitungDendaEdit() {
    if (!batasWaktuEdit) return;

    const kembali = new Date(document.getElementById('edit_waktu_kembali').value);
    const batas   = new Date(batasWaktuEdit);

    let selisihJam = Math.ceil((kembali - batas) / (1000 * 60 * 60));
    selisihJam = selisihJam > 0 ? selisihJam : 0;

    document.getElementById('edit_terlambat_jam').value = selisihJam;

    const dendaPerJam = parseInt(document.getElementById('denda_per_jam').value) || 0;
    const dendaTerlambat = selisihJam * dendaPerJam;

    document.getElementById('edit_denda_terlambat').value = dendaTerlambat;

    hitungTotalDendaEdit();
}

function hitungTotalDendaEdit() {
    const terlambat = parseInt(document.getElementById('edit_denda_terlambat').value) || 0;
    const rusak = parseInt(document.getElementById('edit_denda_rusak').value) || 0;
    const total = terlambat + rusak;

    document.getElementById('edit_total_denda').value = total;
    document.getElementById('edit_displayTotalDenda').textContent =
        'Rp ' + total.toLocaleString('id-ID');
}
function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

</script>

<?= $this->endSection() ?>