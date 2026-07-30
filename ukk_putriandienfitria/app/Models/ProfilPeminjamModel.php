<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilPeminjamModel extends Model
{
    protected $table = 'profil_peminjam';
    protected $primaryKey = 'id_profil';

    protected $allowedFields = [
        'id_user',
        'no_hp',
        'alamat',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
