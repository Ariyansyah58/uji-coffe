# 🔐 RESET PASSWORD GUIDE

Jika password default tidak cocok, ikuti panduan ini:

---

## ⚡ QUICK FIX (3 Langkah)

### STEP 1: Generate Password Hash
```
1. Buka: http://localhost/sistem/generate_password.php
2. Lihat hash yang dihasilkan untuk admin123 dan staff123
3. Copy hash tersebut
```

### STEP 2: Update di Database
```
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Login (root, kosong)
3. Pilih database: coffee_stock
4. Klik tabel: users
5. Edit row admin dan staff1
6. Paste hash yang sudah di-copy
7. Klik Go
```

### STEP 3: Login
```
Username: admin
Password: admin123

atau

Username: staff1
Password: staff123
```

---

## 🎯 ALTERNATIVE: Create New User

Jika tidak ingin bersusah payah, buat user baru:

### Via phpMyAdmin SQL Query:

1. Buka phpMyAdmin
2. Klik tab "SQL"
3. Jalankan query ini:

```sql
-- Copy password hash dari generate_password.php terlebih dahulu
-- Ganti HASH_DI_BAWAH dengan hash yang dihasilkan

INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@coffee.com', 'HASH_DI_BAWAH', 'admin'),
('staff', 'staff@coffee.com', 'HASH_DI_BAWAH', 'staff');
```

4. Klik "Go"

---

## 📝 MANUAL: Ganti Password

### Jika sudah bisa login:

1. Login ke sistem
2. Edit user di file atau database manual
3. Update password field dengan hash baru

---

## 🚨 Password Reset Emergency

Jika benar-benar lupa semua password:

### Option 1: Delete Users & Recreate
```sql
DELETE FROM users;

-- Copy hash dari generate_password.php
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@coffee.com', '$2y$10$...hash_di_sini...', 'admin');
```

### Option 2: Reset Manual via SQL
```sql
UPDATE users SET password = '$2y$10$...hash_baru...' WHERE username = 'admin';
```

---

## ℹ️ PASSWORD REFERENCES

**Default Credentials (After Setup):**
- Username: `admin`
- Password: `admin123`

OR

- Username: `staff1`  
- Password: `staff123`

---

## 🔒 SECURITY NOTE

> ⚠️ Jangan bagikan password hash!
> ⚠️ Ganti password default setelah install
> ⚠️ Gunakan password yang kuat

---

## 🆘 Troubleshooting

### "Table users doesn't exist"
- Import setup.sql kembali

### "Access denied"
- Verifikasi MySQL berjalan
- Cek MySQL user/password di config.php

### "Tidak bisa generate hash"
- Pastikan PHP sudah running di XAMPP
- Cek phpinfo() untuk verifikasi

---

**Butuh bantuan? Hubungi administrator!** 📞
