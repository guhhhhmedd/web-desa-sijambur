<?php
include "service/koneksi.php";

$search = isset($_GET['q']) ? $db->real_escape_string($_GET['q']) : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Pencarian - SMKN 13 Medan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-white min-h-screen">

  <?php include "navbar/navbar.php"; ?>

  <div class="max-w-5xl mx-auto px-6 py-12">
    <h1 class="text-black text-3xl font-bold mb-6 text-center">
      Hasil Pencarian untuk: 
      <span class="text-blue-400">"<?= htmlspecialchars($search) ?>"</span>
    </h1>

    <?php
    if ($search == '') {
      echo "<p class='text-center text-gray-200 bg-gray-800 py-4 rounded-lg'>
              Masukkan kata kunci untuk mencari.
            </p>";
    } else {
      // === Cari di tabel pengumuman ===
      $qPengumuman = $db->query("SELECT * FROM pengumuman WHERE judul LIKE '%$search%' OR isi LIKE '%$search%'");

      // === Cari di tabel berita ===
      $qBerita = $db->query("SELECT * FROM berita WHERE judul LIKE '%$search%' OR isi LIKE '%$search%'");

      // === Cari di tabel data guru (opsional) ===
      $qGuru = $db->query("SELECT * FROM dataguru WHERE nama_guru LIKE '%$search%' OR mata_pelajaran LIKE '%$search%'");

      if (!$qPengumuman && !$qBerita && !$qGuru) {
        echo "<p class='bg-red-700/50 text-white p-4 rounded-lg'>Query error: " . $db->error . "</p>";
      } else {
        $adaHasil = false;

        // === Pengumuman ===
        if ($qPengumuman && $qPengumuman->num_rows > 0) {
          $adaHasil = true;
          echo "<h2 class='text-2xl font-semibold text-green-300 mb-3'>Pengumuman</h2>";
          while ($row = $qPengumuman->fetch_assoc()) {
            echo "
              <div class='bg-gray-800/60 p-5 mb-3 rounded-lg'>
                <h3 class='text-lg font-bold text-white'>{$row['judul']}</h3>
                <p class='text-gray-300 text-sm mb-2'>" . substr(strip_tags($row['isi']), 0, 120) . "...</p>
                <a href='detail_pengumuman.php?id={$row['id']}' class='text-blue-400 hover:underline'>
                  Baca selengkapnya →
                </a>
              </div>
            ";
          }
        }

        // === Berita ===
        if ($qBerita && $qBerita->num_rows > 0) {
          $adaHasil = true;
          echo "<h2 class='text-2xl font-semibold text-blue-300 mt-8 mb-3'>Berita</h2>";
          while ($row = $qBerita->fetch_assoc()) {
            echo "
              <div class='bg-gray-800/60 p-5 mb-3 rounded-lg'>
                <h3 class='text-lg font-bold text-white'>{$row['judul']}</h3>
                <p class='text-gray-300 text-sm mb-2'>" . substr(strip_tags($row['isi']), 0, 120) . "...</p>
                <a href='detail_berita.php?id={$row['id']}' class='text-blue-400 hover:underline'>
                  Baca selengkapnya →
                </a>
              </div>
            ";
          }
        }

        // === Data Guru (opsional) ===
        if ($qGuru && $qGuru->num_rows > 0) {
          $adaHasil = true;
          echo "<h2 class='text-2xl font-semibold text-yellow-300 mt-8 mb-3'>Data Guru</h2>";
          while ($row = $qGuru->fetch_assoc()) {
            echo "
              <div class='bg-gray-800/60 p-5 mb-3 rounded-lg'>
                <p class='text-lg font-bold text-white'>{$row['nama_guru']}</p>
                <p class='text-gray-300 text-sm'>Mata Pelajaran: {$row['mata_pelajaran']}</p>
              </div>
            ";
          }
        }

        if (!$adaHasil) {
          echo "<p class='text-center text-gray-200 bg-gray-800 py-4 rounded-lg'>
                  Tidak ada hasil yang ditemukan.
                </p>";
        }
      }
    }
    ?>
  </div>

  <?php include "footer/footer.php"; ?>

</body>
</html>
