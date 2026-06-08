<?php

/**
 * Helper functions for Inventory Management
 */

/**
 * Memastikan user sudah login
 */
function checkLogin() {
    // Session sudah dijalankan di config.php, jadi tinggal cek isinya
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }
}

/**
 * Hash password untuk keamanan
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verifikasi password saat login
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Validasi session timeout
 */
function validateSession() {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        header("Location: index.php?msg=Sesi telah berakhir, silakan login kembali&type=error");
        exit();
    }
    $_SESSION['last_activity'] = time();
}

/**
 * Ambil info user
 */
function getUserInfo($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

/**
 * Ringkasan Penjualan
 */
function getSalesSummary($pdo) {
    $today = date('Y-m-d');
    $last_week = date('Y-m-d', strtotime('-7 days'));
    
    $res = [];
    $res['today_sales'] = $pdo->query("SELECT SUM(jumlah_keluar) FROM transaksi_keluar WHERE DATE(tanggal) = '$today'")->fetchColumn() ?: 0;
    $res['week_sales'] = $pdo->query("SELECT SUM(jumlah_keluar) FROM transaksi_keluar WHERE DATE(tanggal) >= '$last_week'")->fetchColumn() ?: 0;
    $res['total_transactions'] = $pdo->query("SELECT COUNT(*) FROM transaksi_keluar")->fetchColumn() ?: 0;
    
    return $res;
}

/**
 * Rekap Penjualan 7 Hari (untuk Chart)
 */
function getSalesRecap($pdo, $days = 7) {
    $data = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $label = date('D', strtotime($date));
        $stmt = $pdo->prepare("SELECT SUM(jumlah_keluar) FROM transaksi_keluar WHERE DATE(tanggal) = ?");
        $stmt->execute([$date]);
        $val = $stmt->fetchColumn() ?: 0;
        $data[$label] = (int)$val;
    }
    return $data;
}

/**
 * Log Transaksi Keluar
 */
function logTransaksiKeluar($pdo, $barang_id, $jumlah) {
    $stmt = $pdo->prepare("INSERT INTO transaksi_keluar (barang_id, jumlah_keluar) VALUES (?, ?)");
    return $stmt->execute([$barang_id, $jumlah]);
}

/**
 * Update Stok
 */
function updateStok($pdo, $barang_id, $stok_baru) {
    $stmt = $pdo->prepare("UPDATE barang SET stok_sekarang = ? WHERE barang_id = ?");
    return $stmt->execute([$stok_baru, $barang_id]);
}

/**
 * Algoritma Prediksi Stock Out
 */
function predictStockOut($pdo, $barang_id) {
    $stmt = $pdo->prepare("SELECT * FROM barang WHERE barang_id = ?");
    $stmt->execute([$barang_id]);
    $barang = $stmt->fetch();
    
    if (!$barang) return ['status' => 'Data tidak ditemukan', 'stok_sekarang' => 0, 'daily_average' => 0, 'hari_tersisa' => -1, 'tanggal_prediksi' => 'N/A'];

    $stok = $barang['stok_sekarang'];
    
    $stmt = $pdo->prepare("SELECT SUM(jumlah_keluar) FROM transaksi_keluar WHERE barang_id = ? AND tanggal >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stmt->execute([$barang_id]);
    $total_7_hari = $stmt->fetchColumn() ?: 0;
    
    $daily_avg = round($total_7_hari / 7, 2);
    
    $hari_tersisa = ($daily_avg > 0) ? floor($stok / $daily_avg) : -1;
    
    $status = 'OK';
    if ($hari_tersisa >= 0 && $hari_tersisa <= 3) {
        $status = 'URGENT';
    } elseif ($hari_tersisa > 3 && $hari_tersisa <= 7) {
        $status = 'WARN';
    }
    
    $tanggal_prediksi = ($hari_tersisa >= 0) ? date('d M Y', strtotime("+$hari_tersisa days")) : 'N/A';

    return [
        'stok_sekarang' => $stok,
        'daily_average' => $daily_avg,
        'hari_tersisa' => $hari_tersisa,
        'tanggal_prediksi' => $tanggal_prediksi,
        'status' => $status
    ];
}

/**
 * Mengambil laporan stok (semua barang)
 */
function getStockReport($pdo) {
    return getAllBarang($pdo);
}

/**
 * Mengambil semua daftar barang
 */
function getAllBarang($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM barang ORDER BY nama_barang ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching barang: " . $e->getMessage());
        return [];
    }
}

/**
 * Mengambil detail satu barang berdasarkan ID
 */
function getBarangById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM barang WHERE barang_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Menambah atau Memperbarui Barang (Upsert Logic)
 */
function saveBarang($pdo, $data, $id = null) {
    try {
        // Validasi Dasar
        if (empty($data['nama_barang']) || $data['harga_jual'] < 0) {
            return ['status' => 'error', 'message' => 'Data tidak valid.'];
        }

        if ($id) {
            // Update
            $sql = "UPDATE barang SET 
                    nama_barang = :nama, 
                    kategori = :kategori, 
                    satuan = :satuan, 
                    stok_minimum = :min_stok, 
                    harga_jual = :harga 
                    WHERE barang_id = :id";
            $params = [
                ':nama' => htmlspecialchars($data['nama_barang']),
                ':kategori' => $data['kategori'],
                ':satuan' => $data['satuan'],
                ':min_stok' => (int)$data['stok_minimum'],
                ':harga' => (float)$data['harga_jual'],
                ':id' => $id
            ];
        } else {
            // Insert
            $sql = "INSERT INTO barang (nama_barang, kategori, satuan, stok_sekarang, stok_minimum, harga_jual) 
                    VALUES (:nama, :kategori, :satuan, :stok, :min_stok, :harga)";
            $params = [
                ':nama' => htmlspecialchars($data['nama_barang']),
                ':kategori' => $data['kategori'],
                ':satuan' => $data['satuan'],
                ':stok' => (int)$data['stok_sekarang'],
                ':min_stok' => (int)$data['stok_minimum'],
                ':harga' => (float)$data['harga_jual']
            ];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return ['status' => 'success', 'message' => 'Data barang berhasil disimpan.'];
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        return ['status' => 'error', 'message' => 'Terjadi kesalahan sistem.'];
    }
}

/**
 * Menghapus barang
 */
function deleteBarang($pdo, $id) {
    try {
        // Cek apakah ada transaksi terkait sebelum menghapus (optional tapi disarankan)
        $stmt = $pdo->prepare("DELETE FROM barang WHERE barang_id = ?");
        $stmt->execute([$id]);
        return ['status' => 'success', 'message' => 'Barang berhasil dihapus.'];
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            return ['status' => 'error', 'message' => 'Barang tidak bisa dihapus karena memiliki data transaksi.'];
        }
        return ['status' => 'error', 'message' => 'Gagal menghapus barang.'];
    }
}
?>