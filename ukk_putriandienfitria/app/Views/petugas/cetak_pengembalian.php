<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengembalian #<?= esc($pengembalian['id_pengembalian']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                zoom: 0.65;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
        @page {
            size: A4;
            
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="max-w-4xl mx-auto p-6">
        <!-- Tombol Aksi (Tidak ikut cetak) -->
        <div class="no-print mb-6 flex justify-between items-center bg-white p-4 rounded-lg shadow">
            <a href="<?= base_url('petugas/pengembalian') ?>" 
               class="flex items-center gap-2 px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <button onclick="window.print()" 
                    class="flex items-center gap-2 px-6 py-2 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white rounded-lg transition-all shadow-md">
                <i class="fas fa-print"></i>
                <span>Cetak Dokumen</span>
            </button>
        </div>

        <!-- Dokumen Bukti Pengembalian -->
        <div class="bg-white shadow-xl rounded-lg overflow-hidden">
            <!-- Header dengan Border Atas -->
            <div class="h-2 bg-gradient-to-r from-pink-500 via-pink-600 to-pink-700"></div>
            
            <!-- Kop Surat -->
            <div class="px-8 pt-8 pb-6 border-b-2 border-gray-300">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 mb-1">Sistem Peminjaman Peralatan</h1>
                        <p class="text-sm text-gray-600">SMK Negeri 1 Jenangan</p>
                        <p class="text-xs text-gray-500 mt-1">
                            Jl. Niken Gandini No.98, Kelurahan Setono, Kecamatan Jenangan, Kabupaten Ponorogo, Jawa Timur<br>
                            Telp:  (0352) 481236 | Email: smknjenpo@yahoo.com
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="bg-pink-50 border-2 border-pink-200 px-4 py-2 rounded-lg">
                            <p class="text-xs text-gray-600 font-medium">No. Dokumen</p>
                            <p class="text-xl font-bold text-pink-600">BPG-<?= str_pad($pengembalian['id_pengembalian'], 5, '0', STR_PAD_LEFT) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Judul Dokumen -->
            <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-pink-50">
                <h2 class="text-center text-2xl font-bold text-gray-900 uppercase tracking-wide">
                    Bukti Pengembalian Alat Laboratorium
                </h2>
                <p class="text-center text-sm text-gray-600 mt-2">
                    Tanggal Cetak: <?= date('d F Y, H:i') ?> WIB
                </p>
            </div>

            <!-- Informasi Pengembalian -->
            <div class="px-8 py-6">
                <!-- Data Peminjam & Petugas -->
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                        <h3 class="text-sm font-semibold text-blue-900 uppercase mb-3 flex items-center gap-2">
                            <i class="fas fa-user"></i>
                            Data Peminjam
                        </h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nama:</span>
                                <span class="font-semibold text-gray-900"><?= esc($pengembalian['nama_peminjam']) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">ID Peminjaman:</span>
                                <span class="font-medium text-gray-700 text-xs">#<?= esc($pengembalian['id_peminjaman']) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-pink-50 rounded-lg p-4 border border-pink-200">
                        <h3 class="text-sm font-semibold text-pink-900 uppercase mb-3 flex items-center gap-2">
                            <i class="fas fa-user-tie"></i>
                            Petugas Lab
                        </h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nama:</span>
                                <span class="font-semibold text-gray-900"><?= esc($petugas) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Waktu Terima:</span>
                                <span class="font-medium text-gray-700"><?= date('d/m/Y H:i', strtotime($pengembalian['waktu_kembali'])) ?> WIB</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Periode Peminjaman & Pengembalian -->
                <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-lg p-5 border border-purple-200 mb-6">
                    <h3 class="text-sm font-semibold text-purple-900 uppercase mb-4 flex items-center gap-2">
                        <i class="fas fa-calendar-alt"></i>
                        Riwayat Peminjaman
                    </h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Tanggal Pinjam</p>
                            <p class="font-bold text-gray-900"><?= date('d F Y', strtotime($pengembalian['waktu_mulai'])) ?></p>
                            <p class="text-sm text-gray-700"><?= date('H:i', strtotime($pengembalian['waktu_mulai'])) ?> WIB</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Batas Pengembalian</p>
                            <p class="font-bold text-gray-900"><?= date('d F Y', strtotime($pengembalian['waktu_selesai'])) ?></p>
                            <p class="text-sm text-gray-700"><?= date('H:i', strtotime($pengembalian['waktu_selesai'])) ?> WIB</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Tanggal Kembali</p>
                            <p class="font-bold text-indigo-900"><?= date('d F Y', strtotime($pengembalian['waktu_kembali'])) ?></p>
                            <p class="text-sm text-indigo-700"><?= date('H:i', strtotime($pengembalian['waktu_kembali'])) ?> WIB</p>
                        </div>
                    </div>
                </div>

                <!-- Status Pengembalian -->
                <div class="mb-6">
                    <?php 
                    $isTerlambat = $pengembalian['terlambat_jam'] > 0;
                    $bgColor = $isTerlambat ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200';
                    $textColor = $isTerlambat ? 'text-red-900' : 'text-green-900';
                    ?>
                    <div class="<?= $bgColor ?> rounded-lg p-5 border">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-semibold <?= $textColor ?> uppercase mb-2 flex items-center gap-2">
                                    <i class="fas fa-<?= $isTerlambat ? 'exclamation-triangle' : 'check-circle' ?>"></i>
                                    Status Pengembalian
                                </h3>
                                <?php if ($isTerlambat): ?>
                                    <p class="text-2xl font-bold text-red-600">
                                        <i class="fas fa-clock mr-2"></i>Terlambat <?= $pengembalian['terlambat_jam'] ?> Jam
                                    </p>
                                <?php else: ?>
                                    <p class="text-2xl font-bold text-green-600">
                                        <i class="fas fa-check-circle mr-2"></i>Tepat Waktu
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-6 py-3 <?= $isTerlambat ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' ?> rounded-full text-sm font-bold">
                                    <?= $isTerlambat ? '⚠️ TERLAMBAT' : '✅ TEPAT WAKTU' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Alat yang Dikembalikan -->
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-900 uppercase mb-3 flex items-center gap-2">
                        <i class="fas fa-box"></i>
                        Daftar Alat yang Dikembalikan
                    </h3>
                    <div class="border border-gray-300 rounded-lg overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 border-b border-gray-300">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 w-12">No</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Nama Alat</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700 w-32">Jumlah</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700 w-32">Kondisi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($detail_alat as $index => $alat): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-900 font-medium"><?= $index + 1 ?></td>
                                    <td class="px-4 py-3 text-gray-900 font-semibold"><?= esc($alat['nama_alat']) ?></td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full font-semibold">
                                            <?= esc($alat['jumlah']) ?> Unit
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                            ✓ BAIK
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="bg-pink-50 border-t-2 border-pink-200">
                                <tr>
                                    <td colspan="2" class="px-6 py-4 text-right font-bold text-gray-900">
                                        Total Alat:
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center gap-1 bg-pink-600 text-white px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap">
                                            <?= count($detail_alat) ?> Jenis
                                        </span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Informasi Denda -->
                <?php if ($pengembalian['total_denda'] > 0): ?>
                <div class="bg-amber-50 border-l-4 border-amber-500 rounded-r-lg p-5 mb-6">
                    <h3 class="font-bold text-amber-900 mb-4 flex items-center gap-2 text-lg">
                        <i class="fas fa-exclamation-triangle"></i>
                        Rincian Denda
                    </h3>
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div class="bg-white rounded-lg p-4 border border-amber-200">
                            <p class="text-xs text-gray-600 mb-1">Denda Terlambat</p>
                            <p class="text-lg font-bold text-amber-700">Rp <?= number_format($pengembalian['denda_terlambat'], 0, ',', '.') ?></p>
                            <p class="text-xs text-gray-500 mt-1"><?= $pengembalian['terlambat_jam'] ?> Jam × Rp 5.000</p>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-amber-200">
                            <p class="text-xs text-gray-600 mb-1">Denda Kerusakan</p>
                            <p class="text-lg font-bold text-amber-700">Rp <?= number_format($pengembalian['denda_rusak'], 0, ',', '.') ?></p>
                        </div>
                        <div class="bg-amber-100 rounded-lg p-4 border-2 border-amber-400">
                            <p class="text-xs text-amber-800 font-semibold mb-1">TOTAL DENDA</p>
                            <p class="text-2xl font-bold text-amber-900">Rp <?= number_format($pengembalian['total_denda'], 0, ',', '.') ?></p>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg p-3 border border-amber-200">
                        <p class="text-xs text-amber-900">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Catatan:</strong> Denda harus dilunasi sebelum melakukan peminjaman selanjutnya
                        </p>
                    </div>
                </div>
                <?php else: ?>
                <div class="bg-green-50 border-l-4 border-green-500 rounded-r-lg p-5 mb-6">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-green-600 text-3xl"></i>
                        <div>
                            <h3 class="font-bold text-green-900 text-lg">Tidak Ada Denda</h3>
                            <p class="text-sm text-green-700">Alat dikembalikan tepat waktu dan dalam kondisi baik</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Keterangan -->
                <?php if (!empty($pengembalian['keterangan']) && $pengembalian['keterangan'] != '-'): ?>
                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200 mb-6">
                    <h3 class="text-sm font-semibold text-blue-900 uppercase mb-2 flex items-center gap-2">
                        <i class="fas fa-sticky-note"></i>
                        Keterangan
                    </h3>
                    <p class="text-sm text-blue-900"><?= esc($pengembalian['keterangan']) ?></p>
                </div>
                <?php endif; ?>

                <!-- Tanda Tangan -->
                <div class="grid grid-cols-2 gap-8 mt-8 pt-6 border-t-2 border-gray-200">
                    <div class="text-center">
                        <p class="text-sm font-semibold text-gray-700 mb-1">Yang Mengembalikan</p>
                        <p class="text-xs text-gray-500 mb-16">(Peminjam)</p>
                        <div class="border-t-2 border-gray-400 pt-2 inline-block min-w-[220px]">
                            <p class="font-bold text-gray-900"><?= esc($pengembalian['nama_peminjam']) ?></p>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Tanggal: <?= date('d/m/Y', strtotime($pengembalian['waktu_kembali'])) ?></p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm font-semibold text-gray-700 mb-1">Yang Menerima</p>
                        <p class="text-xs text-gray-500 mb-16">(Petugas Laboratorium)</p>
                        <div class="border-t-2 border-gray-400 pt-2 inline-block min-w-[220px]">
                            <p class="font-bold text-gray-900"><?= esc($petugas) ?></p>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Tanggal: <?= date('d/m/Y', strtotime($pengembalian['waktu_kembali'])) ?></p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                    <p class="text-xs text-gray-500">
                        Dokumen ini sah dan diproses oleh sistem pada <?= date('d F Y, H:i:s') ?> WIB
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        <i class="fas fa-check-circle text-green-500"></i>
                        Terverifikasi secara digital - Tidak memerlukan tanda tangan basah
                    </p>
                </div>
            </div>
        </div>

        <!-- Informasi Tambahan (Tidak ikut cetak) -->
        <div class="no-print mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-blue-600 text-xl mt-1"></i>
                <div class="flex-1">
                    <h3 class="font-semibold text-blue-900 mb-2">Informasi</h3>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Dokumen ini otomatis dibuat setelah pengembalian alat diproses</li>
                        <li>• Simpan atau cetak dokumen ini sebagai bukti pengembalian resmi</li>
                        <li>• Jika ada denda, segera lakukan pembayaran di bagian administrasi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>