<?php
header('Content-Type: application/json');
session_start();
include 'config.php';
include 'functions.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$action = $_GET['action'] ?? '';

// Get Prediction Data
if ($action == 'get_prediction') {
    $barang_id = intval($_GET['barang_id'] ?? 0);
    
    if ($barang_id > 0) {
        $pred = predictStockOut($conn, $barang_id);
        $barang = getBarangDetail($conn, $barang_id);
        
        echo json_encode([
            'success' => true,
            'data' => array_merge($pred, [
                'barang_id' => $barang_id,
                'nama_barang' => $barang['nama_barang'],
                'satuan' => $barang['satuan']
            ])
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid barang_id']);
    }
}

// Get All Predictions
elseif ($action == 'get_all_predictions') {
    $predictions = [];
    $report = getStockReport($conn);
    
    while ($barang = $report->fetch_assoc()) {
        $pred = predictStockOut($conn, $barang['barang_id']);
        $predictions[] = array_merge($pred, [
            'barang_id' => $barang['barang_id'],
            'nama_barang' => $barang['nama_barang']
        ]);
    }
    
    echo json_encode([
        'success' => true,
        'data' => $predictions
    ]);
}

// Add Transaction
elseif ($action == 'add_transaction' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $barang_id = intval($_POST['barang_id'] ?? 0);
    $jumlah = intval($_POST['jumlah'] ?? 0);
    
    if ($barang_id > 0 && $jumlah > 0) {
        logTransaksiKeluar($conn, $barang_id, $jumlah);
        $barang = getBarangDetail($conn, $barang_id);
        $stok_baru = $barang['stok_sekarang'] - $jumlah;
        updateStok($conn, $barang_id, max(0, $stok_baru));
        
        echo json_encode([
            'success' => true,
            'message' => 'Transaksi berhasil dicatat'
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
    }
}

// Get Statistics
elseif ($action == 'get_stats') {
    $report = getStockReport($conn);
    $stats = [
        'total_barang' => 0,
        'urgent' => 0,
        'warn' => 0,
        'ok' => 0,
        'total_stok' => 0,
        'total_value' => 0
    ];
    
    while ($barang = $report->fetch_assoc()) {
        $stats['total_barang']++;
        $stats['total_stok'] += $barang['stok_sekarang'];
        $stats['total_value'] += ($barang['stok_sekarang'] * $barang['harga_jual']);
        
        $pred = predictStockOut($conn, $barang['barang_id']);
        if (strpos($pred['status'], 'URGENT') !== false) {
            $stats['urgent']++;
        } elseif (strpos($pred['status'], 'WARN') !== false) {
            $stats['warn']++;
        } else {
            $stats['ok']++;
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $stats
    ]);
}

// Get Barang Details
elseif ($action == 'get_barang') {
    $barang_id = intval($_GET['barang_id'] ?? 0);
    
    if ($barang_id > 0) {
        $barang = getBarangDetail($conn, $barang_id);
        echo json_encode([
            'success' => true,
            'data' => $barang
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid barang_id']);
    }
}

else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid action']);
}

?>
