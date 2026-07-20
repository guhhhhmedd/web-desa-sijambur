<?php
/** @var mysqli $db */

$query_sotk = mysqli_query($db, "SELECT * FROM perangkat_desa ORDER BY id ASC LIMIT 4");
?>

<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10 animate-fade-up" style="animation-delay: 0.1s;">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Struktur Organisasi Tata Kerja</h2>
            <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Perangkat desa yang menjalankan roda pemerintahan Desa Sijambur.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php $i = 0; while ($orang = mysqli_fetch_assoc($query_sotk)): $i++; ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden text-center animate-fade-up"
                    style="animation-delay: <?= 0.2 + $i * 0.1 ?>s;">
                    <?php if (!empty($orang['foto'])): ?>
                        <img src="aset/perangkat/<?= htmlspecialchars($orang['foto']) ?>" alt="<?= htmlspecialchars($orang['nama_perangkat']) ?>"
                            class="w-full h-40 object-cover">
                    <?php else: ?>
                        <div class="w-full h-40 bg-indigo-50 flex items-center justify-center">
                            <span class="text-3xl font-semibold text-indigo-300">
                                <?= strtoupper(substr($orang['nama_perangkat'], 0, 1)) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($orang['nama_perangkat']) ?></h3>
                        <p class="text-sm text-indigo-600"><?= htmlspecialchars($orang['jabatan']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>

            <?php if ($i === 0): ?>
                <p class="col-span-full text-center text-gray-400">Data perangkat desa belum tersedia.</p>
            <?php endif; ?>
        </div>

        <div class="text-center mt-8 animate-fade-up" style="animation-delay: 0.6s;">
            <a href="/websitedesasijambur/page/sotk-selengkapnya.php"
                class="text-indigo-600 hover:text-indigo-800 underline">
                Lihat struktur lengkap →
            </a>
        </div>
    </div>
</section>