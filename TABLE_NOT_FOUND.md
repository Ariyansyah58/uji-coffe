# 🆘 ERROR: No Tables Found

Database ada tapi tabel belum diimport! Ikuti salah satu solusi di bawah:

---

## ⚡ SOLUSI 1: Auto Install (PALING MUDAH)

```
1. Buka: http://localhost/sistem/install.php
2. Klik tombol "🚀 Install Database Sekarang"
3. Tunggu proses selesai
4. Klik "✅ Login Sekarang"
5. Selesai!
```

**✅ RECOMMENDED - Gunakan cara ini!**

---

## 📋 SOLUSI 2: Manual via phpMyAdmin

Jika auto install tidak bekerja:

```
1. Buka: http://localhost/phpmyadmin
2. Login (username: root, password: kosong)
3. Pilih database: coffee_stock
4. Klik tab: Import
5. Klik: Choose File → Pilih setup.sql
6. Klik: Go
7. Tunggu sampai selesai
8. Kembali ke http://localhost/sistem/
9. Login dengan:
   - Username: admin
   - Password: admin123
```

---

## ⌨️ SOLUSI 3: Command Line (Advanced)

```cmd
# Buka Command Prompt (Run as Administrator)

# Navigate ke MySQL
cd C:\xampp\mysql\bin

# Import database
mysql -u root coffee_stock < C:\xampp\htdocs\sistem\setup.sql
```

---

## 🔍 VERIFIKASI INSTALASI

Setelah install, cek apakah tabel sudah ada:

1. Buka phpMyAdmin
2. Pilih database coffee_stock
3. Seharusnya ada 4 tabel:
   - ✅ users
   - ✅ barang
   - ✅ transaksi_keluar
   - ✅ transaksi_masuk

Jika ada 4 tabel, berarti **instalasi berhasil!** ✓

---

## 🔐 DEFAULT CREDENTIALS

Setelah berhasil install:

| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | Admin |
| staff1 | staff123 | Staff |

---

## 🚨 Jika Masih Error

### Database tidak ada
```
1. Buka phpMyAdmin
2. Klik "Database"
3. Buat database baru: coffee_stock
4. Klik Create
5. Lalu import setup.sql
```

### MySQL tidak berjalan
```
1. Buka XAMPP Control Panel
2. Cek MySQL (harus hijau/running)
3. Jika belum, klik tombol Start
4. Tunggu sampai hijau
5. Coba lagi
```

### File setup.sql tidak ditemukan
```
Pastikan file setup.sql ada di:
C:\xampp\htdocs\sistem\setup.sql

Jika hilang, recreate dari file yang tersedia
```

---

## ✅ CHECKLIST

- [ ] Database coffee_stock sudah dibuat
- [ ] File setup.sql sudah diimport
- [ ] 4 tabel sudah ada (users, barang, dll)
- [ ] Bisa login dengan admin/admin123
- [ ] Dashboard tampil dengan data

---

**Butuh bantuan? Kembali ke INSTALLATION.md atau hubungi admin!** 📞

Jika sudah berhasil install, akses: **http://localhost/sistem/**
