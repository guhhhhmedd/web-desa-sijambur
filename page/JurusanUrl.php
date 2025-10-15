<?php
include "../service/koneksi.php";

if (!isset($_GET['id'])) {
  echo "<h2>Jurusan tidak ditemukan.</h2>";
  exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($db, "SELECT * FROM jurusan_data WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
  echo "<h2>Data jurusan tidak ditemukan.</h2>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($data['nama_jurusan']) ?> - SMKN 13 Medan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

  <?php include "../navbar/navbar.php"; ?>

  <main class="max-w-4xl mx-auto py-10 px-4">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
      <!-- <img src="../aset/jurusan/<?= htmlspecialchars($data['gambar']) ?>"
        alt="<?= htmlspecialchars($data['nama_jurusan']) ?>"
        class="w-full h-[50] object-cover"> -->
      <img src="../aset/jurusan/<?= htmlspecialchars($data['gambar']) ?>"
        alt="<?= htmlspecialchars($data['nama_jurusan']) ?>"
        class="w-full max-h-[300px] object-contain bg-gray-100 rounded-t-lg mx-auto">
    </div>
    <div class="content mt-4 px-4">
      <h1 class="text-3xl font-bold mb-4 text-black"><?= htmlspecialchars($data['nama_jurusan']) ?></h1>
      <p class="text-black leading-relaxed text-justify">
        <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
      </p>
    </div>
  </main>

  <?php include "../footer/footer.php"; ?>
</body>

</html>