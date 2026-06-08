# 🎯 SYSTEM STRUCTURE & NAVIGATION GUIDE

## 📁 File Structure Overview

```
sistem/ (c:\xampp\htdocs\sistem)
│
├── 🔐 AUTHENTICATION FILES
│   ├── index.php              ← Login & Register halaman
│   ├── logout.php             ← Logout function
│   └── config.php             ← Database connection
│
├── 📊 MAIN APPLICATION FILES
│   ├── dashboard.php          ← Main dashboard (semua user)
│   ├── manage.php             ← Kelola barang (admin only)
│   ├── laporan.php            ← Laporan & analisis (admin)
│   └── api.php                ← REST API endpoints
│
├── ⚙️ BACKEND FILES
│   ├── functions.php          ← Helper functions
│   └── config.php             ← Configuration
│
├── 💾 DATABASE
│   └── setup.sql              ← Database schema & sample data
│
└── 📚 DOCUMENTATION
    ├── QUICKSTART.md          ← 5 menit setup guide
    ├── INSTALLATION.md        ← Detailed installation
    ├── README.md              ← User guide
    ├── SUMMARY.md             ← System overview
    ├── BACKUP_GUIDE.md        ← Backup & maintenance
    └── NAVIGATION.md           ← This file
```

---

## 🗺️ USER JOURNEY MAP

### 1️⃣ UNREGISTERED USER
```
http://localhost/sistem/
        ↓
    index.php (Login Page)
    ├─ Tab: LOGIN
    │   ├─ Enter username + password
    │   └─ Click "Login" → Dashboard
    │
    └─ Tab: REGISTER (Opsional)
        ├─ Fill registration form
        └─ Click "Daftar" → Back to Login
```

### 2️⃣ REGISTERED USER (STAFF)
```
index.php (Login)
    ↓
dashboard.php (Main Dashboard)
    ├─ View statistics
    ├─ View predictions table
    └─ Log sales (Catat Penjualan)
         ├─ Select barang
         ├─ Enter quantity
         └─ Submit
```

### 3️⃣ ADMIN USER
```
index.php (Login)
    ↓
dashboard.php (Dashboard)
    ├─ All staff features +
    │
    ├─ manage.php (Kelola Barang)
    │   ├─ Add new item
    │   ├─ Edit item
    │   ├─ Delete item
    │   └─ View all items
    │
    ├─ laporan.php (Laporan)
    │   ├─ View all predictions
    │   ├─ View statistics
    │   └─ Print report
    │
    └─ logout.php (Logout)
```

---

## 🔗 NAVIGATION MENU

### Dashboard Navbar (Setelah Login)
```
┌─────────────────────────────────────────────────────┐
│ ☕ Coffee Stock  │         User Avatar │ Logout      │
└─────────────────────────────────────────────────────┘
```

### Dashboard Sub-Menu
```
[Dashboard] [Kelola Barang*] [Laporan*]
             * Admin only
```

---

## 📋 PAGE FLOW DIAGRAM

```
START
  │
  ├─→ index.php
  │     │
  │     ├─→ [LOGIN SUCCESS] → dashboard.php
  │     │
  │     └─→ [REGISTER] → (create user)
  │
  └─→ dashboard.php (if already logged in)
        │
        ├─→ [VIEW PREDICTIONS] (all roles)
        │
        ├─→ [LOG SALES] (all roles)
        │
        ├─→ [KELOLA BARANG] → manage.php (admin only)
        │   ├─→ [ADD BARANG]
        │   ├─→ [EDIT BARANG]
        │   └─→ [DELETE BARANG]
        │
        ├─→ [LAPORAN] → laporan.php (admin only)
        │   └─→ [PRINT REPORT]
        │
        └─→ [LOGOUT] → logout.php → index.php
```

---

## 🎮 INTERACTIVE ELEMENTS

