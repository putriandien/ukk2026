<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }
        th {
            background: #eee;
            text-align: center;
        }
        h3 {
            text-align: center;
            margin-bottom: 10px;
        }
        .alat-list {
            margin: 0;
            padding-left: 15px;
        }
    </style>
</head>
<body>

<h3>LAPORAN PEMINJAMAN ALAT</h3>

<table>
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="14%">Peminjam</th>
            <th width="22%">Alat</th>
            <th width="10%">Mulai</th>
            <th width="10%">Selesai</th>
            <th width="10%">Status</th>
            <th width="10%">Kembali</th>
            <th width="10%">Denda</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data_laporan as $i => $row): ?>
        <tr>
            <td align="center"><?= $i + 1 ?></td>

            <td><?= esc($row['nama_peminjam']) ?></td>

            <!-- ✅ MULTI ALAT -->
            <td>
                <?php if (!empty($row['detail_alat'])): ?>
                    <ul class="alat-list">
                        <?php foreach ($row['detail_alat'] as $alat): ?>
                            <li>
                                <?= esc($alat['nama_alat']) ?>
                                (<?= $alat['jumlah'] ?> unit)
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php else: ?>
                    -
                <?php endif ?>
            </td>

            <td align="center">
                <?= date('d/m/Y', strtotime($row['waktu_mulai'])) ?>
            </td>

            <td align="center">
                <?= date('d/m/Y', strtotime($row['waktu_selesai'])) ?>
            </td>

            <td align="center">
                <?= ucfirst($row['status']) ?>
            </td>

            <td align="center">
                <?= $row['waktu_kembali']
                    ? date('d/m/Y', strtotime($row['waktu_kembali']))
                    : '-' ?>
            </td>

            <td align="right">
                Rp <?= number_format($row['total_denda'] ?? 0, 0, ',', '.') ?>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>

</body>
</html>
