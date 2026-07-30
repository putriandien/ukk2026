<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AlatModel;
use App\Models\KategoriModel;

class Alat extends BaseController
{
    protected $alatModel;
    protected $kategoriModel;


    public function __construct()
    {
        $this->alatModel = new AlatModel();
        $this->kategoriModel = new KategoriModel();
    }

    // =====================
    // HALAMAN UTAMA
    // =====================
    public function index()
    {
        $alat = $this->alatModel
            ->select('alat.*, kategori.nama_kategori AS kategori')
            ->join('kategori', 'kategori.id_kategori = alat.id_kategori', 'left')
            ->findAll();

        $data = [
            'alat_list'      => $alat,
            'total_alat'     => count($alat),
            'alat_tersedia'  => $this->alatModel->where('status', 'tersedia')->countAllResults(),
            'alat_dipinjam'  => $this->alatModel->where('status', 'dipinjam')->countAllResults(),
            'alat_rusak'     => $this->alatModel->where('stok_rusak >', 0)->countAllResults(),
            'kategori_list'  => $this->kategoriModel->findAll(),
        ];

        return view('admin/alat', $data);
    }

    // =====================
    // DETAIL
    // =====================
    public function detail($id)
    {
        $alat = $this->alatModel
            ->select('alat.*, kategori.nama_kategori AS kategori')
            ->join('kategori', 'kategori.id_kategori = alat.id_kategori', 'left')
            ->find($id);

        if (!$alat) {
            return $this->response->setJSON(['error' => 'Alat tidak ditemukan']);
        }

        return $this->response->setJSON(['alat' => $alat]);
    }

    // =====================
    // STORE
    // =====================
    public function store()
    {
        $rules = [
            'nama_alat'  => 'required|min_length[3]',
            'kategori'   => 'required|integer',
            'status'     => 'required|in_list[tersedia,dipinjam,tidak tersedia]',
            'stok_baik'  => 'required|integer|greater_than_equal_to[0]',
            'stok_rusak' => 'required|integer|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        // Validasi kategori exists
        $idKategori = (int) $this->request->getPost('kategori');
        $kategori = $this->kategoriModel->find($idKategori);
        
        if (!$kategori) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ]);
        }

        try {
            $result = $this->alatModel->insert([
                'nama_alat'   => $this->request->getPost('nama_alat'),
                'id_kategori' => $idKategori,
                'status'      => $this->request->getPost('status'),
                'stok_baik'   => (int) $this->request->getPost('stok_baik'),
                'stok_rusak'  => (int) $this->request->getPost('stok_rusak'),
            ]);

            if (!$result) {
                $errors = $this->alatModel->errors();
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menyimpan data alat',
                    'errors'  => $errors
                ]);
            }

            $nama_alat = $this->request->getPost('nama_alat');
            logAktivitas('Create', "Menambahkan alat baru: $nama_alat");

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Alat berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error insert alat: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ]);
        }
    }

    // =====================
    // UPDATE
    // =====================
    public function update($id)
    {
        $alat = $this->alatModel->find($id);
        if (!$alat) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Alat tidak ditemukan'
            ]);
        }

        $rules = [
            'nama_alat'  => 'required|min_length[3]',
            'kategori'   => 'required|integer',
            'status'     => 'required|in_list[tersedia,dipinjam,tidak tersedia]',
            'stok_baik'  => 'required|integer|greater_than_equal_to[0]',
            'stok_rusak' => 'required|integer|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        // Validasi kategori exists
        $idKategori = (int) $this->request->getPost('kategori');
        $kategori = $this->kategoriModel->find($idKategori);
        
        if (!$kategori) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ]);
        }

        try {
            $result = $this->alatModel->update($id, [
                'nama_alat'   => $this->request->getPost('nama_alat'),
                'id_kategori' => $idKategori,
                'status'      => $this->request->getPost('status'),
                'stok_baik'   => (int) $this->request->getPost('stok_baik'),
                'stok_rusak'  => (int) $this->request->getPost('stok_rusak'),
                'deskripsi'   => $this->request->getPost('deskripsi') ?? '',
            ]);

            if (!$result) {
                $errors = $this->alatModel->errors();
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal memperbarui data alat',
                    'errors'  => $errors
                ]);
            }

            $nama_alat = $this->request->getPost('nama_alat');
            logAktivitas('Update', "Memperbarui alat: $nama_alat");
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Alat berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error update alat: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()
            ]);
        }
    }

    // =====================
    // TOGGLE STATUS
    // =====================
    public function toggleStatus($id)
    {
        $alat = $this->alatModel->find($id);

        if (!$alat) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Alat tidak ditemukan'
            ]);
        }

        $data = $this->request->getJSON();
        $this->alatModel->update($id, [
            'status' => $data->status
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Status alat berhasil diubah'
        ]);
    }

    public function delete($id)
    {
        // ambil data alat sebelum soft delete
        $alat = $this->alatModel->find($id);

        if (!$alat) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Alat tidak ditemukan'
            ]);
        }

        // ambil nama alat sebelum dihapus
        $nama_alat = $alat['nama_alat'];

        // lakukan soft delete
        $this->alatModel->delete($id);

        // log aktivitas dengan nama alat
        logAktivitas('Delete', "Menghapus alat: $nama_alat");

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Alat berhasil dihapus (soft delete)'
        ]);
    }

}
