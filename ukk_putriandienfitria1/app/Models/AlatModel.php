<?php

namespace App\Models;

use CodeIgniter\Model;

class AlatModel extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';

    protected $allowedFields = [
        'id_kategori',
        'nama_alat',
        'stok_baik',
        'stok_rusak',
        'status',
        'deskripsi',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
