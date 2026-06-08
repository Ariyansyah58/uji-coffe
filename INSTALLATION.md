# 🔧 PANDUAN INSTALASI LENGKAP

## Sistem Prediksi Stock Out Coffee Shop

---

## ✅ CHECKLIST PRE-INSTALASI

- [ ] XAMPP sudah terinstall
- [ ] Folder `sistem` sudah ada di `C:\xampp\htdocs\sistem`
- [ ] MySQL Service sudah berjalan
- [ ] Apache Service sudah berjalan

---

## 📚 LANGKAH INSTALASI

### STEP 1: Verifikasi File
Pastikan semua file ini sudah ada di folder `C:\xampp\htdocs\sistem`:

```
✓ index.php          (halaman login)
✓ dashboard.php      (dashboard utama)
✓ manage.php         (kelola barang - admin)
✓ laporan.php        (laporan - admin)
✓ logout.php         (logout)
✓ config.php         (konfigurasi database)
✓ functions.php      (fungsi-fungsi)
✓ api.php            (API endpoints)
✓ setup.sql          (database SQL)
✓ README.md          (dokumentasi)
```

### STEP 2: Membuat Database

#### Metode 1: Menggunakan phpMyAdmin (Rekomendasi untuk Pemula)

1. **Buka phpMyAdmin**
   - Akses: http://localhost/phpmyadmin
   - Login dengan default (username: root, password: kosong)

2. **Buat Database Baru**
   - Klik menu "Database"
   - Isi nama: `coffee_stock`
   - Pilih Collation: `utf8mb4_general_ci`
   - Klik "Create"

3. **Import SQL File**
   - Klik database `coffee_stock` yang baru dibuat
   - Klik tab "Import"
   - Klik tombol "Choose File"
   - Pilih file `setup.sql` dari folder sistem
   - Klik tombol "Go" di bawah

4. **Verifikasi Database**
   - Jika berhasil, akan muncul tabel-tabel:
     - users
     - barang
     - transaksi_keluar
     - transaksi_masuk

#### Metode 2: Menggunakan Command Line (Untuk Pengguna Advanced)

```bash
# Buka MySQL Command Line
mysql -u root -p

# Masukkan perintah berikut:
CREATE DATABASE coffee_stock;
USE coffee_stock;
SOURCE C:/xampp/htdocs/sistem/setup.sql;
```

---

### STEP 3: Konfigurasi Aplikasi

Edit file `config.php` jika database Anda berbeda:

```php
define('DB_HOST', 'localhost');  // Host database
define('DB_USER', 'root');       // Username MySQL
define('DB_PASS', '');           // Password MySQL (default kosong)
define('DB_NAME', 'coffee_stock'); // Nama database
```

**Catatan**: Jika password MySQL Anda berbeda, ubah `DB_PASS` sesuai password Anda.

---

### STEP 4: Akses Aplikasi

1. **Buka Browser**
   - URL: http://localhost/sistem/
   - Akan membuka halaman login

2. **Login dengan Akun Default**

   **ADMIN ACCOUNT:**
   - Username: `admin`
   - Password: `admin123`

   **STAFF ACCOUNT:**
   - Username: `staff1`
   - Password: `staff123`

3. **PENTING: Ganti Password**
   - Setelah login, ganti password default
   - Hubungi admin untuk update kredensial

---

## 🎯 VERIFIKASI INSTALASI

Setelah instalasi, verifikasi semua berjalan dengan baik:

### ✓ Test 1: Buka Dashboard
```
1. Login dengan akun admin/admin123
2. Pastikan dashboard tampil dengan baik
3. Harus ada tabel prediksi dengan data barang sample
```

### ✓ Test 2: Catat Penjualan
```
1. Di form "Catat Penjualan", pilih barang
2. Masukkan jumlah (misal: 2)
3. Klik "Catat Penjualan"
4. Halaman refresh dan stok berkurang
```

### ✓ Test 3: Kelola Barang (Admin)
```
1. Klik menu "Kelola Barang"
2. Formulir "Tambah Barang Baru" tampil
3. Tabel daftar barang menampilkan 10 barang default
4. Coba edit atau tambah barang baru
```

### ✓ Test 4: Lihat Laporan (Admin)
```
1. Klik menu "Laporan"
2. Lihat statistik dan tabel prediksi semua barang
3. Coba klik tombol "Print" untuk print laporan
```

---

## 🚨 TROUBLESHOOTING

### Problem 1: "Connection failed: Connection refused"
**Penyebab**: MySQL server tidak berjalan

