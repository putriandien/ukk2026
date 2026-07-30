<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\AlatModel;
use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;
use App\Models\LogAktivitasModel;
use App\Models\DetailPeminjamanModel;   

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $alatModel = new AlatModel();
        $peminjamanModel = new PeminjamanModel();
        $pengembalianModel = new PengembalianModel();
        $log_aktivitas = new LogAktivitasModel();
        $detailPeminjamanModel = new DetailPeminjamanModel();  

        $total_user = $userModel->where('role', 'peminjam')->countAllResults();
        $total_alat = $alatModel->where('status', 'tersedia')->countAllResults();
        $total_peminjaman = $peminjamanModel->where('status', 'dipinjam')->countAllResults();
        $today = date('Y-m-d');
        $pengembalian_hari_ini = $pengembalianModel->where('waktu_kembali', $today)->countAllResults();

        $peminjaman_aktif = $peminjamanModel
            ->select('
                peminjaman.id_peminjaman,
                users.name AS nama_peminjam,
                peminjaman.waktu_mulai AS tanggal_pinjam,
                peminjaman.waktu_selesai AS tanggal_kembali,
                peminjaman.status
            ')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->where('peminjaman.status', 'dipinjam')
            ->findAll();
        
        foreach ($peminjaman_aktif as &$item) {
            $item['detail_alat'] = $detailPeminjamanModel
                ->select('alat.nama_alat, detail_peminjaman.jumlah')
                ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
                ->where('detail_peminjaman.id_peminjaman', $item['id_peminjaman'])
                ->findAll();
        }
        
        $db = \Config\Database::connect();

        $log_aktivitas = $db->table('log_aktivitas')
            ->select('log_aktivitas.*, users.name AS nama_user')
            ->join('users', 'users.id_user = log_aktivitas.id_user', 'left')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        
        $data = [
            'total_user' => $total_user,
            'total_alat' => $total_alat,
            'total_peminjaman' => $total_peminjaman,
            'pengembalian_hari_ini' => $pengembalian_hari_ini,
            'peminjaman_aktif' => $peminjaman_aktif,
            'log_aktivitas' => $log_aktivitas
        ];

        return view('admin/dashboard', $data);
    }
}
