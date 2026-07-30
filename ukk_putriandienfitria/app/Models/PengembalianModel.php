<?php

namespace App\Models;

use CodeIgniter\Model;

class PengembalianModel extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';

    protected $allowedFields = [
        'id_peminjaman',
        'waktu_kembali',
        'terlambat_jam',
        'denda_terlambat',
        'denda_rusak',
        'total_denda',
        'keterangan',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
