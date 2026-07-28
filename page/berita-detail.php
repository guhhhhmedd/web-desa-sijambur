<?php
include '../service/koneksi.php';
/** @var mysqli $db */

// Ambil ID berita dari URL, pastikan berupa angka
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: /websitedesasijambur/page/berita-semua.php");
    exit;
}

// Ambil data berita yang diminta (pakai prepared statement biar aman dari SQL injection)
$stmt = mysqli_prepare($db, "SELECT * FROM berita WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Query berita gagal: " . mysqli_error($db));
}

$berita = mysqli_fetch_assoc($result);

if (!$berita) {
    // Berita tidak ditemukan
    http_response_code(404);
}

// Ambil 3 berita terbaru lainnya untuk rekomendasi (kecuali berita yang sedang dibuka)
$stmt2 = mysqli_prepare($db, "SELECT * FROM berita WHERE id != ? ORDER BY id DESC LIMIT 3");
mysqli_stmt_bind_param($stmt2, "i", $id);
mysqli_stmt_execute($stmt2);
$berita_lain = mysqli_stmt_get_result($stmt2);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $berita ? htmlspecialchars($berita['title']) : 'Berita Tidak Ditemukan' ?> - Desa Sijambur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">

    <?php if (!$berita): ?>

        <!-- Berita tidak ditemukan -->
        <section class="min-h-screen flex flex-col items-center justify-center text-center px-6 py-20">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Berita tidak ditemukan</h1>
            <p class="text-gray-600 mb-8">Berita yang Anda cari mungkin sudah dihapus atau tidak tersedia.</p>
            <a href="/websitedesasijambur/page/berita-semua.php"
                class="inline-block px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-md transition">
                ← Kembali ke Semua Berita
            </a>
        </section>

    <?php else: ?>

        <!-- Breadcrumb / kembali -->
        <div class="max-w-4xl mx-auto px-6 lg:px-8 pt-8">
            <a href="/websitedesasijambur/page/berita-semua.php"
                class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                ← Kembali ke Semua Berita
            </a>
        </div>

        <!-- Konten Berita -->
        <article class="max-w-4xl mx-auto px-6 lg:px-8 py-8">

            <header class="mb-6">
                <p class="text-xs text-gray-400 mb-3">
                    <?= date('d F Y', strtotime($berita['created_at'])) ?>
                </p>
                <h1 class="text-2xl md:text-4xl font-bold text-gray-900 leading-tight">
                    <?= htmlspecialchars($berita['title']) ?>
                </h1>
            </header>

            <?php if (!empty($berita['filename'])): ?>
                <div class="rounded-lg overflow-hidden shadow-md mb-8">
                    <img src="/websitedesasijambur/aset/gallery/<?= htmlspecialchars($berita['filename']) ?>"
                        alt="<?= htmlspecialchars($berita['title']) ?>"
                        class="w-full max-h-[420px] object-cover">
                </div>
            <?php endif; ?>

            <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed">
                <?php
                    // Gunakan kolom 'content' jika ada di tabel, kalau tidak fallback ke 'description'
                    $isi = $berita['content'] ?? $berita['description'] ?? '';
                    echo nl2br(htmlspecialchars($isi));
                ?>
            </div>

        </article>

        <!-- Berita Lainnya -->
        <?php if ($berita_lain && mysqli_num_rows($berita_lain) > 0): ?>
            <section class="bg-white border-t border-gray-100 py-14">
                <div class="max-w-6xl mx-auto px-6 lg:px-8">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-8">Berita Lainnya</h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <?php while ($b = mysqli_fetch_assoc($berita_lain)): ?>
                            <a href="/websitedesasijambur/page/berita-detail.php?id=<?= $b['id'] ?>"
                                class="block bg-gray-50 rounded-lg shadow-sm overflow-hidden hover:shadow-lg transition-shadow">
                                <img src="/websitedesasijambur/aset/gallery/<?= htmlspecialchars($b['filename']) ?>"
                                    alt="<?= htmlspecialchars($b['title']) ?>"
                                    class="w-full h-40 object-cover">
                                <div class="p-4">
                                    <p class="text-xs text-gray-400 mb-2">
                                        <?= date('d F Y', strtotime($b['created_at'])) ?>
                                    </p>
                                    <h3 class="font-semibold text-gray-900 line-clamp-2">
                                        <?= htmlspecialchars($b['title']) ?>
                                    </h3>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

    <?php endif; ?>

</body>

</html>