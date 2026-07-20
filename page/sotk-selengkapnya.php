<?php
include "../service/koneksi.php";
/** @var mysqli $db */


$query_sotk = mysqli_query($db, "SELECT * FROM perangkat_desa ORDER BY id ASC");
$total = mysqli_num_rows($query_sotk);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi Tata Kerja - Desa Sijambur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-up {
            opacity: 0;
            animation: fadeUp 0.8s ease-out forwards;
        }

        .sotk-card {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }

        .sotk-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px -12px rgba(0, 0, 0, 0.18);
        }
    </style>
</head>

<body class="bg-gray-50">

    <?php include "../navbar/navbar.php"; ?>

    <!-- HEADER HALAMAN -->
    <section class="bg-gradient-to-r from-sky-950 via-sky-900 to-sky-800 pt-14 pb-24">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-white animate-fade-up" style="animation-delay: 0.1s;">
                Struktur Organisasi Tata Kerja
            </h1>
            <p class="text-sky-200 mt-3 max-w-2xl mx-auto animate-fade-up" style="animation-delay: 0.2s;">
                Susunan lengkap perangkat Desa Sijambur yang menjalankan roda pemerintahan dan pelayanan masyarakat.
            </p>

            <!-- Breadcrumb -->
            <div class="flex items-center justify-center gap-2 text-sm text-sky-300/80 mt-5 animate-fade-up" style="animation-delay: 0.3s;">
                <a href="/websitedesasijambur/dashboard.php" class="hover:text-white transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-white">Struktur Organisasi</span>
            </div>
        </div>
    </section>

    <!-- KONTEN SOTK -->
    <section class="py-16 -mt-14">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">

            <?php if ($total > 0): ?>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <?php $i = 0; while ($orang = mysqli_fetch_assoc($query_sotk)): $i++; ?>
                        <div class="sotk-card bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden text-center animate-fade-up"
                            style="animation-delay: <?= 0.1 + ($i % 8) * 0.08 ?>s;">

                            <?php if (!empty($orang['foto'])): ?>
                                <img src="../aset/perangkat/<?= htmlspecialchars($orang['foto']) ?>"
                                    alt="<?= htmlspecialchars($orang['nama_perangkat']) ?>"
                                    class="w-full h-48 object-cover">
                            <?php else: ?>
                                <div class="w-full h-48 bg-sky-50 flex items-center justify-center">
                                    <span class="text-4xl font-bold text-sky-300">
                                        <?= strtoupper(substr($orang['nama_perangkat'], 0, 1)) ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($orang['nama_perangkat']) ?></h3>
                                <p class="text-sm text-sky-600 mt-1"><?= htmlspecialchars($orang['jabatan']) ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-20">
                    <p class="text-gray-400 text-lg">Data perangkat desa belum tersedia.</p>
                </div>
            <?php endif; ?>

            <div class="text-center mt-12 animate-fade-up" style="animation-delay: 0.2s;">
                <a href="/websitedesasijambur/dashboard.php"
                    class="inline-block bg-sky-900 hover:bg-sky-800 text-white font-semibold px-6 py-3 rounded-full transition-colors shadow-md">
                    ← Kembali ke Beranda
                </a>
            </div>

        </div>
    </section>

    <?php include "../footer/footer.php"; ?>

</body>

</html>