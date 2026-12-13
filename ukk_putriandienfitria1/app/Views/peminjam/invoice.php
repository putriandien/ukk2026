<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Peminjaman #<?= esc($peminjaman['id_peminjaman']) ?></title>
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
        
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <!-- Tombol Aksi (Tidak ikut cetak) -->
        <div class="no-print mb-4 flex justify-between items-center">
            <a href="<?= base_url('peminjam/peminjaman/create') ?>" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <button onclick="window.print()" 
                    class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-print mr-2"></i>Cetak Invoice
            </button>
        </div>

        <!-- Invoice Container -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <!-- Header dengan Border Atas -->
            <div class="h-2 bg-gradient-to-r from-purple-500 via-purple-600 to-purple-700"></div>

            <div class="px-8 pt-8 pb-6 border-b-2 border-gray-300">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 mb-1">Sistem Peminjaman Peralatan</h1>
                        <p class="text-sm text-gray-600">SMK Negeri 1 Jenangan</p>
                        <p class="text-xs text-gray-500 mt-1">
                            Jl. Niken Gandini No.98, Kelurahan Setono, Kecamatan Jenangan, Kabupaten Ponorogo, Jawa Timur<br>
                            Telp: (021) 1234-5678 | Email: lab@university.ac.id
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="bg-purple-50 border-2 border-purple-200 px-4 py-2 rounded-lg">
                            <p class="text-xs text-gray-600 font-medium">No. Invoice</p>
                            <p class="text-xl font-bold text-purple-600">INV<?= str_pad($peminjaman['id_peminjaman'], 5, '0', STR_PAD_LEFT)?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Peminjaman -->
            <div class="p-8">
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <!-- Data Peminjam -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Data Peminjam</h3>
                        <div class="space-y-2">
                            <p class="flex items-start">
                                <i class="fas fa-user text-purple-600 mr-3 mt-1"></i>
                                <span>
                                    <span class="text-gray-600 text-sm">Nama:</span><br>
                                    <span class="font-semibold text-gray-900"><?= esc($peminjaman['nama']) ?></span>
                                </span>
                            </p>
                            <p class="flex items-start">
                                <i class="fas fa-envelope text-purple-600 mr-3 mt-1"></i>
                                <span>
                                    <span class="text-gray-600 text-sm">Email:</span><br>
                                    <span class="font-semibold text-gray-900"><?= esc($peminjaman['email']) ?></span>
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Info Waktu -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Informasi Waktu</h3>
                        <div class="space-y-2">
                            <p class="flex items-start">
                                <i class="fas fa-calendar-alt text-purple-600 mr-3 mt-1"></i>
                                <span>
                                    <span class="text-gray-600 text-sm">Tanggal Pengajuan:</span><br>
                                    <span class="font-semibold text-gray-900">
                                        <?= (new DateTime($peminjaman['created_at'], new DateTimeZone('UTC')))
                                            ->setTimezone(new DateTimeZone('Asia/Jakarta'))
                                            ->format('d F Y, H:i') ?> WIB
                                    </span>
                                </span>
                            </p>
                            <p class="flex items-start">
                                <i class="fas fa-info-circle text-purple-600 mr-3 mt-1"></i>
                                <span>
                                    <span class="text-gray-600 text-sm">Status:</span><br>
                                    <?php
                                    $statusColor = '';
                                    switch($peminjaman['status']) {
                                        case 'disetujui':
                                            $statusColor = 'bg-emerald-100 text-emerald-800';
                                            break;
                                        case 'dipinjam':
                                            $statusColor = 'bg-blue-100 text-blue-800';
                                            break;
                                        case 'Selesai':
                                            $statusColor = 'bg-gray-100 text-gray-800';
                                            break;
                                        default:
                                            $statusColor = 'bg-yellow-100 text-yellow-800';
                                    }
                                    ?>
                                    <span class="<?= $statusColor ?> px-3 py-1 rounded-full text-sm font-semibold">
                                        <?= esc($peminjaman['status']) ?>
                                    </span>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Periode Peminjaman -->
                <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200 rounded-lg p-6 mb-8">
                    <h3 class="text-sm font-semibold text-purple-800 uppercase mb-4">Periode Peminjaman</h3>
                    <div class="grid grid-cols-3 gap-6">
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Waktu Mulai</p>
                            <p class="font-bold text-gray-900 text-lg">
                                <i class="far fa-calendar text-purple-600 mr-2"></i>
                                <?= date('d/m/Y', strtotime($peminjaman['waktu_mulai'])) ?>
                            </p>
                            <p class="text-gray-700 font-semibold">
                                <i class="far fa-clock text-purple-600 mr-2"></i>
                                <?= date('H:i', strtotime($peminjaman['waktu_mulai'])) ?> WIB
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Waktu Selesai</p>
                            <p class="font-bold text-gray-900 text-lg">
                                <i class="far fa-calendar-check text-purple-600 mr-2"></i>
                                <?= date('d/m/Y', strtotime($peminjaman['waktu_selesai'])) ?>
                            </p>
                            <p class="text-gray-700 font-semibold">
                                <i class="far fa-clock text-purple-600 mr-2"></i>
                                <?= date('H:i', strtotime($peminjaman['waktu_selesai'])) ?> WIB
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Durasi</p>
                            <p class="font-bold text-indigo-600 text-2xl">
                                <i class="fas fa-hourglass-half mr-2"></i>
                                <?php if ($durasi_hari > 0): ?>
                                    <?= $durasi_hari ?> Hari
                                <?php endif; ?>
                                <?php if ($durasi_jam > 0): ?>
                                    <?= $durasi_jam ?> Jam
                                <?php endif; ?>
                                <?php if ($durasi_hari == 0 && $durasi_jam == 0): ?>
                                    < 1 Jam
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Daftar Alat -->
                <div class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-4">Daftar Alat yang Dipinjam</h3>
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Alat</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($detail_alat as $index => $alat): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-gray-900"><?= $index + 1 ?></td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <i class="fas fa-toolbox text-purple-600 mr-3"></i>
                                            <span class="font-semibold text-gray-900"><?= esc($alat['nama_alat']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-700"><?= esc($alat['nama_kategori']) ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            <?= esc($alat['jumlah']) ?> Unit
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="bg-purple-50">
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-900">Total Alat:</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="bg-purple-600 text-white px-4 py-2 rounded-full font-bold">
                                            <?= count($detail_alat) ?> Jenis Alat
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Keterangan -->
                <?php if (!empty($peminjaman['keterangan'])): ?>
                <div class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Keterangan</h3>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="text-gray-700"><?= nl2br(esc($peminjaman['keterangan'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Catatan -->
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-8">
                    <h3 class="font-semibold text-amber-800 mb-2 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Catatan Penting
                    </h3>
                    <ul class="text-sm text-amber-900 space-y-1 ml-6">
                        <li class="list-disc">Pastikan mengambil alat sesuai waktu yang telah ditentukan</li>
                        <li class="list-disc">Kembalikan alat dalam kondisi baik dan tepat waktu</li>
                        <li class="list-disc">Keterlambatan pengembalian akan dikenakan sanksi</li>
                        <li class="list-disc">Kerusakan alat menjadi tanggung jawab peminjam</li>
                    </ul>
                </div>

                <!-- Footer -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="grid grid-cols-2 gap-8">
                        <div class="text-center">
                            <p class="text-gray-600 text-sm mb-12">Peminjam</p>
                            <div class="border-t border-gray-300 pt-2 inline-block min-w-[200px]">
                                <p class="font-semibold text-gray-900"><?= esc($peminjaman['nama']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timestamp -->
                <div class="text-center mt-8 pt-6 border-t border-gray-200">
                    <p class="text-xs text-gray-500">
                        Dokumen ini dicetak pada <?= date('d F Y, H:i:s') ?> WIB
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        Invoice ini sah dan diproses oleh sistem
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>