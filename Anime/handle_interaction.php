<?php
// TAMBAHKAN 3 BARIS INI UNTUK MEMAKSA ERROR MUNCUL
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Kode Anda yang sudah ada lanjut di bawah
// PERBAIKAN: Menggunakan __DIR__ untuk path yang lebih stabil
require __DIR__ . '/../koneksi.php'; 

header('Content-Type: application/json');

$conn = $koneksi; // $koneksi dari koneksi.php

if (!isset($_SESSION['id_pengguna']) || $_SESSION['id_pengguna'] === null) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Harap login terlebih dahulu.']);
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];
$id_anime = $_POST['id_anime'] ?? null;
$action = $_POST['action'] ?? null;

if (!$id_anime || !$action) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
    exit;
}

try {
    $message = '';

    // Menggunakan tabel 'reaksi' dan 'bookmark'
    if ($action === 'like' || $action === 'dislike') {
        $nilai = ($action === 'like') ? 1 : -1;
        $stmt = $conn->prepare("SELECT nilai_reaksi FROM reaksi WHERE id_pengguna = ? AND id_anime = ?");
        $stmt->execute([$id_pengguna, $id_anime]);
        $existing_reaction = $stmt->fetch();

        if ($existing_reaction) {
            if ((int)$existing_reaction['nilai_reaksi'] === $nilai) {
                $stmt = $conn->prepare("DELETE FROM reaksi WHERE id_pengguna = ? AND id_anime = ?");
                $stmt->execute([$id_pengguna, $id_anime]);
                $message = 'Reaksi dibatalkan.';
            } else {
                $stmt = $conn->prepare("UPDATE reaksi SET nilai_reaksi = ?, waktu_reaksi = NOW() WHERE id_pengguna = ? AND id_anime = ?");
                $stmt->execute([$nilai, $id_pengguna, $id_anime]);
                $message = 'Reaksi diubah.';
            }
        } else {
            $stmt = $conn->prepare("INSERT INTO reaksi (id_pengguna, id_anime, nilai_reaksi) VALUES (?, ?, ?)");
            $stmt->execute([$id_pengguna, $id_anime, $nilai]);
            $message = 'Reaksi disimpan.';
        }
    } elseif ($action === 'bookmark') {
        $stmt = $conn->prepare("SELECT id_bookmark FROM bookmark WHERE id_pengguna = ? AND id_anime = ?");
        $stmt->execute([$id_pengguna, $id_anime]);
        $existing_bookmark = $stmt->fetch();

        if ($existing_bookmark) {
            $stmt = $conn->prepare("DELETE FROM bookmark WHERE id_pengguna = ? AND id_anime = ?");
            $stmt->execute([$id_pengguna, $id_anime]);
            $message = 'Bookmark dibatalkan.';
        } else {
            $stmt = $conn->prepare("INSERT INTO bookmark (id_pengguna, id_anime) VALUES (?, ?)");
            $stmt->execute([$id_pengguna, $id_anime]);
            $message = 'Anime ditambahkan ke Bookmark.';
        }
    }

    // Ambil data terbaru
    $stmt_counts = $conn->prepare("
        SELECT 
            SUM(CASE WHEN nilai_reaksi = 1 THEN 1 ELSE 0 END) AS total_likes,
            SUM(CASE WHEN nilai_reaksi = -1 THEN 1 ELSE 0 END) AS total_dislikes
        FROM reaksi WHERE id_anime = ?
    ");
    $stmt_counts->execute([$id_anime]);
    $counts = $stmt_counts->fetch();

    $stmt_bookmarked = $conn->prepare("SELECT COUNT(*) FROM bookmark WHERE id_pengguna = ? AND id_anime = ?");
    $stmt_bookmarked->execute([$id_pengguna, $id_anime]);
    $is_bookmarked = $stmt_bookmarked->fetchColumn() > 0;

    $user_vote_status = null;
    $stmt_uservote = $conn->prepare("SELECT nilai_reaksi FROM reaksi WHERE id_pengguna = ? AND id_anime = ?");
    $stmt_uservote->execute([$id_pengguna, $id_anime]);
    $reaction_value = $stmt_uservote->fetchColumn();

    if ($reaction_value == 1) {
        $user_vote_status = 'like';
    } elseif ($reaction_value == -1) {
        $user_vote_status = 'dislike';
    }

    echo json_encode([
        'success' => true,
        'message' => $message,
        'likes' => (int)($counts['total_likes'] ?? 0),
        'dislikes' => (int)($counts['total_dislikes'] ?? 0),
        'bookmarked' => $is_bookmarked,
        'userVote' => $user_vote_status
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Kesalahan Database: ' . $e->getMessage()]);
}
