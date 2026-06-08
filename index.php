<?php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'login') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user) {
            include 'functions.php';
            
            if (verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Username atau password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    } 
    elseif ($action == 'register') {
        include 'functions.php';
        
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validasi
        if (empty($username) || empty($email) || empty($password)) {
            $error = "Semua field harus diisi!";
        } elseif ($password !== $confirm_password) {
            $error = "Password tidak cocok!";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter!";
        } else {
            // Cek apakah username sudah ada
            $check = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
            $check->execute([$username]);
            
            if ($check->fetch()) {
                $error = "Username sudah terdaftar!";
            } else {
                $hashed_password = hashPassword($password);
                $role = 'staff';
                
                $insert = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                
                if ($insert->execute([$username, $email, $hashed_password, $role])) {
                    $success = "Registrasi berhasil! Silakan login.";
                } else {
                    $error = "Gagal mendaftar. Coba lagi.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Uji Tenjo</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="custom_styles.css">
</head>
<body class="login-page">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="auth-card">
            <div class="logo-container">
                <img src="logo.jpg" alt="Uji Tenjo Logo" class="logo-img">
            </div>
            <div class="header text-center">
                <h1 class="h3 mb-1 fw-bold">Uji Tenjo</h1>
                <p class="text-muted small">Sistem Prediksi Stock Out</p>
            </div>
            
            <div class="tabs mb-4">
                <button class="tab-btn active" onclick="switchTab('login', event)">Login</button>
                <button class="tab-btn" onclick="switchTab('register', event)">Daftar</button>
            </div>
            
            <!-- Login Tab -->
            <div id="login" class="tab-content active">
                <?php if ($error && strpos($_POST['action'] ?? '', 'login') !== false): ?>
                    <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="mb-3">
                        <label for="username" class="form-label small fw-bold text-secondary">Username</label>
                        <input type="text" id="username" name="username" class="form-control form-control-lg" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-bold text-secondary">Password</label>
                        <input type="password" id="password" name="password" class="form-control form-control-lg" required>
                    </div>
                    
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">Login</button>
                </form>
            </div>
            
            <!-- Register Tab -->
            <div id="register" class="tab-content">
                <?php if ($error && strpos($_POST['action'] ?? '', 'register') !== false): ?>
                    <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success py-2 small"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="mb-3">
                        <label for="reg_username" class="form-label small fw-bold text-secondary">Username</label>
                        <input type="text" id="reg_username" name="username" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reg_email" class="form-label small fw-bold text-secondary">Email</label>
                        <input type="email" id="reg_email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reg_password" class="form-label small fw-bold text-secondary">Password</label>
                        <input type="password" id="reg_password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reg_confirm" class="form-label small fw-bold text-secondary">Konfirmasi Password</label>
                        <input type="password" id="reg_confirm" name="confirm_password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">Daftar</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function switchTab(tab, event) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(el => {
                el.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(el => {
                el.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tab).classList.add('active');
            if (event) event.target.classList.add('active');
        }
    </script>
</body>
</html>
