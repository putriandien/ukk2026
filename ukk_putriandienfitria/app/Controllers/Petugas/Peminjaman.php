<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\AlatModel;
use App\Models\UserModel;
use App\Models\DetailPeminjamanModel;

class Peminjaman extends BaseController
{
    protected $peminjamanModel;
    protected $alatModel;
    protected $userModel;
    protected $detailPeminjamanModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->alatModel = new AlatModel();
        $this->userModel = new UserModel();
        $this->detailPeminjamanModel = new DetailPeminjamanModel();
    }

    public function index()
    {
        $request = $this->request;

        // FILTER INPUT
        $filter = [
            'nama_peminjam' => $request->getGet('nama_peminjam'),
            'nama_alat'     => $request->getGet('nama_alat'),
            'tanggal'       => $request->getGet('tanggal'),
            'status'        => $request->getGet('status'),
        ];

        // QUERY UTAMA
        $builder = $this->peminjamanModel
            ->select('
                peminjaman.id_peminjaman AS id,
                users.name AS nama_peminjam,
                peminjaman.waktu_mulai,
                peminjaman.waktu_selesai,
                peminjaman.status
            ')
            ->join('users', 'users.id_user = peminjaman.id_user');

        // FILTERING
        if (!empty($filter['nama_peminjam'])) {
            $builder->like('users.name', $filter['nama_peminjam']);
        }

        if (!empty($filter['tanggal'])) {
            $builder->where('DATE(peminjaman.waktu_mulai)', $filter['tanggal']);
        }

        if (!empty($filter['status'])) {
            $builder->where('peminjaman.status', $filter['status']);
        }

        $daftar_peminjaman = $builder
            ->orderBy('peminjaman.id_peminjaman', 'DESC')
            ->findAll();

        // Ambil detail alat untuk setiap peminjaman
        foreach ($daftar_peminjaman as &$item) {
            $item['detail_alat'] = $this->detailPeminjamanModel->getDetailWithAlat($item['id']);
            
            // Filter by nama alat jika ada
            if (!empty($filter['nama_alat'])) {
                $filteredDetail = array_filter($item['detail_alat'], function($detail) use ($filter) {
                    return stripos($detail['nama_alat'], $filter['nama_alat']) !== false;
                });
                if (empty($filteredDetail)) {
                    $item = null;
                    continue;
                }
                $item['detail_alat'] = $filteredDetail;
            }
        }
        
        // Hapus null entries
        $daftar_peminjaman = array_filter($daftar_peminjaman);

        // STATISTIK
        $stat_menunggu = $this->peminjamanModel
            ->where('status', 'Menunggu')
            ->countAllResults();

        $stat_disetujui = $this->peminjamanModel
            ->where('status', 'Disetujui')
            ->countAllResults();

        $stat_ditolak = $this->peminjamanModel
            ->where('status', 'Ditolak')
            ->countAllResults();

        return view('petugas/peminjaman', [
            'daftar_peminjaman' => $daftar_peminjaman,
            'filter'            => $filter,
            'stat_menunggu'     => $stat_menunggu,
            'stat_disetujui'    => $stat_disetujui,
            'stat_ditolak'      => $stat_ditolak,
        ]);
    }

    // APPROVE
    public function approve($id)
    {
        $peminjaman = $this->peminjamanModel->find($id);
        if (!$peminjaman) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $detailAlat = $this->detailPeminjamanModel->getDetailWithAlat($id);

        // VALIDASI STOK SAJA
        foreach ($detailAlat as $detail) {
            $alat = $this->alatModel->find($detail['id_alat']);
            if ($alat['stok_baik'] < $detail['jumlah']) {
                return redirect()->back()
                    ->with('error', "Stok {$alat['nama_alat']} tidak mencukupi");
            }
        }

        // UBAH STATUS
        $this->peminjamanModel->update($id, [
            'status' => 'disetujui'
        ]);

        logAktivitas('Update', "Peminjaman ID #$id disetujui");

        return redirect()->to('/petugas/peminjaman')
            ->with('success', 'Peminjaman disetujui');
    }


    // REJECT
    public function reject($id)
    {
        $this->peminjamanModel->update($id, [
            'status' => 'ditolak'
        ]);

        return redirect()->to('/petugas/peminjaman')
            ->with('success', 'Peminjaman berhasil ditolak');
    }

    // SERAHKAN ALAT (dengan redirect ke print)
    public function serahkan($id)
    {
        $peminjaman = $this->peminjamanModel->find($id);
    
        if (!$peminjaman || $peminjaman['status'] !== 'disetujui') {
            return redirect()->back()
                ->with('error', 'Peminjaman harus berstatus Disetujui');
        }
    
        $detailAlat = $this->detailPeminjamanModel->getDetailWithAlat($id);
    
        $db = \Config\Database::connect();
        $db->transStart();
    
        try {
            foreach ($detailAlat as $detail) {
                $alat = $this->alatModel->find($detail['id_alat']);
    
                if ($alat['stok_baik'] < $detail['jumlah']) {
                    throw new \Exception("Stok {$alat['nama_alat']} tidak mencukupi");
                }
    
                // ✅ STOK DIKURANGI SAAT DISERAHKAN
                $this->alatModel->update($alat['id_alat'], [
                    'stok_baik' => $alat['stok_baik'] - $detail['jumlah']
                ]);
            }
    
            // UBAH STATUS → DIPINJAM
            $this->peminjamanModel->update($id, [
                'status' => 'dipinjam'
            ]);
    
            $db->transComplete();
    
            logAktivitas('Update', "Alat diserahkan (ID #$id)");
    
            return redirect()->to('/petugas/peminjaman/bukti-serah-terima/' . $id);
    
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // CETAK BUKTI SERAH TERIMA
    public function buktiSerahTerima($id)
    {
        // Ambil data peminjaman dengan join user
        $peminjaman = $this->peminjamanModel
            ->select('peminjaman.*, users.name, users.email')
            ->join('users', 'users.id_user = peminjaman.id_user')
            ->where('peminjaman.id_peminjaman', $id)
            ->first();

        if (!$peminjaman) {
            return redirect()->to('petugas/peminjaman')
                ->with('error', 'Data peminjaman tidak ditemukan');
        }

        // Hanya bisa cetak jika status Dipinjam
        if ($peminjaman['status'] !== 'dipinjam') {
            return redirect()->to('petugas/peminjaman')
                ->with('error', 'Bukti serah terima hanya bisa dicetak untuk status Dipinjam');
        }

        // Ambil detail alat
        $detailAlat = $this->detailPeminjamanModel->getDetailWithAlat($id);

        if (empty($detailAlat)) {
            return redirect()->to('petugas/peminjaman')
                ->with('error', 'Detail alat tidak ditemukan');
        }

        // Hitung durasi
        $waktuMulai = strtotime($peminjaman['waktu_mulai']);
        $waktuSelesai = strtotime($peminjaman['waktu_selesai']);
        $durasi = $waktuSelesai - $waktuMulai;
        $hari = floor($durasi / (60 * 60 * 24));
        $jam = floor(($durasi % (60 * 60 * 24)) / (60 * 60));

        $data = [
            'peminjaman' => $peminjaman,
            'detail_alat' => $detailAlat,
            'durasi_hari' => $hari,
            'durasi_jam' => $jam,
            'petugas' => session()->get('name') // Nama petugas yang login
        ];

        return view('petugas/bukti_serah_terima', $data);
    }
}