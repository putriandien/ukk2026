<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanDendaModel extends Model
{
    protected $table = 'pengaturan_denda';
    protected $primaryKey = 'id_denda';

    protected $allowedFields = [
        'denda_per_jam',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
