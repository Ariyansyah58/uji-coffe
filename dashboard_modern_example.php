<?php
// Ini adalah contoh file, asumsikan Anda sudah memiliki koneksi DB dan fungsi-fungsi helper
// Sertakan file konfigurasi dan fungsi
require_once 'config.php';
require_once 'functions.php';

// Asumsikan user sudah login dan session divalidasi
// checkLogin();
// validateSession();

// $userInfo = getUserInfo($pdo, $_SESSION['user_id']);
// $role = $userInfo['role'];

// Data dummy untuk demonstrasi
$barangList = [
    ['barang_id' => 1, 'nama_barang' => 'Biji Kopi Arabica', 'stok_sekarang' => 50, 'satuan' => 'kg', 'stok_minimum' => 10],
    ['barang_id' => 2, 'nama_barang' => 'Susu Full Cream', 'stok_sekarang' => 5, 'satuan' => 'liter', 'stok_minimum' => 10],
    ['barang_id' => 3, 'nama_barang' => 'Gula Pasir', 'stok_sekarang' => 20, 'satuan' => 'kg', 'stok_minimum' => 5],
];

function predictStockOutDummy($barang) {
    // Ini adalah fungsi dummy, Anda akan menggunakan fungsi predictStockOut() yang sebenarnya
    if ($barang['barang_id'] == 2) { // Susu Full Cream
        return ['status' => 'URGENT', 'hari_tersisa' => 2, 'tanggal_prediksi' => date('d M Y', strtotime('+2 days'))];
    } elseif ($barang['barang_id'] == 3) { // Gula Pasir
        return ['status' => 'WARN', 'hari_tersisa' => 5, 'tanggal_prediksi' => date('d M Y', strtotime('+5 days'))];
    }
    return ['status' => 'OK', 'hari_tersisa' => 15, 'tanggal_prediksi' => date('d M Y', strtotime('+15 days'))];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Modern - Coffee Shop Stock Prediction</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons (Optional, tapi sangat direkomendasikan) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS Anda -->
    <link rel="stylesheet" href="assets/css/custom_styles.css">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar (Contoh) -->
        <div class="bg-dark text-white p-3" id="sidebar-wrapper" style="width: 250px;">
            <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
                <i class="bi bi-cup-hot-fill me-2"></i>Coffee Stock
            </div>
            <div class="list-group list-group-flush my-3">
                <a href="#" class="list-group-item list-group-item-action bg-transparent second-text active">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent second-text fw-bold">
                    <i class="bi bi-box-seam me-2"></i>Kelola Barang
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent second-text fw-bold">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan
                </a>
                <a href="#" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper" class="flex-grow-1">
            <nav class="navbar navbar-expand-lg navbar-light bg-light py-4 px-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-list primary-text fs-4 me-3" id="menu-toggle"></i>
                    <h2 class="fs-2 m-0">Dashboard Prediksi</h2>
                </div>
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle second-text fw-bold" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-fill me-2"></i>Admin
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><a class="dropdown-item" href="#">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="container-fluid px-4">
                <div class="row g-3 my-2">
                    <!-- Contoh Card Statistik -->
                    <div class="col-md-3">
                        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
                            <div>
                                <h3 class="fs-2">120</h3>
                                <p class="fs-5">Total Barang</p>
                            </div>
                            <i class="bi bi-boxes fs-1 primary-text"></i>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
                            <div>
                                <h3 class="fs-2">3</h3>
                                <p class="fs-5">Urgent Items</p>
                            </div>
                            <i class="bi bi-exclamation-triangle-fill fs-1 text-danger"></i>
                        </div>
                    </div>
                    <!-- Tambahkan card lain sesuai kebutuhan -->
                </div>

                <div class="row my-5">
                    <h3 class="fs-4 mb-3">Prediksi Stock Out</h3>
                    <div class="col">
                        <div class="table-responsive">
                            <table class="table bg-white rounded shadow-sm table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" width="50">#</th>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col">Stok Sekarang</th>
                                        <th scope="col">Stok Minimum</th>
                                        <th scope="col">Hari Tersisa</th>
                                        <th scope="col">Prediksi Habis</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($barangList as $index => $barang): ?>
                                        <?php $prediction = predictStockOutDummy($barang); ?>
                                        <tr>
                                            <th scope="row"><?= $index + 1 ?></th>
                                            <td><?= htmlspecialchars($barang['nama_barang']) ?></td>
                                            <td><?= $barang['stok_sekarang'] ?> <?= htmlspecialchars($barang['satuan']) ?></td>
                                            <td><?= $barang['stok_minimum'] ?> <?= htmlspecialchars($barang['satuan']) ?></td>
                                            <td><?= $prediction['hari_tersisa'] >= 0 ? $prediction['hari_tersisa'] . ' hari' : 'N/A' ?></td>
                                            <td><?= $prediction['tanggal_prediksi'] ?></td>
                                            <td>
                                                <?php
                                                $badge_class = '';
                                                if ($prediction['status'] == 'URGENT') $badge_class = 'bg-danger';
                                                elseif ($prediction['status'] == 'WARN') $badge_class = 'bg-warning text-dark';
                                                else $badge_class = 'bg-success';
                                                ?>
                                                <span class="badge <?= $badge_class ?>"><?= $prediction['status'] ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Form Catat Penjualan (Contoh) -->
                <div class="row my-5">
                    <h3 class="fs-4 mb-3">Catat Penjualan Harian</h3>
                    <div class="col-lg-6">
                        <div class="p-4 bg-white shadow-sm rounded">
                            <form action="#" method="POST">
                                <div class="mb-3">
                                    <label for="barang_id" class="form-label">Pilih Barang</label>
                                    <select class="form-select" id="barang_id" name="barang_id" required>
                                        <option value="">-- Pilih Barang --</option>
                                        <?php foreach ($barangList as $barang): ?>
                                            <option value="<?= $barang['barang_id'] ?>"><?= htmlspecialchars($barang['nama_barang']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="jumlah_keluar" class="form-label">Jumlah Terjual</label>
                                    <input type="number" class="form-control" id="jumlah_keluar" name="jumlah_keluar" min="1" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Catat Penjualan</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- /#page-content-wrapper -->
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- Custom JS Anda (jika ada) -->
    <script>
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");

        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };
    </script>
</body>
</html>