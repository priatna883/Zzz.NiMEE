<?php
// koneksi.php - Menggunakan PDO standar

// KONEKSI DATABASE
$host = 'localhost';
$db   = 'user'; // GANTI DENGAN NAMA DATABASE ANDA
$user = 'root'; 
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     // Variabel koneksi PDO
     $koneksi = new PDO($dsn, $user, $pass, $options); 
} catch (\PDOException $e) {
     die("Koneksi Database Gagal: " . $e->getMessage());
}

// MANAJEMEN SESI & OTENTIKASI
if (session_status() === PHP_SESSION_NONE) session_start();

// Harmonisasi variabel sesi untuk fitur lama/baru
if(isset($_SESSION['user_id'])) {
    $_SESSION['id_pengguna'] = $_SESSION['user_id']; // Digunakan oleh fitur baru
} else {
    $_SESSION['id_pengguna'] = null;
}
?>