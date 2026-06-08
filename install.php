<?php
/**
 * Database Auto Installer
 * File ini akan otomatis membuat semua tabel dan insert data sample
 */

include 'config.php';

// Check if tables already exist
$check = $conn->query("SHOW TABLES FROM coffee_stock");
$table_count = $check->num_rows;

if ($table_count > 0) {
    echo "Database sudah terinstall dengan " . $table_count . " tabel!<br>";
    echo "Silakan akses: <a href='index.php'>Login</a>";
    exit();
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Installer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            max-width: 600px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .step {
            margin: 20px 0;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        
        .step h3 {
            margin-top: 0;
            color: #667eea;
        }
        
        .button {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            display: inline-block;
            margin: 10px 5px 10px 0;
            text-decoration: none;
            transition: background 0.3s ease;
        }
        
        .button:hover {
            background: #5568d3;
        }
        
        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #2e7d32;
        }
        
        .error {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #c33;
        }
        
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Database Installation</h1>
        
        <?php
        // Option 1: Auto Install via SQL file
        if (isset($_POST['install'])) {
            echo "<h2>📦 Installing Database...</h2>";
            
            // Read setup.sql file
            $sql_file = dirname(__FILE__) . '/setup.sql';
            
            if (!file_exists($sql_file)) {
                echo "<div class='error'>❌ File setup.sql tidak ditemukan di " . $sql_file . "</div>";
                echo "<p>Silakan pastikan file setup.sql ada di folder sistem.</p>";
            } else {
                // Read and execute SQL
                $sql = file_get_contents($sql_file);
                
                // Split by semicolon and execute each query
                $queries = explode(';', $sql);
                $success_count = 0;
                $error_count = 0;
                
                foreach ($queries as $query) {
                    $query = trim($query);
                    if (!empty($query)) {
                        if ($conn->query($query) === TRUE) {
                            $success_count++;
                        } else {
                            $error_count++;
                            echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
                        }
                    }
                }
                
                // Check tables
                $check = $conn->query("SHOW TABLES FROM coffee_stock");
                $table_count = $check->num_rows;
                
                if ($table_count > 0) {
                    echo "<div class='success'>";
                    echo "✅ <strong>Database berhasil diinstall!</strong><br>";
                    echo "Tabel yang dibuat: " . $table_count . "<br>";
                    echo "Query berhasil: " . $success_count . "<br>";
                    if ($error_count > 0) {
                        echo "Query error: " . $error_count . " (mungkin sudah ada)<br>";
                    }
                    echo "</div>";
                    
                    // Show default credentials
                    echo "<h3>🔐 Default Credentials:</h3>";
                    echo "<table style='width: 100%; border-collapse: collapse;'>";
                    echo "<tr style='background: #f5f5f5;'>";
                    echo "<th style='padding: 10px; text-align: left; border-bottom: 1px solid #ddd;'>Username</th>";
                    echo "<th style='padding: 10px; text-align: left; border-bottom: 1px solid #ddd;'>Password</th>";
                    echo "<th style='padding: 10px; text-align: left; border-bottom: 1px solid #ddd;'>Role</th>";
                    echo "</tr>";
                    echo "<tr>";
                    echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'><code>admin</code></td>";
                    echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'><code>admin123</code></td>";
                    echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'>Admin</td>";
                    echo "</tr>";
                    echo "<tr style='background: #f9f9f9;'>";
                    echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'><code>staff1</code></td>";
                    echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'><code>staff123</code></td>";
                    echo "<td style='padding: 10px; border-bottom: 1px solid #ddd;'>Staff</td>";
                    echo "</tr>";
                    echo "</table>";
                    
                    echo "<br><br>";
                    echo "<a href='index.php' class='button'>✅ Login Sekarang</a>";
                } else {
                    echo "<div class='error'>❌ Instalasi gagal. Tabel tidak ditemukan.</div>";
                }
            }
        } else {
            // Show installation options
            echo "<div class='step'>";
            echo "<h3>⚡ Option 1: Auto Install (Recommended)</h3>";
            echo "<p>Klik tombol di bawah untuk install database otomatis:</p>";
            echo "<form method='POST'>";
            echo "<input type='hidden' name='install' value='1'>";
            echo "<button type='submit' class='button'>🚀 Install Database Sekarang</button>";
            echo "</form>";
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<h3>📋 Option 2: Manual via phpMyAdmin</h3>";
            echo "<p>Jika auto install tidak berhasil, lakukan secara manual:</p>";
            echo "<ol>";
            echo "<li>Buka <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>";
            echo "<li>Login dengan username: <code>root</code>, password: <code>(kosong)</code></li>";
            echo "<li>Pilih database <code>coffee_stock</code></li>";
            echo "<li>Klik tab <code>Import</code></li>";
            echo "<li>Pilih file <code>setup.sql</code> dari folder sistem</li>";
            echo "<li>Klik tombol <code>Go</code></li>";
            echo "<li>Kembali ke halaman ini dan refresh</li>";
            echo "</ol>";
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<h3>⌨️ Option 3: Command Line (Advanced)</h3>";
            echo "<p>Buka Command Prompt dan jalankan:</p>";
            echo "<pre style='background: #000; color: #0f0; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
            echo "cd C:\\xampp\\mysql\\bin<br>";
            echo "mysql -u root coffee_stock &lt; C:\\xampp\\htdocs\\sistem\\setup.sql<br>";
            echo "</pre>";
            echo "</div>";
            
            echo "<div style='margin-top: 20px; padding: 15px; background: #fff3e0; border-radius: 5px;'>";
            echo "<strong>💡 Tips:</strong><br>";
            echo "Jika database belum ada, buat dulu di phpMyAdmin dengan nama <code>coffee_stock</code>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
