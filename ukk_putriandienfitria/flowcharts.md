# Flowchart Sistem Peminjaman Alat (UKK)

Dokumen ini berisi flowchart alur kerja untuk setiap role pengguna dalam aplikasi: **Peminjam**, **Petugas**, dan **Admin**.

## 1. Alur Autentikasi (Semua Role)
Proses login yang menentukan akses fitur berdasarkan role.

```mermaid
flowchart TD
    Start((Mulai)) --> Login[Halaman Login]
    Login --> Input{Input Email & Password}
    Input --> Validasi{Validasi Kredensial}
    
    Validasi -- Gagal --> Login
    Validasi -- Sukses --> CekRole{Cek Role User}
    
    CekRole -- Admin --> DashAdmin[Dashboard Admin]
    CekRole -- Petugas --> DashPetugas[Dashboard Petugas]
    CekRole -- Peminjam --> DashPeminjam[Dashboard Peminjam]
    
    DashAdmin --> End((Selesai))
    DashPetugas --> End
    DashPeminjam --> End
```

---

## 2. Role: Peminjam (Siswa/Peminjam)
Peminjam dapat melihat alat, mengajukan peminjaman, dan melihat riwayat.

### Alur Pengajuan Peminjaman
```mermaid
flowchart TD
    Start((Mulai)) --> Dash[Dashboard Peminjam]
    Dash --> CariAlat[[Cari & Pilih Alat]]
    CariAlat --> CekStok{Stok Tersedia?}
    
    CekStok -- Tidak --> CariAlat
    CekStok -- Ya --> FormPinjam[Isi Form Peminjaman]
    
    FormPinjam --> Input[Input Waktu & Keterangan]
    Input --> Submit[Kirim Pengajuan]
    
    Submit --> StatusMenunggu(Status: MENUNGGU)
    StatusMenunggu --> Wait{Tunggu Persetujuan}
    
    Wait -- Disetujui --> StatusDisetujui(Status: DISETUJUI)
    Wait -- Ditolak --> StatusDitolak(Status: DITOLAK)
    
    StatusDisetujui --> AmbilAlat[Ambil Alat di Petugas]
    AmbilAlat --> StatusDipinjam(Status: DIPINJAM)
    
    StatusDitolak --> End((Selesai))
    StatusDipinjam --> Pakai[Gunakan Alat]
    Pakai --> Kembali[Kembalikan ke Petugas]
    Kembali --> End
```

---

## 3. Role: Petugas
Petugas bertugas memverifikasi peminjaman, menyerahkan alat, dan memproses pengembalian.

### Alur Verifikasi & Penyerahan (Peminjaman)
```mermaid
flowchart TD
    Start((Mulai)) --> Dash[Dashboard Petugas]
    Dash --> ListPinjam[[Lihat Daftar Peminjaman]]
    ListPinjam --> Filter{Filter Status}
    
    Filter -- Menunggu --> CekRequest[Cek Data Peminjaman]
    CekRequest --> Validasi{Validasi Stok & Syarat}
    
    Validasi -- Tidak Layak --> Reject[Tolak Peminjaman]
    Reject --> UpdateTolak(Update Status: DITOLAK)
    
    Validasi -- Layak --> Approve[Setujui Peminjaman]
    Approve --> UpdateSetuju(Update Status: DISETUJUI)
    
    UpdateSetuju --> TungguAmbil{Peminjam Datang?}
    
    TungguAmbil -- Ya --> SerahTerima[Serahkan Alat]
    SerahTerima --> KurangStok[Kurangi Stok Alat]
    KurangStok --> UpdatePinjam(Update Status: DIPINJAM)
    UpdatePinjam --> CetakBukti[Cetak Bukti Serah Terima]
    
    UpdateTolak --> End((Selesai))
    CetakBukti --> End
```

### Alur Pengembalian Alat
```mermaid
flowchart TD
    Start((Mulai)) --> MenuKembali[Menu Pengembalian]
    MenuKembali --> PilihTrans[Pilih Transaksi Peminjaman]
    
    PilihTrans --> CekKondisi{Cek Kondisi Alat}
    
    CekKondisi -- Rusak/Hilang --> HitungDenda[Hitung Denda Kerusakan]
    CekKondisi -- Baik --> CekWaktu{Cek Keterlambatan}
    
    CekWaktu -- Terlambat --> HitungDendaWaktu[Hitung Denda Waktu]
    CekWaktu -- Tepat Waktu --> ProsesKembali
    
    HitungDenda --> TotalDenda[Input Total Denda]
    HitungDendaWaktu --> TotalDenda
    
    TotalDenda --> ProsesKembali[Proses Pengembalian]
    ProsesKembali --> TambahStok[Restock Alat]
    TambahStok --> UpdateSelesai(Update Status: SELESAI)
    
    UpdateSelesai --> CetakKembali[Cetak Bukti Pengembalian]
    CetakKembali --> End((Selesai))
```

---

## 4. Role: Admin
Admin memiliki akses penuh untuk manajemen data master dan monitoring.

### Alur Manajemen Data Master (CRUD)
```mermaid
flowchart TD
    Start((Mulai)) --> Dash[Dashboard Admin]
    
    Dash --> PilihMenu{Pilih Menu}
    
    PilihMenu -- User --> KelolaUser[[Manajemen User]]
    PilihMenu -- Alat --> KelolaAlat[[Manajemen Alat]]
    PilihMenu -- Kategori --> KelolaKategori[[Manajemen Kategori]]
    
    subgraph CRUD [Proses CRUD]
    Lihat[Lihat Data]
    Tambah[Tambah Data Baru]
    Edit[Edit Data]
    Hapus[Hapus Data]
    end
    
    KelolaUser --> CRUD
    KelolaAlat --> CRUD
    KelolaKategori --> CRUD
    
    CRUD --> SimpanDB[(Simpan ke Database)]
    SimpanDB --> End((Selesai))
```

### Alur Monitoring & Laporan
```mermaid
flowchart TD
    Start((Mulai)) --> Dash[Dashboard Admin]
    Dash --> CekLog[Lihat Log Aktivitas]
    CekLog --> Analisa[Analisa Aktivitas User]
    
    Dash --> Laporan[Menu Laporan]
    Laporan --> FilterLaporan{Filter Periode/Status}
    
    FilterLaporan --> Generate[Generate Laporan PDF/Excel]
    Generate --> Unduh[Unduh Laporan]
    Unduh --> End((Selesai))
```
