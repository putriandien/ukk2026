yang dipakai adalah ukk_putriandienfitria1
# SIPERAL — Sistem Peminjaman Peralatan

**SIPERAL** (Sistem Peminjaman Peralatan) adalah aplikasi web berbasis **CodeIgniter 4** untuk mengelola inventaris peralatan serta proses peminjaman, persetujuan, serah terima, pengembalian, perhitungan denda, dan pelaporan dengan pembagian hak akses berbasis peran (**Admin**, **Petugas**, dan **Peminjam**).

---

## Fitur Utama

### Autentikasi & Keamanan
- Login (`/login`, `/auth/login`) dan registrasi akun baru (`/auth/register`, otomatis terdaftar dengan role `peminjam`).
- Pembatasan akses rute per peran menggunakan `AuthFilter` (`auth:admin`, `auth:petugas`, `auth:peminjam`).
- Verifikasi password menggunakan `password_verify` (serta auto-hashing jika terdapat password plain-text lama saat login).
- Pencatatan aktivitas pengguna (`log_aktivitas`).

### 1. Admin (`/admin/*`)
- **Dashboard** (`/admin/dashboard`): Ringkasan statistik sistem.
- **Manajemen User** (`/admin/user`): Kelola akun `admin`, `petugas`, dan `peminjam` beserta data profil peminjam (`no_hp`, `alamat`) dan status akun.
- **Manajemen Alat** (`/admin/alat`): Kelola data alat, kategori, kondisi stok (`stok_baik`, `stok_rusak`), deskripsi, serta status ketersediaan (`tersedia`, `dipinjam`, `tidak tersedia`).
- **Manajemen Kategori** (`/admin/kategori`): CRUD kategori peralatan.
- **Manajemen Peminjaman** (`/admin/peminjaman`): Pantau, tambah, ubah, dan hapus data transaksi peminjaman beserta detail alat.
- **Manajemen Pengembalian & Pengaturan Denda** (`/admin/pengembalian`): Catat/kelola pengembalian dan atur tarif `denda_per_jam` (`/admin/pengembalian/update-denda`).
- **Log Aktivitas** (`/admin/log-aktivitas`): Monitoring riwayat aktivitas pengguna dan statistik aktivitas harian.

### 2. Petugas (`/petugas/*`)
- **Dashboard** (`/petugas/dashboard`): Ringkasan tugas operasional.
- **Verifikasi & Penyerahan Peminjaman** (`/petugas/peminjaman`):
  - Filter daftar peminjaman berdasarkan nama peminjam, nama alat, tanggal, dan status.
  - Setujui (`approve`) atau tolak (`reject`) pengajuan peminjaman dengan validasi stok.
  - Serahkan alat (`serahkan`): otomatis mengurangi `stok_baik` sesuai jumlah pinjaman dan mengubah status menjadi `dipinjam`.
  - Cetak **Bukti Serah Terima** (`/petugas/peminjaman/bukti-serah-terima/{id}`).
- **Proses Pengembalian** (`/petugas/pengembalian`):
  - Catat pengembalian dari transaksi berstatus `dipinjam`, hitung keterlambatan (`terlambat_jam`), denda keterlambatan/kerusakan, dan perbarui stok alat.
  - Cetak **Bukti Pengembalian** (`/petugas/pengembalian/cetak/{id}`).
- **Laporan** (`/petugas/laporan`):
  - Tampilkan statistik dan filter data peminjaman/pengembalian.
  - **Export PDF** (`/petugas/laporan/export-pdf`) menggunakan Dompdf.
  - **Export CSV / Excel** (`/petugas/laporan/export-excel`).

### 3. Peminjam (`/peminjam/*`)
- **Dashboard** (`/peminjam/dashboard`): Ringkasan aktivitas peminjaman pribadi.
- **Katalog Alat** (`/peminjam/alat`): Cari peralatan, filter berdasarkan kategori/status, pagination, dan lihat detail alat.
- **Pengajuan & Riwayat Peminjaman** (`/peminjam/peminjaman`):
  - Tambah beberapa jenis alat berbeda ke dalam keranjang (berbasis session) dan tentukan jumlah unit (validasi otomatis terhadap `stok_baik`).
  - Ajukan peminjaman dengan waktu mulai, waktu selesai, dan keterangan.
  - Pantau riwayat pengajuan dan cetak **Invoice Peminjaman** (`/peminjam/invoice/{id}`) untuk transaksi berstatus `disetujui`, `dipinjam`, atau `selesai`.
- **Pengembalian** (`/peminjam/pengembalian`): Pantau daftar alat yang sedang dipinjam dan riwayat pengembalian beserta total denda.

---

## Alur Status Peminjaman

```text
Pengajuan Peminjam ──▶ Menunggu ──┬──(Ditolak Petugas)──▶ Ditolak
                                  │
                                  └──(Disetujui Petugas)──▶ Disetujui
                                                               │
                                                (Alat Diserahkan & Stok Berkurang)
                                                               ▼
                                                            Dipinjam
                                                               │
                                                (Alat Dikembalikan & Denda Dihitung)
                                                               ▼
                                                            Selesai
```

---

## Teknologi yang Digunakan

