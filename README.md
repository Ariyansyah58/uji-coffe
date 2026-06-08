# 🎯 Coffee Shop Stock Out Prediction System

Sistem prediksi stock out (kehabisan stok) untuk coffee shop yang dilengkapi dengan:
- ✅ Sistem login & autentikasi
- ✅ Dashboard prediksi real-time
- ✅ Management inventory
- ✅ Analisis penjualan
- ✅ Laporan detail
- ✅ Responsive design

---

## 📋 Fitur Utama

### 1. **Sistem Login & Registrasi**
- User dapat mendaftar akun baru
- Login dengan username & password
- Session management dengan timeout
- Hashing password yang aman

### 2. **Dashboard Prediksi**
- Visualisasi stock real-time
- Prediksi kapan barang akan habis
- Status urgency (URGENT, WARN, OK)
- Pencatatan penjualan harian

### 3. **Kelola Barang**
- Tambah/edit/hapus barang
- Setting stock minimum
- Manajemen kategori & satuan
- Tracking harga jual

### 4. **Laporan & Analisis**
- Laporan prediksi semua barang
- Total nilai inventory
- Statistik penjualan harian
- Export print-friendly

---

## 🚀 Cara Instalasi

### Prasyarat:
- XAMPP (PHP 7.4+, MySQL 5.7+)
- Web Browser modern

### Langkah-langkah:

#### 1. **Copy File ke Folder XAMPP**
```bash
Copy semua file ke: C:\xampp\htdocs\sistem
```

#### 2. **Buat Database**
- Buka phpMyAdmin: http://localhost/phpmyadmin
- Buat database baru: `coffee_stock`
- Pilih database, klik Import
- Upload file `setup.sql`
- Klik Go

#### 3. **Akses Aplikasi**
```
http://localhost/sistem/
```

---

## 🔐 Kredensial Default

Setelah import database, gunakan:

| Username | Password | Role  |
|----------|----------|-------|
| admin    | admin123 | Admin |
| staff1   | staff123 | Staff |

**Ganti password setelah login!**

---

## 📊 Cara Menggunakan

### A. Login
1. Buka http://localhost/sistem/
2. Pilih tab "Login"
3. Masukkan username & password
4. Klik "Login"

### B. Dashboard (Staff/Admin)
- **Lihat Prediksi**: Tabel menampilkan prediksi stock out setiap barang
- **Catat Penjualan**: Form di kanan bawah untuk mencatat penjualan harian
- **Status**:
  - 🔴 **URGENT**: Stock akan habis dalam 3 hari atau kurang
  - 🟠 **WARN**: Stock akan habis dalam 3-7 hari
  - 🟢 **OK**: Stock aman

### C. Kelola Barang (Admin Only)
1. Menu: Dashboard → Kelola Barang
2. **Tambah Barang**:
   - Isi formulir dengan data barang
   - Klik "Tambah Barang"
3. **Edit Barang**:
   - Klik tombol "Edit" di tabel
   - Ubah data
   - Klik "Update Barang"
4. **Hapus Barang**:
   - Klik tombol "Hapus"
   - Konfirmasi penghapusan

### D. Laporan (Admin Only)
1. Menu: Dashboard → Laporan
2. Lihat statistik & prediksi semua barang
3. Klik "Print" untuk cetak laporan

---

## 🔧 Struktur Folder

```
sistem/
├── index.php              # Halaman login
├── dashboard.php          # Dashboard utama
├── manage.php             # Kelola barang (admin)
├── laporan.php            # Laporan (admin)
├── logout.php             # Logout
├── config.php             # Konfigurasi database
├── functions.php          # Fungsi-fungsi helper
├── setup.sql              # SQL database
└── README.md              # File ini
```

---

## 💡 Cara Kerja Prediksi

### Algorithm:
1. **Hitung Rata-rata Penjualan Harian** (7 hari terakhir)
   - `Rata-rata = Total penjualan 7 hari / 7`

2. **Hitung Hari Tersisa**
   - `Hari Tersisa = Stock Sekarang / Rata-rata Harian`

3. **Prediksi Tanggal Stock Out**
   - `Tanggal = Hari Ini + Hari Tersisa`

4. **Tentukan Status**
   - Hari Tersisa ≤ 3 → **URGENT** (🔴)
   - 3 < Hari Tersisa ≤ 7 → **WARN** (🟠)
   - Hari Tersisa > 7 → **OK** (🟢)

### Contoh:
```
Kopi Arabica:
- Stock Saat Ini: 50 kg
- Penjualan 7 hari: 14 kg (rata-rata 2 kg/hari)
- Hari Tersisa: 50 / 2 = 25 hari
- Est. Stock Out: 25/06/2026
- Status: OK ✓
```

---

## 🔑 Fitur Keamanan

- ✅ Password hashing dengan PHP bcrypt
- ✅ Session timeout otomatis (30 menit)
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (HTML escaping)
- ✅ Role-based access (admin vs staff)

---

## 📝 Catatan Penting

1. **Rutin Update Stock**: Catat setiap penjualan untuk prediksi akurat
2. **Backup Database**: Backup secara berkala
3. **Ganti Password Default**: Ubah password admin & staff setelah instalasi
4. **Monitor Urgent Items**: Prioritas restock barang dengan status URGENT

---

## 🐛 Troubleshooting

### Error: "Connection failed"
- Pastikan MySQL sudah berjalan
- Cek konfigurasi database di `config.php`

### Error: "Table doesn't exist"
- Jalankan kembali file `setup.sql` di phpMyAdmin

### Lupa Password?
- Buat user baru di database atau hubungi admin

---

## 📧 Support
Untuk pertanyaan atau masalah, hubungi developer.

---

**© 2026 Coffee Shop Stock Prediction System v1.0**
