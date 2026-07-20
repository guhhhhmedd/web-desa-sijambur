<?php

include '../service/koneksi.php';
/** @var mysqli $db */

if (isset($_POST['upload_slideshow'])) {
  $file = $_FILES['image'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/upload/";
  $target = $target_dir . $filename;

  if (!is_dir($target_dir))
    mkdir($target_dir, 0777, true);

  if (move_uploaded_file($file['tmp_name'], $target)) {
    mysqli_query($db, "INSERT INTO slideshow (file_path) VALUES ('$filename')");
  }
  header("Location: admin.php");
  exit;
}

if (isset($_GET['delete_slideshow'])) {
  $id = intval($_GET['delete_slideshow']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM slideshow WHERE id=$id"));
  $file_path = "../aset/upload/" . $row['file_path'];
  if (file_exists($file_path))
    unlink($file_path);
  mysqli_query($db, "DELETE FROM slideshow WHERE id=$id");
  header("Location: admin.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

    <section id="slideshow" class="mb-8 bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Upload Gambar Slideshow</h2>
        <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
            <input type="file" name="image" class="border p-2 rounded" required>
            <button type="submit" name="upload_slideshow"
                class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Upload</button>
        </form>

        <h3 class="text-lg font-semibold mt-6 mb-3">Daftar Slideshow</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php while ($row = mysqli_fetch_assoc($slideshow)): ?>
                <div class="relative group">
                    <img src="../aset/upload/<?= htmlspecialchars($row['file_path']) ?>"
                        class="w-full h-40 object-cover rounded shadow">
                    <a href="?delete_slideshow=<?= $row['id'] ?>" onclick="return confirm('Hapus gambar ini?')"
                        class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-sm opacity-0 group-hover:opacity-100 transition">Hapus</a>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</body>

</html>