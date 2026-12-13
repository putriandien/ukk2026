<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\AlatModel;

class Alat extends BaseController
{
    protected $alatModel;

    public function __construct()
    {
        $this->alatModel = new AlatModel();
    }

    public function index()
    {
        // Ambil filter dari GET
        $search   = $this->request->getGet('search');
        $kategori = $this->request->getGet('kategori');
        $status   = $this->request->getGet('status');

        // Query dasar
        $builder = $this->alatModel
            ->select('alat.*, kategori.nama_kategori AS kategori')
            ->join('kategori', 'kategori.id_kategori = alat.id_kategori', 'left');

        // Search nama alat
        if (!empty($search)) {
            $builder->like('alat.nama_alat', $search);
        }

        // Filter kategori
        if (!empty($kategori)) {
            $builder->where('kategori.nama_kategori', $kategori);
        }

        // Filter status
        if (!empty($status)) {
            $builder->where('alat.status', $status);
        }

        // Pagination
        $alat_list = $builder->paginate(10);
        $pager = $this->alatModel->pager;

        // Statistik ringkasan
        $total_tersedia = $this->alatModel
            ->where('status', 'Tersedia')
            ->countAllResults();

        $total_dipinjam = $this->alatModel
            ->where('status', 'Dipinjam')
            ->countAllResults();

        $total_rusak = $this->alatModel
            ->where('status', 'Rusak')
            ->countAllResults();

        // List kategori (buat dropdown filter)
        $kategori_list = $this->alatModel
            ->select('kategori.nama_kategori')
            ->join('kategori', 'kategori.id_kategori = alat.id_kategori', 'left')
            ->groupBy('kategori.nama_kategori')
            ->findAll();

        $kategori_list = array_column($kategori_list, 'nama_kategori');

        return view('peminjam/alat', [
            'alat_list'       => $alat_list,
            'pager'           => $pager,
            'search'          => $search,
            'kategori'        => $kategori,
            'status'          => $status,
            'kategori_list'   => $kategori_list,
            'total_tersedia'  => $total_tersedia,
            'total_dipinjam'  => $total_dipinjam,
            'total_rusak'     => $total_rusak
        ]);
    }
}
