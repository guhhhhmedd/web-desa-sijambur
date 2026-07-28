<?php
// Hubungkan ke database (Sesuaikan path koneksi database Anda jika berbeda, misal: ../koneksi.php)
include __DIR__ . '/../service/koneksi.php';

/** @var mysqli $db */

// --- Konfigurasi Pencarian & Pagination ---
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$limit = 9; // Jumlah berita per halaman
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- Query untuk Mengambil Data Berita ---
if (!empty($search)) {
    // Query jika pengguna melakukan pencarian
    $search_param = "%{$search}%";
    
    // Hitung total data pencarian
    $stmt_count = mysqli_prepare($db, "SELECT COUNT(*) FROM berita WHERE title LIKE ? OR description LIKE ?");
    mysqli_stmt_bind_param($stmt_count, "ss", $search_param, $search_param);
    mysqli_stmt_execute($stmt_count);
    $res_count = mysqli_stmt_get_result($stmt_count);
    $total_rows = mysqli_fetch_row($res_count)[0];
    
    // Ambil data berita pencarian dengan limit & offset
    $stmt = mysqli_prepare($db, "SELECT * FROM berita WHERE title LIKE ? OR description LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?");
    mysqli_stmt_bind_param($stmt, "ssii", $search_param, $search_param, $limit, $offset);
    mysqli_stmt_execute($stmt);
    $query_berita = mysqli_stmt_get_result($stmt);
} else {
    // Hitung total semua data berita
    $res_count = mysqli_query($db, "SELECT COUNT(*) FROM berita");
    $total_rows = mysqli_fetch_row($res_count)[0];

    // Ambil semua data berita dengan limit & offset
    $stmt = mysqli_prepare($db, "SELECT * FROM berita ORDER BY id DESC LIMIT ? OFFSET ?");
    mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
    mysqli_stmt_execute($stmt);
    $query_berita = mysqli_stmt_get_result($stmt);
}

// Hitung total halaman
$total_pages = ceil($total_rows / $limit);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Berita - Desa Sijambur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <?php include "../navbar/navbar.php"; ?>

    <!-- Main Content -->
    <section class="py-12">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            
            <!-- Tombol Kembali & Form Pencarian -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <a href="/websitedesasijambur/dashboard.php" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                    ← Kembali ke Beranda
                </a>

                <!-- Form Pencarian -->
                <form action="" method="GET" class="flex gap-2 w-full md:w-auto">
                    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" 
                           placeholder="Cari berita..." 
                           class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg font-medium transition">
                        Cari
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="berita-semua.php" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm flex items-center">
                            Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Teks Informasi Hasil Pencarian (jika ada) -->
            <?php if (!empty($search)): ?>
                <p class="mb-6 text-gray-600">Menampilkan hasil pencarian untuk: <span class="font-semibold text-gray-900">"<?= htmlspecialchars($search) ?>"</span></p>
            <?php endif; ?>

            <!-- Grid Berita -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php $i = 0; while ($b = mysqli_fetch_assoc($query_berita)): $i++; ?>
                    <a href="/websitedesasijambur/page/berita-detail.php?id=<?= $b['id'] ?>"
                       class="block bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        
                        <!-- Gambar Berita -->
                        <img src="/websitedesasijambur/aset/gallery/<?= htmlspecialchars($b['filename']) ?>" 
                             alt="<?= htmlspecialchars($b['title']) ?>"
                             class="w-full h-48 object-cover"
                             onerror="this.src='https://via.placeholder.com/400x250?text=Tidak+Ada+Gambar'">

                        <!-- Konten Berita -->
                        <div class="p-5">
                            <p class="text-xs text-gray-400 mb-2">
                                <?= date('d F Y', strtotime($b['created_at'])) ?>
                            </p>
                            <h3 class="font-semibold text-gray-900 text-lg mb-2 line-clamp-2 hover:text-indigo-600 transition">
                                <?= htmlspecialchars($b['title']) ?>
                            </h3>
                            <p class="text-sm text-gray-600 line-clamp-3">
                                <?= htmlspecialchars($b['description']) ?>
                            </p>
                        </div>
                    </a>
                <?php endwhile; ?>

                <!-- Tampilan Jika Berita Kosong -->
                <?php if ($i === 0): ?>
                    <div class="col-span-full text-center py-12 bg-white rounded-lg shadow">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        <p class="text-gray-500 text-lg font-medium">Belum ada berita yang ditemukan.</p>
                        <p class="text-gray-400 text-sm mt-1">Coba kata kunci lain atau kembali lagi nanti.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination (Halaman) -->
            <?php if ($total_pages > 1): ?>
                <div class="flex justify-center items-center space-x-2 mt-12">
                    <!-- Tombol Prev -->
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?><?= !empty($search) ? '&q=' . urlencode($search) : '' ?>" 
                           class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                            ← Sebelumnya
                        </a>
                    <?php endif; ?>

                    <!-- Nomor Halaman -->
                    <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                        <a href="?page=<?= $p ?><?= !empty($search) ? '&q=' . urlencode($search) : '' ?>" 
                           class="px-4 py-2 border rounded-lg transition <?= $p === $page ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' ?>">
                            <?= $p ?>
                        </a>
                    <?php endfor; ?>

                    <!-- Tombol Next -->
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?= $page + 1 ?><?= !empty($search) ? '&q=' . urlencode($search) : '' ?>" 
                           class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                            Selanjutnya →
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

</body>
</html>