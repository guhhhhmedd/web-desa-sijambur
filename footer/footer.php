<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer SMKN 13 Medan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/@phosphor-icons/web"></script>

</head>

<body class="bg-gray-100">
  <footer class="bg-gray-900 text-white py-4 px-2">
    <div class="max-w-6xl mx-auto px-4">

      <h1 class="text-lg font-semibold mb-6 text-center py-10">
        SELAMAT DATANG DI WEBSITE SMK DESA SIJAMBUR
      </h1>

      <div class="flex flex-col md:flex-row justify-between gap-10">

        <!-- Logo & Social -->
        <div class="flex flex-col md:flex-row items-start gap-6">
          <div class="flex items-center">
            <h1 class="text-3xl md:text-5xl font-bold text-white drop-shadow-xl px-2 py-2 rounded-lg">
              <a href="dashboard.php">Desa Sijambur</a>
            </h1>
          </div>

          <div>
            <p class="mb-3 font-medium">Temukan lebih banyak tentang Desa Sijambur di media sosial</p>
            <div class="flex flex-wrap gap-3 text-2xl">
              <a href="#" class="border border-gray-300 p-3 rounded-full hover:bg-gray-100 hover:text-black transition">
                <i class="ph ph-instagram-logo"></i>
              </a>
              <a href="#" class="border border-gray-300 p-3 rounded-full hover:bg-gray-100 hover:text-black transition">
                <i class="ph ph-facebook-logo"></i>
              </a>
              <a href="#" class="border border-gray-300 p-3 rounded-full hover:bg-gray-100 hover:text-black transition">
                <i class="ph ph-twitter-logo"></i>
              </a>
              <a href="#" class="border border-gray-300 p-3 rounded-full hover:bg-gray-100 hover:text-black transition">
                <i class="ph ph-tiktok-logo"></i>
              </a>
            </div>
          </div>

        </div>

        <!-- Form & Map -->
        <div class="grid md:grid-cols-2 gap-8 text-sm w-full">

          <!-- Form Kirim Pesan -->
          <div>
            <h4 class="font-semibold mb-4 text-lg">Kirim Pesan</h4>
            <form action="/mpti/page/pesan.php" method="POST" class="space-y-3">
              <input type="text" name="nama" placeholder="Nama Anda"
                class="w-full p-2 rounded bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                required>

              <input type="email" name="email" placeholder="Email Anda"
                class="w-full p-2 rounded bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                required>

              <textarea name="pesan" rows="4" placeholder="Tulis pesan anda..."
                class="w-full p-2 rounded bg-gray-800 border border-gray-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                required></textarea>

              <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 transition text-white font-semibold py-2 rounded">
                Kirim Pesan
              </button>
            </form>
          </div>

          <!-- Map Lokasi -->
          <div>
            <h4 class="font-semibold mb-4 text-lg">Lokasi Kami</h4>
            <div class="rounded-lg overflow-hidden shadow-md">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29435.548854843248!2d98.76289932886681!3d2.625091201521019!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031c306534ad7bd%3A0x58819eefa87a68eb!2sSijambur%2C%20Kec.%20Ronggur%20Nihuta%2C%20Kabupaten%20Samosir%2C%20Sumatera%20Utara!5e1!3m2!1sid!2sid!4v1784002149770!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
              <!-- <iframe
                src="
                
                https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.3548720227536!2d98.67661260841862!3d3.732600796225635!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3036cd7259196483%3A0xa883075510620f98!2sSchool%20SMK%20Negeri%2013%20Medan!5e0!3m2!1sen!2sid!4v1759768932240!5m2!1sen!2sid"
                width="300" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe> -->
            </div>
          </div>

        </div>
      </div>

      <!-- Copyright -->
      <div class="text-center text-xs text-gray-400 mt-10 border-t border-gray-700 pt-4">
        &copy; 2025 SMK Negeri 13 Medan. PROJECT MPTI.
      </div>
    </div>
  </footer>
</body>

</html>