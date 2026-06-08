<?php
require_once 'config.php';
require_once 'functions.php';

checkLogin();
if ($_SESSION['role'] !== 'admin') {
    die("Akses Ditolak");
}

$type = $_GET['type'] ?? '';
$report = getStockReport($pdo);
$filename = "Laporan_Stok_" . date('Ymd_His');

if ($type === 'excel') {
    // Export ke Excel (CSV format agar kompatibel dan ringan)
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename . '.csv');
    
    $output = fopen('php://output', 'w');
    
    // Header Kolom
    fputcsv($output, ['Nama Barang', 'Kategori', 'Stok Saat Ini', 'Satuan', 'Rata-rata/Hari', 'Hari Tersisa', 'Estimasi Habis', 'Status']);
    
    foreach ($report as $barang) {
        $pred = predictStockOut($pdo, $barang['barang_id']);
        fputcsv($output, [
            $barang['nama_barang'],
            $barang['kategori'],
            $barang['stok_sekarang'],
            $barang['satuan'],
            $pred['daily_average'],
            ($pred['hari_tersisa'] == -1 ? '-' : $pred['hari_tersisa']),
            $pred['tanggal_prediksi'],
            $pred['status']
        ]);
    }
    fclose($output);
    exit();

} elseif ($type === 'word') {
    // Export ke Word (HTML format yang dikenali oleh MS Word)
    header("Content-type: application/vnd.ms-word");
    header("Content-Disposition: attachment;Filename=" . $filename . ".doc");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "<html>";
    echo "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=Windows-1252\">";
    echo "<body>";
    echo "<div style='text-align:center'>
            <h2>COFFEE SHOP STOCK REPORT</h2>
            <p>Tanggal Laporan: " . date('d/m/Y H:i') . "</p>
          </div>";
    
    echo "<table border='1' cellpadding='5' style='width:100%; border-collapse:collapse;'>
            <thead>
                <tr style='background-color:#f2f2f2'>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Avg/Hari</th>
                    <th>Hari Sisa</th>
                    <th>Estimasi Habis</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>";
    
    foreach ($report as $barang) {
        $pred = predictStockOut($pdo, $barang['barang_id']);
        $statusColor = ($pred['status'] === 'URGENT') ? 'color:red' : (($pred['status'] === 'WARN') ? 'color:orange' : 'color:green');
        
        echo "<tr>
                <td>" . htmlspecialchars($barang['nama_barang']) . "</td>
                <td>" . htmlspecialchars($barang['kategori']) . "</td>
                <td>" . $barang['stok_sekarang'] . " " . $barang['satuan'] . "</td>
                <td>" . $pred['daily_average'] . "</td>
                <td>" . ($pred['hari_tersisa'] == -1 ? '-' : $pred['hari_tersisa']) . "</td>
                <td>" . $pred['tanggal_prediksi'] . "</td>
                <td style='$statusColor; font-weight:bold'>" . $pred['status'] . "</td>
              </tr>";
    }
    
    echo "</tbody></table>";
    
    // Ringkasan Aset
    $total_value = 0;
    foreach ($report as $barang) {
        $total_value += ($barang['stok_sekarang'] * $barang['harga_jual']);
    }
    
    echo "<br><div style='margin-top:20px'>
            <p><strong>Ringkasan:</strong></p>
            <p>Total Jenis Barang: " . count($report) . "</p>
            <p>Total Nilai Inventaris: Rp " . number_format($total_value, 0, ',', '.') . "</p>
          </div>";
          
    echo "</body>";
    echo "</html>";
    exit();
}
?>