- **Backend**: PHP `^8.1`, CodeIgniter 4 (`codeigniter4/framework: ^4.0`)
- **Database**: MySQL / MariaDB (`MySQLi`)
- **Frontend**: Tailwind CSS & Font Awesome (CDN)
- **Ekspor Dokumen**:
  - `dompdf/dompdf: ^3.1` (cetak laporan PDF)
  - `phpoffice/phpspreadsheet: ^5.4` (dependensi terpasang di `composer.json`)
- **Testing**: PHPUnit `^10.5.16`

---

## Struktur Direktori Utama

```text
├── app/
│   ├── Config/             # Konfigurasi aplikasi, database, filter, dan Routes.php
│   ├── Controllers/
│   │   ├── Auth.php        # Login, register, logout
│   │   ├── Admin/          # Dashboard, User, Alat, Kategori, Peminjaman, Pengembalian, LogAktivitas
│   │   ├── Petugas/        # Dashboard, Peminjaman, Pengembalian, Laporan
│   │   └── Peminjam/       # Dashboard, Alat, Peminjaman, Pengembalian
│   ├── Database/
│   │   └── Migrations/     # Script SQL migrasi tambahan (jumlah & detail_peminjaman)
│   ├── Filters/            # AuthFilter & RoleFilter
│   ├── Helpers/            # log_helper.php
│   ├── Models/             # Model untuk seluruh tabel database
│   └── Views/              # Tampilan auth, admin, petugas, peminjam, dan cetak dokumen
├── public/                 # Document root (index.php, .htaccess)
├── writable/               # Cache, log, session, upload
├── .env                    # Konfigurasi environment & koneksi database
└── composer.json           # Daftar dependensi PHP
```

---

## Tabel Database

Konfigurasi default pada `.env` dan `app/Config/Database.php` menggunakan database bernama `siperal` dengan tabel-tabel berikut (sesuai `app/Models/`):

| Tabel | Primary Key | Keterangan |
|---|---|---|
| `users` | `id_user` | Data akun (`name`, `email`, `password`, `role`) |
| `profil_peminjam` | `id_profil` | Profil tambahan peminjam (`id_user`, `no_hp`, `alamat`) |
| `kategori` | `id_kategori` | Kategori peralatan (`nama_kategori`) |
| `alat` | `id_alat` | Master peralatan (`id_kategori`, `nama_alat`, `stok_baik`, `stok_rusak`, `status`, `deskripsi`) |
| `peminjaman` | `id_peminjaman` | Header transaksi peminjaman (`id_user`, `waktu_mulai`, `waktu_selesai`, `keterangan`, `status`) |
| `detail_peminjaman` | `id_detail` | Detail multi-alat per transaksi (`id_peminjaman`, `id_alat`, `jumlah`) |
| `pengembalian` | `id_pengembalian` | Data pengembalian & denda (`id_peminjaman`, `waktu_kembali`, `terlambat_jam`, `denda_terlambat`, `denda_rusak`, `total_denda`, `keterangan`) |
| `pengaturan_denda` | `id_denda` | Konfigurasi tarif denda keterlambatan (`denda_per_jam`) |
| `log_aktivitas` | `id_log` | Log aktivitas pengguna (`id_user`, `aktivitas`, `keterangan`) |

---

## Persyaratan & Instalasi

### Persyaratan Sistem
- PHP `>= 8.1` (dengan ekstensi `intl`, `mbstring`, `json`, `mysqlnd`, `curl`)
- Composer
- MySQL / MariaDB (misalnya via XAMPP / Laragon)

### Langkah Instalasi

1. **Masuk ke direktori proyek dan pasang dependensi Composer**
   ```bash
   composer install
   ```

2. **Siapkan database**
   - Buat database MySQL baru bernama `siperal`.
   - Import skema/dump database proyek ke database `siperal`.
   - Jika memperbarui dari skema lama sebelum fitur multi-alat, jalankan file SQL di `app/Database/Migrations/`:
     - `app/Database/Migrations/2025-01-15-000001_AddJumlahToPeminjaman.sql`
     - `app/Database/Migrations/2025-01-15-000002_CreateDetailPeminjaman.sql`

3. **Sesuaikan konfigurasi `.env`**
   Pastikan pengaturan database dan environment di file `.env` sesuai dengan server lokal Anda:
   ```ini
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = siperal
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```

4. **Jalankan server lokal CodeIgniter**
   ```bash
   php spark serve
   ```
   Akses aplikasi melalui browser di: `http://localhost:8080`

   > **Catatan**: Jika menggunakan Apache/Nginx (XAMPP/Laragon), arahkan *Document Root* ke folder `public/`.

---

## Dokumentasi Pendukung

- [auth_design.md](auth_design.md) — Flowchart & pseudocode alur autentikasi
- [role_activities_design.md](role_activities_design.md) — Alur aktivitas Admin, Petugas, dan Peminjam
- [flowcharts.md](flowcharts.md) — Flowchart lengkap sistem peminjaman alat
- [CARA_PINJAM_BANYAK_BARANG.md](CARA_PINJAM_BANYAK_BARANG.md) — Catatan rancangan peminjaman banyak unit & tabel `detail_peminjaman`
