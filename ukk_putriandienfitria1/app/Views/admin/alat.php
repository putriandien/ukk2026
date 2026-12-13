<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-cyan-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-tools text-cyan-600 mr-3"></i>
                Manajemen Alat
            </h1>
            <p class="text-gray-600">Kelola data alat dan inventaris laboratorium</p>
        </div>
        <button onclick="openAddModal()" 
                class="bg-cyan-600 hover:bg-cyan-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-md">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Alat
        </button>
    </div>
</div>

<!-- Statistik Alat (4 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 lg:grid-cols-4">
    <!-- Total Alat -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Alat</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_alat ?? 0 ?></h3>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-boxes text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Tersedia -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Tersedia</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $alat_tersedia ?? 0 ?></h3>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Dipinjam -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Dipinjam</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $alat_dipinjam ?? 0 ?></h3>
            </div>
            <div class="bg-yellow-100 rounded-full p-4">
                <i class="fas fa-hand-holding text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Rusak -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Rusak</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $alat_rusak ?? 0 ?></h3>
            </div>
            <div class="bg-red-100 rounded-full p-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alert -->
<div id="alert" class="hidden mb-6"></div>

<!-- Tabel Alat -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list text-cyan-600 mr-2"></i>Daftar Alat
            </h2>
            <div class="flex flex-col md:flex-row gap-3">
                <!-- Filter Kategori -->
                <select id="filterKategori" onchange="filterTable()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    <option value="">Semua Kategori</option>
                    <?php if(!empty($kategori_list)): ?>
                        <?php foreach($kategori_list as $kat): ?>
                            <option value="<?= $kat['id_kategori'] ?>">
                                <?= esc($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <!-- Search -->
                <div class="relative">
                    <input type="text" id="searchAlat" onkeyup="searchTable()" 
                           placeholder="Cari nama alat..."
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 w-full md:w-64">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left" id="alatTable">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Nama Alat</th>
                    <th scope="col" class="px-6 py-3">Kategori</th>
                    <th scope="col" class="px-6 py-3">Stok Baik</th>
                    <th scope="col" class="px-6 py-3">Stok Rusak</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="alatTableBody">
                <?php if (!empty($alat_list)): ?>
                    <?php $no = 1; foreach($alat_list as $alat): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-toolbox text-white"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900"><?= esc($alat['nama_alat']) ?></div>
                                    <?php if($alat['stok_baik'] <= 3 && $alat['stok_baik'] > 0): ?>
                                        <span class="text-xs text-orange-600">
                                            <i class="fas fa-exclamation-circle mr-1"></i>Stok menipis!
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                <i class="fas fa-tag mr-1"></i><?= esc($alat['kategori']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-green-600">
                                <i class="fas fa-check-circle mr-1"></i><?= $alat['stok_baik'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-red-600">
                                <i class="fas fa-times-circle mr-1"></i><?= $alat['stok_rusak'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                            if($alat['status'] === 'tersedia') {
                                echo '<span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                        <i class="fas fa-check-circle mr-1"></i>Tersedia
                                      </span>';
                            } elseif($alat['status'] === 'tidak tersedia') {
                                echo '<span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">
                                        <i class="fas fa-ban mr-1"></i>Tidak Tersedia
                                      </span>';
                            } else {
                                echo '<span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">
                                        <i class="fas fa-ban mr-1"></i>Tidak Tersedia
                                      </span>';
                            }
                            ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <button onclick="viewDetail(<?= $alat['id_alat'] ?>)" 
                                        class="text-blue-600 hover:text-blue-800 transition-colors" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editAlat(<?= $alat['id_alat'] ?>)" 
                                        class="text-yellow-600 hover:text-yellow-800 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="toggleStatus(<?= $alat['id_alat'] ?>, '<?= $alat['status'] ?>')" 
                                        class="text-<?= $alat['status'] === 'tersedia' ? 'red' : 'green' ?>-600 hover:text-<?= $alat['status'] === 'tersedia' ? 'red' : 'green' ?>-800 transition-colors" 
                                        title="<?= $alat['status'] === 'tersedia' ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                    <i class="fas fa-<?= $alat['status'] === 'tersedia' ? 'ban' : 'check' ?>"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-box-open text-4xl mb-2 text-gray-300"></i>
                            <p>Belum ada data alat</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add/Edit Alat -->
<div id="alatModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white" id="modalTitle">
                <i class="fas fa-plus-circle mr-2"></i>Tambah Alat
            </h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form id="alatForm" class="p-6 space-y-4">
            <input type="hidden" id="alatId" name="alatId">
            <input type="hidden" id="formMode" value="add">

            <div class="grid md:grid-cols-2 gap-4">
                <!-- Nama Alat -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-toolbox mr-2"></i>Nama Alat <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_alat" name="nama_alat" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                           placeholder="Masukkan nama alat">
                    <span class="text-red-500 text-sm hidden" id="error_nama_alat"></span>
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-tag mr-2"></i>Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="kategori" name="kategori" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                            <option value="">Pilih Kategori</option>
                            <?php if(!empty($kategori_list)): ?>
                                <?php foreach($kategori_list as $kat): ?>
                                    <option value="<?= $kat['id_kategori'] ?>">
                                        <?= esc($kat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                    </select>
                    <span class="text-red-500 text-sm hidden" id="error_kategori"></span>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-info-circle mr-2"></i>Status <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        <option value="tersedia">Tersedia</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="tidak tersedia">Tidak Tersedia</option>
                    </select>
                    <span class="text-red-500 text-sm hidden" id="error_status"></span>
                </div>

                <!-- Stok Baik -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-check-circle mr-2"></i>Stok Baik <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="stok_baik" name="stok_baik" required min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                           placeholder="0">
                    <span class="text-red-500 text-sm hidden" id="error_stok_baik"></span>
                </div>

                <!-- Stok Rusak -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-times-circle mr-2"></i>Stok Rusak <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="stok_rusak" name="stok_rusak" required min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 transition"
                           placeholder="0">
                    <span class="text-red-500 text-sm hidden" id="error_stok_rusak"></span>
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

<!-- Modal Detail Alat -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
        <div class="bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white">
                <i class="fas fa-info-circle mr-2"></i>Detail Alat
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
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle mr-2"></i>Tambah Alat';
    document.getElementById('formMode').value = 'add';
    document.getElementById('alatForm').reset();
    document.getElementById('alatId').value = '';
    clearErrors();
    document.getElementById('alatModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('alatModal').classList.add('hidden');
    document.getElementById('alatForm').reset();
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
    const kategori = document.getElementById('filterKategori').value.toLowerCase();
    const table = document.getElementById('alatTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const kategoriCell = rows[i].getElementsByTagName('td')[2];
        if (kategoriCell) {
            const kategoriText = kategoriCell.textContent || kategoriCell.innerText;
            if (kategori === '' || kategoriText.toLowerCase().indexOf(kategori) > -1) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}

function searchTable() {
    const input = document.getElementById('searchAlat').value.toLowerCase();
    const table = document.getElementById('alatTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const namaCell = rows[i].getElementsByTagName('td')[1];
        if (namaCell) {
            const namaText = namaCell.textContent || namaCell.innerText;
            if (namaText.toLowerCase().indexOf(input) > -1) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}

async function viewDetail(id) {
    try {
        const response = await fetch(`<?= base_url('admin/alat/detail') ?>/${id}`);
        const data = await response.json();
        
        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        const alat = data.alat;
        const statusColor = alat.status === 'tersedia' ? 'green' : (alat.status === 'dipinjam' ? 'yellow' : 'red');
        const statusIcon = alat.status === 'tersedia' ? 'check-circle' : (alat.status === 'dipinjam' ? 'hand-holding' : 'ban');

        let content = `
            <div class="space-y-4">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-20 h-20 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-toolbox text-white text-3xl"></i>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-gray-900">${alat.nama_alat}</h4>
                        <p class="text-gray-600">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                <i class="fas fa-tag mr-1"></i>${alat.kategori}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-600 text-sm mb-1">Status</p>
                        <span class="px-3 py-1 bg-${statusColor}-100 text-${statusColor}-800 rounded-full text-sm font-medium">
                            <i class="fas fa-${statusIcon} mr-1"></i>${alat.status.charAt(0).toUpperCase() + alat.status.slice(1)}
                        </span>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-600 text-sm mb-1">Total Stok</p>
                        <p class="text-gray-900 font-semibold text-lg">${parseInt(alat.stok_baik) + parseInt(alat.stok_rusak)}</p>
                    </div>

                    <div class="bg-green-50 rounded-lg p-4">
                        <p class="text-green-600 text-sm mb-1">
                            <i class="fas fa-check-circle mr-1"></i>Stok Baik
                        </p>
                        <p class="text-green-900 font-semibold text-lg">${alat.stok_baik}</p>
                    </div>

                    <div class="bg-red-50 rounded-lg p-4">
                        <p class="text-red-600 text-sm mb-1">
                            <i class="fas fa-times-circle mr-1"></i>Stok Rusak
                        </p>
                        <p class="text-red-900 font-semibold text-lg">${alat.stok_rusak}</p>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('detailContent').innerHTML = content;
        document.getElementById('detailModal').classList.remove('hidden');

    } catch (error) {
        showAlert('Gagal memuat detail alat', 'error');
    }
}

async function editAlat(id) {
    try {
        const response = await fetch(`<?= base_url('admin/alat/detail') ?>/${id}`);
        const data = await response.json();
        
        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        const alat = data.alat;
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Alat';
        document.getElementById('formMode').value = 'edit';
        document.getElementById('alatId').value = alat.id_alat;
        document.getElementById('nama_alat').value = alat.nama_alat;
        document.getElementById('kategori').value = alat.id_kategori;
        document.getElementById('status').value = alat.status;
        document.getElementById('stok_baik').value = alat.stok_baik;
        document.getElementById('stok_rusak').value = alat.stok_rusak;

        document.getElementById('alatModal').classList.remove('hidden');

    } catch (error) {
        showAlert('Gagal memuat data alat', 'error');
    }
}

document.getElementById('alatForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearErrors();

    const formMode = document.getElementById('formMode').value;
    const alatId = document.getElementById('alatId').value;
    const formData = new FormData(this);

    const url = formMode === 'add' ? 
        '<?= base_url('admin/alat/store') ?>' : 
        `<?= base_url('admin/alat/update') ?>/${alatId}`;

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

async function toggleStatus(id, currentStatus) {
    const newStatus = currentStatus === 'tersedia' ? 'tidak tersedia' : 'tersedia';
    const confirmText = currentStatus === 'tersedia' ? 
        'Apakah Anda yakin ingin menonaktifkan alat ini?' : 
        'Apakah Anda yakin ingin mengaktifkan alat ini?';
    
    if (!confirm(confirmText)) {
        return;
    }

    try {
        const response = await fetch(`<?= base_url('admin/alat/toggle-status') ?>/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ status: newStatus })
        });

        const result = await response.json();

        if (result.success) {
            showAlert(result.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert(result.message, 'error');
        }
    } catch (error) {
        showAlert('Gagal mengubah status alat', 'error');
    }
}
</script>

<?= $this->endSection() ?>