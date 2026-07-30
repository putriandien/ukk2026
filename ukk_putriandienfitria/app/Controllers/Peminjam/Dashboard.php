<?php

namespace App\Controllers\Peminjam;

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
        $userId   = session()->get('id_user');
        $userName = session()->get('name');

        /* ===============================
         * 1️⃣ STATISTIK
         * =============================== */

        // Peminjaman aktif (disetujui / dipinjam)
        $peminjaman_aktif = $this->peminjamanModel
            ->where('id_user', $userId)
            ->whereIn('status', ['Disetujui', 'Dipinjam'])
            ->countAllResults();

        // Harus dikembalikan hari ini
        $harus_dikembalikan = $this->peminjamanModel
            ->where('id_user', $userId)
            ->where('status', 'Dipinjam')
            ->where('DATE(waktu_selesai)', date('Y-m-d'))
            ->countAllResults();

        // Total denda (AMBIL DARI TABEL PENGEMBALIAN)
        $total_denda = $this->pengembalianModel
            ->selectSum('total_denda')
            ->join(
                'peminjaman',
                'peminjaman.id_peminjaman = pengembalian.id_peminjaman'
            )
            ->where('peminjaman.id_user', $userId)
            ->get()
            ->getRow()
            ->total_denda ?? 0;

        /* ===============================
         * 2️⃣ NOTIFIKASI
         * =============================== */

        // Reminder hari ini
        $notifikasi_hari_ini = $this->peminjamanModel
            ->where('id_user', $userId)
            ->where('status', 'Dipinjam')
            ->where('DATE(waktu_selesai)', date('Y-m-d'))
            ->orderBy('waktu_selesai', 'ASC')
            ->findAll();
        foreach ($notifikasi_hari_ini as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel
                ->getDetailWithAlat($item['id_peminjaman']);
        }
            

        // Status terbaru
        $status_baru = $this->peminjamanModel
            ->where('id_user', $userId)
            ->whereIn('status', ['Disetujui', 'Ditolak'])
            ->orderBy('id_peminjaman', 'DESC')
            ->limit(5)
            ->findAll();
        foreach ($status_baru as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel
                ->getDetailWithAlat($item['id_peminjaman']);
        }
            

        /* ===============================
         * 3️⃣ RIWAYAT PEMINJAMAN
         * =============================== */

        $peminjaman_saya = $this->peminjamanModel
            ->select('peminjaman.*, IFNULL(pengembalian.total_denda, 0) as total_denda')
            ->join(
                'pengembalian',
                'pengembalian.id_peminjaman = peminjaman.id_peminjaman',
                'left'
            )
            ->where('peminjaman.id_user', $userId)
            ->orderBy('peminjaman.waktu_mulai', 'DESC')
            ->limit(5)
            ->findAll();
        foreach ($peminjaman_saya as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel
                ->getDetailWithAlat($item['id_peminjaman']);
        }
            

        /* ===============================
         * DATA VIEW
         * =============================== */

        $data = [
            'user_name'           => $userName,
            'peminjaman_aktif'    => $peminjaman_aktif,
            'harus_dikembalikan'  => $harus_dikembalikan,
            'total_denda'         => $total_denda,
            'notifikasi_hari_ini' => $notifikasi_hari_ini,
            'status_baru'         => $status_baru,
            'peminjaman_saya'     => $peminjaman_saya,
        ];

        return view('peminjam/dashboard', $data);
    }
}
