<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LogAktivitasModel;
use App\Models\UserModel;

class LogAktivitas extends BaseController
{
    protected $logModel;
    protected $userModel;

    public function __construct()
    {
        $this->logModel  = new LogAktivitasModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // LOG LIST
        $log_list = (new LogAktivitasModel())
            ->select('log_aktivitas.*, users.name as user_name, users.role')
            ->join('users', 'users.id_user = log_aktivitas.id_user', 'left')
            ->notLike('log_aktivitas.keterangan', 'dikembalikan')
            ->orderBy('log_aktivitas.created_at', 'DESC')
            ->findAll();


        // STATISTIK
        $aktivitas_hari_ini = (new LogAktivitasModel())
            ->where('created_at >=', date('Y-m-d 00:00:00'))
            ->where('created_at <=', date('Y-m-d 23:59:59'))
            ->countAllResults();

        $user_aktif = (new LogAktivitasModel())
            ->select('id_user')
            ->groupBy('id_user')
            ->countAllResults();

        $admin_login = (new LogAktivitasModel())
            ->join('users', 'users.id_user = log_aktivitas.id_user')
            ->where('users.role', 'admin')
            ->like('log_aktivitas.aktivitas', 'login')
            ->countAllResults();

        $total_aktivitas = (new LogAktivitasModel())->countAll();

        return view('admin/log_aktivitas', [
            'log_list'           => $log_list,
            'aktivitas_hari_ini' => $aktivitas_hari_ini,
            'user_aktif'         => $user_aktif,
            'admin_login'        => $admin_login,
            'total_aktivitas'    => $total_aktivitas
        ]);
    }

}
