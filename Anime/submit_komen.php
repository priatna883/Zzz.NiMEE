<?php
// PERBAIKAN: Menggunakan __DIR__ untuk path yang lebih stabil
require __DIR__ . '/../koneksi.php';

header('Content-Type: application/json');

$conn = $koneksi;

if (!isset($_SESSION['id_pengguna']) || $_SESSION['id_pengguna'] === null) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Harap login terlebih dahulu.']);
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];
$id_anime = $_POST['id_anime'] ?? null;
$komentar = trim($_POST['komentar'] ?? '');
// Menerima 'parent_id' dari JavaScript
$parent_id = $_POST['parent_id'] ?? null;

// DIUBAH: Cek juga untuk string "null" yang dikirim oleh JavaScript
if ($parent_id === '' || $parent_id === 'null') {
    $parent_id = null;
}

if (!$id_anime || empty($komentar)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Komentar atau ID Anime tidak valid.']);
    exit;
}

try {
    // DIUBAH: Menyimpan ke kolom 'id_balasan_ke' Anda
    $stmt = $conn->prepare("INSERT INTO komentar (id_pengguna, id_anime, teks_komentar, id_balasan_ke) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id_pengguna, $id_anime, $komentar, $parent_id]);

$new_comment_id = $conn->lastInsertId();

    $stmt_fetch = $conn->prepare("
        SELECT k.id_komentar, k.teks_komentar, k.waktu_posting, r.username, r.foto_profil, k.id_balasan_ke AS parent_id
        FROM komentar k
        JOIN register r ON k.id_pengguna = r.id 
        WHERE k.id_komentar = ?
    ");
    $stmt_fetch->execute([$new_comment_id]);
    $new_comment = $stmt_fetch->fetch(PDO::FETCH_ASSOC);

    // --- TAMBAHAN LOGIKA AGAR FOTO TIDAK PECAH ---
    if (empty($new_comment['foto_profil']) || !file_exists("uploads/" . $new_comment['foto_profil'])) {
        // Jika foto kosong/tidak ada, kirim URL avatar huruf
        $new_comment['foto_profil_url'] = "https://ui-avatars.com/api/?name=" . urlencode($new_comment['username']) . "&background=random&color=fff";
    } else {
        // Jika ada, kirim path foto asli
        $new_comment['foto_profil_url'] = "uploads/" . $new_comment['foto_profil'];
    }
    // ---------------------------------------------

    echo json_encode(['success' => true, 'data' => $new_comment]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Kesalahan Database: ' . $e->getMessage()]);
}
