<?php
session_start();
include __DIR__ . "/../../koneksi.php";
$conn = $koneksi;

// PERBAIKAN: History hanya dicatat jika ada user_id, title, DAN episode.
if (!isset($_SESSION['user_id']) || empty($_POST['title']) || empty($_POST['episode'])) exit;

$user_id = $_SESSION['user_id'];
$title = $_POST['title'];
$episode = $_POST['episode']; // Sekarang wajib ada
$thumbnail = $_POST['thumbnail'] ?? '';
$progres_time = $_POST['progres_time'] ?? '';

try {
    // === PERBAIKAN LOGIKA 'TIDAK DOUBLE' ===
    // 1. Cek apakah entri untuk anime_title DAN episode ini sudah ada.
    // Ini memastikan "Anime A Eps 1" dan "Anime A Eps 2" adalah baris yang berbeda.
    $check = $conn->prepare("SELECT 1 FROM history WHERE user_id = ? AND anime_title = ? AND episode = ?");
    $check->execute([$user_id, $title, $episode]);

    if ($check->rowCount()) {
        // 2. Jika ada, lakukan UPDATE (hanya progres waktu dan kapan terakhir ditonton)
        $conn->prepare("UPDATE history SET thumbnail=?, progres_time=?, clicked_at=NOW() WHERE user_id=? AND anime_title=? AND episode=?")
            ->execute([$thumbnail, $progres_time, $user_id, $title, $episode]);
    } else {
        // 3. Jika belum ada (episode baru atau anime baru), lakukan INSERT.
        $conn->prepare("INSERT INTO history (user_id, anime_title, episode, thumbnail, progres_time, clicked_at) VALUES (?,?,?, ?,?,NOW())")
            ->execute([$user_id, $title, $episode, $thumbnail, $progres_time]);
    }
    // TIDAK ADA ECHO APAPUN!
} catch (Exception $e) {
    // diam aja
}