**Solusi**:
```
1. Buka XAMPP Control Panel
2. Klik tombol "Start" pada MySQL
3. Tunggu sampai berubah warna hijau
4. Refresh halaman
```

### Problem 2: "Table 'coffee_stock.barang' doesn't exist"
**Penyebab**: Database belum diimport

**Solusi**:
```
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Pilih database coffee_stock
3. Tab "Import" > Choose File > setup.sql
4. Klik Go
```

### Problem 3: Login gagal (username/password salah)
**Solusi**:
```
1. Verifikasi kredensial default:
   - Username: admin
   - Password: admin123
2. Jika lupa, buka phpMyAdmin
3. Go to database coffee_stock > users table
4. Update password dengan hash: 
   - admin123 hash: $2y$10$xVf9gUqr7Zv8D.J9qM5H.OW0lPqXu7N.4bH2mKsL9sV8pQ3cJ5XnK
```

### Problem 4: Halaman putih / Error 500
**Solusi**:
```
1. Cek error di: C:\xampp\apache\logs\error.log
2. Verifikasi syntax PHP di config.php
3. Pastikan semua file sudah di-copy dengan benar
4. Restart Apache
```

### Problem 5: Tidak bisa upload file / akses ditolak
**Solusi**:
```
1. Verifikasi folder permissions
2. Right-click folder sistem > Properties > Security
3. Pastikan user punya read/write permission
```

---

## 📊 SAMPLE DATA

Setelah import `setup.sql`, sistem akan memiliki:

**10 Barang Default:**
1. Biji Kopi Arabica (50 kg) - ARABICA
2. Biji Kopi Robusta (30 kg) - ROBUSTA  
3. Susu Full Cream (25 liter) - BAHAN
4. Gula Pasir (40 kg) - BAHAN
5. Coklat Bubuk (15 kg) - BAHAN
6. Vanilla Extract (500 ml) - BAHAN
7. Gelas Plastik 240ml (200 pack) - PACKAGING
8. Sedotan Plastik (300 pack) - PACKAGING
9. Sirup Karamel (20 liter) - TOPPING
10. Whipped Cream (30 kaleng) - BAHAN

**2 User Default:**
- admin / admin123 (Role: Admin)
- staff1 / staff123 (Role: Staff)

---

## 🔐 SECURITY CHECKLIST

Setelah instalasi, lakukan:

- [ ] Ganti password admin default
- [ ] Ganti password staff default
- [ ] Backup database secara berkala
- [ ] Monitor akses login
- [ ] Set permission folder dengan benar
- [ ] Update PHP & MySQL ke versi terbaru
- [ ] Gunakan HTTPS jika production

---

## 📞 QUICK REFERENCE

| Fitur | URL | Akses |
|-------|-----|-------|
| Login | http://localhost/sistem/ | Public |
| Dashboard | http://localhost/sistem/dashboard.php | Login Required |
| Kelola Barang | http://localhost/sistem/manage.php | Admin Only |
| Laporan | http://localhost/sistem/laporan.php | Admin Only |
| API | http://localhost/sistem/api.php | Login Required |
| phpMyAdmin | http://localhost/phpmyadmin | Root Access |

---

## ✨ NEXT STEPS

1. **Customize Barang**: Edit sample data sesuai produk coffee shop Anda
2. **Input Data Historis**: Catat transaksi penjualan sebelumnya untuk prediksi lebih akurat
3. **Setup User Baru**: Buat akun staff untuk setiap karyawan
4. **Training Staff**: Ajari staff cara menggunakan dashboard
5. **Monitor Rutin**: Cek laporan setiap hari untuk barang urgent

---

## 📝 CATATAN PENTING

> ⚠️ **Database Backup**
> 
> Selalu backup database sebelum update sistem.
> Lokasi backup: C:\xampp\mysql\data\coffee_stock\

> ⚠️ **Password Default**
>
> WAJIB ganti password setelah instalasi!
> Jangan gunakan password default di production.

> ⚠️ **Data Akurat**
>
> Prediksi hanya akurat jika catat penjualan setiap hari.
> Skipped days akan mempengaruhi kalkulasi rata-rata.

---

## 🎓 TUTORIAL VIDEO

Untuk panduan visual, lihat file video di folder `tutorial/` (jika ada).

---

**Instalasi Selesai! 🎉**

Sistem siap digunakan. Untuk bantuan lebih lanjut, buka README.md atau hubungi administrator.

**Version: 1.0**
**Last Updated: 24 May 2026**
