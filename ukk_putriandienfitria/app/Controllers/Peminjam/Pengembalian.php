<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\AlatModel;
use App\Models\PengembalianModel;
use App\Models\DetailPeminjamanModel;



class Pengembalian extends BaseController
{
    protected $peminjamanModel;
    protected $alatModel;
    protected $pengembalianModel;
    protected $detailPeminjamanModel;
    
    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->alatModel = new AlatModel();
        $this->pengembalianModel = new PengembalianModel;
        $this->detailPeminjamanModel = new DetailPeminjamanModel();
    }
    
    /**
     * Halaman Pengembalian Peminjam
     * Menampilkan daftar alat yang sedang dipinjam oleh user
     */
    public function index()
    {
        // Pastikan user sudah login sebagai peminjam
        if (session()->get('role') != 'peminjam') {
            return redirect()->to('/login');
        }
        
        $userId = session()->get('id_user');
        
        // Alat yang masih aktif / disetujui
        $data['peminjaman_aktif'] = $this->peminjamanModel
            ->where('id_user', $userId)
            ->where('status', 'dipinjam')
            ->orderBy('waktu_selesai', 'ASC')
            ->findAll();

        foreach ($data['peminjaman_aktif'] as &$p) {
            $p['detail_alat'] = $this->detailPeminjamanModel
                ->select('detail_peminjaman.*, alat.nama_alat, kategori.nama_kategori')
                ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
                ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                ->where('detail_peminjaman.id_peminjaman', $p['id_peminjaman'])
                ->findAll();
        }
        // Alat yang sudah selesai
        $data['peminjaman_selesai'] = $this->peminjamanModel
            ->select('peminjaman.*, pengembalian.total_denda, pengembalian.waktu_kembali')
            ->join('pengembalian', 'pengembalian.id_peminjaman = peminjaman.id_peminjaman', 'left')
            ->where('peminjaman.id_user', $userId)
            ->where('peminjaman.status', 'Selesai')
            ->orderBy('peminjaman.waktu_selesai', 'DESC')
            ->findAll();

        foreach ($data['peminjaman_selesai'] as &$p) {
            $p['detail_alat'] = $this->detailPeminjamanModel
                ->select('detail_peminjaman.*, alat.nama_alat, kategori.nama_kategori')
                ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
                ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                ->where('detail_peminjaman.id_peminjaman', $p['id_peminjaman'])
                ->findAll();
        }

        // Hitung statistik
        $data['total_dipinjam'] = count($data['peminjaman_aktif']);
        $data['hampir_terlambat'] = $this->getHampirTerlambat($userId);
        $data['total_denda'] = $this->getTotalDenda($userId);
        
        return view('peminjam/pengembalian', $data);
    }
    
    /**
     * Detail pengembalian
     */
    public function detail($id)
    {
        if (session()->get('role') !== 'peminjam') {
            return redirect()->to('/login');
        }

        $userId = session()->get('id_user');

        // Ambil data peminjaman
        $peminjaman = $this->peminjamanModel
            ->where('id_peminjaman', $id)
            ->where('id_user', $userId)
            ->first();

        if (!$peminjaman) {
            return redirect()->to('peminjam/pengembalian')
                ->with('error', 'Data peminjaman tidak ditemukan');
        }

        // Ambil detail alat
        $peminjaman['detail_alat'] = $this->detailPeminjamanModel
            ->select('detail_peminjaman.*, alat.nama_alat')
            ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
            ->where('detail_peminjaman.id_peminjaman', $id)
            ->findAll();

        // Hitung denda
        $sekarang = time();
        $waktuSelesai = strtotime($peminjaman['waktu_selesai']);

        if ($sekarang > $waktuSelesai && $peminjaman['status'] === 'Disetujui') {
            $hari = ceil(($sekarang - $waktuSelesai) / 86400);
            $peminjaman['hari_terlambat'] = $hari;
            $peminjaman['denda_keterlambatan'] = $hari * 5000;
        } else {
            $peminjaman['hari_terlambat'] = 0;
            $peminjaman['denda_keterlambatan'] = 0;
        }

        return view('peminjam/pengembalian/detail', [
            'peminjaman' => $peminjaman
        ]);
    }


    
    /**
     * Get jumlah peminjaman yang hampir terlambat (dalam 2 hari)
     */
    private function getHampirTerlambat($userId)
    {
        $duaHariKedepan = date('Y-m-d H:i:s', strtotime('+2 days'));
        
        return $this->peminjamanModel
            ->where('id_user', $userId)
            ->where('status', 'Disetujui')
            ->where('waktu_selesai <=', $duaHariKedepan)
            ->where('waktu_selesai >=', date('Y-m-d H:i:s'))
            ->countAllResults();
    }
    
    /**
     * Get total denda user (keterlambatan + kerusakan)
     */
    private function getTotalDenda($userId)
    {
        $pengembalianModel = new PengembalianModel();

        $result = $pengembalianModel
            ->selectSum('pengembalian.total_denda')
            ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman')
            ->where('peminjaman.id_user', $userId)
            ->get()
            ->getRowArray();

        return $result['total_denda'] ?? 0;
    }

}