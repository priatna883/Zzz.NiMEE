<?php
// PERBAIKAN: Menggunakan __DIR__ untuk path yang stabil
require __DIR__ . '/../../../koneksi.php';

// === TAMBAHAN: FUNGSI WAKTU RELATIF ===
function get_relative_time($timestamp)
{
    $time = strtotime($timestamp);
    $diff = time() - $time;
    if ($diff < 2) {
        return 'Baru saja';
    }
    if ($diff < 60) {
        return $diff . ' detik yang lalu';
    }
    $diff = floor($diff / 60);
    if ($diff < 60) {
        return $diff . ' menit yang lalu';
    }
    $diff = floor($diff / 60);
    if ($diff < 24) {
        return $diff . ' jam yang lalu';
    }
    $diff = floor($diff / 24);
    if ($diff < 7) {
        return $diff . ' hari yang lalu';
    }
    if ($diff < 30) {
        return floor($diff / 7) . ' minggu yang lalu';
    }
    $diff = floor($diff / 30);
    if ($diff < 12) {
        return $diff . ' bulan yang lalu';
    }
    return floor($diff / 12) . ' tahun yang lalu';
}
// === AKHIR FUNGSI ===

$conn = $koneksi;
$anime_id = 19; // ID Anime 

$is_logged_in = isset($_SESSION['id_pengguna']) && $_SESSION['id_pengguna'] !== null;
$id_pengguna = $_SESSION['id_pengguna'] ?? null;

$total_likes = 0;
$total_dislikes = 0;
$is_bookmarked = false;
$user_vote = null;
$current_user_foto = 'default_avatar.png';
$current_user_foto_path = '../../uploads/default_avatar.png';

