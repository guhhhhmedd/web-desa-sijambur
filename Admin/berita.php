<?php
// include "../service/koneksi.php";
include '../service/koneksi.php';
/** @var mysqli $db */

if (isset($_POST['upload_gallery'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $file = $_FILES['image'];
    $filename = time() . '_' . $file['name'];
    $target_dir = "../aset/gallery/";
    $target = $target_dir . $filename;

    if (!is_dir($target_dir))
        mkdir($target_dir, 0777, true);

    if (move_uploaded_file($file['tmp_name'], $target)) {
        $stmt = $db->prepare("INSERT INTO gallery (filename, title, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $filename, $title, $description);
        $stmt->execute();
    }
    header("Location: admin.php");
    exit;
}

if (isset($_GET['delete_gallery'])) {
    $id = intval($_GET['delete_gallery']);
    $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM gallery WHERE id=$id"));
    $file_path = "../aset/gallery/" . $row['filename'];
    if (file_exists($file_path))
        unlink($file_path);
    mysqli_query($db, "DELETE FROM gallery WHERE id=$id");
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
</head>

<body>
    <section id="gallery" class="mb-8 bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Upload Gambar Gallery</h2>
        <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-3 mb-6">
            <input type="text" name="title" placeholder="Judul Gambar" class="border p-2 rounded">
            <textarea name="description" placeholder="Deskripsi" class="border p-2 rounded"></textarea>
            <input type="file" name="image" required class="border p-2 rounded">
            <button type="submit" name="upload_gallery"
                class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Upload</button>
        </form>

        <h3 class="text-lg font-semibold mb-3">Daftar Gambar Gallery</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php while ($row = mysqli_fetch_assoc($gallery)): ?>
                <div class="relative group">
                    <img src="../aset/gallery/<?= htmlspecialchars($row['filename']) ?>"
                        class="w-full h-40 object-cover rounded shadow">
                    <a href="?delete_gallery=<?= $row['id'] ?>" onclick="return confirm('Hapus gambar ini?')"
                        class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-sm opacity-0 group-hover:opacity-100 transition">Hapus</a>
                    <div class="p-2">
                        <h4 class="font-semibold text-sm"><?= htmlspecialchars($row['title']) ?></h4>
                        <p class="text-gray-600 text-xs"><?= htmlspecialchars($row['description']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</body>

</html>