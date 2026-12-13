<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-cyan-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-history text-cyan-600 mr-3"></i>
                Log Aktivitas Admin
            </h1>
            <p class="text-gray-600">Monitor semua aktivitas pengguna di sistem</p>
        </div>
        <div class="flex items-center space-x-3">
            <button onclick="refreshLog()" 
                    class="bg-cyan-600 hover:bg-cyan-700 text-white font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-sync-alt mr-2"></i>Refresh
            </button>
        </div>
    </div>
</div>

<!-- Statistik (1 Card) -->
<div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-4">
    <!-- Total Aktivitas Hari Ini -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-cyan-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Aktivitas Hari Ini</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $aktivitas_hari_ini ?? 0 ?></h3>
            </div>
            <div class="bg-cyan-100 rounded-full p-4">
                <i class="fas fa-chart-line text-cyan-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total User Aktif -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">User Aktif</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $user_aktif ?? 0 ?></h3>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-users text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Admin Login -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Admin Login</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $admin_login ?? 0 ?></h3>
            </div>
            <div class="bg-purple-100 rounded-full p-4">
                <i class="fas fa-user-shield text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Aktivitas -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Aktivitas</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= $total_aktivitas ?? 0 ?></h3>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-database text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Alert -->
<div id="alert" class="hidden mb-6"></div>

<!-- Tabel Log Aktivitas -->
<div class="bg-white rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list text-cyan-600 mr-2"></i>Riwayat Aktivitas
            </h2>
            <div class="flex flex-col md:flex-row gap-3">
                <!-- Filter Role -->
                <select id="filterRole" onchange="filterTable()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    <option value="">Semua Role</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="peminjam">Peminjam</option>
                </select>

                <!-- Filter Tanggal -->
                <input type="date" id="filterTanggal" onchange="filterTable()" 
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500">

                <!-- Search -->
                <div class="relative">
                    <input type="text" id="searchLog" onkeyup="searchTable()" 
                           placeholder="Cari user atau aktivitas..."
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500 w-full md:w-64">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left" id="logTable">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Tanggal</th>
                    <th scope="col" class="px-6 py-3">User</th>
                    <th scope="col" class="px-6 py-3">Role</th>
                    <th scope="col" class="px-6 py-3">Aktivitas</th>
                    <th scope="col" class="px-6 py-3">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($log_list)): ?>
                    <?php $no = 1; foreach($log_list as $log): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <div class="text-gray-600">
                                <div class="font-medium text-gray-900">
                                    <i class="far fa-calendar text-cyan-500 mr-1"></i>
                                    <?= date('d/m/Y', strtotime($log['created_at'])) ?>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <i class="far fa-clock text-cyan-400 mr-1"></i>
                                    <?= date('H:i:s', strtotime($log['created_at'])) ?> WIB
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white font-bold text-sm"><?= strtoupper(substr($log['user_name'], 0, 1)) ?></span>
                                </div>
                                <span class="font-medium text-gray-900"><?= esc($log['user_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                            $role_color = '';
                            $role_icon = '';
                            switch($log['role']) {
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
                                <i class="fas <?= $role_icon ?> mr-1"></i><?= ucfirst($log['role']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                                $aktivitas_color = '';
                                $aktivitas_icon = '';
                                $aktivitas_text = strtolower($log['aktivitas']);
                                
                                if (strpos($aktivitas_text, 'login') !== false) {
                                    $aktivitas_color = 'bg-green-100 text-green-800';
                                    $aktivitas_icon = 'fa-sign-in-alt';
                                } elseif (strpos($aktivitas_text, 'logout') !== false) {
                                    $aktivitas_color = 'bg-red-100 text-red-800';
                                    $aktivitas_icon = 'fa-sign-out-alt';
                                } elseif (strpos($aktivitas_text, 'tambah') !== false || strpos($aktivitas_text, 'create') !== false) {
                                    $aktivitas_color = 'bg-blue-100 text-blue-800';
                                    $aktivitas_icon = 'fa-plus-circle';
                                } elseif (strpos($aktivitas_text, 'edit') !== false || strpos($aktivitas_text, 'update') !== false) {
                                    $aktivitas_color = 'bg-yellow-100 text-yellow-800';
                                    $aktivitas_icon = 'fa-edit';
                                } elseif (strpos($aktivitas_text, 'hapus') !== false || strpos($aktivitas_text, 'delete') !== false) {
                                    $aktivitas_color = 'bg-red-100 text-red-800';
                                    $aktivitas_icon = 'fa-trash';
                                } else {
                                    $aktivitas_color = 'bg-gray-100 text-gray-800';
                                    $aktivitas_icon = 'fa-info-circle';
                                }
                            ?>
                            <span class="<?= $aktivitas_color ?> px-3 py-1 rounded-full text-xs font-medium">
                                <i class="fas <?= $aktivitas_icon ?> mr-1"></i><?= esc($log['aktivitas']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs text-gray-600 text-sm">
                                <?= esc($log['keterangan']) ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                            <p>Belum ada log aktivitas</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination (Optional) -->
    <?php if (!empty($log_list) && count($log_list) > 0): ?>
    <div class="px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
                Menampilkan <span class="font-semibold"><?= count($log_list) ?></span> aktivitas
            </div>
            <div class="text-sm text-gray-500">
                <i class="fas fa-database mr-1"></i>Total: <?= $total_aktivitas ?? 0 ?> log
            </div>
        </div>
    </div>
    <?php endif; ?>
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

function refreshLog() {
    showAlert('Memperbarui log aktivitas...', 'success');
    setTimeout(() => {
        location.reload();
    }, 500);
}

function filterTable() {
    const role = document.getElementById('filterRole').value.toLowerCase();
    const tanggal = document.getElementById('filterTanggal').value;
    const table = document.getElementById('logTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const roleCell = rows[i].getElementsByTagName('td')[3];
        const tanggalCell = rows[i].getElementsByTagName('td')[1];
        
        if (roleCell && tanggalCell) {
            const roleText = roleCell.textContent || roleCell.innerText;
            const tanggalText = tanggalCell.textContent || tanggalCell.innerText;
            
            let showRow = true;
            
            // Filter role
            if (role !== '' && roleText.toLowerCase().indexOf(role) === -1) {
                showRow = false;
            }
            
            // Filter tanggal
            if (tanggal !== '') {
                const filterDate = new Date(tanggal);
                const logDateStr = tanggalText.match(/\d{2}\/\d{2}\/\d{4}/);
                if (logDateStr) {
                    const parts = logDateStr[0].split('/');
                    const logDate = new Date(parts[2], parts[1] - 1, parts[0]);
                    
                    if (filterDate.toDateString() !== logDate.toDateString()) {
                        showRow = false;
                    }
                }
            }
            
            rows[i].style.display = showRow ? '' : 'none';
        }
    }
}

function searchTable() {
    const input = document.getElementById('searchLog').value.toLowerCase();
    const table = document.getElementById('logTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const userCell = rows[i].getElementsByTagName('td')[2];
        const aktivitasCell = rows[i].getElementsByTagName('td')[4];
        
        if (userCell && aktivitasCell) {
            const userText = userCell.textContent || userCell.innerText;
            const aktivitasText = aktivitasCell.textContent || aktivitasCell.innerText;
            
            if (userText.toLowerCase().indexOf(input) > -1 || aktivitasText.toLowerCase().indexOf(input) > -1) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}
</script>

<?= $this->endSection() ?>