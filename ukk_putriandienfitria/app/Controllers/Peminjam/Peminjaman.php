<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\AlatModel;
use App\Models\DetailPeminjamanModel;
use App\Models\UserModel;

class Peminjaman extends BaseController
{
    protected $peminjamanModel;
    protected $alatModel;
    protected $detailPeminjamanModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->alatModel       = new AlatModel();
        $this->detailPeminjamanModel = new DetailPeminjamanModel();
    }

    /**
     * Halaman riwayat peminjaman
     */
    public function index()
{
    $idUser = session()->get('id_user');
    $selectedAlat = $this->request->getGet('alat');

    // Ambil keranjang dari session
    $keranjang = session()->get('keranjang') ?? [];

    // ===============================
    // TAMBAH KE KERANJANG
    // ===============================
    if ($selectedAlat) {
        $alat = $this->alatModel
            ->select('alat.id_alat, alat.nama_alat, alat.stok_baik, alat.status, kategori.nama_kategori AS kategori')
            ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
            ->where('alat.id_alat', $selectedAlat)
            ->where('LOWER(alat.status)', 'tersedia')  // Case insensitive
            ->where('alat.stok_baik >', 0)
            ->first();

        if ($alat) {
            // Cegah dobel - hanya tambah jika belum ada
            if (!isset($keranjang[$alat['id_alat']])) {
                $keranjang[$alat['id_alat']] = [
                    'id_alat'   => $alat['id_alat'],
                    'nama_alat' => $alat['nama_alat'],
                    'kategori'  => $alat['kategori'],
                    'stok'      => $alat['stok_baik'],
                    'jumlah'    => 1
                ];
                session()->set('keranjang', $keranjang);
                
                // Set flash message
                session()->setFlashdata('success', "Alat '{$alat['nama_alat']}' berhasil ditambahkan ke keranjang!");
            } else {
                session()->setFlashdata('info', "Alat '{$alat['nama_alat']}' sudah ada di keranjang.");
            }
            
            // Redirect untuk membersihkan URL parameter
            return redirect()->to('peminjam/peminjaman');
        } else {
            session()->setFlashdata('error', 'Alat tidak tersedia atau stok habis.');
            return redirect()->to('peminjam/peminjaman');
        }
    }

    // ===============================
    // DATA UNTUK VIEW
    // ===============================
    $alatTersedia = $this->alatModel
        ->select('alat.*, kategori.nama_kategori AS kategori')
        ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
        ->where('alat.stok_baik >', 0)
        ->where('LOWER(alat.status)', 'tersedia')
        ->findAll();

    $riwayat = $this->peminjamanModel
        ->where('id_user', $idUser)
        ->orderBy('created_at', 'DESC')
        ->findAll();

    foreach ($riwayat as &$item) {
        $item['detail_alat'] = $this->detailPeminjamanModel->getDetailWithAlat($item['id_peminjaman']);
    }

    return view('peminjam/peminjaman', [
        'alat_tersedia'      => $alatTersedia,
        'keranjang'          => $keranjang,
        'riwayat_peminjaman' => $riwayat
    ]);
}

    /**
     * Hapus item dari keranjang (Session)
     */
    public function remove($idAlat)
    {
        $keranjang = session()->get('keranjang') ?? [];
        
        if (isset($keranjang[$idAlat])) {
            unset($keranjang[$idAlat]);
            session()->set('keranjang', $keranjang);
        }
        
        return redirect()->to('peminjam/peminjaman');
    }



    /**
     * Form ajukan peminjaman
     */
    public function create()
    {
        // Ambil alat yang benar-benar bisa dipinjam
        $alatTersedia = $this->alatModel
            ->select('alat.*, kategori.nama_kategori AS kategori')
            ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
            ->where('alat.status', 'Tersedia')
            ->where('alat.stok_baik >', 0)
            ->findAll();

        if (empty($alatTersedia)) {
            return redirect()->to('peminjam/alat')
                ->with('error', 'Tidak ada alat tersedia untuk dipinjam');
        }

        // Ambil alat dari query (?alat=)
        $selectedAlat = $this->request->getGet('alat');

        if ($selectedAlat) {
            $cekAlat = $this->alatModel
                ->where('id_alat', $selectedAlat)
                ->where('status', 'Tersedia')
                ->where('stok_baik >', 0)
                ->first();

            if (!$cekAlat) {
                return redirect()->to('peminjam/alat')
                    ->with('error', 'Alat tidak tersedia atau stok habis');
            }
        }

        // Riwayat singkat
        $riwayat = $this->peminjamanModel
            ->select('peminjaman.*')
            ->where('peminjaman.id_user', session()->get('id_user'))
            ->orderBy('peminjaman.created_at', 'DESC')
            ->limit(5)
            ->findAll();
        
        // Ambil detail alat untuk setiap peminjaman
        foreach ($riwayat as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel->getDetailWithAlat($item['id_peminjaman']);
        }
            
        return view('peminjam/peminjaman', [
            'alat_tersedia'      => $alatTersedia,
            'selected_alat'      => $selectedAlat,
            'riwayat_peminjaman' => $riwayat
        ]);
    }

    /**
     * Simpan pengajuan (support multiple alat)
     */
    public function store()
    {
        $idUser = session()->get('id_user');
        
        // Ambil data alat dari form (array)
        $alatData = $this->request->getPost('alat_data');
        $waktuMulai   = $this->request->getPost('waktu_mulai');
        $waktuSelesai = $this->request->getPost('waktu_selesai');
        $keterangan   = $this->request->getPost('keterangan');

        // VALIDASI WAKTU
        if (empty($waktuMulai) || empty($waktuSelesai)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Waktu mulai dan selesai harus diisi');
        }

        if (strtotime($waktuSelesai) <= strtotime($waktuMulai)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Waktu selesai harus lebih besar dari waktu mulai');
        }

        // Parse alat data
        if (is_string($alatData)) {
            $alatData = json_decode($alatData, true);
        }

        if (empty($alatData) || !is_array($alatData)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Minimal pilih 1 alat untuk dipinjam');
        }

        // VALIDASI SETIAP ALAT
        $errors = [];
        $detailAlat = [];
        
        foreach ($alatData as $item) {
            $idAlat = (int) ($item['id_alat'] ?? 0);
            $jumlah = (int) ($item['jumlah'] ?? 1);

            if ($idAlat <= 0 || $jumlah < 1) {
                $errors[] = "Data alat tidak valid";
                continue;
            }

            $alat = $this->alatModel
                ->where('id_alat', $idAlat)
                ->where('status', 'Tersedia')
                ->where('stok_baik >', 0)
                ->first();

            if (!$alat) {
                $errors[] = "Alat ID {$idAlat} tidak tersedia atau stok habis";
                continue;
            }

            if ($jumlah > $alat['stok_baik']) {
                $errors[] = "Alat '{$alat['nama_alat']}': Jumlah ({$jumlah}) melebihi stok tersedia ({$alat['stok_baik']} unit)";
                continue;
            }

            $detailAlat[] = [
                'id_alat' => $idAlat,
                'jumlah' => $jumlah,
                'nama_alat' => $alat['nama_alat']
            ];
        }

        if (!empty($errors)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode('<br>', $errors));
        }

        if (empty($detailAlat)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tidak ada alat valid untuk dipinjam');
        }

        // INSERT PEMINJAMAN
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $idPeminjaman = $this->peminjamanModel->insert([
                'id_user'       => $idUser,
                'waktu_mulai'   => $waktuMulai,
                'waktu_selesai' => $waktuSelesai,
                'status'        => 'Menunggu',
                'keterangan'    => $keterangan
            ]);

            // INSERT DETAIL ALAT
            $namaAlatList = [];
            foreach ($detailAlat as $detail) {
                $this->detailPeminjamanModel->insert([
                    'id_peminjaman' => $idPeminjaman,
                    'id_alat'       => $detail['id_alat'],
                    'jumlah'        => $detail['jumlah']
                ]);
                $namaAlatList[] = $detail['nama_alat'] . ' (' . $detail['jumlah'] . ' unit)';
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Gagal menyimpan data peminjaman');
            }

            logAktivitas('Create', "Mengajukan peminjaman: " . implode(', ', $namaAlatList));

            return redirect()->to('peminjam/peminjaman/create')
                ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cetak Invoice Peminjaman
     */
    public function invoice($idPeminjaman)
    {
        $idUser = session()->get('id_user');

        // Ambil data peminjaman + user
        $peminjaman = $this->peminjamanModel
            ->select('peminjaman.*, users.name as nama, users.email')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->where('peminjaman.id_peminjaman', $idPeminjaman)
            ->where('peminjaman.id_user', $idUser)
            ->first();

        if (!$peminjaman) {
            return redirect()->to('peminjam/peminjaman/create')
                ->with('error', 'Data peminjaman tidak ditemukan');
        }

        /**
         * ✅ STATUS YANG BOLEH CETAK INVOICE
         * Disamakan dengan:
         * - database
         * - admin/petugas
         * - tampilan invoice
         */
        if (!in_array($peminjaman['status'], ['disetujui', 'dipinjam', 'selesai'])) {
            return redirect()->to('peminjam/peminjaman/create')
                ->with('error', 'Invoice hanya bisa dicetak untuk peminjaman yang sudah disetujui');
        }

        // Ambil detail alat
        $detailAlat = $this->detailPeminjamanModel->getDetailWithAlat($idPeminjaman);

        if (empty($detailAlat)) {
            return redirect()->to('peminjam/peminjaman/create')
                ->with('error', 'Detail alat tidak ditemukan');
        }

        // Hitung durasi
        $waktuMulai   = strtotime($peminjaman['waktu_mulai']);
        $waktuSelesai = strtotime($peminjaman['waktu_selesai']);
        $durasi       = $waktuSelesai - $waktuMulai;

        $hari = floor($durasi / (60 * 60 * 24));
        $jam  = floor(($durasi % (60 * 60 * 24)) / (60 * 60));

        return view('peminjam/invoice', [
            'peminjaman'   => $peminjaman,
            'detail_alat'  => $detailAlat,
            'durasi_hari'  => $hari,
            'durasi_jam'   => $jam
        ]);
    }
}