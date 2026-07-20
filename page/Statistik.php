<?php
/** @var mysqli $db */

$statistik = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM statistik_penduduk ORDER BY id ASC LIMIT 1"));
if (!$statistik) {
    $statistik = ['jumlah_penduduk' => 0, 'jumlah_kk' => 0, 'laki_laki' => 0, 'perempuan' => 0,
        'usia_0_14' => 0, 'usia_15_24' => 0, 'usia_25_54' => 0, 'usia_55_64' => 0, 'usia_65_plus' => 0];
}

$kelompok_usia = ['0-14', '15-24', '25-54', '55-64', '65+'];
$data_usia = [
    (int) $statistik['usia_0_14'],
    (int) $statistik['usia_15_24'],
    (int) $statistik['usia_25_54'],
    (int) $statistik['usia_55_64'],
    (int) $statistik['usia_65_plus'],
];
?>

<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10 animate-fade-up" style="animation-delay: 0.1s;">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Statistik Kependudukan</h2>
            <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Data jumlah penduduk Desa Sijambur berdasarkan data terkini.</p>
        </div>

        <!-- Cards ringkasan -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-gray-50 rounded-lg shadow p-6 text-center animate-fade-up" style="animation-delay: 0.2s;">
                <p class="text-3xl font-bold text-indigo-600"><?= number_format($statistik['jumlah_penduduk']) ?></p>
                <p class="text-sm text-gray-600 mt-1">Jumlah Penduduk</p>
            </div>
            <div class="bg-gray-50 rounded-lg shadow p-6 text-center animate-fade-up" style="animation-delay: 0.3s;">
                <p class="text-3xl font-bold text-indigo-600"><?= number_format($statistik['jumlah_kk']) ?></p>
                <p class="text-sm text-gray-600 mt-1">Kepala Keluarga</p>
            </div>
            <div class="bg-gray-50 rounded-lg shadow p-6 text-center animate-fade-up" style="animation-delay: 0.4s;">
                <p class="text-3xl font-bold text-indigo-600"><?= number_format($statistik['laki_laki']) ?></p>
                <p class="text-sm text-gray-600 mt-1">Laki-laki</p>
            </div>
            <div class="bg-gray-50 rounded-lg shadow p-6 text-center animate-fade-up" style="animation-delay: 0.5s;">
                <p class="text-3xl font-bold text-indigo-600"><?= number_format($statistik['perempuan']) ?></p>
                <p class="text-sm text-gray-600 mt-1">Perempuan</p>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-gray-50 rounded-lg shadow p-6 animate-fade-up" style="animation-delay: 0.6s;">
                <h3 class="font-semibold text-gray-800 mb-4 text-center">Perbandingan Jenis Kelamin</h3>
                <canvas id="chartGender"></canvas>
            </div>
            <div class="bg-gray-50 rounded-lg shadow p-6 animate-fade-up" style="animation-delay: 0.7s;">
                <h3 class="font-semibold text-gray-800 mb-4 text-center">Penduduk Berdasarkan Kelompok Usia</h3>
                <canvas id="chartUsia"></canvas>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        new Chart(document.getElementById('chartGender'), {
            type: 'doughnut',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [<?= (int) $statistik['laki_laki'] ?>, <?= (int) $statistik['perempuan'] ?>],
                    backgroundColor: ['#4f46e5', '#f472b6']
                }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });

        new Chart(document.getElementById('chartUsia'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($kelompok_usia); ?>,
                datasets: [{
                    label: 'Jumlah Penduduk',
                    data: <?php echo json_encode($data_usia); ?>,
                    backgroundColor: '#4f46e5'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    });
</script>