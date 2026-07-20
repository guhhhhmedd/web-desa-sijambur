<?php
include '../service/koneksi.php';
/** @var mysqli $db */

if (!isset($_GET['id'])) {
  echo "<h2>UMKM tidak ditemukan.</h2>";
  exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($db, "SELECT * FROM umkm_data WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
  echo "<h2>Data UMKM tidak ditemukan.</h2>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($data['nama_usaha']) ?> - Desa Sijambur</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

  <?php include "../navbar/navbar.php"; ?>

  <main class="max-w-4xl mx-auto py-10 px-4">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
      <img src="../aset/umkm/<?= htmlspecialchars($data['gambar']) ?>"
        alt="<?= htmlspecialchars($data['nama_usaha']) ?>"
        class="w-full max-h-[300px] object-contain bg-gray-100 rounded-t-lg mx-auto">
    </div>
    <div class="content mt-4 px-4">
      <div class="flex flex-wrap items-center gap-3 mb-2">
        <h1 class="text-3xl font-bold text-black"><?= htmlspecialchars($data['nama_usaha']) ?></h1>
        <span class="inline-block bg-sky-100 text-sky-800 text-sm font-medium px-3 py-1 rounded-full">
          <?= htmlspecialchars($data['kategori_usaha']) ?>
        </span>
      </div>
      <p class="text-black leading-relaxed text-justify mt-4">
        <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
      </p>
    </div>
  </main>

  <?php include "../footer/footer.php"; ?>
</body>

</html>