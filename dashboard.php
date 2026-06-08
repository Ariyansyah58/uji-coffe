<?php
include 'config.php';
include 'functions.php';

checkLogin();
validateSession();

$user = getUserInfo($pdo, $_SESSION['user_id']);
$report = getStockReport($pdo);
$sales_summary = getSalesSummary($pdo);
$sales_recap = getSalesRecap($pdo, 7);
$sales_labels = json_encode(array_keys($sales_recap));
$sales_values = json_encode(array_values($sales_recap));
$today_sales = intval($sales_summary['today_sales']);
$week_sales = intval($sales_summary['week_sales']);
$total_transactions = intval($sales_summary['total_transactions']);

$message = '';
$message_type = 'info';
if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
    $message_type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : 'info';
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Stock - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="custom_styles.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { padding: 25px; display: flex; align-items: center; gap: 20px; border-radius: 20px; background: white; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .stat-icon-wrapper { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .stat-value { font-size: 28px; font-weight: 800; line-height: 1.2; }
        .stat-label { font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; }
        .user-avatar { width: 40px; height: 40px; border-radius: 10px; background: #f5ebe0; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #6B4C3B; border: 1px solid #e2e8f0; }
        .chart-container { position: relative; height: 300px; width: 100%; }
        .main-content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
        @media (max-width: 1200px) { .main-content-grid { grid-template-columns: 1fr; } }
        .badge { border-radius: 6px; padding: 5px 10px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-urgent { background: #fff1f2; color: #e11d48; }
        .badge-warn { background: #fffbeb; color: #d97706; }
        .badge-ok { background: #f0fdf4; color: #16a34a; }
        .card h2 { font-size: 1.1rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .table thead th { font-size: 11px; text-transform: uppercase; color: #64748b; border-bottom: 1px solid #f1f5f9; padding: 15px 12px; }
        .table tbody td { padding: 15px 12px; vertical-align: middle; border-bottom: 1px solid #f8fafc; }
    </style>
</head>
<body>
    <div class="page-wrapper" id="mainWrapper">
        <aside class="sidebar">
            <div class="brand"><i class="fa-solid fa-mug-hot me-2"></i> Uji Tenjo</div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="sidebar-item active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="manage.php" class="sidebar-item"><i class="fa-solid fa-box"></i> Inventory</a>
                <a href="laporan.php" class="sidebar-item"><i class="fa-solid fa-file-waveform"></i> Laporan</a>
                <a href="logout.php" class="sidebar-item text-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </nav>
        </aside>
        <main class="main-panel">
            <div class="logo-container">
                <img src="logo.jpg" alt="Uji Tenjo Logo" class="logo-img">
            </div>
            <div class="topbar">
                <div class="d-flex align-items-center">
                    <button class="btn border-0 me-3 text-secondary" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars fs-5"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-dark">Dashboard</h5>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="user-info text-end d-none d-md-block">
                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                        <small class="text-secondary"><?php echo ucfirst($_SESSION['role']); ?></small>
                    </div>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
                </div>
            </div>
            <div class="content-padding">
                <?php if (!empty($message)) : ?>
                    <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show mb-4 rounded-4 border-0 shadow-sm">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-grid">
            <?php
            $urgent = 0;
            $warn = 0;
            $ok = 0;
            
            foreach ($report as $barang) {
                $pred = predictStockOut($pdo, $barang['barang_id']);
                if ($pred['status'] === 'URGENT') {
                    $urgent++;
                } elseif ($pred['status'] === 'WARN') {
                    $warn++;
                } else {
                    $ok++;
                }
            }
            ?>
            
            <div class="stat-card">
                <div class="stat-icon-wrapper" style="background: #fff1f2;">
                    <i class="fa-solid fa-circle-exclamation text-danger"></i>
                </div>
                <div>
                    <div class="stat-value text-danger"><?php echo $urgent; ?></div>
                    <div class="stat-label">Urgent</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon-wrapper" style="background: #fffbeb;">
                    <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                </div>
                <div>
                    <div class="stat-value text-warning"><?php echo $warn; ?></div>
                    <div class="stat-label">Peringatan</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon-wrapper" style="background: #f0fdf4;">
                    <i class="fa-solid fa-circle-check text-success"></i>
                </div>
                <div>
                    <div class="stat-value text-success"><?php echo $ok; ?></div>
                    <div class="stat-label">Aman</div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content-grid">
            <div class="left-column">
                <div class="stat-card py-3 px-4 mb-4 shadow-sm" style="border-left: 4px solid #A9746E;">
                    <div>
                        <div class="stat-value fs-4"><?php echo $today_sales; ?></div>
                        <div class="stat-label" style="font-size: 10px;">Penjualan Hari Ini</div>
                    </div>
                </div>

                <div class="card mb-4">
                    <h2 class="fw-bold"><i class="fa-solid fa-chart-line text-primary"></i> Rekap Penjualan</h2>
                    <div class="chart-container">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="right-column d-flex flex-column gap-3">
                <div class="stat-card py-3 px-4 shadow-sm" style="border-left: 4px solid #38a169;">
                    <div>
                        <div class="stat-value fs-4"><?php echo $week_sales; ?></div>
                        <div class="stat-label" style="font-size: 10px;">Penjualan 7 Hari</div>
                    </div>
                </div>
                <div class="stat-card py-3 px-4 shadow-sm" style="border-left: 4px solid #2d3748;">
                    <div>
                        <div class="stat-value fs-4"><?php echo $total_transactions; ?></div>
                        <div class="stat-label" style="font-size: 10px;">Transaksi Keluar</div>
                    </div>
                </div>
            </div>

            <!-- Prediksi Table Card -->
            <div class="card mb-4" style="grid-column: 1 / -1;">
                <h2 class="fw-bold"><i class="fa-solid fa-magnifying-glass-chart text-warning"></i> Prediksi Stock Out</h2>
                <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Stock Saat Ini</th>
                            <th>Rata-rata/Hari</th>
                            <th>Hari Tersisa</th>
                            <th>Est. Stock Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($report as $barang) {
                            $pred = predictStockOut($pdo, $barang['barang_id']);
                            // Determine badge color
                            if (strpos($pred['status'], 'URGENT') !== false) {
                                $badge_class = 'badge-urgent';
                            } elseif (strpos($pred['status'], 'WARN') !== false) {
                                $badge_class = 'badge-warn';
                            } else {
                                $badge_class = 'badge-ok';
                            }
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($barang['nama_barang']); ?></strong></td>
                            <td><?php echo $pred['stok_sekarang']; ?> <?php echo htmlspecialchars($barang['satuan']); ?></td>
                            <td><?php echo $pred['daily_average']; ?></td>
                            <td>
                                <?php
                                if ($pred['hari_tersisa'] == -1) {
                                    echo '<span class="badge badge-ok">-</span>';
                                } else {
                                    echo '<strong>' . $pred['hari_tersisa'] . '</strong> hari';
                                }
                                ?>
                            </td>
                            <td><?php echo $pred['tanggal_prediksi']; ?></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo $pred['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </div>
            </div>
            
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const salesLabels = <?php echo $sales_labels; ?>;
        const salesValues = <?php echo $sales_values; ?>;

        const ctx = document.getElementById('salesChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: salesLabels,
                    datasets: [{
                        label: 'Jumlah Penjualan',
                        data: salesValues,
                        backgroundColor: 'rgba(107, 76, 59, 0.2)',
                        borderColor: 'rgba(107, 76, 59, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(107, 76, 59, 1)'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' item';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#4a5568' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(203, 213, 225, 0.5)' },
                            ticks: { color: '#4a5568' }
                        }
                    }
                }
            });
        }
    </script>
    <script>
        function toggleSidebar() {
            const wrapper = document.getElementById('mainWrapper');
            wrapper.classList.toggle('sidebar-toggled');
        }
    </script>
</body>
</html>
