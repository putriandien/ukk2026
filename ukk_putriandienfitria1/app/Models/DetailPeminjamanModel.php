<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPeminjamanModel extends Model
{
    protected $table = 'detail_peminjaman';
    protected $primaryKey = 'id_detail';

    protected $allowedFields = [
        'id_peminjaman',
        'id_alat',
        'jumlah',
        'created_at',
        'updated_at'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil detail peminjaman dengan informasi alat
     */
    public function getDetailWithAlat($idPeminjaman)
    {
        return $this->select('detail_peminjaman.*, alat.nama_alat, alat.stok_baik, kategori.nama_kategori')
            ->join('alat', 'alat.id_alat = detail_peminjaman.id_alat')
            ->join('kategori', 'kategori.id_kategori = alat.id_kategori', 'left')
            ->where('detail_peminjaman.id_peminjaman', $idPeminjaman)
            ->findAll();
    }

    /**
     * Hapus semua detail berdasarkan id_peminjaman
     */
    public function deleteByPeminjaman($idPeminjaman)
    {
        return $this->where('id_peminjaman', $idPeminjaman)->delete();
    }
}

