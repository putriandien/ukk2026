<?= $this->extend('peminjam/layout/template') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-purple-500">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-file-signature text-purple-600 mr-3"></i>
                Ajukan Peminjaman
            </h1>
            <p class="text-gray-600">
                Lengkapi formulir untuk mengajukan peminjaman alat
            </p>
        </div>
        <a href="<?= base_url('peminjam/alat') ?>" class="text-purple-600 hover:text-purple-700 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Alat
        </a>
    </div>
</div>

<!-- Alert Error/Success -->
<?php if (session()->getFlashdata('error')): ?>
<div class="bg-rose-50 border-l-4 border-rose-400 p-4 rounded-lg shadow-sm mb-6">
    <div class="flex items-start">
        <i class="fas fa-exclamation-circle text-rose-400 text-xl mr-3 mt-0.5"></i>
        <div>
            <h3 class="text-sm font-medium text-rose-800">Terjadi Kesalahan</h3>
            <p class="text-sm text-rose-700 mt-1"><?= session()->getFlashdata('error') ?></p>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
<div class="bg-emerald-50 border-l-4 border-emerald-400 p-4 rounded-lg shadow-sm mb-6">
    <div class="flex items-start">
        <i class="fas fa-check-circle text-emerald-400 text-xl mr-3 mt-0.5"></i>
        <div>
            <h3 class="text-sm font-medium text-emerald-800">Berhasil!</h3>
            <p class="text-sm text-emerald-700 mt-1"><?= session()->getFlashdata('success') ?></p>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Pengajuan -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-edit text-purple-600 mr-2"></i>
                Formulir Pengajuan
            </h2>

            <form action="<?= base_url('peminjam/peminjaman/store') ?>" method="POST" id="formPeminjaman">
                <?= csrf_field() ?>
                <input type="hidden" name="alat_data" id="alat_data" required>

                <!-- Tambah Alat ke Keranjang -->
                <div class="mb-6 p-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-lg border border-purple-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-shopping-cart text-purple-600 mr-2"></i>
                        Tambah Alat ke Keranjang
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- Pilih Alat -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-toolbox text-purple-600 mr-1"></i>
                                Pilih Alat
                            </label>
                            <select id="id_alat" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">-- Pilih Alat --</option>
                                <?php if (!empty($alat_tersedia)): ?>
                                    <?php foreach ($alat_tersedia as $alat): ?>
                                        <option value="<?= esc($alat['id_alat']) ?>" 
                                                data-stok="<?= esc($alat['stok_baik']) ?>"
                                                data-kategori="<?= esc($alat['kategori']) ?>"
                                                data-nama="<?= esc($alat['nama_alat']) ?>">
                                            <?= esc($alat['nama_alat']) ?> - <?= esc($alat['kategori']) ?> (Stok: <?= esc($alat['stok_baik']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Jumlah -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-hashtag text-purple-600 mr-1"></i>
                                Jumlah Unit
                            </label>
                            <input type="number" id="jumlah" min="1" value="1"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">
                                Maks: <span id="max-jumlah" class="font-medium text-emerald-600">-</span> unit
                            </p>
                        </div>

                        <!-- Tombol Tambah -->
                        <div class="flex items-end">
                            <button type="button" id="btnTambahAlat" 
                                    class="w-full bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-all transform hover:scale-105 shadow-md">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Keranjang Alat -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-list text-purple-600 mr-2"></i>
                        Daftar Alat yang Akan Dipinjam
                        <span id="total-alat" class="ml-2 bg-purple-100 text-purple-800 text-sm font-medium px-3 py-1 rounded-full">0 alat</span>
                    </h3>
                    
                    <div id="keranjang-kosong" class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                        <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">Belum ada alat ditambahkan. Pilih alat di atas untuk menambahkannya.</p>
                    </div>

                    <div id="keranjang-isi" class="hidden space-y-3">
                        <!-- Daftar alat akan diisi oleh JavaScript -->
                    </div>
                </div>

                <!-- Waktu Mulai -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt text-purple-600 mr-1"></i>
                        Tanggal & Waktu Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" name="waktu_mulai" id="waktu_mulai" required
                           min="<?= date('Y-m-d\TH:i') ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Kapan Anda akan mulai menggunakan alat ini?</p>
                </div>

                <!-- Waktu Selesai -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-check text-purple-600 mr-1"></i>
                        Tanggal & Waktu Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" name="waktu_selesai" id="waktu_selesai" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Kapan Anda akan mengembalikan alat ini?</p>
                </div>

                <!-- Durasi Info -->
                <div id="durasi-info" class="hidden mb-6 p-4 bg-indigo-50 border border-indigo-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-indigo-600 text-lg mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-indigo-800">Durasi Peminjaman</p>
                            <p id="durasi-text" class="text-lg font-bold text-indigo-900"></p>
                        </div>
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-comment-dots text-purple-600 mr-1"></i>
                        Keterangan (Opsional)
                    </label>
                    <textarea name="keterangan" rows="4" 
                              placeholder="Tulis keterangan atau keperluan peminjaman..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Jelaskan keperluan peminjaman (maksimal 500 karakter)</p>
                </div>

                <!-- Tombol Submit -->
                <div class="flex gap-3">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-all transform hover:scale-105 shadow-md">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Ajukan Peminjaman
                    </button>
                    <a href="<?= base_url('peminjam/alat') ?>" 
                       class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="lg:col-span-1">
        <!-- Panduan -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-lightbulb text-amber-500 mr-2"></i>
                Panduan Peminjaman
            </h3>
            <ul class="space-y-3 text-sm text-gray-600">
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-emerald-500 mr-2 mt-0.5"></i>
                    <span>Pilih alat yang tersedia dengan stok baik > 0</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-emerald-500 mr-2 mt-0.5"></i>
                    <span>Tentukan waktu mulai dan selesai dengan jelas</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-emerald-500 mr-2 mt-0.5"></i>
                    <span>Tunggu persetujuan dari petugas/admin</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-emerald-500 mr-2 mt-0.5"></i>
                    <span>Ambil alat sesuai waktu yang ditentukan</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-emerald-500 mr-2 mt-0.5"></i>
                    <span>Kembalikan tepat waktu untuk hindari denda</span>
                </li>
            </ul>
        </div>

        <!-- Ketentuan -->
        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-lg shadow-md p-6 border border-purple-200">
            <h3 class="text-lg font-bold text-purple-800 mb-4 flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Perhatian
            </h3>
            <ul class="space-y-2 text-sm text-purple-900">
                <li class="flex items-start">
                    <i class="fas fa-chevron-right text-purple-600 mr-2 mt-1 text-xs"></i>
                    <span>Pastikan waktu peminjaman tidak bentrok dengan jadwal lain</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-chevron-right text-purple-600 mr-2 mt-1 text-xs"></i>
                    <span>Peminjaman akan masuk status <strong>"Menunggu"</strong> hingga disetujui</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-chevron-right text-purple-600 mr-2 mt-1 text-xs"></i>
                    <span>Keterlambatan pengembalian akan dikenakan denda</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-chevron-right text-purple-600 mr-2 mt-1 text-xs"></i>
                    <span>Jaga kondisi alat dengan baik selama peminjaman</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Riwayat Peminjaman Sendiri -->
<div class="bg-white rounded-lg shadow-md mt-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-800 flex items-center justify-between">
            <span>
                <i class="fas fa-history text-purple-600 mr-2"></i>
                Riwayat Peminjaman Saya
            </span>
            <a href="<?= base_url('peminjam/peminjaman') ?>" class="text-sm text-purple-600 hover:text-purple-700 font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID Peminjaman</th>
                    <th scope="col" class="px-6 py-3">Alat yang Dipinjam</th>
                    <th scope="col" class="px-6 py-3">Waktu Mulai</th>
                    <th scope="col" class="px-6 py-3">Waktu Selesai</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Keterangan</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($riwayat_peminjaman)): ?>
                    <?php foreach ($riwayat_peminjaman as $item): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <span class="bg-gray-100 px-2 py-1 rounded text-xs font-mono">
                                #<?= esc($item['id_peminjaman']) ?>
                            </span>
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
                            <?= date('d/m/Y H:i', strtotime($item['waktu_mulai'])) ?>
                        </td>
                        <td class="px-6 py-4">
                            <i class="far fa-calendar-check text-gray-400 mr-1"></i>
                            <?= date('d/m/Y H:i', strtotime($item['waktu_selesai'])) ?>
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
                        <td class="px-6 py-4 text-gray-600">
                            <?= esc($item['keterangan'] ?? '-') ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php if (in_array($item['status'], ['disetujui', 'dipinjam', 'selesai'])): ?>
                                <a href="<?= base_url('peminjam/invoice/' . $item['id_peminjaman']) ?>" 
                                   target="_blank"
                                   class="inline-flex items-center bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm"
                                   title="Cetak Invoice">
                                    <i class="fas fa-file-invoice mr-2"></i>
                                    Invoice
                                </a>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs italic">Belum tersedia</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                            <p>Belum ada riwayat peminjaman</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Keranjang alat
    let keranjangAlat = <?= json_encode(array_values($keranjang ?? [])) ?>;
    
    const alatSelect = document.getElementById('id_alat');
    const jumlahInput = document.getElementById('jumlah');
    const btnTambahAlat = document.getElementById('btnTambahAlat');
    const waktuMulai = document.getElementById('waktu_mulai');
    const waktuSelesai = document.getElementById('waktu_selesai');
    const durasiInfo = document.getElementById('durasi-info');
    const formPeminjaman = document.getElementById('formPeminjaman');
    const keranjangKosong = document.getElementById('keranjang-kosong');
    const keranjangIsi = document.getElementById('keranjang-isi');
    const totalAlatEl = document.getElementById('total-alat');

    // Render initial state
    renderKeranjang();
    updateHiddenInput();

    // Update max jumlah saat pilih alat
    alatSelect.addEventListener('change', function() {
        if (this.value) {
            const option = this.options[this.selectedIndex];
            const stok = parseInt(option.dataset.stok) || 0;
            document.getElementById('max-jumlah').textContent = stok;
            jumlahInput.max = stok;
            jumlahInput.value = Math.min(parseInt(jumlahInput.value) || 1, stok);
        } else {
            document.getElementById('max-jumlah').textContent = '-';
            jumlahInput.max = '';
            jumlahInput.value = 1;
        }
    });

    // Validasi jumlah input
    jumlahInput.addEventListener('input', function() {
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

    // Tambah alat ke keranjang
    btnTambahAlat.addEventListener('click', function() {
        const idAlat = alatSelect.value;
        const jumlah = parseInt(jumlahInput.value) || 1;
        
        if (!idAlat) {
            alert('Pilih alat terlebih dahulu!');
            return;
        }

        const option = alatSelect.options[alatSelect.selectedIndex];
        const stok = parseInt(option.dataset.stok) || 0;
        const namaAlat = option.dataset.nama || option.text;
        const kategori = option.dataset.kategori || '';

        if (jumlah > stok) {
            alert(`Jumlah melebihi stok tersedia (${stok} unit)`);
            return;
        }

        // Cek apakah alat sudah ada di keranjang
        const existingIndex = keranjangAlat.findIndex(item => item.id_alat === idAlat);
        
        if (existingIndex >= 0) {
            // Update jumlah jika sudah ada
            const newJumlah = keranjangAlat[existingIndex].jumlah + jumlah;
            if (newJumlah > stok) {
                alert(`Total jumlah melebihi stok tersedia (${stok} unit)`);
                return;
            }
            keranjangAlat[existingIndex].jumlah = newJumlah;
        } else {
            // Tambah baru
            keranjangAlat.push({
                id_alat: idAlat,
                jumlah: jumlah,
                nama_alat: namaAlat,
                kategori: kategori,
                stok: stok
            });
        }

        renderKeranjang();
        updateHiddenInput();
        
        // Reset form
        alatSelect.value = '';
        jumlahInput.value = 1;
        document.getElementById('max-jumlah').textContent = '-';
    });

    // Fungsi untuk update jumlah alat di keranjang
    window.updateJumlahAlat = function(index, change) {
        const item = keranjangAlat[index];
        const newJumlah = item.jumlah + change;
        
        if (newJumlah < 1) {
            alert('Jumlah minimal adalah 1 unit');
            return;
        }
        
        if (newJumlah > item.stok) {
            alert(`Jumlah maksimal adalah ${item.stok} unit`);
            return;
        }
        
        keranjangAlat[index].jumlah = newJumlah;
        renderKeranjang();
        updateHiddenInput();
    };

    // Fungsi untuk hapus alat dari keranjang
    window.hapusAlat = function(index) {
        if (confirm('Hapus alat ini dari keranjang?')) {
            keranjangAlat.splice(index, 1);
            renderKeranjang();
            updateHiddenInput();
        }
    };

    // Render keranjang
    function renderKeranjang() {
        if (keranjangAlat.length === 0) {
            keranjangKosong.classList.remove('hidden');
            keranjangIsi.classList.add('hidden');
            totalAlatEl.textContent = '0 alat';
        } else {
            keranjangKosong.classList.add('hidden');
            keranjangIsi.classList.remove('hidden');
            totalAlatEl.textContent = keranjangAlat.length + ' alat';
            
            keranjangIsi.innerHTML = keranjangAlat.map((item, index) => `
                <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 mb-1">
                                <i class="fas fa-toolbox text-purple-600 mr-2"></i>
                                ${item.nama_alat}
                            </h4>
                            <div class="flex items-center gap-4 text-sm text-gray-600">
                                <span><i class="fas fa-tag mr-1"></i>${item.kategori}</span>
                                <span class="text-emerald-600">
                                    <i class="fas fa-check-circle mr-1"></i>Stok: ${item.stok} unit
                                </span>
                            </div>
                        </div>
                        
                        <!-- Kontrol Jumlah -->
                        <div class="flex items-center gap-3">
                            <div class="flex items-center bg-gray-100 rounded-lg overflow-hidden">
                                <button type="button" 
                                        onclick="updateJumlahAlat(${index}, -1)"
                                        class="px-3 py-2 hover:bg-gray-200 text-gray-700 font-bold transition-colors">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="px-4 py-2 bg-white font-bold text-gray-900 min-w-[60px] text-center">
                                    ${item.jumlah}
                                </span>
                                <button type="button" 
                                        onclick="updateJumlahAlat(${index}, 1)"
                                        class="px-3 py-2 hover:bg-gray-200 text-gray-700 font-bold transition-colors">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <span class="text-sm text-gray-500">unit</span>
                        </div>
                        
                        <!-- Tombol Hapus -->
                        <button type="button" 
                                onclick="hapusAlat(${index})"
                                class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-colors"
                                title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }
    }

    // Update hidden input sebelum submit
    function updateHiddenInput() {
        document.getElementById('alat_data').value = JSON.stringify(keranjangAlat);
    }

    // Validasi form sebelum submit
    formPeminjaman.addEventListener('submit', function(e) {
        if (keranjangAlat.length === 0) {
            e.preventDefault();
            alert('Minimal pilih 1 alat untuk dipinjam!');
            return false;
        }
        updateHiddenInput();
    });

    // Calculate duration
    function calculateDuration() {
        if (waktuMulai.value && waktuSelesai.value) {
            const start = new Date(waktuMulai.value);
            const end = new Date(waktuSelesai.value);
            const diff = end - start;

            if (diff > 0) {
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                
                let durasiText = '';
                if (days > 0) durasiText += days + ' hari ';
                if (hours > 0) durasiText += hours + ' jam';
                
                document.getElementById('durasi-text').textContent = durasiText || 'Kurang dari 1 jam';
                durasiInfo.classList.remove('hidden');
            } else {
                durasiInfo.classList.add('hidden');
                alert('Waktu selesai harus lebih besar dari waktu mulai!');
            }
        }
    }

    waktuMulai.addEventListener('change', function() {
        waktuSelesai.min = this.value;
        calculateDuration();
    });

    waktuSelesai.addEventListener('change', calculateDuration);
});
</script>

<?= $this->endSection() ?>