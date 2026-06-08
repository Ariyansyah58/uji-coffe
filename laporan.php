<?php
include 'config.php';
include 'functions.php';

checkLogin();
validateSession();

// Check if user is admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$report = getStockReport($pdo);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Stock - Laporan Analisis</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="custom_styles.css">
    <style>
        /* Mencegah browser menghilangkan warna saat print */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .user-avatar { width: 40px; height: 40px; border-radius: 12px; background: #f5ebe0; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #6B4C3B; border: 1px solid #e2e8f0; }
        .stats { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 30px; }
        .stat-card { flex: 1; min-width: 250px; background: white; padding: 20px; border-radius: 16px; border: 1px solid #f1f5f9; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .stat-icon-wrapper {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.2rem;
        }
        .stat-value {
            font-size: 22px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 2px;
        }
        .stat-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }
        .table thead th { 
            background: transparent; 
            padding: 15px 12px; 
            font-size: 11px; 
            font-weight: 700; 
            text-transform: uppercase; 
            color: #64748b; 
            border-bottom: 1px solid #f1f5f9;
        }
        .badge { border-radius: 8px; padding: 6px 12px; font-size: 11px; font-weight: 700; }
        .badge-urgent { background: #fff1f2; color: #e11d48; }
        .badge-warn { background: #fffbeb; color: #d97706; }
        .badge-ok { background: #f0fdf4; color: #16a34a; }

        @media print {
            .sidebar, .btn-no-print, .breadcrumb, .topbar, .modal, .logo-container { display: none !important; }
            .main-panel { width: 100%; padding: 0 !important; background: white; }
            .page-wrapper { display: block; background: white; }
            .content-padding { padding: 0 !important; }
            .card { border: 1px solid #eee !important; box-shadow: none !important; border-radius: 0 !important; }
            .stat-card { border: 1px solid #eee !important; background: white !important; }
            .table thead th { background-color: #f8fafc !important; color: black !important; border: 1px solid #e2e8f0 !important; }
            .table td { border: 1px solid #e2e8f0 !important; }
            .badge { border: none !important; padding: 2px 4px !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body>
    <div class="page-wrapper" id="mainWrapper">
        <aside class="sidebar">
            <div class="brand"><i class="fa-solid fa-mug-hot me-2"></i> Uji Tenjo</div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="sidebar-item"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="manage.php" class="sidebar-item"><i class="fa-solid fa-box"></i> Inventory</a>
                <a href="laporan.php" class="sidebar-item active"><i class="fa-solid fa-file-waveform"></i> Laporan</a>
                <a href="logout.php" class="sidebar-item text-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </nav>
        </aside>

        <main class="main-panel">
            <div class="logo-container">
                <img src="logo.jpg" alt="Uji Tenjo Logo" class="logo-img">
            </div>
            <div class="topbar btn-no-print">
                <div class="d-flex align-items-center">
                    <button class="btn border-0 me-3 text-secondary" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars fs-5"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-dark">Laporan Analisis</h5>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="user-info text-end d-none d-md-block">
                        <div class="fw-semibold text-dark"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                        <small class="text-secondary"><?php echo ucfirst($_SESSION['role']); ?></small>
                    </div>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
                </div>
            </div>
            <div class="content-padding">
                <!-- Kop Surat Laporan (Hanya muncul saat diprint) -->
                <div class="d-none d-print-block text-center mb-5 pb-3 border-bottom">
                    <h2 class="fw-bold mb-1">COFFEE SHOP STOCK REPORT</h2>
                    <p class="text-muted mb-0 small">Dicetak pada: <?= date('d/m/Y H:i') ?> | Operator: <?= htmlspecialchars($_SESSION['username']) ?></p>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 btn-no-print flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">Data Prediksi</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item active">Laporan</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="export.php?type=excel" class="btn btn-success px-3 shadow-sm" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa-solid fa-file-excel me-1"></i> Excel
                    </a>
                    <a href="export.php?type=word" class="btn btn-primary px-3 shadow-sm" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa-solid fa-file-word me-1"></i> Word
                    </a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <?php
                $total_barang = 0;
                $total_stok = 0;
                $urgent_count = 0;
                $total_value = 0;

                foreach ($report as $barang) {
                    $total_barang++;
                    $total_stok += $barang['stok_sekarang'];
                    $total_value += ($barang['stok_sekarang'] * $barang['harga_jual']);
                    
                    $pred = predictStockOut($pdo, $barang['barang_id']);
                    if (strpos($pred['status'], 'URGENT') !== false) {
                        $urgent_count++;
                    }
                }
                ?>
                <div class="col-md-4">
                    <div class="stat-card" style="border-bottom: 3px solid #d4a373;">
                        <div class="stat-icon-wrapper" style="background: rgba(212, 163, 115, 0.1);">
                            <i class="fa-solid fa-layer-group" style="color: #d4a373;"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?= $total_barang ?></div>
                            <div class="stat-label">Total Barang</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card" style="border-bottom: 3px solid #10b981;">
                        <div class="stat-icon-wrapper" style="background: rgba(16, 185, 129, 0.1);">
                            <i class="fa-solid fa-cubes-stacked" style="color: #10b981;"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?= number_format($total_stok, 0, ',', '.') ?></div>
                            <div class="stat-label">Total Stok</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card" style="border-bottom: 3px solid #f43f5e;">
                        <div class="stat-icon-wrapper" style="background: rgba(244, 63, 94, 0.1);">
                            <i class="fa-solid fa-triangle-exclamation" style="color: #f43f5e;"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?= $urgent_count ?></div>
                            <div class="stat-label">Barang Urgent</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4 bg-white">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 text-dark fw-bold"><i class="fa-solid fa-magnifying-glass-chart me-2 text-warning"></i> Detail Prediksi Ketersediaan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th>Kategori</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Avg/Hari</th>
                                    <th>Hari Tersisa</th>
                                    <th>Estimasi Habis</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($report as $barang): 
                                    $pred = predictStockOut($pdo, $barang['barang_id']);
                                    $badge_class = strpos($pred['status'], 'URGENT') !== false ? 'badge-urgent' : 
                                                  (strpos($pred['status'], 'WARN') !== false ? 'badge-warn' : 'badge-ok');
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($barang['nama_barang']) ?></strong></td>
                                    <td><span class="text-muted"><?= htmlspecialchars($barang['kategori']) ?></span></td>
                                    <td><?= $barang['stok_sekarang'] ?> <?= $barang['satuan'] ?></td>
                                    <td><?= $pred['daily_average'] ?></td>
                                    <td><?= ($pred['hari_tersisa'] == -1) ? '-' : $pred['hari_tersisa'] . ' hari' ?></td>
                                    <td><?= $pred['tanggal_prediksi'] ?></td>
                                    <td>
                                        <span class="badge <?= $badge_class ?> d-print-none"><?= $pred['status'] ?></span>
                                        <span class="d-none d-print-inline fw-bold text-uppercase" style="font-size: 10px;">[<?= $pred['status'] ?>]</span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3 fw-bold text-dark"><i class="fa-solid fa-vault me-2 text-success"></i> Ringkasan Nilai Aset</h5>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>Tanggal Cetak:</span>
                        <strong><?= date('d/m/Y H:i') ?></strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 fs-5">
                        <span>Total Nilai Inventaris:</span>
                        <strong class="text-success">Rp <?= number_format($total_value, 0, ',', '.') ?></strong>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const wrapper = document.getElementById('mainWrapper');
            wrapper.classList.toggle('sidebar-toggled');
        }
    </script>
</body>
</html>
