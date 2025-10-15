<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-300 via-gray-800 to-gray-700 min-h-screen text-white flex flex-col">

  <!-- Header -->
  <header class="text-center py-12">
    <h1 class="text-4xl font-bold mb-3">Hubungi Kami 💬</h1>
    <p class="text-gray-300 max-w-2xl mx-auto text-sm sm:text-base">
      Ada pertanyaan, saran, atau sekadar ingin menyapa? Kirim pesanmu lewat form di bawah!
    </p>
  </header>

  <!-- Form Section -->
  <section class="flex-1 flex justify-center">
    <form action="/projectmpti/page/pesan.php" method="POST" class="w-full max-w-2xl px-6 space-y-6">

      <div>
        <label class="block text-gray-200 mb-2 font-medium">Nama Anda</label>
        <input type="text" name="nama" placeholder="Masukkan nama..."
          class="w-full px-4 py-3 rounded-md bg-indigo-950/50 border border-indigo-600 focus:ring-2 focus:ring-blue-400 focus:outline-none placeholder-gray-400"
          required>
      </div>

      <div>
        <label class="block text-gray-200 mb-2 font-medium">Email Anda</label>
        <input type="email" name="email" placeholder="Masukkan email..."
          class="w-full px-4 py-3 rounded-md bg-indigo-950/50 border border-indigo-600 focus:ring-2 focus:ring-blue-400 focus:outline-none placeholder-gray-400"
          required>
      </div>

      <div>
        <label class="block text-gray-200 mb-2 font-medium">Pesan</label>
        <textarea name="pesan" rows="5" placeholder="Tulis pesan anda..."
          class="w-full px-4 py-3 rounded-md bg-indigo-950/50 border border-indigo-600 focus:ring-2 focus:ring-blue-400 focus:outline-none placeholder-gray-400 resize-none"
          required></textarea>
      </div>

      <div class="pt-2">
        <button type="submit"
          class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-700 rounded-md font-semibold text-white transition-all duration-300 active:scale-95 shadow-lg shadow-blue-500/30">
          Kirim Pesan 🚀
        </button>
      </div>

    </form>
  </section>

  <!-- Footer kecil -->
  <footer class="text-center text-gray-400 text-sm py-6">
    &copy; 2025 Project MPTI.
  </footer>

</body>

</html>

<!-- <div>
    <h4 class="font-semibold mb-4 text-lg">Kirim Pesan</h4>
    <form action="/projectmpti/page/pesan.php" method="POST" class="space-y-3">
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
  </div> -->