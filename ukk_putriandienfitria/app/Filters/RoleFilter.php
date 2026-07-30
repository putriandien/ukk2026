<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika belum login
        if(!session()->get('isLoggedIn')){
            return redirect()->to('/auth/login');
        }

        // arguments[0] = role yang diperbolehkan
        if($arguments && !in_array(session()->get('role'), $arguments)){
            // jika role tidak sesuai, redirect ke halaman dashboardnya sendiri
            switch(session()->get('role')){
                case 'admin': return redirect()->to('/admin/dashboard');
                case 'petugas': return redirect()->to('/petugas/dashboard');
                default: return redirect()->to('/peminjam/dashboard');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak perlu
    }
}