### Login Page (index.php)
```
┌─────────────────────────────┐
│   ☕ Coffee Stock           │
│ Sistem Prediksi Stock Out  │
├─────────────────────────────┤
│ [LOGIN] [REGISTER]         │
├─────────────────────────────┤
│ Username: [______]          │
│ Password: [______]          │
│ [✓] Ingat saya             │
│ [Login Button]              │
└─────────────────────────────┘
```

### Dashboard (dashboard.php)
```
┌─────────────────────────────────────────────┐
│           DASHBOARD                         │
├─────────────────────────────────────────────┤
│
│ STATISTICS:
│ ┌──────────────┬──────────────┬──────────────┐
│ │ Barang Urgent│ Peringatan   │ Barang Aman │
│ │      5       │      3       │      10      │
│ └──────────────┴──────────────┴──────────────┘
│
│ PREDICTIONS TABLE:
│ ┌───────────────────────────────────────────────┐
│ │ Barang │ Stock │ Rata/Hari │ Hari │ Status   │
│ ├───────────────────────────────────────────────┤
│ │ Kopi A │  50   │    2.5    │  20  │ OK   ✓  │
│ │ Kopi B │  15   │    2.0    │   7  │ WARN ⚠ │
│ │ Susu   │   8   │    1.5    │   5  │ URGENT🔴│
│ └───────────────────────────────────────────────┘
│
│ LOG SALES FORM:
│ ├─ Select: [Pilih Barang ▼]
│ ├─ Quantity: [5]
│ └─ [Log Sales]
│
└─────────────────────────────────────────────┘
```

### Management (manage.php - Admin Only)
```
┌─────────────────────────────────────┐
│ KELOLA BARANG                       │
├─────────────────────────────────────┤
│ ADD NEW ITEM FORM:                 │
│ ├─ Nama: [_________________]       │
│ ├─ Kategori: [__________]          │
│ ├─ Satuan: [__________]            │
│ ├─ Stock: [___]                    │
│ ├─ Min: [___]                      │
│ ├─ Harga: [___________]            │
│ └─ [Add Item]                      │
│
│ ITEMS TABLE:
│ ┌──────────────────────────────────┐
│ │ Nama │ Kategori │ Stock │ Action │
│ ├──────────────────────────────────┤
│ │ Kopi │ Arabica  │  50   │[Edit]  │
│ │ ...  │ ...      │  ...  │[Delete]│
│ └──────────────────────────────────┘
│
└─────────────────────────────────────┘
```

### Reports (laporan.php - Admin Only)
```
┌──────────────────────────────────────┐
│ LAPORAN PREDIKSI STOCK              │
├──────────────────────────────────────┤
│ STATISTIK:
│ ┌────────────┬────────────┬──────────┐
│ │ Total Items│ Total Stock│ Urgent   │
│ │    100     │   1500 kg  │    8     │
│ └────────────┴────────────┴──────────┘
│
│ DETAILED PREDICTIONS TABLE:
│ ├─ [Barang A] [Stock] [Avg] [Days] [Status]
│ ├─ [Barang B] [Stock] [Avg] [Days] [Status]
│ └─ [Barang C] [Stock] [Avg] [Days] [Status]
│
│ SUMMARY:
│ ├─ Report Date: 24/05/2026
│ ├─ Total Items: 100
│ ├─ Urgent Items: 8
│ ├─ Total Value: Rp X,XXX,XXX
│ └─ [Print]
│
└──────────────────────────────────────┘
```

---

## 🔄 DATA FLOW

```
USER ACTION
    │
    ├─→ FORM SUBMISSION
    │       ├─→ functions.php (validation)
    │       ├─→ Database (INSERT/UPDATE/DELETE)
    │       └─→ Redirect to page
    │
    ├─→ PAGE VIEW REQUEST
    │       ├─→ functions.php (fetch data)
    │       ├─→ Display in HTML/CSS
    │       └─→ Render page
    │
    └─→ API REQUEST
            ├─→ api.php (handle action)
            ├─→ JSON response
            └─→ Return to client
```

