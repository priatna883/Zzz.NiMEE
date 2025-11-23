<?php
session_start();
// Pastikan path ke koneksi.php benar (mungkin 'include __DIR__ . "/../../koneksi.php";' atau sesuaikan)
include __DIR__ . "/../../koneksi.php";

// Gunakan koneksi PDO
$conn = $koneksi;

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Pengguna belum login']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Menggunakan PDO
$stmt = $conn->prepare("SELECT anime_title, episode, thumbnail, progres_time, clicked_at FROM history WHERE user_id = ? ORDER BY clicked_at DESC");
$stmt->execute([$user_id]); 
$history_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$history = [];
date_default_timezone_set('Asia/Jakarta');
$current_time = time();

foreach ($history_rows as $row) {
    $clicked_time = strtotime($row['clicked_at']);
    $time_diff = $current_time - $clicked_time;
    
    // Hitung waktu relatif
    if ($time_diff < 86400) {
        $relative_time = floor($time_diff / 3600) . ' jam yang lalu';
    } elseif ($time_diff < 2592000) {
        $relative_time = floor($time_diff / 86400) . ' hari yang lalu';
    } elseif ($time_diff < 31536000) {
        $relative_time = floor($time_diff / 2592000) . ' bulan yang lalu';
    } else {
        $relative_time = floor($time_diff / 31536000) . ' tahun yang lalu';
    }

    $row['relative_time'] = $relative_time;
    $history[] = $row;
}

echo json_encode($history);
?>