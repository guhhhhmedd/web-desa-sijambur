<?php
/** @var mysqli $db */
include __DIR__ . '/../service/koneksi.php';
$query_wisata = mysqli_query($db, "SELECT * FROM wisata_desa ORDER BY id DESC LIMIT 4");

$base_url = '/websitedesasijambur';
?>

<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10 animate-fade-up" style="animation-delay: 0.1s;">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Wisata Desa</h2>
            <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Destinasi menarik yang bisa dikunjungi di sekitar Desa Sijambur.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php $i = 0; while ($w = mysqli_fetch_assoc($query_wisata)): $i++; ?>
                <div class="relative rounded-lg overflow-hidden shadow-md group animate-fade-up" style="animation-delay: <?= 0.2 + $i * 0.1 ?>s;">
                    <img src="<?= $base_url ?>/aset/wisata/<?= htmlspecialchars($w['gambar']) ?>" alt="<?= htmlspecialchars($w['nama']) ?>"
                        class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <h3 class="text-white font-semibold"><?= htmlspecialchars($w['nama']) ?></h3>
                        <p class="text-gray-200 text-xs"><?= htmlspecialchars($w['lokasi']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>

            <?php if ($i === 0): ?>
                <p class="col-span-full text-center text-gray-400">Belum ada data wisata desa.</p>
            <?php endif; ?>
        </div>
    </div>
</section>