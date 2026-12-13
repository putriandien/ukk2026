<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\UserModel;
use App\Models\AlatModel;
use App\Models\DetailPeminjamanModel;

class Peminjaman extends BaseController
{
    protected $peminjamanModel;
    protected $userModel;
    protected $alatModel;
    protected $detailPeminjamanModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->userModel       = new UserModel();
        $this->alatModel       = new AlatModel();
        $this->detailPeminjamanModel = new DetailPeminjamanModel();
    }

    public function index()
    {
        $data['peminjaman_list'] = $this->peminjamanModel
            ->select('peminjaman.*, users.name AS nama_peminjam')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->orderBy('id_peminjaman', 'DESC')
            ->findAll();
        
        // Ambil detail alat untuk setiap peminjaman
        foreach ($data['peminjaman_list'] as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel->getDetailWithAlat($item['id_peminjaman']);
        }

        $data['total_peminjaman'] = $this->peminjamanModel->countAll();
        $data['sedang_dipinjam'] = $this->peminjamanModel
            ->where('status', 'dipinjam')
            ->countAllResults();
        $data['sudah_selesai'] = $this->peminjamanModel
            ->where('status', 'selesai')
            ->countAllResults();
        $data['user_list'] = $this->userModel
            ->where('role', 'peminjam')
            ->findAll();        
        $data['user_list'] = $this->userModel
            ->where('role', 'peminjam')
            ->findAll();
        $data['alat_list'] = $this->alatModel->findAll();

        return view('admin/peminjaman', $data);
    }

    public function detail($id)
    {
        $data = $this->peminjamanModel
            ->select('peminjaman.*, users.name AS nama_peminjam')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->where('id_peminjaman', $id)
            ->first();

        if (!$data) {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }

        // Ambil detail alat
        $data['detail_alat'] = $this->detailPeminjamanModel->getDetailWithAlat($id);

        return $this->response->setJSON(['peminjaman' => $data]);
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'id_user'       => 'required',
            'alat_data'     => 'required',
            'waktu_mulai'   => 'required',
            'waktu_selesai' => 'required',
            'status'        => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'errors' => $validation->getErrors()
            ]);
        }

        $user = $this->userModel->find($this->request->getPost('id_user'));

        if (!$user || $user['role'] !== 'peminjam') {
            return $this->response->setJSON([
                'error' => 'User yang dipilih bukan peminjam'
            ]);
        }

        // Parse alat data
        $alatData = $this->request->getPost('alat_data');
        if (is_string($alatData)) {
            $alatData = json_decode($alatData, true);
        }

        if (empty($alatData) || !is_array($alatData)) {
            return $this->response->setJSON([
                'error' => 'Minimal pilih 1 alat untuk dipinjam'
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Validasi setiap alat
            $detailAlat = [];
            $namaAlatList = [];
            
            foreach ($alatData as $item) {
                $idAlat = (int) ($item['id_alat'] ?? 0);
                $jumlah = (int) ($item['jumlah'] ?? 1);

                if ($idAlat <= 0 || $jumlah < 1) {
                    throw new \Exception("Data alat tidak valid");
                }

                $alat = $this->alatModel->find($idAlat);
                if (!$alat) {
                    throw new \Exception("Alat ID {$idAlat} tidak ditemukan");
                }

                $detailAlat[] = [
                    'id_alat' => $idAlat,
                    'jumlah' => $jumlah
                ];
                $namaAlatList[] = $alat['nama_alat'] . ' (' . $jumlah . ' unit)';
            }

            // Insert peminjaman
            $idPeminjaman = $this->peminjamanModel->insert([
                'id_user'       => $this->request->getPost('id_user'),
                'waktu_mulai'   => $this->request->getPost('waktu_mulai'),
                'waktu_selesai' => $this->request->getPost('waktu_selesai'),
                'status'        => $this->request->getPost('status'),
                'keterangan'    => $this->request->getPost('keterangan'),
            ]);

            // Insert detail alat
            foreach ($detailAlat as $detail) {
                $this->detailPeminjamanModel->insert([
                    'id_peminjaman' => $idPeminjaman,
                    'id_alat'       => $detail['id_alat'],
                    'jumlah'        => $detail['jumlah']
                ]);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Gagal menyimpan data peminjaman');
            }

            logAktivitas('Create', "Menambahkan peminjaman: " . implode(', ', $namaAlatList) . " dipinjam oleh '{$user['name']}'");
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Data peminjaman berhasil ditambahkan'
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'error' => $e->getMessage()
            ]);
        }
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();

        $rules = [
            'id_user'       => 'required',
            'alat_data'     => 'required',
            'waktu_mulai'   => 'required',
            'waktu_selesai' => 'required',
            'status'        => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'errors' => $validation->getErrors()
            ]);
        }

        $peminjamanLama = $this->peminjamanModel->find($id);
        if (!$peminjamanLama) {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }

        $statusLama = strtolower($peminjamanLama['status']);
        $statusBaru = strtolower($this->request->getPost('status'));

        $alatData = $this->request->getPost('alat_data');
        if (is_string($alatData)) {
            $alatData = json_decode($alatData, true);
        }

        if (empty($alatData)) {
            return $this->response->setJSON(['error' => 'Detail alat wajib']);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // ambil detail lama
            $detailLama = $this->detailPeminjamanModel
                ->where('id_peminjaman', $id)
                ->findAll();

            /* ===============================
            1. KELUAR DARI DIPINJAM → BALIKIN STOK
            =============================== */
            if ($statusLama === 'dipinjam' && $statusBaru !== 'dipinjam') {
                foreach ($detailLama as $detail) {
                    $alat = $this->alatModel->find($detail['id_alat']);
                    if ($alat) {
                        $this->alatModel->update($alat['id_alat'], [
                            'stok_baik' => $alat['stok_baik'] + $detail['jumlah']
                        ]);
                    }
                }
            }

            /* ===============================
            2. MASUK KE DIPINJAM → KURANGI STOK
            =============================== */
            if ($statusLama !== 'dipinjam' && $statusBaru === 'dipinjam') {
                foreach ($alatData as $item) {
                    $alat = $this->alatModel->find($item['id_alat']);
                    $jumlah = (int) $item['jumlah'];

                    if ($alat['stok_baik'] < $jumlah) {
                        throw new \Exception(
                            "Stok {$alat['nama_alat']} tidak cukup"
                        );
                    }

                    $this->alatModel->update($alat['id_alat'], [
                        'stok_baik' => $alat['stok_baik'] - $jumlah
                    ]);
                }
            }

            /* ===============================
            3. UPDATE DATA PEMINJAMAN
            =============================== */
            $this->peminjamanModel->update($id, [
                'id_user'       => $this->request->getPost('id_user'),
                'waktu_mulai'   => $this->request->getPost('waktu_mulai'),
                'waktu_selesai' => $this->request->getPost('waktu_selesai'),
                'status'        => $statusBaru,
                'keterangan'    => $this->request->getPost('keterangan'),
            ]);

            /* ===============================
            4. UPDATE DETAIL ALAT
            =============================== */
            $this->detailPeminjamanModel->deleteByPeminjaman($id);

            foreach ($alatData as $item) {
                $this->detailPeminjamanModel->insert([
                    'id_peminjaman' => $id,
                    'id_alat'       => $item['id_alat'],
                    'jumlah'        => $item['jumlah']
                ]);
            }

            $db->transComplete();

            if (!$db->transStatus()) {
                throw new \Exception('Gagal update peminjaman');
            }

            logAktivitas(
                'Update',
                "Status peminjaman #$id dari $statusLama ke $statusBaru"
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Peminjaman berhasil diperbarui'
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'error' => $e->getMessage()
            ]);
        }
    }


    public function delete($id)
    {
        $peminjaman = $this->peminjamanModel->find($id);
        if (!$peminjaman) {
            return $this->response->setJSON([
                'error' => 'Data peminjaman tidak ditemukan'
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Ambil detail alat
            $detailAlat = $this->detailPeminjamanModel->getDetailWithAlat($id);
            $namaAlatList = [];
            
            // Kembalikan stok jika status disetujui
            if ($peminjaman['status'] === 'Disetujui' || $peminjaman['status'] === 'disetujui') {
                foreach ($detailAlat as $detail) {
                    $alat = $this->alatModel->find($detail['id_alat']);
                    if ($alat) {
                        $this->alatModel->update($alat['id_alat'], [
                            'stok_baik' => $alat['stok_baik'] + $detail['jumlah']
                        ]);
                    }
                    $namaAlatList[] = $detail['nama_alat'] . ' (' . $detail['jumlah'] . ' unit)';
                }
            } else {
                foreach ($detailAlat as $detail) {
                    $namaAlatList[] = $detail['nama_alat'] . ' (' . $detail['jumlah'] . ' unit)';
                }
            }

            // Hapus detail (akan otomatis terhapus karena CASCADE, tapi kita hapus manual juga)
            $this->detailPeminjamanModel->deleteByPeminjaman($id);
            
            // Hapus peminjaman
            $this->peminjamanModel->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Gagal menghapus data peminjaman');
            }

            $user = $this->userModel->find($peminjaman['id_user']);
            logAktivitas('Delete', "Menghapus peminjaman: " . implode(', ', $namaAlatList) . " yang dipinjam oleh '{$user['name']}'");
        
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Data peminjaman berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'error' => $e->getMessage()
            ]);
        }
    }
}
