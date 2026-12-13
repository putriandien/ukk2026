<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-cyan-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-folder text-cyan-600 mr-3"></i>
                Manajemen Kategori
            </h1>
            <p class="text-gray-600">Kelola kategori alat yang tersedia di sistem</p>
        </div>
        <button onclick="openAddModal()" 
                class="bg-cyan-600 hover:bg-cyan-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-md">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Kategori
        </button>
    </div>
</div>

<!-- Statistik Kategori (3 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
    <!-- Total Kategori -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Kategori</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_kategori ?? 0 ?></h3>
            </div>
            <div class="bg-purple-100 rounded-full p-4">
                <i class="fas fa-layer-group text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Kategori Terpakai -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Kategori Terpakai</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $kategori_terpakai ?? 0 ?></h3>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Kategori Kosong -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Kategori Kosong</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $kategori_kosong ?? 0 ?></h3>
            </div>
            <div class="bg-orange-100 rounded-full p-4">
                <i class="fas fa-inbox text-orange-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alert -->
<div id="alert" class="hidden mb-6"></div>

<!-- Tabel Kategori -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list text-cyan-600 mr-2"></i>Daftar Kategori
            </h2>
            <span class="bg-cyan-100 text-cyan-800 text-xs font-medium px-3 py-1 rounded-full">
                <?= count($kategori_list ?? []) ?> Kategori
            </span>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Nama Kategori</th>
                    <th scope="col" class="px-6 py-3">Jumlah Alat</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="kategoriTableBody">
                <?php if (!empty($kategori_list)): ?>
                    <?php $no = 1; foreach($kategori_list as $kategori): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-tag text-white"></i>
                                </div>
                                <span class="font-medium text-gray-900"><?= esc($kategori['nama_kategori']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($kategori['jumlah_alat'] > 0): ?>
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                    <i class="fas fa-boxes mr-1"></i><?= $kategori['jumlah_alat'] ?> Alat
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                    <i class="fas fa-inbox mr-1"></i>Kosong
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <button onclick="editKategori(<?= $kategori['id_kategori'] ?>)" 
                                        class="text-yellow-600 hover:text-yellow-800 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php if($kategori['jumlah_alat'] == 0): ?>
                                    <button onclick="deleteKategori(<?= $kategori['id_kategori'] ?>)" 
                                            class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <button disabled 
                                            class="text-gray-400 cursor-not-allowed" 
                                            title="Tidak dapat dihapus karena masih memiliki alat">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-folder-open text-4xl mb-2 text-gray-300"></i>
                            <p>Belum ada data kategori</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add/Edit Kategori -->
<div id="kategoriModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white" id="modalTitle">
                <i class="fas fa-plus-circle mr-2"></i>Tambah Kategori
            </h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form id="kategoriForm" class="p-6 space-y-4">
            <input type="hidden" id="kategoriId" name="kategoriId">
            <input type="hidden" id="formMode" value="add">

            <!-- Nama Kategori -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-tag mr-2"></i>Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_kategori" name="nama_kategori" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition"
                       placeholder="Masukkan nama kategori">
                <span class="text-red-500 text-sm hidden" id="error_nama_kategori"></span>
                <p class="text-gray-500 text-xs mt-2">
                    <i class="fas fa-info-circle mr-1"></i>Nama kategori harus unik dan tidak boleh duplikat
                </p>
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
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle mr-2"></i>Tambah Kategori';
    document.getElementById('formMode').value = 'add';
    document.getElementById('kategoriForm').reset();
    document.getElementById('kategoriId').value = '';
    clearErrors();
    document.getElementById('kategoriModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('kategoriModal').classList.add('hidden');
    document.getElementById('kategoriForm').reset();
    clearErrors();
}

function clearErrors() {
    document.querySelectorAll('[id^="error_"]').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });
}

async function editKategori(id) {
    try {
        const response = await fetch(`<?= base_url('admin/kategori/detail') ?>/${id}`);
        const data = await response.json();
        
        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Kategori';
        document.getElementById('formMode').value = 'edit';
        document.getElementById('kategoriId').value = data.kategori.id_kategori;
        document.getElementById('nama_kategori').value = data.kategori.nama_kategori;

        document.getElementById('kategoriModal').classList.remove('hidden');

    } catch (error) {
        showAlert('Gagal memuat data kategori', 'error');
    }
}

document.getElementById('kategoriForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearErrors();

    const formMode = document.getElementById('formMode').value;
    const kategoriId = document.getElementById('kategoriId').value;
    const formData = new FormData(this);

    const url = formMode === 'add' ? 
        '<?= base_url('admin/kategori/store') ?>' : 
        `<?= base_url('admin/kategori/update') ?>/${kategoriId}`;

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

async function deleteKategori(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
        return;
    }

    try {
        const response = await fetch(`<?= base_url('admin/kategori/delete') ?>/${id}`, {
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
        showAlert('Gagal menghapus kategori', 'error');
    }
}
</script>

<?= $this->endSection() ?>