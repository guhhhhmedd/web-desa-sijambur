<?php
include '../service/koneksi.php';
/** @var mysqli $db */

if (isset($_GET['slug'])) {
    $slug = mysqli_real_escape_string($db, $_GET['slug']);
    $query = mysqli_query($db, "SELECT * FROM profil_data WHERE slug = '$slug'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $judul = $data['nama_profil'];
        $isi = $data['isi_halaman'];
    } else {
        $judul = "Halaman Tidak Ditemukan";
        $isi = "<p>Konten tidak tersedia.</p>";
    }
} else {
    $judul = "Profil Sekolah";
    $isi = "<p>Silakan pilih salah satu menu profil di atas.</p>";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
</head>

<body>

    <!-- Navbar -->
    <?php include "../navbar/navbar.php"; ?><br>

    <!-- Konten -->
    <div class="container">
        <div class="content mt-4 px-4">
            <h2 class="mb-4 py-4 text-xl font-bold mb-4"><?= htmlspecialchars($judul) ?></h2>
            <div><?= nl2br($isi) ?></div>
        </div>
    </div>

    <?php include "../footer/footer.php"; ?>

</body>

</html>