<?= $this->extend('petugas/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-pink-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-inbox text-pink-600 mr-3"></i>
                Daftar Pengembalian
            </h1>
            <p class="text-gray-600">
                Kelola proses pengembalian alat dan denda keterlambatan
            </p>
        </div>
        <button onclick="openProsesModal()" 
                class="bg-pink-600 hover:bg-pink-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-md">
            <i class="fas fa-arrow-circle-left mr-2"></i>Proses Pengembalian
        </button>
    </div>
</div>

<!-- Statistik Card (3 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
    <!-- Total Pengembalian -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Pengembalian</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_pengembalian ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Semua data</p>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-list text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Tepat Waktu -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Tepat Waktu</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $tepat_waktu ?? 0 ?></h3>
                <p class="text-xs text-gray-500 mt-1">Tidak ada denda</p>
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
                <p class="text-xs text-red-600 mt-1 font-semibold">Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?></p>
            </div>
            <div class="bg-red-100 rounded-full p-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filter & Pencarian -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form action="<?= base_url('petugas/pengembalian') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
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

        <!-- Filter Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status Pengembalian</label>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                <option value="">Semua Status</option>
                <option value="Tepat Waktu" <?= ($filter['status'] ?? '') == 'Tepat Waktu' ? 'selected' : '' ?>>Tepat Waktu</option>
                <option value="Terlambat" <?= ($filter['status'] ?? '') == 'Terlambat' ? 'selected' : '' ?>>Terlambat</option>
            </select>
        </div>

        <!-- Tombol Filter & Reset -->
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 bg-gradient-to-r from-pink-500 to-pink-600 text-white px-4 py-2 rounded-lg hover:from-pink-600 hover:to-pink-700 transition-all">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
            <a href="<?= base_url('petugas/pengembalian') ?>" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-all">
                <i class="fas fa-redo"></i>
            </a>
        </div>
    </form>
</div>

<!-- Tabel Daftar Pengembalian -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list text-pink-600 mr-2"></i>Daftar Pengembalian
            </h2>
            <span class="bg-pink-100 text-pink-800 text-xs font-medium px-3 py-1 rounded-full">
                Total: <?= count($daftar_pengembalian ?? []) ?> Data
            </span>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">ID Pengembalian</th>
                    <th scope="col" class="px-6 py-3">Nama Peminjam</th>
                    <th scope="col" class="px-6 py-3">Nama Alat</th>
                    <th scope="col" class="px-6 py-3">Waktu Mulai</th>
                    <th scope="col" class="px-6 py-3">Waktu Selesai</th>
                    <th scope="col" class="px-6 py-3">Tanggal Kembali</th>
                    <th scope="col" class="px-6 py-3">Terlambat</th>
                    <th scope="col" class="px-6 py-3">Total Denda</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Keterangan</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($daftar_pengembalian)): ?>
                    <?php foreach ($daftar_pengembalian as $index => $item): ?>
                    <?php 
                        $row_class = $item['terlambat_jam'] > 0 ? 'bg-red-50 border-l-4 border-l-red-500' : 'bg-white';
                    ?>
                    <tr class="<?= $row_class ?> border-b hover:bg-gray-50">
                        <td class="px-6 py-4"><?= $index + 1 ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <span class="bg-gray-100 px-2 py-1 rounded text-xs font-mono">
                                #<?= esc($item['id_pengembalian']) ?>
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
                            <span class="text-xs"><?= date('d/m/Y', strtotime($item['waktu_mulai'])) ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <i class="far fa-calendar-check text-gray-400 mr-1"></i>
                            <span class="text-xs"><?= date('d/m/Y', strtotime($item['waktu_selesai'])) ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <i class="far fa-calendar-check text-blue-400 mr-1"></i>
                            <span class="text-xs font-semibold"><?= date('d/m/Y H:i', strtotime($item['waktu_kembali'])) ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($item['terlambat_jam'] > 0): ?>
                                <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded">
                                    <i class="fas fa-clock mr-1"></i><?= $item['terlambat_jam'] ?> Jam
                                </span>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($item['total_denda'] > 0): ?>
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded">
                                    Rp <?= number_format($item['total_denda'], 0, ',', '.') ?>
                                </span>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs">Rp 0</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($item['terlambat_jam'] > 0): ?>
                                <span class="bg-red-100 text-red-800 text-xs font-medium px-3 py-1 rounded-full">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Terlambat
                                </span>
                            <?php else: ?>
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">
                                    <i class="fas fa-check-circle mr-1"></i>Tepat Waktu
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs text-gray-600">
                                <?= esc($item['keterangan'] ?? '-') ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <!-- Tombol Detail -->
                                <button onclick="showDetailModal(<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>)" 
                                        class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg hover:bg-blue-200 transition-all text-xs font-medium"
                                        title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <!-- Tombol Cetak -->
                                <a href="<?= base_url('petugas/pengembalian/cetak/' . $item['id_pengembalian']) ?>" 
                                   target="_blank"
                                   class="bg-green-100 text-green-600 px-3 py-1 rounded-lg hover:bg-green-200 transition-all text-xs font-medium"
                                   title="Cetak">
                                    <i class="fas fa-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Tidak ada data pengembalian</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail Pengembalian -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-green-50">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-info-circle text-green-600 mr-2"></i>
                    Detail Pengembalian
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

<!-- Modal Proses Pengembalian -->
<div id="prosesModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-pink-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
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
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 transition">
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
                    <input type="datetime-local" id="waktu_kembali" name="waktu_kembali" required readonly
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
                    <input type="number" id="denda_rusak" name="denda_rusak" min="0" value="0" onchange="hitungTotalDenda()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 transition"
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
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 transition resize-none"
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
                        class="px-6 py-3 bg-pink-600 hover:bg-pink-700 text-white font-medium rounded-lg transition">
                    <i class="fas fa-check mr-2"></i>Proses Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Script JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Halaman sudah siap!');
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
    const waktuKembaliInput = document.getElementById('waktu_kembali');
    if (waktuKembaliInput) {
        waktuKembaliInput.value = datetime;
    }
}

