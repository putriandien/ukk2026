# 📋 Panduan: Peminjaman Lebih dari 1 Unit

## ✅ Yang Sudah Diimplementasikan

### 1. **Kolom `jumlah` di Database**
- ✅ Migration file sudah ada: `app/Database/Migrations/2025-01-15-000001_AddJumlahToPeminjaman.sql`
- ✅ Kolom `jumlah` sudah ditambahkan di tabel `peminjaman`
- ✅ Model sudah support field `jumlah`

### 2. **Fitur Peminjaman Lebih dari 1 Unit (Alat Sama)**
- ✅ Form peminjam sudah ada input jumlah
- ✅ Validasi stok otomatis (tidak bisa pinjam lebih dari stok tersedia)
- ✅ Controller sudah handle jumlah saat approve/reject
- ✅ View sudah tampilkan jumlah di semua halaman (peminjam, petugas, admin)

## 🎯 Cara Menggunakan

### Untuk Peminjam:
1. Pilih alat yang ingin dipinjam
2. Masukkan jumlah unit (maksimal sesuai stok tersedia)
3. Isi waktu mulai & selesai
4. Submit pengajuan

### Untuk Petugas/Admin:
- Saat approve, stok akan dikurangi sesuai jumlah yang dipinjam
- Jumlah akan tampil di semua tabel peminjaman

## 🔄 Opsi: Pinjam Beberapa Jenis Alat Berbeda

Saat ini sistem mendukung **1 jenis alat per peminjaman** dengan jumlah bisa lebih dari 1.

Jika ingin **pinjam beberapa jenis alat berbeda sekaligus**, ada 2 opsi:

### **Opsi A: Multiple Records (Sederhana)**
- Setiap alat = 1 record peminjaman terpisah
- User submit beberapa kali (1x per alat)
- ✅ **Kelebihan**: Tidak perlu ubah struktur database
- ❌ **Kekurangan**: User harus submit berkali-kali

### **Opsi B: Tabel Detail Peminjaman (Lebih Efisien)**
- 1 peminjaman bisa punya banyak detail alat
- User bisa pilih beberapa alat sekaligus dalam 1 form
- Perlu tambah tabel `detail_peminjaman`:
  ```sql
  CREATE TABLE `detail_peminjaman` (
    `id_detail` INT PRIMARY KEY AUTO_INCREMENT,
    `id_peminjaman` INT NOT NULL,
    `id_alat` INT NOT NULL,
    `jumlah` INT NOT NULL DEFAULT 1,
    FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman`(`id_peminjaman`),
    FOREIGN KEY (`id_alat`) REFERENCES `alat`(`id_alat`)
  );
  ```
- ✅ **Kelebihan**: User bisa pinjam banyak alat sekaligus dalam 1 submit
- ❌ **Kekurangan**: Perlu ubah struktur database & logic

## 📝 Langkah Implementasi Opsi B (Jika Diperlukan)

1. **Buat Migration untuk tabel `detail_peminjaman`**
2. **Update Model**:
   - Buat `DetailPeminjamanModel`
   - Update `PeminjamanModel` untuk relasi
3. **Update Controller**:
   - Ubah `store()` untuk insert ke `detail_peminjaman`
   - Update query untuk join dengan `detail_peminjaman`
4. **Update View**:
   - Tambah fitur "Tambah Alat" di form
   - Tampilkan semua alat yang dipilih sebelum submit

## 🚀 Rekomendasi

- **Untuk sekarang**: Gunakan Opsi A (multiple records) - sudah cukup efisien
- **Untuk masa depan**: Implement Opsi B jika user sering pinjam banyak jenis alat sekaligus

## ⚠️ Catatan Penting

- Pastikan migration sudah dijalankan:
  ```sql
  ALTER TABLE `peminjaman` 
  ADD COLUMN `jumlah` INT(11) NOT NULL DEFAULT 1 AFTER `id_alat`;
  ```
- Validasi stok dilakukan di:
  - Controller `Peminjam\Peminjaman::store()` - saat ajukan
  - Controller `Petugas\Peminjaman::approve()` - saat approve
  - Controller `Admin\Peminjaman::store()` & `update()` - saat admin buat/edit

