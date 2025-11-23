<?php require '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zzz.Nimee</title>
    <link rel="icon" href="cover/Logo website anime.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="nime.css">
</head>

<body>
    <nav>
        <ul class="sidebar">
            <li onclick="hideSidebar()"><a href="#"><i class="fa-solid fa-bars"></i></a></li>
            <li><a href="disukai.php">Disukai</a></li>
            <li><a href="disimpan.php">Disimpan</a></li>
            <li><a href="jadwal/jadwal.html">Jadwal Update</a></li>
            <li><a href="History/history.html">Riwayat</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li class="gin_bar"><a href="../logout.php">Keluar</a></li>
        </ul>
        <ul>
            <li class="hideOnMobile"><a href="#"><img src="cover/Gemini_Generated_Image_4c19h54c19h54c19-removebg-preview.png" class="img" alt="Zzz.Nimee"></a></li>
            <div class="search-container">
                <input id="text" type="text" placeholder="Cari...">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <li class="hideOnMobile" id="Home"><a href="anime.php" class="active">Beranda</a></li>
            <li class="hideOnMobile"><a href="action.php">Aksi</a></li>
            <li class="hideOnMobile"><a href="romance.php">Romansa</a></li>
            <li class="hideOnMobile"><a href="fantasi.php">Fantasi</a></li>
            <li class="hideOnMobile"><a href="jadwal/jadwal.html">Jadwal Update</a></li>
            <li class="menu-button" onclick="showSidebar()"><a href="#"><i class="fa-solid fa-bars"></i></a></li>
        </ul>
    </nav>

    <div class="anime-card-container">
        <div class="anime-card">
            <a href="Sono S2/sono s2.html">
                <img src="cover/Sono Bisque Doll wa Koi wo Suru Season 2.jpeg" alt="Sono Bisque Doll wa Koi wo Suru 2" class="anime-poster">
                <div class="overlay">
                    <i class="fas fa-play play-icon"></i>
                </div>
                <div class="title">Sono Bisque Doll wa Koi wo Suru 2</div>
            </a>
            <div class="actions" data-anime="10">
                <button class="like-btn" onclick="interact(10, 'like')"><i class="fa-solid fa-thumbs-up"></i> <span class="like-count">0</span></button>
                <button class="dislike-btn" onclick="interact(10, 'dislike')"><i class="fa-solid fa-thumbs-down"></i> <span class="dislike-count">0</span></button>
                <button class="bookmark-btn" onclick="interact(10, 'bookmark')"><i class="fa-solid fa-bookmark"></i></button>
            </div>
        </div>

        <div class="anime-card">
            <a href="Kisah_dev/kisah_dev.html">
                <img src="cover/Kaoru Hana wa Rin to Saku.jpeg" alt="Kaoru Hana Wa Rin To Saku" class="anime-poster">
                <div class="overlay">
                    <i class="fas fa-play play-icon"></i>
                </div>
                <div class="title">Kaoru Hana Wa Rin To Saku</div>
            </a>
            <div class="actions" data-anime="2">
                <button class="like-btn" onclick="interact(2, 'like')"><i class="fa-solid fa-thumbs-up"></i> <span class="like-count">0</span></button>
                <button class="dislike-btn" onclick="interact(2, 'dislike')"><i class="fa-solid fa-thumbs-down"></i> <span class="dislike-count">0</span></button>
                <button class="bookmark-btn" onclick="interact(2, 'bookmark')"><i class="fa-solid fa-bookmark"></i></button>
            </div>
        </div>
    </div>

    <!-- Baris Kedua !-->

    <div class="anime-card-container">

        <div class="anime-card">
            <a href="saka moto day 2/sakamotoday2.html">
                <img src="cover/Sakamoto Days.jpeg" alt="Sakamoto Days 2" class="anime-poster">
                <div class="overlay">
                    <i class="fas fa-play play-icon"></i>
                </div>
                <div class="title">Sakamoto Days 2</div>
            </a>
            <div class="actions" data-anime="10">
                <button class="like-btn" onclick="interact(10, 'like')"><i class="fa-solid fa-thumbs-up"></i> <span class="like-count">0</span></button>
                <button class="dislike-btn" onclick="interact(10, 'dislike')"><i class="fa-solid fa-thumbs-down"></i> <span class="dislike-count">0</span></button>
                <button class="bookmark-btn" onclick="interact(10, 'bookmark')"><i class="fa-solid fa-bookmark"></i></button>
            </div>
        </div>

                <div class="anime-card">
            <a href="WATASHI/watashi.html">
                <img src="cover/watashi.jpeg" alt="Watashi no Shiawase na Kekkon" class="anime-poster">
                <div class="overlay">
                    <i class="fas fa-play play-icon"></i>
                </div>
                <div class="title">Watashi no Shiawase na Kekkon</div>
            </a>
            <div class="actions" data-anime="5">
                <button class="like-btn" onclick="interact(5, 'like')"><i class="fa-solid fa-thumbs-up"></i> <span class="like-count">0</span></button>
                <button class="dislike-btn" onclick="interact(5, 'dislike')"><i class="fa-solid fa-thumbs-down"></i> <span class="dislike-count">0</span></button>
                <button class="bookmark-btn" onclick="interact(5, 'bookmark')"><i class="fa-solid fa-bookmark"></i></button>
            </div>
        </div>
    </div>

    <script src="anime.js"></script>
</body>

</html>