<?php
// regis.php
require "koneksi.php";

$conn = $koneksi;

// Pindahkan logika pengecekan POST ke paling atas
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $password = trim($_POST["password"] ?? '');

    // Validasi Input Kosong
    if ($username === '' || $password === '') {
        echo "Username dan password wajib diisi!"; // Kirim respons teks ke JS
        exit; // STOP DI SINI agar HTML tidak termuat
    }

    // 1. Cek duplikasi username
    $stmt_check = $conn->prepare("SELECT username FROM register WHERE username = ?");
    $stmt_check->execute([$username]);

    if ($stmt_check->rowCount() > 0) {
        echo "Username sudah terpakai!"; // Kirim respons teks ke JS
        exit; // STOP DI SINI
    }

    // 2. Simpan user baru
    // Menggunakan password mentah sesuai request kode kamu sebelumnya
    $stmt_insert = $conn->prepare("INSERT INTO register (username, password) VALUES (?, ?)");

    if ($stmt_insert->execute([$username, $password])) {
        // Jika Berhasil, PHP akan melakukan redirect.
        // Fetch di JS akan mendeteksi ini lewat response.redirected
        header("Location: login.php?status=success");
        exit;
    } else {
        echo "Gagal menyimpan data database."; // Kirim respons teks error
        exit; // STOP DI SINI
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - Zzz.Nimee</title>
    <link rel="icon" href="Logo website anime.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="regis.css">
</head>

<body>
    <div class="login-container">
        <div class="login-header">
            <h1 class="login-title">Create Account</h1>
            <p class="login-subtitle">Silakan buat akun baru Anda</p>
        </div>

        <form id="loginForm" method="POST" action="regis.php" novalidate>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-input" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password" required>
                <i class="password-toggle fa-solid fa-eye-slash" id="passwordToggle"></i>
                <small class="error" id="passwordError" style="display:none; color:red; margin-top:5px;"></small>
            </div>

            <button type="submit" class="login-button">Buat Akun</button>
        </form>

        <div class="divider"><span>atau</span></div>
        <div class="signup-link">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </div>
    <script src="regis.js"></script>
</body>

</html>