// 1. Ambil jumlah Like/Dislike
$stmt_counts = $conn->prepare("
    SELECT 
        SUM(CASE WHEN nilai_reaksi = 1 THEN 1 ELSE 0 END) AS total_likes,
        SUM(CASE WHEN nilai_reaksi = -1 THEN 1 ELSE 0 END) AS total_dislikes
    FROM reaksi WHERE id_anime = ?
");
$stmt_counts->execute([$anime_id]);
$counts = $stmt_counts->fetch();
$total_likes = (int)($counts['total_likes'] ?? 0);
$total_dislikes = (int)($counts['total_dislikes'] ?? 0);


// 2. Cek status Bookmark & Like/Dislike pengguna saat ini
if ($is_logged_in) {
    // Cek Bookmark
    $stmt_bookmarked = $conn->prepare("SELECT 1 FROM bookmark WHERE id_pengguna = ? AND id_anime = ?");
    $stmt_bookmarked->execute([$id_pengguna, $anime_id]);
    $is_bookmarked = $stmt_bookmarked->fetchColumn() > 0;

    // Cek Vote
    $stmt_vote = $conn->prepare("SELECT nilai_reaksi FROM reaksi WHERE id_pengguna = ? AND id_anime = ?");
    $stmt_vote->execute([$id_pengguna, $anime_id]);
    $vote_val = $stmt_vote->fetchColumn();
    if ($vote_val == 1) $user_vote = 'like';
    if ($vote_val == -1) $user_vote = 'dislike';

    // Ambil Foto Profil User Login
    $stmt_user = $conn->prepare("SELECT foto_profil FROM register WHERE id = ?");
    $stmt_user->execute([$id_pengguna]);
    $user_data = $stmt_user->fetch();
    if ($user_data && !empty($user_data['foto_profil'])) {
        $current_user_foto = $user_data['foto_profil'];
    }
    $current_user_foto_path = '../../uploads/' . $current_user_foto;
}

// 3. Ambil Komentar (HANYA KOMENTAR UTAMA)
$stmt_comments = $conn->prepare("
    SELECT k.id_komentar, k.teks_komentar, k.waktu_posting, r.username, r.foto_profil 
    FROM komentar k 
    JOIN register r ON k.id_pengguna = r.id 
    WHERE k.id_anime = ? AND k.id_balasan_ke IS NULL 
    ORDER BY k.waktu_posting DESC LIMIT 50
");
$stmt_comments->execute([$anime_id]);
$comments = $stmt_comments->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaoru Hana Wa Rin To Saku 7 - Zzz.Nimee</title>
    <link rel="icon" href="../../cover/Logo website anime.png">
    <link rel="stylesheet" href="episode7.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <div class="main-container">
        <div class="video-main-content">
            <a href="../../anime.php" class="back-btn">Kembali ke Beranda</a>

            <div class="video-wrapper">
                <video controls class="video-player">
                    <source src="https://s0.wibufile.com/video01/KHwRS-07-MP4HD-SAMEHADAKU.CARE.mp4" type="video/mp4">
                </video>
            </div>

            <div class="video-details">
                <h1 class="video-title">Kaoru Hana Wa Rin To Saku Episode 7</h1>

                <div class="video-info-and-actions">
                    <div class="action-buttons" data-anime="<?= $anime_id ?>">
                        <div class="rating-buttons">
                            <button class="like-btn <?= ($user_vote === 'like') ? 'active' : '' ?>">
                                <i class='bx bxs-like'></i> <span class="like-count"><?= number_format($total_likes) ?></span>
                            </button>
                            <span class="separator">|</span>
                            <button class="dislike-btn <?= ($user_vote === 'dislike') ? 'active' : '' ?>">
                                <i class='bx bxs-dislike'></i>
                            </button>
                            <span class="separator">|</span>
                            <button class="bookmark-btn <?= $is_bookmarked ? 'active' : '' ?>">
                                <i class='bx <?= $is_bookmarked ? 'bxs-bookmark' : 'bx-bookmark' ?>'></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="description-box">
                    <p class="description-meta">200K ditonton • 20 Nov 2024</p>
                    <p class="deskripsi-text">
                        Tonton Kaoru Hana Wa Rin To Saku Episode 7 dengan Subtitle Indonesia.
                        Jangan lupa Like, Comment, dan Share!
                        <a href="#" class="read-more">...selengkapnya</a>
                    </p>
                </div>
            </div>

            <div class="comment-section">
                <h2 class="comment-title">Komentar <span class="comment-count-text">(<?= count($comments) ?>)</span></h2>

                <div class="comment-form">
                    <img src="<?= htmlspecialchars($current_user_foto_path) ?>" alt="Avatar" class="comment-form-avatar">
                    <input type="text" class="comment-input"
                        placeholder="<?= $is_logged_in ? 'Tulis komentar...' : 'Login untuk berkomentar' ?>"
                        <?= !$is_logged_in ? 'disabled' : '' ?>>
                </div>

                <div class="comments-list">
                    <?php if (count($comments) == 0): ?>
                        <p style="color: #94a3b8; text-align:center; padding: 20px;">Belum ada komentar.</p>
                    <?php endif; ?>

                    <?php foreach ($comments as $comment):
                        $foto_path = !empty($comment['foto_profil']) ? '../../uploads/' . $comment['foto_profil'] : '../../uploads/default_avatar.png';

                        // TAMBAHAN: Hitung jumlah balasan
                        $stmt_reply_count = $conn->prepare("SELECT COUNT(*) FROM komentar WHERE id_balasan_ke = ?");
                        $stmt_reply_count->execute([$comment['id_komentar']]);
                        $reply_count = $stmt_reply_count->fetchColumn();
                    ?>
                        <div class="comment-item" data-comment-id="<?= $comment['id_komentar'] ?>">
                            <div class="comment-avatar">
                                <img src="<?= htmlspecialchars($foto_path) ?>" alt="User Avatar">
                            </div>
                            <div class="comment-body">
                                <div class="comment-header">
                                    <span class="username">@<?= htmlspecialchars($comment['username']) ?></span>
                                    <span class="timestamp"><?= get_relative_time($comment['waktu_posting']) ?></span>
                                </div>
                                <p class="comment-text"><?= htmlspecialchars($comment['teks_komentar']) ?></p>

                                <div class="comment-actions">
                                    <button class="reply-btn" <?= !$is_logged_in ? 'disabled' : '' ?>>Balas</button>
                                </div>

                                <div class="reply-form-container" style="display: none;">
                                    <img src="<?= htmlspecialchars($current_user_foto_path) ?>" alt="Avatar" class="comment-form-avatar is-reply">
                                    <input type="text" class="comment-input is-reply" placeholder="Tambahkan balasan...">
                                    <button class="submit-reply-btn">Kirim</button>
                                </div>

                                <?php if ($reply_count > 0): ?>
                                    <div class="replies-toggle">
                                        <button class="view-replies-btn">
                                            <i class="fa-solid fa-caret-down"></i>
                                            <span><?= $reply_count ?> balasan</span>
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <div class="replies-container" style="display: none;">
                                    <?php
                                    // Ambil Balasan (Replies)
                                    $stmt_replies = $conn->prepare("
                                        SELECT k.id_komentar, k.teks_komentar, k.waktu_posting, r.username, r.foto_profil 
                                        FROM komentar k 
                                        JOIN register r ON k.id_pengguna = r.id 
                                        WHERE k.id_balasan_ke = ?
                                        ORDER BY k.waktu_posting ASC
                                    ");
                                    $stmt_replies->execute([$comment['id_komentar']]);
                                    $replies = $stmt_replies->fetchAll();

                                    foreach ($replies as $reply):
                                        $reply_foto_path = !empty($reply['foto_profil']) ? '../../uploads/' . $reply['foto_profil'] : '../../uploads/default_avatar.png';
                                    ?>
                                        <div class="comment-item is-reply" data-comment-id="<?= $reply['id_komentar'] ?>">
                                            <div class="comment-avatar">
                                                <img src="<?= htmlspecialchars($reply_foto_path) ?>" alt="User Avatar">
                                            </div>
                                            <div class="comment-body">
                                                <div class="comment-header">
                                                    <span class="username">@<?= htmlspecialchars($reply['username']) ?></span>
                                                    <span class="timestamp"><?= get_relative_time($reply['waktu_posting']) ?></span>
                                                </div>
                                                <p class="comment-text"><?= htmlspecialchars($reply['teks_komentar']) ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>

        <div class="recommendations">
            <h3 class="recommendation-title">Episode Selanjutnya</h3>
            
            <a href="../episode1/episodee1.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 1" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku Episode 1 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode2/episode2.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 2" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 2 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode3/episode3.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 3" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 3 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode4/episode4.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 4" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 4 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode5/episode5.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 5" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 5 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode6/episode6.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 6" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 6 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode8/episode8.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 8" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 8 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode9/episode9.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 9" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 9 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode10/episode10.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 10" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 10 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode11/episode11.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 11" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 11 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode12/episode12.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 12" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 12 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
            <a href="../episode13/episode13.php" class="rec-item">
                <div class="rec-thumbnail-wrapper">
                    <img src="../../cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku Episode 13" class="rec-thumbnail">
                    <span class="rec-duration">24:02</span>
                </div>
                <div class="rec-info">
                    <p class="rec-title">Kaoru Hana Wa Rin To Saku 13 Subtitle Indonesia</p>
                    <span class="rec-channel">Zzz.Nimee</span>
                    <span class="rec-views">Episode Lanjutan</span>
                </div>
            </a>
        </div>
    </div>

    <script src="kisah7.js"></script>
</body>

</html>