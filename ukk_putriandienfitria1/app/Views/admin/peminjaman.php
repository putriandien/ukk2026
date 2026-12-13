<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-cyan-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-clipboard-list text-cyan-600 mr-3"></i>
                Manajemen Peminjaman
            </h1>
            <p class="text-gray-600">Kelola data peminjaman alat oleh user</p>
        </div>
        <button onclick="openAddModal()" 
                class="bg-cyan-600 hover:bg-cyan-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-md">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Peminjaman
        </button>
    </div>
</div>

<!-- Statistik Peminjaman (3 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
    <!-- Total Peminjaman -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Peminjaman</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_peminjaman ?? 0 ?></h3>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-list-alt text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Sedang Dipinjam -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Sedang Dipinjam</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $sedang_dipinjam ?? 0 ?></h3>
            </div>
            <div class="bg-yellow-100 rounded-full p-4">
                <i class="fas fa-hourglass-half text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Sudah Selesai -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Sudah Selesai</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $sudah_selesai ?? 0 ?></h3>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alert -->
<div id="alert" class="hidden mb-6"></div>

<!-- Tabel Peminjaman -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list text-cyan-600 mr-2"></i>Daftar Peminjaman
            </h2>
            <div class="flex flex-col md:flex-row gap-3">
                <!-- Filter Status -->
                <select id="filterStatus" onchange="filterTable()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="selesai">Selesai</option>
                </select>

                <!-- Search -->
                <div class="relative">
                    <input type="text" id="searchPeminjaman" onkeyup="searchTable()" 
                           placeholder="Cari peminjam atau alat..."
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 w-full md:w-64">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left" id="peminjamanTable">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Peminjam</th>
                    <th scope="col" class="px-6 py-3">Alat yang Dipinjam</th>
                    <th scope="col" class="px-6 py-3">Waktu Mulai</th>
                    <th scope="col" class="px-6 py-3">Waktu Selesai</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="peminjamanTableBody">
                <?php if (!empty($peminjaman_list)): ?>
                    <?php $no = 1; foreach($peminjaman_list as $pinjam): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-bold"><?= strtoupper(substr($pinjam['nama_peminjam'], 0, 1)) ?></span>
                                </div>
                                <span class="font-medium text-gray-900"><?= esc($pinjam['nama_peminjam']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if (!empty($pinjam['detail_alat'])): ?>
                                <div class="space-y-2">
                                    <?php foreach ($pinjam['detail_alat'] as $detail): ?>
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
                                <?= date('d/m/Y', strtotime($pinjam['waktu_mulai'])) ?>
                                <br>
                                <i class="far fa-clock text-blue-500 mr-1"></i>
                                <?= date('H:i', strtotime($pinjam['waktu_mulai'])) ?> WIB
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-600">
                                <i class="far fa-calendar-check text-orange-500 mr-1"></i>
                                <?= date('d/m/Y', strtotime($pinjam['waktu_selesai'])) ?>
                                <br>
                                <i class="far fa-clock text-orange-500 mr-1"></i>
                                <?= date('H:i', strtotime($pinjam['waktu_selesai'])) ?> WIB
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($pinjam['status'] === 'menunggu'): ?>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-clock mr-1"></i>Menunggu
                                </span>
                            <?php elseif($pinjam['status'] === 'disetujui'): ?>
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-hourglass-half mr-1"></i>Disetujui
                                </span>
                            <?php elseif($pinjam['status'] === 'ditolak'): ?>
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-times-circle mr-1"></i>Ditolak
                                </span>
                            <?php elseif($pinjam['status'] === 'dipinjam'): ?>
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
                            <div class="flex items-center justify-center space-x-2">
                                <button onclick="viewDetail(<?= $pinjam['id_peminjaman'] ?>)" 
                                        class="text-blue-600 hover:text-blue-800 transition-colors" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editPeminjaman(<?= $pinjam['id_peminjaman'] ?>)" 
                                        class="text-yellow-600 hover:text-yellow-800 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deletePeminjaman(<?= $pinjam['id_peminjaman'] ?>)" 
                                        class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-clipboard text-4xl mb-2 text-gray-300"></i>
                            <p>Belum ada data peminjaman</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add/Edit Peminjaman -->
<div id="peminjamanModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white" id="modalTitle">
                <i class="fas fa-plus-circle mr-2"></i>Tambah Peminjaman
            </h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form id="peminjamanForm" class="p-6 space-y-4">
            <input type="hidden" id="peminjamanId" name="peminjamanId">
            <input type="hidden" id="formMode" value="add">
            <input type="hidden" id="alat_data" name="alat_data" required>

            <div class="grid md:grid-cols-2 gap-4">
                <!-- Peminjam -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-user mr-2"></i>Peminjam <span class="text-red-500">*</span>
                    </label>
                    <select id="id_user" name="id_user" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition">
                        <option value="">Pilih Peminjam</option>
                        <?php if(!empty($user_list)): ?>
                            <?php foreach($user_list as $user): ?>
                                <option value="<?= $user['id_user'] ?>"><?= esc($user['name']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <span class="text-red-500 text-sm hidden" id="error_id_user"></span>
                </div>

                <!-- Tambah Alat ke Keranjang -->
                <div class="md:col-span-2 p-4 bg-gradient-to-r from-cyan-50 to-blue-50 rounded-lg border border-cyan-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-shopping-cart text-cyan-600 mr-2"></i>
                        Tambah Alat ke Keranjang
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- Pilih Alat -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-toolbox mr-1"></i>Pilih Alat
                            </label>
                            <select id="id_alat" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                                <option value="">-- Pilih Alat --</option>
                                <?php if(!empty($alat_list)): ?>
                                    <?php foreach($alat_list as $alat): ?>
                                        <?php if($alat['status'] === 'tersedia'): ?>
                                            <option value="<?= $alat['id_alat'] ?>" 
                                                    data-stok="<?= $alat['stok_baik'] ?>"
                                                    data-nama="<?= esc($alat['nama_alat']) ?>">
                                                <?= esc($alat['nama_alat']) ?> (Stok: <?= $alat['stok_baik'] ?>)
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Jumlah -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-hashtag mr-1"></i>Jumlah Unit
                            </label>
                            <input type="number" id="jumlah" min="1" value="1"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">
                                Maks: <span id="max-jumlah-admin" class="font-medium text-emerald-600">-</span> unit
                            </p>
                        </div>

                        <!-- Tombol Tambah -->
                        <div class="flex items-end">
                            <button type="button" id="btnTambahAlatAdmin" 
                                class="w-full bg-gradient-to-r from-cyan-500 to-cyan-600 hover:from-cyan-600 hover:to-cyan-700 
                                    text-white px-4 py-2 rounded-lg font-medium transition-all transform hover:scale-105 shadow-md">
                                <i class="fas fa-plus mr-2"></i>Tambah
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Keranjang Alat -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-list text-cyan-600 mr-2"></i>
                        Daftar Alat yang Akan Dipinjam
                        <span id="total-alat-admin" class="ml-2 bg-cyan-100 text-cyan-800 text-sm font-medium px-3 py-1 rounded-full">0 alat</span>
                    </h3>
                    
                    <div id="keranjang-kosong-admin" class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                        <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">Belum ada alat ditambahkan. Pilih alat di atas untuk menambahkannya.</p>
                    </div>

                    <div id="keranjang-isi-admin" class="hidden space-y-3">
                        <!-- Daftar alat akan diisi oleh JavaScript -->
                    </div>
                </div>

                <!-- Waktu Mulai -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="far fa-calendar-alt mr-2"></i>Waktu Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="waktu_mulai" name="waktu_mulai" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition">
                    <span class="text-red-500 text-sm hidden" id="error_waktu_mulai"></span>
                </div>

                <!-- Waktu Selesai -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="far fa-calendar-check mr-2"></i>Waktu Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="waktu_selesai" name="waktu_selesai" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition">
                    <span class="text-red-500 text-sm hidden" id="error_waktu_selesai"></span>
                </div>

                <!-- Status -->
                <div class="md:col-span-2" id="statusWrapper">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-info-circle mr-2"></i>Status <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition">
                            <option value="menunggu">Menunggu</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                            <option value="dipinjam">Dipinjam</option>
                            <option value="selesai">Selesai</option>
                    </select>
                    <span class="text-red-500 text-sm hidden" id="error_status"></span>
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-comment mr-2"></i>Keterangan
                    </label>
                    <textarea id="keterangan" name="keterangan" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition resize-none"
                              placeholder="Masukkan keterangan (opsional)"></textarea>
                    <span class="text-red-500 text-sm hidden" id="error_keterangan"></span>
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
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Peminjaman -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
        <div class="bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white">
                <i class="fas fa-info-circle mr-2"></i>Detail Peminjaman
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

<script>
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

function openAddModal() {
    document.getElementById('modalTitle').innerHTML =
        '<i class="fas fa-plus-circle mr-2"></i>Tambah Peminjaman';

    document.getElementById('formMode').value = 'add';
    document.getElementById('peminjamanForm').reset();
    document.getElementById('peminjamanId').value = '';

    // ADMIN → OTOMATIS DISETUJUI
    document.getElementById('status').value = 'disetujui';

    // Status tidak perlu ditampilkan saat ADD
    document.getElementById('statusWrapper').classList.add('hidden');

    clearErrors();
    document.getElementById('peminjamanModal').classList.remove('hidden');
}


function closeModal() {
    document.getElementById('peminjamanModal').classList.add('hidden');
    document.getElementById('peminjamanForm').reset();
    // Reset keranjang
    window.keranjangAlatAdmin = [];
    renderKeranjangAdmin();
    updateHiddenInputAdmin();
    clearErrors();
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

function filterTable() {
    const status = document.getElementById('filterStatus').value.toLowerCase();
    const table = document.getElementById('peminjamanTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const statusCell = rows[i].getElementsByTagName('td')[5];
        if (statusCell) {
            const statusText = statusCell.textContent || statusCell.innerText;
            if (status === '' || statusText.toLowerCase().indexOf(status) > -1) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}

function searchTable() {
    const input = document.getElementById('searchPeminjaman').value.toLowerCase();
    const table = document.getElementById('peminjamanTable');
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

async function viewDetail(id) {
    try {
        const response = await fetch(`<?= base_url('admin/peminjaman/detail') ?>/${id}`);
        const data = await response.json();
        
        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        const pinjam = data.peminjaman;
        let statusColor = 'gray';
        let statusIcon = 'clock';

        if (pinjam.status === 'disetujui') {
            statusColor = 'blue';
            statusIcon = 'hourglass-half';
        } else if (pinjam.status === 'ditolak') {
            statusColor = 'red';
            statusIcon = 'times-circle';
        } else if (pinjam.status === 'selesai') {
            statusColor = 'green';
            statusIcon = 'check-circle';
        }

        let content = `
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-2xl">${pinjam.nama_peminjam.charAt(0).toUpperCase()}</span>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-900">${pinjam.nama_peminjam}</h4>
                            <p class="text-gray-600">Peminjam</p>
                        </div>
                    </div>
                    <span class="px-4 py-2 bg-${statusColor}-100 text-${statusColor}-800 rounded-full text-sm font-medium">
                        <i class="fas fa-${statusIcon} mr-1"></i>${pinjam.status.charAt(0).toUpperCase() + pinjam.status.slice(1)}
                    </span>
                </div>

                <div class="bg-cyan-50 rounded-lg p-4">
                    <p class="text-cyan-600 text-sm mb-2 font-medium">
                        <i class="fas fa-toolbox mr-1"></i>Alat yang Dipinjam
                    </p>
                    ${pinjam.detail_alat && pinjam.detail_alat.length > 0 ? 
                        pinjam.detail_alat.map(detail => `
                            <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg mb-2">
                                <span class="font-semibold text-gray-900">${detail.nama_alat}</span>
                                <span class="bg-cyan-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">
                                    <i class="fas fa-hashtag mr-1"></i>${detail.jumlah} unit
                                </span>
                            </div>
                        `).join('') : 
                        '<p class="text-gray-500 italic">Data alat tidak ditemukan</p>'
                    }
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <p class="text-blue-600 text-sm mb-2">
                            <i class="far fa-calendar-alt mr-1"></i>Waktu Mulai
                        </p>
                        <p class="text-blue-900 font-semibold">${new Date(pinjam.waktu_mulai).toLocaleDateString('id-ID', {day: '2-digit', month: '2-digit', year: 'numeric'})}</p>
                        <p class="text-blue-700 text-sm">${new Date(pinjam.waktu_mulai).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} WIB</p>
                    </div>

                    <div class="bg-orange-50 rounded-lg p-4">
                        <p class="text-orange-600 text-sm mb-2">
                            <i class="far fa-calendar-check mr-1"></i>Batas Waktu
                        </p>
                        <p class="text-orange-900 font-semibold">${new Date(pinjam.waktu_selesai).toLocaleDateString('id-ID', {day: '2-digit', month: '2-digit', year: 'numeric'})}</p>
                        <p class="text-orange-700 text-sm">${new Date(pinjam.waktu_selesai).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})} WIB</p>
                    </div>
                </div>

                ${pinjam.keterangan ? `
                <div class="pt-4 border-t border-gray-200">
                    <h5 class="text-lg font-semibold text-gray-800 mb-2">
                        <i class="fas fa-comment mr-2"></i>Keterangan
                    </h5>
                    <p class="text-gray-600 bg-gray-50 rounded-lg p-3">${pinjam.keterangan}</p>
                </div>
                ` : ''}
            </div>
        `;

        document.getElementById('detailContent').innerHTML = content;
        document.getElementById('detailModal').classList.remove('hidden');

    } catch (error) {
        showAlert('Gagal memuat detail peminjaman', 'error');
    }
}

async function editPeminjaman(id) {
    try {
        const response = await fetch(`<?= base_url('admin/peminjaman/detail') ?>/${id}`);
        const data = await response.json();

        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        const pinjam = data.peminjaman;

        document.getElementById('modalTitle').innerHTML =
            '<i class="fas fa-edit mr-2"></i>Edit Peminjaman';

        document.getElementById('formMode').value = 'edit';
        document.getElementById('peminjamanId').value = pinjam.id_peminjaman;
        document.getElementById('id_user').value = pinjam.id_user;
        document.getElementById('waktu_mulai').value = pinjam.waktu_mulai.replace(' ', 'T').substring(0, 16);
        document.getElementById('waktu_selesai').value = pinjam.waktu_selesai.replace(' ', 'T').substring(0, 16);
        document.getElementById('status').value = pinjam.status;
        document.getElementById('keterangan').value = pinjam.keterangan || '';

        // Load detail alat ke keranjang
        window.keranjangAlatAdmin = [];
        if (pinjam.detail_alat && pinjam.detail_alat.length > 0) {
            pinjam.detail_alat.forEach(detail => {
                window.keranjangAlatAdmin.push({
                    id_alat: detail.id_alat,
                    jumlah: detail.jumlah,
                    nama_alat: detail.nama_alat,
                    stok: 0 // akan diupdate saat render
                });
            });
        }
        renderKeranjangAdmin();
        updateHiddenInputAdmin();

        // TAMPILKAN STATUS SAAT EDIT
        document.getElementById('statusWrapper').classList.remove('hidden');

        document.getElementById('peminjamanModal').classList.remove('hidden');

    } catch (error) {
        showAlert('Gagal memuat data peminjaman', 'error');
    }
}


// Keranjang alat admin
window.keranjangAlatAdmin = [];

// Render keranjang admin
function renderKeranjangAdmin() {
    const keranjangKosong = document.getElementById('keranjang-kosong-admin');
    const keranjangIsi = document.getElementById('keranjang-isi-admin');
    const totalAlat = document.getElementById('total-alat-admin');
    
    if (window.keranjangAlatAdmin.length === 0) {
        keranjangKosong.classList.remove('hidden');
        keranjangIsi.classList.add('hidden');
        totalAlat.textContent = '0 alat';
    } else {
        keranjangKosong.classList.add('hidden');
        keranjangIsi.classList.remove('hidden');
        totalAlat.textContent = window.keranjangAlatAdmin.length + ' alat';
        
        keranjangIsi.innerHTML = window.keranjangAlatAdmin.map((item, index) => `
            <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900 mb-1">
                            <i class="fas fa-toolbox text-cyan-600 mr-2"></i>
                            ${item.nama_alat}
                        </h4>
                        <span class="bg-cyan-100 text-cyan-800 text-xs font-medium px-3 py-1 rounded-full">
                            <i class="fas fa-hashtag mr-1"></i>${item.jumlah} unit
                        </span>
                    </div>
                    <button type="button" onclick="hapusAlatAdmin(${index})" 
                            class="ml-4 text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-colors"
                            title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }
}

// Hapus alat dari keranjang admin
window.hapusAlatAdmin = function(index) {
    window.keranjangAlatAdmin.splice(index, 1);
    renderKeranjangAdmin();
    updateHiddenInputAdmin();
}

// Update hidden input admin
function updateHiddenInputAdmin() {
    document.getElementById('alat_data').value = JSON.stringify(window.keranjangAlatAdmin);
}

// Tambah alat ke keranjang admin
document.getElementById('btnTambahAlatAdmin')?.addEventListener('click', function() {
    const alatSelect = document.getElementById('id_alat');
    const jumlahInput = document.getElementById('jumlah');
    const idAlat = alatSelect.value;
    const jumlah = parseInt(jumlahInput.value) || 1;
    
    if (!idAlat) {
        alert('Pilih alat terlebih dahulu!');
        return;
    }

    const option = alatSelect.options[alatSelect.selectedIndex];
    const stok = parseInt(option.dataset.stok) || 0;
    const namaAlat = option.dataset.nama || option.text;

    if (jumlah > stok) {
        alert(`Jumlah melebihi stok tersedia (${stok} unit)`);
        return;
    }

    // Cek apakah alat sudah ada
    const existingIndex = window.keranjangAlatAdmin.findIndex(item => item.id_alat === idAlat);
    
    if (existingIndex >= 0) {
        const newJumlah = window.keranjangAlatAdmin[existingIndex].jumlah + jumlah;
        if (newJumlah > stok) {
            alert(`Total jumlah melebihi stok tersedia (${stok} unit)`);
            return;
        }
        window.keranjangAlatAdmin[existingIndex].jumlah = newJumlah;
    } else {
        window.keranjangAlatAdmin.push({
            id_alat: idAlat,
            jumlah: jumlah,
            nama_alat: namaAlat,
            stok: stok
        });
    }

    renderKeranjangAdmin();
    updateHiddenInputAdmin();
    
    // Reset form
    alatSelect.value = '';
    jumlahInput.value = 1;
    document.getElementById('max-jumlah-admin').textContent = '-';
});

// Update max jumlah saat pilih alat
document.getElementById('id_alat')?.addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    const stok = parseInt(option.dataset.stok) || 0;
    const jumlahInput = document.getElementById('jumlah');
    const maxJumlahEl = document.getElementById('max-jumlah-admin');
    
    if (stok > 0) {
        maxJumlahEl.textContent = stok;
        jumlahInput.max = stok;
        if (parseInt(jumlahInput.value) > stok) {
            jumlahInput.value = stok;
        }
    } else {
        maxJumlahEl.textContent = '-';
        jumlahInput.max = '';
    }
});

// Validasi jumlah input
document.getElementById('jumlah')?.addEventListener('input', function() {
    const maxJumlah = parseInt(this.max) || 0;
    const currentValue = parseInt(this.value) || 0;
    
    if (maxJumlah > 0 && currentValue > maxJumlah) {
        this.value = maxJumlah;
        alert(`Jumlah maksimal adalah ${maxJumlah} unit`);
    }
    
    if (currentValue < 1) {
        this.value = 1;
    }
});

document.getElementById('peminjamanForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearErrors();
    
    // Validasi keranjang
    if (window.keranjangAlatAdmin.length === 0) {
        showAlert('Minimal pilih 1 alat untuk dipinjam!', 'error');
        return;
    }
    
    updateHiddenInputAdmin();

    const formMode = document.getElementById('formMode').value;
    const peminjamanId = document.getElementById('peminjamanId').value;
    const formData = new FormData(this);

    const url = formMode === 'add' ? 
        '<?= base_url('admin/peminjaman/store') ?>' : 
        `<?= base_url('admin/peminjaman/update') ?>/${peminjamanId}`;

    try {
        const response = await fetch(url, {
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

async function deletePeminjaman(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus data peminjaman ini?')) {
        return;
    }

    try {
        const response = await fetch(`<?= base_url('admin/peminjaman/delete') ?>/${id}`, {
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
        showAlert('Gagal menghapus data peminjaman', 'error');
    }
}

// Handle jumlah saat pilih alat
document.getElementById('id_alat')?.addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    const stok = parseInt(option.dataset.stok) || 0;
    const jumlahInput = document.getElementById('jumlah');
    const maxJumlahEl = document.getElementById('max-jumlah-admin');
    
    if (stok > 0) {
        maxJumlahEl.textContent = stok;
        jumlahInput.max = stok;
        if (parseInt(jumlahInput.value) > stok) {
            jumlahInput.value = stok;
        }
    } else {
        maxJumlahEl.textContent = '-';
        jumlahInput.max = '';
    }
});

// Validasi jumlah saat input
document.getElementById('jumlah')?.addEventListener('input', function() {
    const maxJumlah = parseInt(this.max) || 0;
    const currentValue = parseInt(this.value) || 0;
    
    if (maxJumlah > 0 && currentValue > maxJumlah) {
        this.value = maxJumlah;
        alert(`Jumlah maksimal adalah ${maxJumlah} unit`);
    }
    
    if (currentValue < 1) {
        this.value = 1;
    }
});
</script>

<?= $this->endSection() ?>