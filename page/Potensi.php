<?php
/** @var mysqli $db */

$query_potensi = mysqli_query($db, "SELECT * FROM umkm_data ORDER BY id DESC LIMIT 3");
?>

<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10 animate-fade-up" style="animation-delay: 0.1s;">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Potensi Desa</h2>
            <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Sumber daya dan produk unggulan yang menjadi kekuatan ekonomi Desa Sijambur.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php $i = 0; while ($p = mysqli_fetch_assoc($query_potensi)): $i++; ?>
                <div class="rounded-lg overflow-hidden shadow-md animate-fade-up" style="animation-delay: <?= 0.2 + $i * 0.1 ?>s;">
                    <img src="aset/umkm/<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama_usaha']) ?>"
                        class="w-full h-48 object-cover">
                    <div class="p-5 bg-gray-50">
                        <span class="text-xs text-indigo-600 font-medium"><?= htmlspecialchars($p['kategori_usaha']) ?></span>
                        <h3 class="font-semibold text-gray-900 mt-1 mb-2"><?= htmlspecialchars($p['nama_usaha']) ?></h3>
                        <p class="text-sm text-gray-600 line-clamp-3"><?= htmlspecialchars($p['deskripsi']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>

            <?php if ($i === 0): ?>
                <p class="col-span-full text-center text-gray-400">Belum ada data potensi desa.</p>
            <?php endif; ?>
        </div>
    </div>
</section>