<?php
include __DIR__ . '/../service/koneksi.php';

if (!isset($_GET['id']))
    die("Gambar tidak ditemukan");

$id = intval($_GET['id']);
$result = mysqli_query($db, "SELECT * FROM gallery WHERE id=$id AND status=1");
$row = mysqli_fetch_assoc($result);

if (!$row)
    die("Gambar tidak ada");

$filename = $row['filename'];
$title = $row['title'];
$description = $row['description'];
$filepath = "../aset/gallery/" . $filename;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-start py-10 px-4">

    <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full text-center p-6">
        <!-- Gambar full-width -->
        <img src="<?= htmlspecialchars($filepath) ?>" alt="<?= htmlspecialchars($title) ?>"
            class="w-600 h-auto rounded mb-6">

    </div>
    <div class="shadow-xl h-full w-full text-center p-6">

        <!-- Judul & Deskripsi -->
        <h2 class="text-3xl font-bold mb-3 text-gray-800"><?= htmlspecialchars($title) ?></h2>
        <p class="text-gray-700 leading-relaxed text-justify overflow-hidden max-h-40 transition-all duration-500"><?= htmlspecialchars($description) ?></p>

        <!-- Tombol kembali -->
        <a href="../dashboard.php"
            class="inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition-colors">
            Kembali ke Menu
        </a>
    </div>

</body>

</html>