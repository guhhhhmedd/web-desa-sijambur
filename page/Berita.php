<?php
/** @var mysqli $db */
$query_berita = mysqli_query($db, "SELECT * FROM berita ORDER BY id DESC LIMIT 3");

if (!$query_berita) {
    die("Query berita gagal: " . mysqli_error($db));
}
?>

<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10 animate-fade-up" style="animation-delay: 0.1s;">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Berita Desa</h2>
                <p class="text-gray-600 mt-2">Kabar dan kegiatan terbaru dari Desa Sijambur.</p>
            </div>
            <a href="/websitedesasijambur/page/berita-semua.php"
                class="hidden md:inline-block text-indigo-600 hover:text-indigo-800 underline whitespace-nowrap">
                Lihat semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php $i = 0; while ($b = mysqli_fetch_assoc($query_berita)): $i++; ?>
                <a href="/websitedesasijambur/page/berita-detail.php?id=<?= $b['id'] ?>"
                    class="block bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow animate-fade-up"
                    style="animation-delay: <?= 0.2 + $i * 0.1 ?>s;">
                    <img src="/websitedesasijambur/aset/gallery/<?= htmlspecialchars($b['filename']) ?>"
                        alt="<?= htmlspecialchars($b['title']) ?>"
                        class="w-full h-44 object-cover">
                    <div class="p-5">
                        <p class="text-xs text-gray-400 mb-2"><?= date('d F Y', strtotime($b['created_at'])) ?></p>
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2"><?= htmlspecialchars($b['title']) ?></h3>
                        <p class="text-sm text-gray-600 line-clamp-3"><?= htmlspecialchars($b['description']) ?></p>
                    </div>
                </a>
            <?php endwhile; ?>

            <?php if ($i === 0): ?>
                <p class="col-span-full text-center text-gray-400">Belum ada berita.</p>
            <?php endif; ?>
        </div>

        <div class="text-center mt-8 md:hidden animate-fade-up" style="animation-delay: 0.6s;">
            <a href="/websitedesasijambur/page/berita-semua.php" class="text-indigo-600 hover:text-indigo-800 underline">
                Lihat semua berita →
            </a>
        </div>
    </div>
</section>