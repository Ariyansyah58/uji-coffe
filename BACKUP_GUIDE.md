# 💾 BACKUP & MAINTENANCE

## Database Backup

### Metode 1: Export via phpMyAdmin (Recommended)

1. Buka http://localhost/phpmyadmin
2. Pilih database `coffee_stock`
3. Klik tab "Export"
4. Format: SQL (default)
5. Klik "Go"
6. File akan di-download sebagai `coffee_stock.sql`
7. **Simpan di tempat aman!**

**Restore:**
1. Pilih database coffee_stock
2. Tab "Import" → Choose File → coffee_stock.sql
3. Klik "Go"

---

### Metode 2: Command Line

**Export:**
```bash
mysqldump -u root -p coffee_stock > backup_coffee_stock.sql
```

**Restore:**
```bash
mysql -u root -p coffee_stock < backup_coffee_stock.sql
```

---

## 🔄 Maintenance Tasks

### Daily (Setiap Hari)
- [ ] Catat penjualan harian
- [ ] Monitor barang urgent
- [ ] Check dashboard

### Weekly (Setiap Minggu)
- [ ] Lihat laporan prediksi
- [ ] Review urgent items
- [ ] Update stok manual jika perlu

### Monthly (Setiap Bulan)
- [ ] Backup database
- [ ] Verifikasi prediksi akurat
- [ ] Clean up old transactions
- [ ] Review supplier

### Quarterly (Setiap 3 Bulan)
- [ ] Full database backup
- [ ] Verify system performance
- [ ] Update user passwords
- [ ] Check error logs

---

## 🔐 Security Maintenance

### Change Admin Password
1. Login sebagai admin
2. Edit file (atau buat halaman khusus)
3. Update password di tabel users

**Manual via phpMyAdmin:**
1. Buka phpMyAdmin → coffee_stock → users table
2. Edit row admin
3. Set password dengan bcrypt hash

### Create New User
```php
// Insert query
INSERT INTO users (username, email, password, role) 
VALUES ('newuser', 'email@domain.com', '$2y$10$...', 'staff');

// Hash password in PHP:
$hash = password_hash('password123', PASSWORD_DEFAULT);
```

---

## 📊 Data Cleanup

### Archive Old Transactions
Jika data transaksi terlalu banyak:

```sql
-- Create archive table
CREATE TABLE transaksi_keluar_archive LIKE transaksi_keluar;

-- Move old transactions (contoh: 1 tahun lalu)
INSERT INTO transaksi_keluar_archive 
SELECT * FROM transaksi_keluar 
WHERE tanggal < DATE_SUB(NOW(), INTERVAL 1 YEAR);

-- Delete from main table
DELETE FROM transaksi_keluar 
WHERE tanggal < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

---

## 🐛 Troubleshooting Database

### Check Database Size
```sql
SELECT 
  table_name,
  ROUND(((data_length + index_length) / 1024 / 1024), 2) as size_mb
FROM information_schema.tables
WHERE table_schema = 'coffee_stock';
```

### Optimize Tables
```sql
OPTIMIZE TABLE barang;
OPTIMIZE TABLE transaksi_keluar;
OPTIMIZE TABLE transaksi_masuk;
OPTIMIZE TABLE users;
```

### Check Database Integrity
```sql
CHECK TABLE barang;
CHECK TABLE transaksi_keluar;
CHECK TABLE transaksi_masuk;
CHECK TABLE users;
```

### Repair If Corrupted
```sql
REPAIR TABLE barang;
REPAIR TABLE transaksi_keluar;
```

---

## 📈 Performance Monitoring

### Check Query Performance
1. Buka MySQL slow query log
2. Location: `C:\xampp\mysql\data\` (if enabled)
3. Enable di my.ini:
```ini
[mysqld]
slow_query_log = 1
long_query_time = 2
```

### Monitor Database Connections
```sql
SHOW PROCESSLIST;
SHOW STATUS LIKE 'Threads_connected';
```

---

## 🚨 Emergency Recovery

### Database Corruption
1. Stop MySQL service
2. Locate data directory: `C:\xampp\mysql\data\coffee_stock\`
3. Make backup of corrupted files
4. Try repair via REPAIR TABLE
5. If failed, restore from backup

### Lost Admin Password
1. Access via command line
2. Or restore from backup
3. Or manually update via phpMyAdmin

### System Crash Recovery
1. Restore latest backup
2. Import setup.sql + backup data
3. Verify all tables

---

## 📋 Backup Checklist

**Monthly Backup Routine:**
- [ ] Export database via phpMyAdmin
- [ ] Save to secure location
- [ ] Verify backup file size
- [ ] Test restore on test machine
- [ ] Document backup date
- [ ] Check system logs
- [ ] Verify data integrity
- [ ] Update backup location info

---

## 💡 Pro Tips

1. **Automate Backups** (Advanced)
   - Setup scheduled task di Windows
   - Run MySQL export script weekly

2. **Backup to Cloud** (Recommended)
   - Upload backup ke Google Drive / Dropbox
   - Keep offsite copy

3. **Version Control**
   - Keep multiple backup versions
   - Date-name backup files

4. **Document Backups**
   - Maintain list of backup locations
   - Update recovery procedure docs

---

## 📞 Support

Jika ada masalah dengan database atau backup:
1. Cek error logs
2. Verify MySQL running
3. Check file permissions
4. Restore from latest backup
5. Contact database administrator

---

**Remember: A backup is only useful if you can restore it!**
**Test your backups regularly! 🔒**
