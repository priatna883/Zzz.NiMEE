<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['id_pengguna'];
$message = "";
$message_type = "error"; // Tipe pesan default

// Proses Upload Foto
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto'])) {
    $target_dir = "uploads/";
    // Pastikan folder uploads ada
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = time() . '_' . basename($_FILES["foto"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi sederhana
    $allowed_types = ["jpg", "png", "jpeg", "gif", "webp"];
    if (!in_array($imageFileType, $allowed_types)) {
        $message = "Hanya format JPG, JPEG, PNG, GIF, & WEBP yang diperbolehkan.";
    } elseif ($_FILES["foto"]["size"] > 5000000) { // Batas 5MB
        $message = "Ukuran file terlalu besar. Maksimal 5MB.";
    } else {
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            // Update database
            $stmt = $koneksi->prepare("UPDATE register SET foto_profil = ? WHERE id = ?");
            $stmt->execute([$file_name, $user_id]);
            $message = "Foto profil berhasil diperbarui!";
            $message_type = "success"; // Set tipe pesan ke sukses
        } else {
            $message = "Gagal mengupload gambar.";
        }
    }
}

// Ambil data user saat ini
$stmt = $koneksi->prepare("SELECT username, foto_profil FROM register WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// LOGIKA BARU: Tentukan foto profil
if (!empty($user['foto_profil']) && file_exists("uploads/" . $user['foto_profil'])) {
    // Jika user punya foto dan filenya ada, pakai foto itu
    $foto_path = "uploads/" . htmlspecialchars($user['foto_profil']);
} else {
    // Jika tidak punya foto, pakai avatar inisial dari internet (UI Avatars)
    // Contoh: User "Budi" akan dapat gambar huruf "B"
    $foto_path = "https://ui-avatars.com/api/?name=" . urlencode($user['username']) . "&background=random&color=fff&size=150";
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Zzz.Nimee</title>
    <link rel="icon" href="../Logo website anime.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="profile.css">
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

    <div class="profile-container">
        <div class="profile-box">

            <img src="<?= $foto_path ?>" alt="Profil" class="profile-img" onerror="this.onerror=null; this.src='../uploads/default_avatar.png';">
            <h2 class="profile-username"><?= htmlspecialchars($user['username']) ?></h2>
            <p class="profile-subtitle">Kelola foto profil Anda</p>

            <?php if ($message): ?><p class="msg <?= $message_type ?>"><?= $message ?></p><?php endif; ?>

            <form action="profile.php" method="POST" enctype="multipart/form-data" class="profile-form">

                <label for="foto" class="file-label">
                    <i class="fa-solid fa-upload"></i>
                    <span>Pilih Foto Baru...</span>
                </label>
                <input type="file" id="foto" name="foto" required onchange="updateFileName(this)">
                <span id="file-name-display" class="file-name-display"></span>

                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-save"></i>
                    Simpan Foto
                </button>
            </form>

        </div>
    </div>

    <script src="anime.js"></script>

    <script>
        function updateFileName(input) {
            const displayName = document.getElementById('file-name-display');
            if (input.files && input.files.length > 0) {
                displayName.textContent = input.files[0].name;
            } else {
                displayName.textContent = '';
            }
        }
    </script>
</body>

</html>