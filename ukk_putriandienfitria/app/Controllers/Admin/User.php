<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProfilPeminjamModel;

class User extends BaseController
{
    protected $userModel;
    protected $profilModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->profilModel = new ProfilPeminjamModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        // Cek apakah user adalah admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        $total_admin = $this->userModel->where('role', 'admin')->countAllResults();
        $total_petugas = $this->userModel->where('role', 'petugas')->countAllResults();
        $total_peminjam = $this->userModel->where('role', 'peminjam')->countAllResults();
    
        $users = $this->userModel
            ->select('users.*, profil_peminjam.no_hp, profil_peminjam.alamat')
            ->join('profil_peminjam', 'profil_peminjam.id_user = users.id_user', 'left')
            ->orderBy('users.id_user', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Manajemen User',
            'users' => $users,
            'total_admin' => $total_admin,
            'total_petugas' => $total_petugas,
            'total_peminjam' => $total_peminjam
        ];
        return view('admin/user', $data);
    }

    public function detail($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON(['error' => 'User tidak ditemukan']);
        }

        $profil = null;
        if ($user['role'] === 'peminjam') {
            $profil = $this->profilModel->where('id_user', $id)->first();
        }

        return $this->response->setJSON([
            'user' => $user,
            'profil' => $profil
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role' => 'required|in_list[admin,petugas,peminjam]'
        ];

        if ($this->request->getPost('role') === 'peminjam') {
            $rules['no_hp'] = 'required|min_length[10]';
            $rules['alamat'] = 'required|min_length[10]';
        }

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $userData = [
                'name' => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'role' => $this->request->getPost('role')
            ];

            $this->userModel->insert($userData);
            $userId = $this->userModel->getInsertID();

            if ($this->request->getPost('role') === 'peminjam') {
                $profilData = [
                    'id_user' => $userId,
                    'no_hp' => $this->request->getPost('no_hp'),
                    'alamat' => $this->request->getPost('alamat')
                ];
                $this->profilModel->insert($profilData);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menambahkan user'
                ]);
            }

            $role  = $this->request->getPost('role');
            $email = $this->request->getPost('email');

            logAktivitas('Create', 'Menambahkan user baru dengan role ' . $role . ' (' . $email . ')');

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User berhasil ditambahkan'
            ]);

            $role = $this->request->getPost('role');
            $email = $this->request->getPost('email');
            
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ]);
        }

        $rules = [
            'name' => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id_user,{$id}]",
            'role' => 'required|in_list[admin,petugas,peminjam]'
        ];

        if ($this->request->getPost('role') === 'peminjam') {
            $rules['no_hp'] = 'required|min_length[10]';
            $rules['alamat'] = 'required|min_length[10]';
        }

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $userData = [
                'name' => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'role' => $this->request->getPost('role')
            ];

            if ($this->request->getPost('password')) {
                $userData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            }

            $this->userModel->update($id, $userData);

            if ($this->request->getPost('role') === 'user') {
                $profilData = [
                    'no_hp' => $this->request->getPost('no_hp'),
                    'alamat' => $this->request->getPost('alamat')
                ];

                $existingProfil = $this->profilModel->where('id_user', $id)->first();
                
                if ($existingProfil) {
                    $this->profilModel->update($existingProfil['id_profil'], $profilData);
                } else {
                    $profilData['id_user'] = $id;
                    $this->profilModel->insert($profilData);
                }
            } else {
                // Jika role berubah dari user ke admin, hapus profil
                $this->profilModel->where('id_user', $id)->delete();
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal mengupdate user'
                ]);
            }

            logAktivitas('Update', 'Admin mengupdate data user');

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User berhasil diupdate'
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function delete($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ]);
        }

        // Jangan hapus diri sendiri
        if ($id == session()->get('id_user')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tidak dapat menghapus akun sendiri'
            ]);
        }

        try {
            $this->userModel->delete($id);
            $nama_user = $user['name'];
            logAktivitas('Delete', 'Admin menghapus data user: ' . $user['name']);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus user: ' . $e->getMessage()
            ]);
        }
    }

    public function toggleStatus($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ]);
        }

        // Toggle status (aktif/nonaktif)
        $newStatus = $user['status'] == 'aktif' ? 'nonaktif' : 'aktif';
        
        $this->userModel->update($id, ['status' => $newStatus]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Status berhasil diubah',
            'status' => $newStatus
        ]);
    }
}