function clearErrors() {
    document.querySelectorAll('[id^="error_"]').forEach(el => {
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function showAlert(message, type) {
    const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-4 rounded-lg shadow-lg z-50 flex items-center gap-3`;
    alertDiv.innerHTML = `
        <i class="fas ${icon} text-xl"></i>
        <span class="font-medium">${message}</span>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

function openProsesModal() {
    console.log('Modal dibuka!');
    
    document.getElementById('pengembalianForm').reset();
    setWaktuKembali();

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

function hitungDenda() {
    const select = document.getElementById('id_peminjaman');
    const option = select.options[select.selectedIndex];
    
    if (!option.value) {
        document.getElementById('infoBatas').style.display = 'none';
        document.getElementById('terlambat_jam').value = 0;
        document.getElementById('denda_terlambat').value = 0;
        hitungTotalDenda();
        return;
    }
    
    const batasWaktu = option.dataset.batas;
    const batasDate = new Date(batasWaktu);
    
    document.getElementById('displayBatas').textContent = batasDate.toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    document.getElementById('infoBatas').style.display = 'block';
    
    const waktuKembaliValue = document.getElementById('waktu_kembali').value;
    if (!waktuKembaliValue) {
        setWaktuKembali();
    }
    
    const waktuKembali = new Date(document.getElementById('waktu_kembali').value);
    const waktuSelesai = new Date(batasWaktu);
    
    const selisihMs = waktuKembali - waktuSelesai;
    const terlambatJam = Math.max(0, Math.ceil(selisihMs / (1000 * 60 * 60)));
    
    const DENDA_PER_JAM = 5000;
    const dendaTerlambat = terlambatJam * DENDA_PER_JAM;
    
    document.getElementById('terlambat_jam').value = terlambatJam;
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

function showDetailModal(data) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('modalContent');

    const isTerlambat = data.terlambat_jam > 0;

    let statusBadge = isTerlambat
        ? `<span class="bg-red-100 text-red-800 text-sm font-medium px-4 py-2 rounded-full inline-block">
                <i class="fas fa-exclamation-triangle mr-1"></i> Terlambat
           </span>`
        : `<span class="bg-green-100 text-green-800 text-sm font-medium px-4 py-2 rounded-full inline-block">
                <i class="fas fa-check-circle mr-1"></i> Tepat Waktu
           </span>`;

    const waktuMulai   = new Date(data.waktu_mulai);
    const waktuSelesai = new Date(data.waktu_selesai);
    const waktuKembali = new Date(data.waktu_kembali);

    content.innerHTML = `
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">ID Pengembalian</p>
                    <p class="text-lg font-bold">#${data.id_pengembalian}</p>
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
                    <p class="font-medium text-gray-900">${waktuMulai.toLocaleDateString('id-ID')}</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Waktu Selesai</p>
                    <p class="font-medium text-gray-900">${waktuSelesai.toLocaleDateString('id-ID')}</p>
                </div>
                <div class="col-span-2 bg-indigo-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Tanggal Kembali</p>
                    <p class="font-medium text-gray-900">${waktuKembali.toLocaleDateString('id-ID')} ${waktuKembali.toLocaleTimeString('id-ID')}</p>
                </div>
                <div class="bg-${isTerlambat ? 'red' : 'green'}-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Keterlambatan</p>
                    <p class="font-bold text-gray-900">
                        ${isTerlambat ? data.terlambat_jam + ' Jam' : 'Tidak Terlambat'}
                    </p>
                </div>
                <div class="bg-yellow-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Denda Terlambat</p>
                    <p class="font-bold text-gray-900">Rp ${new Intl.NumberFormat('id-ID').format(data.denda_terlambat || 0)}</p>
                </div>
                <div class="bg-orange-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Denda Rusak</p>
                    <p class="font-bold text-gray-900">Rp ${new Intl.NumberFormat('id-ID').format(data.denda_rusak || 0)}</p>
                </div>
                <div class="bg-red-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Total Denda</p>
                    <p class="font-bold text-lg text-red-600">Rp ${new Intl.NumberFormat('id-ID').format(data.total_denda || 0)}</p>
                </div>
                <div class="col-span-2 bg-gray-50 p-4 rounded-lg text-center">
                    ${statusBadge}
                </div>
                <div class="col-span-2 bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Keterangan</p>
                    <p class="text-gray-900">${data.keterangan || '-'}</p>
                </div>
            </div>
        </div>
    `;

    modal.classList.remove('hidden');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

document.getElementById('detailModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeDetailModal();
    }
});

document.getElementById('prosesModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeModal();
    }
});

document.getElementById('pengembalianForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearErrors();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
    
    try {
        const response = await fetch('<?= base_url('petugas/pengembalian/store') ?>', {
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
                showAlert(result.message || 'Terjadi kesalahan', 'error');
            }
            
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('Terjadi kesalahan sistem', 'error');
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    }
});

console.log('✅ Script berhasil dimuat!');
</script>

<?= $this->endSection() ?>