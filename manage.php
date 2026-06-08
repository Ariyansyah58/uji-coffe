<?php
require_once 'config.php';
require_once 'functions.php';

// Cek Login & Role Admin
checkLogin();
if ($_SESSION['role'] !== 'admin') die("Akses Ditolak. Fitur ini hanya untuk Admin.");

$message = '';
$statusClass = '';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
            case 'edit':
                $id = $_POST['barang_id'] ?? null;
                $result = saveBarang($pdo, $_POST, $id);
                $message = $result['message'];
                $statusClass = $result['status'] === 'success' ? 'alert-success' : 'alert-danger';
                break;
            case 'sale':
                $barang_id = intval($_POST['barang_id']);
                $jumlah = intval($_POST['jumlah']);
                $barang = getBarangById($pdo, $barang_id);
                
                if ($barang && $jumlah > 0 && $jumlah <= $barang['stok_sekarang']) {
                    if (logTransaksiKeluar($pdo, $barang_id, $jumlah)) {
                        updateStok($pdo, $barang_id, $barang['stok_sekarang'] - $jumlah);
                        $message = "Penjualan barang " . htmlspecialchars($barang['nama_barang']) . " berhasil dicatat!";
                        $statusClass = 'alert-success';
                    } else {
                        $message = "Gagal mencatat transaksi.";
                        $statusClass = 'alert-danger';
                    }
                } else {
                    $message = "Jumlah tidak valid atau stok tidak mencukupi!";
                    $statusClass = 'alert-danger';
                }
                break;
            case 'delete':
                $result = deleteBarang($pdo, $_POST['barang_id']);
                $message = $result['message'];
                $statusClass = $result['status'] === 'success' ? 'alert-success' : 'alert-danger';
                break;
        }
    }
}

$inventory = getAllBarang($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Inventory - Coffee Shop</title>
    <!-- Google Fonts & Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="custom_styles.css">
    <style>
        .stock-low { background-color: #fff1f2 !important; border-left: 4px solid #ef4444; }
        .user-avatar { width: 40px; height: 40px; border-radius: 12px; background: #f5ebe0; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #6B4C3B; }
    </style>
</head>
<body class="bg-light">
    <div class="page-wrapper d-flex" id="mainWrapper">
        <aside class="sidebar">
            <div class="brand"><i class="fa-solid fa-mug-hot me-2"></i> Uji Tenjo</div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="sidebar-item"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="manage.php" class="sidebar-item active"><i class="fa-solid fa-box"></i> Inventory</a>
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
                    <h5 class="mb-0 fw-bold text-dark">Inventory</h5>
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
                <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-4 rounded shadow-sm border-0 flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold mb-1 text-dark">Daftar Stok Barang</h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a></li>
                            <li class="breadcrumb-item active">Kelola Inventory</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <button class="btn btn-primary px-4 shadow-sm" style="background: #6B4C3B; border:none;" onclick="openAddModal()">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Barang Baru
                    </button>
                </div>
            </div>

        <?php if ($message): ?>
            <div class="alert <?= $statusClass ?> alert-dismissible fade show" role="alert">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-0 table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Harga Jual</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inventory as $item): ?>
                            <tr class="<?= ($item['stok_sekarang'] <= $item['stok_minimum']) ? 'stock-low' : '' ?>">
                                <td class="ps-4"><strong><?= htmlspecialchars($item['nama_barang']) ?></strong></td>
                                <td><span class="badge bg-secondary"><?= $item['kategori'] ?></span></td>
                                <td><?= $item['stok_sekarang'] ?></td>
                                <td><?= $item['satuan'] ?></td>
                                <td>Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                                <td class="text-center action-btns">
                                    <button class="btn btn-sm btn-info text-white" onclick='openSaleModal(<?= json_encode($item) ?>)' title="Catat Penjualan"><i class="fa-solid fa-cart-shopping"></i></button>
                                    <button class="btn btn-sm btn-warning text-white" onclick='editBarang(<?= json_encode($item) ?>)'><i class="fa-solid fa-pen-to-square"></i></button>
                                    <form action="" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="barang_id" value="<?= $item['barang_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit -->
    <div class="modal fade" id="modalBarang" tabindex="-1">
        <div class="modal-dialog">
            <form action="" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add" id="formAction">
                    <input type="hidden" name="barang_id" id="formId">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" id="formNama" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" id="formKategori" class="form-select">
                                <option value="ARABICA">ARABICA</option>
                                <option value="ROBUSTA">ROBUSTA</option>
                                <option value="BAHAN">BAHAN</option>
                                <option value="PACKAGING">PACKAGING</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" id="formSatuan" class="form-control" placeholder="kg, pcs, box" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok Sekarang</label>
                            <input type="number" name="stok_sekarang" id="formStokSekarang" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok Minimum</label>
                            <input type="number" name="stok_minimum" id="formStokMin" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" id="formHarga" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Catat Penjualan -->
    <div class="modal fade" id="modalJual" tabindex="-1">
        <div class="modal-dialog">
            <form action="" method="POST" class="modal-content border-0 shadow">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-cart-plus me-2"></i> Catat Penjualan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="sale">
                    <input type="hidden" name="barang_id" id="saleId">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Barang</label>
                        <input type="text" id="saleNama" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Keluar</label>
                        <div class="input-group">
                            <input type="number" name="jumlah" id="saleJumlah" class="form-control" min="1" required>
                            <span class="input-group-text" id="saleSatuan">unit</span>
                        </div>
                        <small class="text-muted">Stok tersedia: <span id="saleStokMax">0</span></small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white px-4">Catat Penjualan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalElement = document.getElementById('modalBarang');
        const modalObj = new bootstrap.Modal(modalElement);
        const modalSaleObj = new bootstrap.Modal(document.getElementById('modalJual'));

        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Tambah Barang';
            document.getElementById('formAction').value = 'add';
            document.getElementById('formId').value = '';
            document.getElementById('formNama').value = '';
            modalObj.show();
        }

        function editBarang(item) {
            document.getElementById('modalTitle').innerText = 'Edit Barang';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('formId').value = item.barang_id;
            document.getElementById('formNama').value = item.nama_barang;
            document.getElementById('formKategori').value = item.kategori;
            document.getElementById('formSatuan').value = item.satuan;
            document.getElementById('formStokSekarang').value = item.stok_sekarang;
            document.getElementById('formStokMin').value = item.stok_minimum;
            document.getElementById('formHarga').value = item.harga_jual;
            modalObj.show();
        }

        function openSaleModal(item) {
            document.getElementById('saleId').value = item.barang_id;
            document.getElementById('saleNama').value = item.nama_barang;
            document.getElementById('saleSatuan').innerText = item.satuan;
            document.getElementById('saleStokMax').innerText = item.stok_sekarang;
            document.getElementById('saleJumlah').max = item.stok_sekarang;
            modalSaleObj.show();
        }
    </script>
    <script>
        function toggleSidebar() {
            document.getElementById('mainWrapper').classList.toggle('sidebar-toggled');
        }
    </script>
</body>
</html>