<?php
$passwords = [
    'admin123',
    'staff123'
];
foreach ($passwords as $pwd) {
    echo "$pwd -> " . password_hash($pwd, PASSWORD_DEFAULT) . "\n";
}
?>