---

## 🔐 ACCESS CONTROL

### Role-Based Access
```
PUBLIC (No Login):
├─ /index.php (Login page)
└─ /index.php (Register page)

AUTHENTICATED (All Users):
├─ /dashboard.php (View predictions)
├─ /dashboard.php (Log sales)
├─ /logout.php
└─ /api.php (Read operations)

ADMIN ONLY:
├─ /manage.php (Kelola barang)
├─ /laporan.php (Reports)
└─ /api.php (Write operations)
```

### Session Control
- Session timeout: 30 minutes inactivity
- Auto logout if session expired
- Session validation on every page

---

## 📊 API ENDPOINTS

```
Base URL: http://localhost/sistem/api.php

GET Endpoints:
├─ ?action=get_prediction&barang_id=1
├─ ?action=get_all_predictions
├─ ?action=get_stats
└─ ?action=get_barang&barang_id=1

POST Endpoints:
└─ ?action=add_transaction
   ├─ Parameters: barang_id, jumlah
   └─ Returns: JSON response
```

---

## 🎯 KEY FEATURES LOCATION

| Feature | Location | Role |
|---------|----------|------|
| Login | index.php | Public |
| Register | index.php | Public |
| Dashboard | dashboard.php | All |
| Predictions | dashboard.php | All |
| Log Sales | dashboard.php | All |
| Item Management | manage.php | Admin |
| Reports | laporan.php | Admin |
| API Access | api.php | Auth |
| Logout | logout.php | All |

---

## 🚀 QUICK NAVIGATION TIPS

### Via Navbar
```
Click: ☕ Coffee Stock
  → Dashboard (always available)

Click: [Dashboard] [Kelola Barang*] [Laporan*]
  → Navigate to different sections
  *Admin only

Click: User Avatar
  → Shows current user info

Click: [Logout]
  → Logout & back to login
```

### Using Browser Back/Forward
- ✓ Works on most pages
- ⚠️ Avoids form re-submission
- ✓ Maintains session

### Bookmark Important Pages
```
- http://localhost/sistem/dashboard.php (Dashboard)
- http://localhost/sistem/laporan.php (Reports)
- http://localhost/sistem/manage.php (Management)
```

---

## 📱 RESPONSIVE DESIGN

### Desktop (1200px+)
- Full navbar with all options
- Multi-column layouts
- Full feature access

### Tablet (768px-1199px)
- Responsive grid
- Stack cards if needed
- Touch-friendly buttons

### Mobile (< 768px)
- Single column layout
- Hamburger menu (if implemented)
- Touch-optimized
- Simplified forms

---

## 🔍 URL REFERENCE

```
http://localhost/sistem/              → Login page
http://localhost/sistem/index.php      → Login page
http://localhost/sistem/dashboard.php  → Dashboard
http://localhost/sistem/manage.php     → Manage items
http://localhost/sistem/laporan.php    → Reports
http://localhost/sistem/logout.php     → Logout
http://localhost/sistem/api.php        → API
```

---

## ⌨️ KEYBOARD SHORTCUTS

```
Enter          → Submit form (login/register)
Tab            → Navigate between fields
Ctrl+P         → Print report (laporan.php)
F5             → Refresh page
Ctrl+Shift+R   → Hard refresh
```

---

## 🎓 LEARNING PATH

### For New Users:
1. Read QUICKSTART.md (5 min)
2. Login to dashboard
3. View predictions
4. Log a sale
5. Explore reports

### For Admins:
1. Complete user learning path
2. Learn to add/edit items
3. Manage users (if available)
4. Monitor reports
5. Setup backup routine

### For Developers:
1. Read README.md
2. Review code structure
3. Check functions.php
4. Study database schema (setup.sql)
5. Review api.php

---

**Happy Navigation! 🗺️✨**
