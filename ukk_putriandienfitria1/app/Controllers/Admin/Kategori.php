<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\AlatModel;

class Kategori extends BaseController
{
    protected $kategoriModel;
    protected $alatModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
        $this->alatModel     = new AlatModel();
    }

    // ==========================
    // HALAMAN UTAMA
    // ==========================
    public function index()
    {
        $kategori = $this->kategoriModel->findAll();

        $kategoriTerpakai = 0;
        $kategoriKosong   = 0;

        foreach ($kategori as &$k) {
            $jumlah = $this->alatModel
                ->where('id_kategori', $k['id_kategori'])
                ->countAllResults();

            $k['jumlah_alat'] = $jumlah;

            if ($jumlah > 0) {
                $kategoriTerpakai++;
            } else {
                $kategoriKosong++;
            }
        }

        return view('admin/kategori', [
            'kategori_list'    => $kategori,
            'total_kategori'   => count($kategori),
            'kategori_terpakai'=> $kategoriTerpakai,
            'kategori_kosong'  => $kategoriKosong,
        ]);
    }

    // ==========================
    // DETAIL (EDIT MODAL)
    // ==========================
    public function detail($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return $this->response->setJSON([
                'error' => 'Kategori tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'kategori' => $kategori
        ]);
    }

    // ==========================
    // STORE
    // ==========================
    public function store()
    {
        $rules = [
            'nama_kategori' => 'required|is_unique[kategori.nama_kategori]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $this->kategoriModel->insert([
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        $nama_kategori = $this->request->getPost('$nama_kategori'); 
        logAktivitas('Create', "Menambahkan kategori: $nama_kategori");

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan'
        ]);
    }

    // ==========================
    // UPDATE
    // ==========================
    public function update($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ]);
        }

        $rules = [
            'nama_kategori' => "required|is_unique[kategori.nama_kategori,id_kategori,$id]"
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        $nama_kategori = $this->request->getPost('$nama_kategori'); 
        logAktivitas('Update', "Memperbarui kategori: $nama_kategori");

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui'
        ]);
    }

    // ==========================
    // DELETE
    // ==========================
    public function delete($id)
    {
        $jumlahAlat = $this->alatModel
            ->where('id_kategori', $id)
            ->countAllResults();

        if ($jumlahAlat > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kategori tidak dapat dihapus karena masih memiliki alat'
            ]);
        }

        $this->kategoriModel->delete($id);

        $nama_kategori = $this->request->getPost('$nama_kategori'); 
        logAktivitas('Delete', "Menghapus kategori: $nama_kategori");

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
