<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use Dompdf\Dompdf;
use App\Models\DetailPeminjamanModel;

class Laporan extends BaseController
{
    protected $detailPeminjamanModel;

    public function __construct()
    {
        $this->detailPeminjamanModel = new DetailPeminjamanModel();
    }

    /* =========================
     * HALAMAN LAPORAN
     * ========================= */
    public function index()
    {
        $filter = $this->request->getGet();
        $data_laporan = $this->buildQuery($filter);

        // =====================
        // STATISTIK
        // =====================
        $stat_peminjaman  = count($data_laporan);
        $stat_tepat_waktu = 0;
        $stat_terlambat   = 0;
        $stat_total_denda = 0;

        foreach ($data_laporan as $row) {
            if (!empty($row['terlambat_jam']) && $row['terlambat_jam'] > 0) {
                $stat_terlambat++;
                $stat_total_denda += $row['total_denda'] ?? 0;
            } else {
                $stat_tepat_waktu++;
            }
        }

        return view('petugas/laporan', [
            'data_laporan'     => $data_laporan,
            'filter'           => $filter,
            'stat_peminjaman'  => $stat_peminjaman,
            'stat_tepat_waktu' => $stat_tepat_waktu,
            'stat_terlambat'   => $stat_terlambat,
            'stat_total_denda' => $stat_total_denda
        ]);
    }

    /* =========================
     * EXPORT PDF
     * ========================= */
    public function exportPDF()
    {
        $filter = $this->request->getGet();
        $data_laporan = $this->buildQuery($filter);

        $html = view('petugas/laporan/pdf_peminjaman', [
            'data_laporan' => $data_laporan
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_peminjaman.pdf', ['Attachment' => false]);
    }

    /* =========================
     * EXPORT EXCEL
     * ========================= */
    public function exportExcel()
    {
        $filter = $this->request->getGet();
        $data_laporan = $this->buildQuery($filter);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="laporan_peminjaman.csv"');

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            'Nama Peminjam',
            'Detail Alat',
            'Waktu Mulai',
            'Waktu Selesai',
            'Status',
            'Terlambat (Jam)',
            'Total Denda'
        ]);

        foreach ($data_laporan as $row) {
            $alatText = [];
            foreach ($row['detail_alat'] as $alat) {
                $alatText[] = $alat['nama_alat'] . ' (' . $alat['jumlah'] . ')';
            }

            fputcsv($output, [
                $row['nama_peminjam'],
                implode(', ', $alatText),
                $row['waktu_mulai'],
                $row['waktu_selesai'],
                ucfirst($row['status']),
                $row['terlambat_jam'] ?? 0,
                $row['total_denda'] ?? 0
            ]);
        }

        fclose($output);
        exit;
    }

    /* =========================
     * QUERY UTAMA (FINAL)
     * ========================= */
    private function buildQuery(array $filter): array
    {
        $db = \Config\Database::connect();

        $builder = $db->table('peminjaman');
        $builder->select('
            peminjaman.id_peminjaman AS id,
            peminjaman.waktu_mulai,
            peminjaman.waktu_selesai,
            peminjaman.status,
            users.name AS nama_peminjam,
            pengembalian.waktu_kembali,
            pengembalian.terlambat_jam,
            pengembalian.total_denda
        ')
        ->join('users', 'users.id_user = peminjaman.id_user')
        ->join('pengembalian', 'pengembalian.id_peminjaman = peminjaman.id_peminjaman', 'left');

        // =====================
        // FILTER
        // =====================
        if (!empty($filter['tanggal_mulai'])) {
            $builder->where('DATE(peminjaman.waktu_mulai) >=', $filter['tanggal_mulai']);
        }

        if (!empty($filter['tanggal_selesai'])) {
            $builder->where('DATE(peminjaman.waktu_selesai) <=', $filter['tanggal_selesai']);
        }

        if (!empty($filter['status'])) {
            $builder->where('LOWER(peminjaman.status)', strtolower($filter['status']));
        }

        if (!empty($filter['nama_peminjam'])) {
            $builder->like('users.name', $filter['nama_peminjam']);
        }

        if (!empty($filter['status_pengembalian'])) {
            if ($filter['status_pengembalian'] === 'Terlambat') {
                $builder->where('pengembalian.terlambat_jam >', 0);
            } else {
                $builder->groupStart()
                    ->where('pengembalian.terlambat_jam', 0)
                    ->orWhere('pengembalian.terlambat_jam IS NULL')
                ->groupEnd();
            }
        }

        $builder->orderBy('peminjaman.created_at', 'DESC');
        $laporan = $builder->get()->getResultArray();

        // =====================
        // DETAIL ALAT (MULTI)
        // =====================
        foreach ($laporan as &$row) {
            $row['detail_alat'] = $this->detailPeminjamanModel
                ->select('alat.nama_alat, detail_peminjaman.jumlah')
                ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
                ->where('detail_peminjaman.id_peminjaman', $row['id'])
                ->findAll();
        }

        return $laporan;
    }
}
