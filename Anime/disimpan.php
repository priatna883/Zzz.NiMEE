<?php
require __DIR__ . '/../koneksi.php'; // Path yang benar
$conn = $koneksi;

if (!isset($_SESSION['id_pengguna']) || $_SESSION['id_pengguna'] === null) {
    header("Location: ../login.php");
    exit;
}
$user_id = $_SESSION['id_pengguna'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disimpan - Zzz.Nimee</title>
    <link rel="icon" href="../Logo website anime.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="disimpan.css">
</head>

<body>
    <nav>
        <ul>
            <li><a href="anime.php"><img src="cover/Gemini_Generated_Image_4c19h54c19h54c19-removebg-preview.png" class="img" alt="Zzz.Nimee"></a></li>
            <li class="hideOnMobile" id="Home"><a href="anime.php">Beranda</a></li>
            <li class="hideOnMobile"><a href="action.php">Aksi</a></li>
            <li class="hideOnMobile"><a href="romance.php">Romansa</a></li>
            <li class="hideOnMobile"><a href="fantasi.php">Fantasi</a></li>
            <li class="hideOnMobile"><a href="jadwal/jadwal.html">Jadwal Update</a></li>
        </ul>
    </nav>

    <div class="saved-section">
        <h2>Anime yang Kamu Simpan</h2>

        <div class="saved-grid">
            <?php
            // === PERUBAHAN SQL: JOIN tabel anime untuk ambil judul dinamis ===
            $sql = "SELECT
                    b.id_anime,
                    a.judul_anime, -- Ambil judul asli dari tabel 'anime'
                    CASE b.id_anime
                        WHEN 1 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 2 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 3 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 4 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 5 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 6 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 7 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 8 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 9 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 10 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 11 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'
                        WHEN 12 THEN 'Sono Bisque Doll wa Koi wo Suru Season 2.jpeg'

                        WHEN 13 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 14 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 15 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 16 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 17 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 18 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 19 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 20 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 21 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 22 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 23 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 24 THEN 'Kaoru Hana wa Rin to Saku.jpeg'
                        WHEN 25 THEN 'Kaoru Hana wa Rin to Saku.jpeg'

                        WHEN 26 THEN 'watashi.jpeg'
                        WHEN 27 THEN 'watashi.jpeg'
                        WHEN 28 THEN 'watashi.jpeg'
                        WHEN 29 THEN 'watashi.jpeg'
                        WHEN 30 THEN 'watashi.jpeg'
                        WHEN 31 THEN 'watashi.jpeg'
                        WHEN 32 THEN 'watashi.jpeg'
                        WHEN 33 THEN 'watashi.jpeg'
                        WHEN 34 THEN 'watashi.jpeg'
                        WHEN 35 THEN 'watashi.jpeg'
                        WHEN 36 THEN 'watashi.jpeg'
                        WHEN 37 THEN 'watashi.jpeg'
                    
                        WHEN 38 THEN 'Sakamoto Days.jpeg'
                        WHEN 39 THEN 'Sakamoto Days.jpeg'
                        WHEN 40 THEN 'Sakamoto Days.jpeg'
                        WHEN 41 THEN 'Sakamoto Days.jpeg'
                        WHEN 42 THEN 'Sakamoto Days.jpeg'
                        WHEN 43 THEN 'Sakamoto Days.jpeg'
                        WHEN 44 THEN 'Sakamoto Days.jpeg'
                        WHEN 45 THEN 'Sakamoto Days.jpeg'
                        WHEN 46 THEN 'Sakamoto Days.jpeg'
                        WHEN 47 THEN 'Sakamoto Days.jpeg'
                        WHEN 48 THEN 'Sakamoto Days.jpeg'
                    END as img
                FROM 
                    bookmark b
                JOIN 
                    anime a ON b.id_anime = a.id_anime -- JOIN tabel anime
                WHERE 
                    b.id_pengguna = ?";

            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id]);
            $results = $stmt->fetchAll();

            if (count($results) == 0) {
                echo '<p class="empty-message">Kamu belum menyimpan anime apapun</p>';
            } else {
                foreach ($results as $row) {
                    // === PERUBAHAN PHP: Parsing Judul dan Episode ===
                    $full_title_raw = $row['judul_anime'] ?? '';
                    $title = $full_title_raw;
                    $episode = ''; // Default episode kosong

                    // Cek jika judul mengandung format _epsd_
                    if (strpos($full_title_raw, '_epsd_') !== false) {
                        $parts = explode('_epsd_', $full_title_raw);
                        $title = str_replace('_', ' ', $parts[0]); // Judul bersih
                        $episode = 'Episode ' . intval($parts[1]); // Episode bersih
                    } else {
                        // Jika tidak ada format episode (misal: movie)
                        $title = str_replace('_', ' ', $full_title_raw);
                    }

                    $img_src = htmlspecialchars($row['img'] ?? '');
                    $title_text = htmlspecialchars($title);
                    $episode_text = htmlspecialchars($episode);
                    // === AKHIR PERUBAHAN PHP ===

                    // === PERUBAHAN HTML: Tampilkan Judul dan Episode ===
                    echo '
                    <div class="saved-card">
                        <div class="card-thumbnail">
                            <img src="cover/' . $img_src . '" alt="' . $title_text . '">
                            <div class="play-overlay">
                                <i class="fa-solid fa-play"></i>
                            </div>
                        </div>
                        <div class="info">
                            <div class="title" title="' . $title_text . '">' . $title_text . '</div>
                            <div class="episode" title="' . $episode_text . '">' . $episode_text . '</div>
                        </div>
                    </div>
                    ';
                }
            }
            ?>
        </div>
    </div>
    <script src="anime.js"></script>
</body>

</html>