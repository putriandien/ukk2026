<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\PengembalianModel;
use App\Models\PeminjamanModel;
use App\Models\PengaturanDendaModel;
use App\Models\AlatModel;
use App\Models\UserModel;
use App\Models\DetailPeminjamanModel;

class Pengembalian extends BaseController
{
    protected $pengembalianModel;
    protected $peminjamanModel;
    protected $alatModel;
    protected $dendaModel;
    protected $userModel;
    protected $detailPeminjamanModel;
    
    public function __construct()
    {
        $this->pengembalianModel = new PengembalianModel();
        $this->peminjamanModel  = new PeminjamanModel();
        $this->alatModel        = new AlatModel();
        $this->dendaModel       = new PengaturanDendaModel();
        $this->userModel       = new UserModel();
        $this->detailPeminjamanModel = new DetailPeminjamanModel();
    }

    /* =========================
       INDEX
    ========================= */
    public function index()
    {
        $pengembalian = $this->pengembalianModel
            ->select('
                pengembalian.*,
                peminjaman.id_peminjaman,
                peminjaman.waktu_mulai,
                peminjaman.waktu_selesai,
                peminjaman.status,
                users.name AS nama_peminjam
            ')
            ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->orderBy('pengembalian.id_pengembalian', 'DESC')
            ->findAll();
            
        foreach ($pengembalian as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel
                ->select('detail_peminjaman.*, alat.nama_alat')
                ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
                ->where('detail_peminjaman.id_peminjaman', $item['id_peminjaman'])
                ->findAll();
        }
            
        // =========================
        // STATISTIK + OLAH DATA
        // =========================
        $total_pengembalian = count($pengembalian);
        $tepat_waktu = 0;
        $terlambat   = 0;
        $total_denda = 0;

        foreach ($pengembalian as &$row) {
            if ($row['terlambat_jam'] > 0) {
                $terlambat++;
                $row['row_class'] = 'bg-red-50 border-l-4 border-l-red-500';
            } else {
                $tepat_waktu++;
                $row['row_class'] = 'bg-white';
            }

            $total_denda += (int) ($row['total_denda'] ?? 0);
        }

        // ✅ AMBIL PEMINJAMAN YANG DISETUJUI
        $peminjaman_aktif = $this->peminjamanModel
            ->select('
                peminjaman.id_peminjaman,
                peminjaman.waktu_selesai,
                peminjaman.id_user,
            ')
            ->where('peminjaman.status', 'dipinjam')
            ->orderBy('peminjaman.waktu_mulai', 'DESC')
            ->findAll();

        // ✅ TAMBAHKAN NAMA PEMINJAM & ALAT MANUAL
        foreach ($peminjaman_aktif as &$item) {
            $user = $this->userModel->find($item['id_user']);
            $item['nama_peminjam'] = $user['name'] ?? 'Unknown';
        
            $item['detail_alat'] = $this->detailPeminjamanModel
                ->select('detail_peminjaman.*, alat.nama_alat')
                ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
                ->where('detail_peminjaman.id_peminjaman', $item['id_peminjaman'])
                ->findAll();
        }
        
        return view('petugas/pengembalian', [
            'daftar_pengembalian' => $pengembalian,
            'total_pengembalian' => $total_pengembalian,
            'tepat_waktu'        => $tepat_waktu,
            'terlambat'          => $terlambat,
            'total_denda'        => $total_denda,
            'peminjaman_aktif'   => $peminjaman_aktif,
        ]);
    }

    public function store()
    {
        $idPeminjaman = $this->request->getPost('id_peminjaman');

        $peminjaman = $this->peminjamanModel->find($idPeminjaman);
        if (!$peminjaman) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ]);
        }

        $user = $this->userModel->find($peminjaman['id_user']);

        // 1️⃣ simpan pengembalian
        $this->pengembalianModel->insert([
            'id_peminjaman'   => $idPeminjaman,
            'waktu_kembali'   => date('Y-m-d H:i:s'),
            'terlambat_jam'   => (int) $this->request->getPost('terlambat_jam'),
            'denda_terlambat' => (float) $this->request->getPost('denda_terlambat'),
            'denda_rusak'     => (float) $this->request->getPost('denda_rusak'),
            'total_denda'     => (float) $this->request->getPost('total_denda'),
            'keterangan'      => $this->request->getPost('keterangan') ?? '-',
        ]);

        // 2️⃣ update status peminjaman
        $this->peminjamanModel->update($idPeminjaman, [
            'status' => 'selesai'
        ]);

        // 3️⃣ KEMBALIKAN SEMUA ALAT (PENTING)
        $detailAlat = $this->detailPeminjamanModel
            ->getDetailWithAlat($idPeminjaman);

        foreach ($detailAlat as $item) {
            $alat = $this->alatModel->find($item['id_alat']);

            if ($alat) {
                $this->alatModel->update($item['id_alat'], [
                    'stok_baik' => $alat['stok_baik'] + $item['jumlah'],
                    'status'    => 'tersedia'
                ]);
            }
        }

        // 4️⃣ log aktivitas
        $namaAlatText = [];
        foreach ($detailAlat as $item) {
            $namaAlatText[] = $item['nama_alat'] . ' (' . $item['jumlah'] . ')';
        }

        logAktivitas(
            'Pengembalian',
            "Alat " . implode(', ', $namaAlatText) . " dikembalikan oleh '{$user['name']}'"
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pengembalian berhasil diproses'
        ]);
    }

    /* =========================
       CETAK PENGEMBALIAN
    ========================= */
    public function cetak($id_pengembalian)
    {
        // Ambil data pengembalian
        $pengembalian = $this->pengembalianModel
            ->select('
                pengembalian.*,
                peminjaman.id_peminjaman,
                peminjaman.waktu_mulai,
                peminjaman.waktu_selesai,
                peminjaman.id_user,
                users.name AS nama_peminjam
            ')
            ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->where('pengembalian.id_pengembalian', $id_pengembalian)
            ->first();

        if (!$pengembalian) {
            return redirect()->to('petugas/pengembalian')->with('error', 'Data pengembalian tidak ditemukan');
        }

        // Ambil detail alat
        $detail_alat = $this->detailPeminjamanModel
            ->select('
                detail_peminjaman.*,
                alat.nama_alat,
                kategori.nama_kategori
            ')
            ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
            ->join('kategori', 'kategori.id_kategori = alat.id_kategori', 'left')
            ->where('detail_peminjaman.id_peminjaman', $pengembalian['id_peminjaman'])
            ->findAll();

        // Nama petugas yang login
        $petugas = session()->get('name') ?? 'Admin';

        return view('petugas/cetak_pengembalian', [
            'pengembalian' => $pengembalian,
            'detail_alat'  => $detail_alat,
            'petugas'      => $petugas,
        ]);
    }
}