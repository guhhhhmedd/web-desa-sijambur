<?php
/** @var mysqli $db */
$query_lokasi = mysqli_query($db, "SELECT * FROM lokasi_desa ORDER BY id ASC");
$titik_lokasi = [];
while ($row = mysqli_fetch_assoc($query_lokasi)) {
    $titik_lokasi[] = [
        'nama' => $row['nama'],
        'lat' => (float) $row['latitude'],
        'lng' => (float) $row['longitude'],
        'ket' => $row['keterangan'],
    ];
}

$peta_center = !empty($titik_lokasi) ? $titik_lokasi[0] : ['lat' => 2.5089, 'lng' => 98.6832];
$peta_zoom = 15;
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10 animate-fade-up" style="animation-delay: 0.1s;">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Peta Desa Sijambur</h2>
            <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Lokasi kantor desa dan titik-titik penting lainnya di wilayah Desa Sijambur.</p>
        </div>

        <div id="peta-desa" class="w-full h-[420px] rounded-lg shadow-lg overflow-hidden animate-fade-up" style="animation-delay: 0.2s;"></div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const map = L.map('peta-desa').setView([<?= $peta_center['lat'] ?>, <?= $peta_center['lng'] ?>], <?= $peta_zoom ?>);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const titikLokasi = <?php echo json_encode($titik_lokasi); ?>;

        titikLokasi.forEach(titik => {
            L.marker([titik.lat, titik.lng])
                .addTo(map)
                .bindPopup(`<strong>${titik.nama}</strong><br>${titik.ket ?? ''}`);
        });
    });
</script>