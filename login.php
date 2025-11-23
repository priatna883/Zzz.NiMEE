<?php
// login.php
require 'koneksi.php'; 

// === PROSES LOGIN (JSON) ===
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header('Content-Type: application/json');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        echo json_encode(["success" => false, "msg" => "Isi username & password!"]);
        exit;
    }

    $conn = $koneksi; 

    // PDO Prepared Statement untuk mengambil data user
    $stmt = $conn->prepare("SELECT id, username, password FROM register WHERE username = ?");
    $stmt->execute([$username]); 

    $user = $stmt->fetch();

    if ($user) {
        // UBAH VERIFIKASI DARI password_verify()
        // Ganti baris ini: if (password_verify($password, $user['password'])) {
        // Dengan perbandingan string langsung:
        if ($password === $user['password']) {
            // Login berhasil
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "msg" => "Password salah!"]);
        }
    } else {
        echo json_encode(["success" => false, "msg" => "Username tidak ditemukan!"]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Zzz.Nimee</title>
    <link rel="icon" href="Logo website anime.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="login.css">
    
</head>
<body>
    <div class="login-container">
        <h1 class="login-title">Login</h1>
        <p class="login-subtitle">Masuk untuk melanjutkan</p>

        <form id="loginForm" novalidate autocomplete="on">

            <div class="form-group">
                <label for="username" class="form-label">Username</label> 
                <input type="text" id="username" name="username" class="form-input" placeholder="Masukkan username" autocomplete="username" required>
                <small class="error" id="usernameError"></small>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label> 
                <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password" autocomplete="current-password" required>
                <i class="password-toggle fa-solid fa-eye-slash" id="passwordToggle"></i>
                <small class="error" id="passwordError"></small>
            </div>

            <div id="loginError" class="error" style="color:red; margin:10px 0;"></div>
            
            <button type="submit" id="loginButton" class="login-button">
                <span class="loading-spinner"></span>
                <span class="btn-text">Masuk</span>
            </button>
        </form>
        
        <!-- garis pemisah -->
        <div class="divider"><span>Bikin akun disini</span></div>

        <p class="signup-link">Belum punya akun? <a href="regis.php">Daftar</a></p>
    </div>

    <script src="login.js"></script>
</body>
</html>