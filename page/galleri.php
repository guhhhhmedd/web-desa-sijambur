<?php
// Path koneksi relatif ke folder ini
include __DIR__ . '/../service/koneksi.php';

// Ambil semua gambar yang aktif
$result = mysqli_query($db, "SELECT * FROM gallery WHERE status=1 ORDER BY uploaded_at DESC");

// Base URL project (ubah sesuai folder projectmu)
$base_url = '/projectMPTI';


function limit_words($text, $limit = 10)
{
    $words = explode(' ', strip_tags($text)); // hapus tag HTML dan pecah jadi array kata
    if (count($words) > $limit) {
        $words = array_slice($words, 0, $limit);
        return implode(' ', $words) . '...';
    } else {
        return implode(' ', $words);
    }
}
?>

<section class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-8 text-center">Galeri Sekolah</h1>

    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="overflow-hidden rounded-lg shadow-lg group bg-white hover:shadow-xl transition-shadow duration-300">
                <a href="<?= $base_url ?>/page/viewUrl.php?id=<?= $row['id'] ?>">
                    <img src="<?= $base_url ?>/aset/gallery/<?= htmlspecialchars($row['filename']) ?>"
                        alt="<?= htmlspecialchars($row['title']) ?>"
                        class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                </a>
                <div class="p-3">
                    <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($row['title']) ?></h3>
                    <p class="text-gray-600 text-sm mt-1">
                        <?= htmlspecialchars(limit_words($row['description'], 7)) ?>
                    </p>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>