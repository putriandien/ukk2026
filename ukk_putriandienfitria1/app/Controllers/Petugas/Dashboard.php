<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;
use App\Models\DetailPeminjamanModel;

class Dashboard extends BaseController
{
    protected $peminjamanModel;
    protected $pengembalianModel;
    protected $detailPeminjamanModel;
    public function __construct()
    {
        $this->peminjamanModel   = new PeminjamanModel();
        $this->pengembalianModel = new PengembalianModel();
        $this->detailPeminjamanModel = new DetailPeminjamanModel();
    }

    public function index()
    {
        // Statistik ringkas
        $peminjaman_masuk      = $this->peminjamanModel->where('status', 'Menunggu')->countAllResults();
        $sedang_dipinjam       = $this->peminjamanModel->where('status', 'Dipinjam')->countAllResults();
        $pengembalian_terlambat= $this->pengembalianModel->where('terlambat_jam >', 0)->countAllResults();
        $total_denda           = $this->pengembalianModel->selectSum('total_denda')->first()['total_denda'] ?? 0;

        // Peminjaman terbaru (misal 5 terakhir)
        $peminjaman_terbaru = $this->peminjamanModel
            ->select('peminjaman.*, users.name AS nama_peminjam')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->orderBy('peminjaman.id_peminjaman', 'DESC')
            ->limit(5)
            ->findAll();
        foreach ($peminjaman_terbaru as &$p) {
            $p['detail_alat'] = $this->detailPeminjamanModel
                ->select('detail_peminjaman.jumlah, alat.nama_alat')
                ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
                ->where('detail_peminjaman.id_peminjaman', $p['id_peminjaman'])
                ->findAll();
        }
        // Data untuk grafik Chart.js
        // Peminjaman per bulan (contoh, sebaiknya diganti query real)
        $data_peminjaman_bulan = [
            'labels' => ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            'data'   => [12, 19, 15, 25, 22, 30, 28, 35, 32, 40, 38, 45], // dummy
        ];

        // Pengembalian tepat waktu vs terlambat
        $data_pengembalian = [
            'tepat_waktu' => $this->pengembalianModel->where('terlambat_jam', 0)->countAllResults(),
            'terlambat'   => $this->pengembalianModel->where('terlambat_jam >', 0)->countAllResults(),
        ];

        $data = [
            'peminjaman_masuk'      => $peminjaman_masuk,
            'sedang_dipinjam'       => $sedang_dipinjam,
            'pengembalian_terlambat'=> $pengembalian_terlambat,
            'total_denda'           => $total_denda,
            'peminjaman_terbaru'    => $peminjaman_terbaru,
            'data_peminjaman_bulan' => $data_peminjaman_bulan,
            'data_pengembalian'     => $data_pengembalian
        ];

        return view('petugas/dashboard', $data);
    }
}
