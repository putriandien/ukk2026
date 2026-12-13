<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Serah Terima #<?= esc($peminjaman['id_peminjaman']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                zoom: 0.75;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
        @page {
            size: A4;
            margin: 15mm;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="max-w-4xl mx-auto p-6">
        <!-- Tombol Aksi (Tidak ikut cetak) -->
        <div class="no-print mb-6 flex justify-between items-center bg-white p-4 rounded-lg shadow">
            <a href="<?= base_url('petugas/peminjaman') ?>" 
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

        <!-- Dokumen Bukti Serah Terima -->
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
                            <p class="text-xl font-bold text-pink-600">BST-<?= str_pad($peminjaman['id_peminjaman'], 5, '0', STR_PAD_LEFT) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Judul Dokumen -->
            <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-pink-50">
                <h2 class="text-center text-2xl font-bold text-gray-900 uppercase tracking-wide">
                    Bukti Serah Terima Alat Laboratorium
                </h2>
                <p class="text-center text-sm text-gray-600 mt-2">
                    Tanggal Cetak: <?= date('d F Y, H:i') ?> WIB
                </p>
            </div>

            <!-- Informasi Peminjaman -->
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
                                <span class="font-semibold text-gray-900"><?= esc($peminjaman['name']) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Email:</span>
                                <span class="font-medium text-gray-700 text-xs"><?= esc($peminjaman['email']) ?></span>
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
                                <span class="text-gray-600">Waktu Serah:</span>
                                <span class="font-medium text-gray-700"><?= date('d/m/Y H:i') ?> WIB</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Periode Peminjaman -->
                <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-lg p-5 border border-purple-200 mb-6">
                    <h3 class="text-sm font-semibold text-purple-900 uppercase mb-4 flex items-center gap-2">
                        <i class="fas fa-calendar-alt"></i>
                        Periode Peminjaman
                    </h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Tanggal Mulai</p>
                            <p class="font-bold text-gray-900"><?= date('d F Y', strtotime($peminjaman['waktu_mulai'])) ?></p>
                            <p class="text-sm text-gray-700"><?= date('H:i', strtotime($peminjaman['waktu_mulai'])) ?> WIB</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Tanggal Selesai</p>
                            <p class="font-bold text-gray-900"><?= date('d F Y', strtotime($peminjaman['waktu_selesai'])) ?></p>
                            <p class="text-sm text-gray-700"><?= date('H:i', strtotime($peminjaman['waktu_selesai'])) ?> WIB</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Durasi</p>
                            <p class="font-bold text-indigo-600 text-lg">
                                <?php if ($durasi_hari > 0): ?>
                                    <?= $durasi_hari ?> Hari
                                <?php endif; ?>
                                <?php if ($durasi_jam > 0): ?>
                                    <?= $durasi_jam ?> Jam
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Daftar Alat yang Diserahkan -->
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-900 uppercase mb-3 flex items-center gap-2">
                        <i class="fas fa-box"></i>
                        Daftar Alat yang Diserahkan
                    </h3>
                    <div class="border border-gray-300 rounded-lg overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 border-b border-gray-300">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 w-12">No</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Nama Alat</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Kategori</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700 w-24">Jumlah</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700 w-32">Kondisi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($detail_alat as $index => $alat): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-900 font-medium"><?= $index + 1 ?></td>
                                    <td class="px-4 py-3 text-gray-900 font-semibold"><?= esc($alat['nama_alat']) ?></td>
                                    <td class="px-4 py-3 text-gray-700"><?= esc($alat['nama_kategori']) ?></td>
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
                                    <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-900">
                                        Total Alat:
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center gap-1
                                                    bg-pink-600 text-white
                                                    px-3 py-1
                                                    rounded-full
                                                    text-xs font-semibold
                                                    whitespace-nowrap">
                                            <?= count($detail_alat) ?> Jenis
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                

                <!-- Tanda Tangan -->
                <div class="grid grid-cols-2 gap-8 mt-8 pt-6 border-t-2 border-gray-200">
                    <div class="text-center">
                        <p class="text-sm font-semibold text-gray-700 mb-1">Yang Menerima</p>
                        <p class="text-xs text-gray-500 mb-16">(Peminjam)</p>
                        <div class="border-t-2 border-gray-400 pt-2 inline-block min-w-[220px]">
                            <p class="font-bold text-gray-900"><?= esc($peminjaman['name']) ?></p>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Tanggal: <?= date('d/m/Y') ?></p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm font-semibold text-gray-700 mb-1">Yang Menyerahkan</p>
                        <p class="text-xs text-gray-500 mb-16">(Petugas Laboratorium)</p>
                        <div class="border-t-2 border-gray-400 pt-2 inline-block min-w-[220px]">
                            <p class="font-bold text-gray-900"><?= esc($petugas) ?></p>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Tanggal: <?= date('d/m/Y') ?></p>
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

        <!-- Informasi Tambahan (Tidak ikut cetak jika dikecilkan) -->
        <div class="no-print mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-blue-600 text-xl mt-1"></i>
                <div class="flex-1">
                    <h3 class="font-semibold text-blue-900 mb-2">Informasi</h3>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Dokumen ini otomatis dibuat setelah status peminjaman diubah menjadi "Dipinjam"</li>
                        <li>• Simpan atau cetak dokumen ini sebagai bukti serah terima resmi</li>
                        <li>• Untuk kelengkapan administrasi, pastikan peminjam telah menerima salinan dokumen ini</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto print dialog saat halaman dimuat (optional)
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 500);
        // };
    </script>
</body>
</html>