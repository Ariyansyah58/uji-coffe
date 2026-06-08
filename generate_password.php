<?php
/**
 * Password Generator Tool
 * Gunakan file ini untuk membuat password hash yang benar
 * 
 * Cara pakai:
 * 1. Edit password yang ingin dibuat di bawah
 * 2. Akses file ini via browser: http://localhost/sistem/generate_password.php
 * 3. Copy hash yang dihasilkan
 * 4. Update password di database menggunakan hash tersebut
 */

// PASSWORD YANG INGIN ANDA BUAT
$passwords = [
    'admin' => 'admin123',      // Username: admin, Password: admin123
    'staff1' => 'staff123',     // Username: staff1, Password: staff123
];

// Generate hashes
echo "<h1>🔐 Password Hash Generator</h1>";
echo "<p style='color: red; font-weight: bold;'>⚠️ File ini untuk development saja. Hapus setelah digunakan di production!</p>";
echo "<hr>";

echo "<h2>Generated Hashes:</h2>";
echo "<pre style='background: #f4f4f4; padding: 15px; border-radius: 5px;'>";

foreach ($passwords as $username => $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "Username: $username\n";
    echo "Password: $password\n";
    echo "Hash: $hash\n";
    echo "---\n\n";
}

echo "</pre>";

echo "<h2>Cara Update Password di Database:</h2>";
echo "<ol>";
echo "<li>Buka phpMyAdmin: http://localhost/phpmyadmin</li>";
echo "<li>Pilih database 'coffee_stock'</li>";
echo "<li>Klik tabel 'users'</li>";
echo "<li>Klik 'Edit' pada user yang ingin di-update</li>";
echo "<li>Update field 'password' dengan hash di atas</li>";
echo "<li>Klik 'Go'</li>";
echo "</ol>";

echo "<h2>Atau gunakan SQL Query:</h2>";
echo "<pre style='background: #f4f4f4; padding: 15px; border-radius: 5px;'>";
foreach ($passwords as $username => $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    echo "UPDATE users SET password = '$hash' WHERE username = '$username';\n";
}
echo "</pre>";

echo "<hr>";
echo "<p>Setelah selesai, <strong>HAPUS file generate_password.php</strong> untuk security!</p>";

?>
