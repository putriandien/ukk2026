<?php

namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form']);
        $session = session();

        if ($session->get('isLoggedIn')) {
            return $this->redirectByRole($session->get('role'));
        }
        

        return view('auth/login');
    }

    public function loginProcess()
    {
        helper(['form']);
        $session = session();

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ];

        if(!$this->validate($rules)){
            return view('auth/login', ['errors' => $this->validator->getErrors()]);
        }

        $model = new UserModel();
        $user = $model->where('email', $this->request->getVar('email'))->first();
        $passwordInput = $this->request->getVar('password');
        
        if ($user) {
        
            // 1️⃣ Jika password masih PLAIN
            if ($passwordInput === $user['password']) {
        
                // hash & update DB
                $hash = password_hash($passwordInput, PASSWORD_DEFAULT);
                $model->update($user['id_user'], ['password' => $hash]);
        
                $loginValid = true;
            }
            // 2️⃣ Jika password sudah HASH
            elseif (password_verify($passwordInput, $user['password'])) {
                $loginValid = true;
            } 
            else {
                $loginValid = false;
            }
        
            if ($loginValid) {
        
                $session->set([
                    'id_user'    => $user['id_user'],
                    'name'       => $user['name'],
                    'email'      => $user['email'],
                    'role'       => $user['role'],
                    'isLoggedIn' => true
                ]);
        
                logAktivitas('Login', 'User berhasil login');
        
                return $this->redirectByRole($user['role']);
            }
        
        } 
        $session->setFlashdata('error', 'Email atau password salah.');
        return redirect()->to('/auth/login');
    }

    public function register()
    {
        helper(['form']);
        $session = session();

        if ($session->get('isLoggedIn')) {
            return $this->redirectByRole($session->get('role'));
        }
        
        return view('auth/register');
    }

    public function registerProcess()
    {
        helper(['form']);
        $session = session();

        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'matches[password]'
        ];

        if(!$this->validate($rules)){
            return view('auth/register', ['errors' => $this->validator->getErrors()]);
        }

        $model = new UserModel();
        $model->save([
            'name'     => $this->request->getVar('name'),
            'email'    => $this->request->getVar('email'),
            'password' => $this->request->getVar('password'), // tanpa hash
            'role'     => 'peminjam'
        ]);

        $session->setFlashdata('success', 'Registrasi berhasil. Silakan login.');
        logAktivitas('Register', 'User melakukan pendaftaran akun');
        return redirect()->to('auth/login');
    }

    public function logout()
    {
        session()->destroy();

        logAktivitas('Logout', 'User logout dari sistem');

        return redirect()->to('/login');
    }

    private function redirectByRole($role)
    {
        switch($role){
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'petugas':
                return redirect()->to('/petugas/dashboard');
            default:
                return redirect()->to('/peminjam/dashboard');
        }
    }
}
