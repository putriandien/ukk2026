<?php

namespace App\Controllers\Admin;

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
       HALAMAN UTAMA
    ========================== */
    public function index()
    {
        $denda = $this->dendaModel->first();

        // =========================
        // LIST PENGEMBALIAN
        // =========================
        $pengembalian = $this->pengembalianModel
            ->select('pengembalian.*, users.name AS nama_peminjam,
                      peminjaman.waktu_mulai, peminjaman.waktu_selesai,
                      pengembalian.waktu_kembali')
            ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->orderBy('pengembalian.id_pengembalian', 'DESC')
            ->findAll();

        foreach ($pengembalian as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel
                ->getDetailWithAlat($item['id_peminjaman']);
        }
        // =========================
        // PEMINJAMAN AKTIF
        // =========================
        $peminjamanAktif = $this->peminjamanModel
            ->select('peminjaman.*, users.name AS nama_peminjam')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->where('peminjaman.status', 'dipinjam')
            ->findAll();

        foreach ($peminjamanAktif as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel
                ->getDetailWithAlat($item['id_peminjaman']);
        }

        return view('admin/pengembalian', [
            'pengembalian_list'  => $pengembalian,
            'peminjaman_aktif'   => $peminjamanAktif,
            'total_pengembalian' => $this->pengembalianModel->countAll(),
            'tepat_waktu'        => $this->pengembalianModel->where('terlambat_jam', 0)->countAllResults(),
            'terlambat'          => $this->pengembalianModel->where('terlambat_jam >', 0)->countAllResults(),
            'total_denda'        => $this->pengembalianModel->selectSum('total_denda')->first()['total_denda'] ?? 0,
            'denda_per_jam'      => $denda['denda_per_jam'] ?? 2000
        ]);
    }

    /* =========================
       SIMPAN PENGEMBALIAN
    ========================== */
    public function store()
    {
        $idPeminjaman = $this->request->getPost('id_peminjaman');
        $peminjaman   = $this->peminjamanModel->find($idPeminjaman);

        if (!$peminjaman) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Peminjaman tidak ditemukan'
            ]);
        }

        $user = $this->userModel->find($peminjaman['id_user']);
        $namaAlatText = $this->getNamaAlatText($idPeminjaman);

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

        // 3️⃣ KEMBALIKAN STOK ALAT (INI YANG KURANG)
        $detailAlat = $this->detailPeminjamanModel
            ->getDetailWithAlat($idPeminjaman);

        foreach ($detailAlat as $item) {
            $this->alatModel->update($item['id_alat'], [
                'stok_baik' => $item['stok_baik'] + $item['jumlah'],
                'status'    => 'tersedia'
            ]);
        }

        // 4️⃣ log aktivitas
        logAktivitas(
            'Create',
            "Pengembalian alat ({$namaAlatText}) oleh {$user['name']}"
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pengembalian berhasil disimpan'
        ]);
    }


    public function updatePengembalian($id)
    {
        $pengembalian = $this->pengembalianModel->find($id);

        if (!$pengembalian) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        $peminjaman = $this->peminjamanModel->find($pengembalian['id_peminjaman']);
        $user = $this->userModel->find($peminjaman['id_user']);
        $namaAlatText = $this->getNamaAlatText($pengembalian['id_peminjaman']);

        // Format waktu_kembali dari datetime-local ke datetime
        $waktuKembali = $this->request->getPost('waktu_kembali');
        if (strpos($waktuKembali, 'T') !== false) {
            $waktuKembali = str_replace('T', ' ', $waktuKembali) . ':00';
        }

        $this->pengembalianModel->update($id, [
            'waktu_kembali'   => $waktuKembali,
            'terlambat_jam'   => (int) $this->request->getPost('terlambat_jam'),
            'denda_terlambat' => (float) $this->request->getPost('denda_terlambat'),
            'denda_rusak'   => (float) $this->request->getPost('denda_rusak'),
            'total_denda'   => (float) $this->request->getPost('total_denda'),
            'keterangan'    => $this->request->getPost('keterangan') ?? '',
        ]);        

        logAktivitas(
            'Update',
            "Pengembalian diperbarui: ({$namaAlatText}) oleh '{$user['name']}'"
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Data pengembalian berhasil diperbarui'
        ]);
    }

    /* =========================
       DETAIL
    ========================== */
    public function detail($id)
    {
        $data = $this->pengembalianModel
            ->select('
                pengembalian.id_pengembalian,
                pengembalian.id_peminjaman,
                pengembalian.waktu_kembali,
                pengembalian.terlambat_jam,
                pengembalian.denda_terlambat,
                pengembalian.denda_rusak,
                pengembalian.total_denda,
                pengembalian.keterangan,
                users.name AS nama_peminjam,
                peminjaman.waktu_mulai,
                peminjaman.waktu_selesai
            ')
            ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->where('pengembalian.id_pengembalian', $id)
            ->first();

        if (!$data) {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }

        // 🔑 ambil detail alat
        $data['detail_alat'] = $this->detailPeminjamanModel
            ->getDetailWithAlat($data['id_peminjaman']);

        return $this->response->setJSON($data);
    }


    /* =========================
       HAPUS
    ========================== */
    public function delete($id)
    {
        $pengembalian = $this->pengembalianModel->find($id);
        if (!$pengembalian) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data pengembalian tidak ditemukan'
            ]);
        }

        $peminjaman = $this->peminjamanModel->find($pengembalian['id_peminjaman']);
        if (!$peminjaman) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ]);
        }

        $user = $this->userModel->find($peminjaman['id_user']);
        $namaAlat = $this->getNamaAlatText($pengembalian['id_peminjaman']);

        $this->pengembalianModel->delete($id);

        logAktivitas(
            'Delete',
            "Hapus pengembalian ({$namaAlat}) oleh {$user['name']}"
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Data pengembalian berhasil dihapus'
        ]);
    }
    
    /* =========================
       UPDATE DENDA
    ========================== */
    public function updateDenda()
    {
        $this->dendaModel->update(1, [
            'denda_per_jam' => $this->request->getPost('denda_per_jam')
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pengaturan denda berhasil diperbarui'
        ]);
    }
    /**
 * Ambil nama alat (bisa lebih dari satu) dalam bentuk teks
 * contoh: Kamera (2), Tripod (1)
 */
    private function getNamaAlatText($idPeminjaman)
    {
        $detail = $this->detailPeminjamanModel
            ->getDetailWithAlat($idPeminjaman);

        if (empty($detail)) {
            return '-';
        }

        $result = [];
        foreach ($detail as $item) {
            $result[] = $item['nama_alat'] . ' (' . $item['jumlah'] . ')';
        }

        return implode(', ', $result);
    }

}
