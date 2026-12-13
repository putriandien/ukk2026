<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-cyan-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-users text-cyan-600 mr-3"></i>
                Manajemen User
            </h1>
            <p class="text-gray-600">Kelola data pengguna sistem (Admin, Petugas, Peminjam)</p>
        </div>
        <button onclick="openAddModal()" 
                class="bg-cyan-600 hover:bg-cyan-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-md">
            <i class="fas fa-plus-circle mr-2"></i>Tambah User
        </button>
    </div>
</div>

<!-- Statistik User (3 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
    <!-- Total Admin -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Admin</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_admin ?? 0 ?></h3>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-user-shield text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Petugas -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Petugas</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_petugas ?? 0 ?></h3>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-user-tie text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Peminjam -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Peminjam</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_peminjam ?? 0 ?></h3>
            </div>
            <div class="bg-purple-100 rounded-full p-4">
                <i class="fas fa-users text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alert -->
<div id="alert" class="hidden mb-6"></div>

<!-- Tabel User -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-user-cog text-cyan-600 mr-2"></i>Daftar User
            </h2>
            <span class="bg-cyan-100 text-cyan-800 text-xs font-medium px-3 py-1 rounded-full">
                <?= count($users ?? []) ?> User
            </span>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Nama</th>
                    <th scope="col" class="px-6 py-3">Email</th>
                    <th scope="col" class="px-6 py-3">Role</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="userTableBody">
                <?php if (!empty($users)): ?>
                    <?php $no = 1; foreach($users as $user): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-bold"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                                </div>
                                <span class="font-medium text-gray-900"><?= esc($user['name']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600"><?= esc($user['email']) ?></td>
                        <td class="px-6 py-4">
                            <?php 
                            $role_color = '';
                            $role_icon = '';
                            switch($user['role']) {
                                case 'admin':
                                    $role_color = 'bg-purple-100 text-purple-800';
                                    $role_icon = 'fa-user-shield';
                                    break;
                                case 'petugas':
                                    $role_color = 'bg-green-100 text-green-800';
                                    $role_icon = 'fa-user-tie';
                                    break;
                                case 'peminjam':
                                    $role_color = 'bg-blue-100 text-blue-800';
                                    $role_icon = 'fa-user';
                                    break;
                                default:
                                    $role_color = 'bg-gray-100 text-gray-800';
                                    $role_icon = 'fa-user';
                            }
                            ?>
                            <span class="<?= $role_color ?> px-3 py-1 rounded-full text-xs font-medium">
                                <i class="fas <?= $role_icon ?> mr-1"></i><?= ucfirst($user['role']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Aktif
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <button onclick="viewDetail(<?= $user['id_user'] ?>)" 
                                        class="text-cyan-600 hover:text-cyan-800 transition-colors" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editUser(<?= $user['id_user'] ?>)" 
                                        class="text-yellow-600 hover:text-yellow-800 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteUser(<?= $user['id_user'] ?>)" 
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
                            <i class="fas fa-users text-4xl mb-2 text-gray-300"></i>
                            <p>Belum ada data user</p>
                        </td>
                    </tr>
                <?php endif; ?>
                <div id="pagination">
                    <div id="paginationInfo"></div>
                    <div id="paginationControls" class="flex gap-1"></div>
                </div>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add/Edit User -->
<div id="userModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white" id="modalTitle">
                <i class="fas fa-user-plus mr-2"></i>Tambah User
            </h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form id="userForm" class="p-6 space-y-4">
            <input type="hidden" id="userId" name="userId">
            <input type="hidden" id="formMode" value="add">

            <div class="grid md:grid-cols-2 gap-4">
                <!-- Nama -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-user mr-2"></i>Nama Lengkap
                    </label>
                    <input type="text" id="name" name="name" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition"
                           placeholder="Masukkan nama lengkap">
                    <span class="text-red-500 text-sm hidden" id="error_name"></span>
                </div>

                <!-- Email -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email
                    </label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition"
                           placeholder="Masukkan email">
                    <span class="text-red-500 text-sm hidden" id="error_email"></span>
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-user-tag mr-2"></i>Role
                    </label>
                    <select id="role" name="role" required onchange="toggleProfilFields()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition">
                        <option value="">Pilih Role</option>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                        <option value="peminjam">Peminjam</option>
                    </select>
                    <span class="text-red-500 text-sm hidden" id="error_role"></span>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" id="password" name="password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition"
                           placeholder="Minimal 6 karakter">
                    <span class="text-red-500 text-sm hidden" id="error_password"></span>
                    <p class="text-gray-500 text-xs mt-1 hidden" id="passwordHint">Kosongkan jika tidak ingin mengubah password</p>
                </div>
            </div>

            <!-- Profil Peminjam Fields (hanya untuk role peminjam) -->
            <div id="profilFields" class="hidden grid md:grid-cols-2 gap-4 pt-4 border-t border-gray-200">
                <div class="md:col-span-2">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">
                        <i class="fas fa-id-card mr-2 text-cyan-600"></i>Data Peminjam
                    </h4>
                    <p class="text-sm text-gray-600 mb-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Field ini wajib diisi untuk role Peminjam
                    </p>
                </div>

                <!-- No HP -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-phone mr-2"></i>No. HP <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="no_hp" name="no_hp"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition"
                           placeholder="08xxxxxxxxxx">
                    <span class="text-red-500 text-sm hidden" id="error_no_hp"></span>
                </div>

                <!-- Alamat -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-map-marker-alt mr-2"></i>Alamat <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alamat" name="alamat" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 transition resize-none"
                              placeholder="Masukkan alamat lengkap"></textarea>
                    <span class="text-red-500 text-sm hidden" id="error_alamat"></span>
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

<!-- Modal Detail User -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
        <div class="bg-cyan-600 px-6 py-4 flex justify-between items-center rounded-t-lg">
            <h3 class="text-xl font-bold text-white">
                <i class="fas fa-info-circle mr-2"></i>Detail User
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

function toggleProfilFields() {
    const role = document.getElementById('role').value;
    const profilFields = document.getElementById('profilFields');
    const noHp = document.getElementById('no_hp');
    const alamat = document.getElementById('alamat');
    
    // Hanya tampilkan profil fields untuk role peminjam
    if (role === 'peminjam') {
        profilFields.classList.remove('hidden');
        noHp.required = true;
        alamat.required = true;
    } else {
        profilFields.classList.add('hidden');
        noHp.required = false;
        alamat.required = false;
        // Reset values jika bukan peminjam
        noHp.value = '';
        alamat.value = '';
    }
}

function openAddModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus mr-2"></i>Tambah User';
    document.getElementById('formMode').value = 'add';
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('password').required = true;
    document.getElementById('passwordHint').classList.add('hidden');
    toggleProfilFields();
    clearErrors();
    document.getElementById('userModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('userModal').classList.add('hidden');
    document.getElementById('userForm').reset();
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

async function viewDetail(id) {
    try {
        const response = await fetch(`<?= base_url('admin/user/detail') ?>/${id}`);
        const data = await response.json();
        
        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        let content = `
            <div class="space-y-4">
                <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                    <div class="w-20 h-20 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-3xl">${data.user.name.charAt(0).toUpperCase()}</span>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-gray-900">${data.user.name}</h4>
                        <p class="text-gray-600">${data.user.email}</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-600 text-sm mb-1">Role</p>
                        <p class="text-gray-900 font-semibold">
                            ${data.user.role === 'admin' ? 
                                '<span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm"><i class="fas fa-user-shield mr-1"></i>Admin</span>' : 
                                data.user.role === 'petugas' ?
                                '<span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm"><i class="fas fa-user-tie mr-1"></i>Petugas</span>' :
                                '<span class="px-3 py-1 bg-cyan-100 text-cyan-800 rounded-full text-sm"><i class="fas fa-user mr-1"></i>Peminjam</span>'
                            }
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-600 text-sm mb-1">Bergabung Sejak</p>
                        <p class="text-gray-900 font-semibold">${new Date(data.user.created_at).toLocaleDateString('id-ID')}</p>
                    </div>
                </div>
        `;

        if (data.profil) {
            content += `
                <div class="pt-4 border-t border-gray-200">
                    <h5 class="text-lg font-semibold text-gray-800 mb-3">
                        <i class="fas fa-id-card mr-2"></i>Data Peminjam
                    </h5>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-600 text-sm mb-1">
                                <i class="fas fa-phone mr-1"></i>No. HP
                            </p>
                            <p class="text-gray-900 font-semibold">${data.profil.no_hp}</p>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-600 text-sm mb-1">
                                <i class="fas fa-map-marker-alt mr-1"></i>Alamat
                            </p>
                            <p class="text-gray-900 font-semibold">${data.profil.alamat}</p>
                        </div>
                    </div>
                </div>
            `;
        }

        content += `</div>`;

        document.getElementById('detailContent').innerHTML = content;
        document.getElementById('detailModal').classList.remove('hidden');

    } catch (error) {
        showAlert('Gagal memuat detail user', 'error');
    }
}

async function editUser(id) {
    try {
        const response = await fetch(`<?= base_url('admin/user/detail') ?>/${id}`);
        const data = await response.json();
        
        if (data.error) {
            showAlert(data.error, 'error');
            return;
        }

        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit mr-2"></i>Edit User';
        document.getElementById('formMode').value = 'edit';
        document.getElementById('userId').value = data.user.id_user;
        document.getElementById('name').value = data.user.name;
        document.getElementById('email').value = data.user.email;
        document.getElementById('role').value = data.user.role;
        document.getElementById('password').required = false;
        document.getElementById('passwordHint').classList.remove('hidden');

        if (data.profil) {
            document.getElementById('no_hp').value = data.profil.no_hp;
            document.getElementById('alamat').value = data.profil.alamat;
        }

        toggleProfilFields();
        document.getElementById('userModal').classList.remove('hidden');

    } catch (error) {
        showAlert('Gagal memuat data user', 'error');
    }
}

document.getElementById('userForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    clearErrors();

    const formMode = document.getElementById('formMode').value;
    const userId = document.getElementById('userId').value;
    const formData = new FormData(this);

    const url = formMode === 'add' ? 
        '<?= base_url('admin/user/store') ?>' : 
        `<?= base_url('admin/user/update') ?>/${userId}`;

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

async function deleteUser(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus user ini?')) {
        return;
    }

    try {
        const response = await fetch(`<?= base_url('admin/user/delete') ?>/${id}`, {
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
        showAlert('Gagal menghapus user', 'error');
    }
}
</script>

<?= $this->endSection() ?>