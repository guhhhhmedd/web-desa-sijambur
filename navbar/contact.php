<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
    .font-serif-display { font-family: 'Source Serif 4', serif; }
  </style>
</head>

<body class="bg-[#0B1D33] min-h-screen text-slate-200 flex flex-col">

  <!-- Header -->
  <header class="text-center pt-14 pb-10 px-6">
    <p class="uppercase tracking-[0.25em] text-xs text-[#C6A15B] font-semibold mb-3">
      Desa Sijambur &middot; Layanan Publik
    </p>
    <h1 class="font-serif-display text-3xl sm:text-4xl font-semibold text-white mb-4">
      Hubungi Kami
    </h1>
    <div class="w-14 h-[2px] bg-[#C6A15B] mx-auto mb-5"></div>
    <p class="text-slate-400 max-w-xl mx-auto text-sm sm:text-base leading-relaxed">
      Ada pertanyaan, saran, atau masukan untuk pemerintah desa? Sampaikan melalui formulir resmi di bawah ini.
    </p>
  </header>

  <!-- Form Section -->
  <section class="flex-1 flex justify-center px-4 pb-12">
    <form action="/websitedesasijambur/page/pesan.php" method="POST"
      class="w-full max-w-xl bg-[#122844] border border-[#26405F] rounded-lg shadow-xl shadow-black/20 px-6 sm:px-10 py-8 sm:py-10 space-y-6">

      <div>
        <label class="block text-slate-300 mb-2 text-sm font-medium tracking-wide">Nama Anda</label>
        <input type="text" name="nama" placeholder="Masukkan nama lengkap"
          class="w-full px-4 py-3 rounded-md bg-[#0B1D33] border border-[#2E4A6B] focus:ring-2 focus:ring-[#C6A15B] focus:border-[#C6A15B] focus:outline-none placeholder-slate-500 text-slate-100 transition"
          required>
      </div>

      <div>
        <label class="block text-slate-300 mb-2 text-sm font-medium tracking-wide">Email Anda</label>
        <input type="email" name="email" placeholder="nama@email.com"
          class="w-full px-4 py-3 rounded-md bg-[#0B1D33] border border-[#2E4A6B] focus:ring-2 focus:ring-[#C6A15B] focus:border-[#C6A15B] focus:outline-none placeholder-slate-500 text-slate-100 transition"
          required>
      </div>

      <div>
        <label class="block text-slate-300 mb-2 text-sm font-medium tracking-wide">Pesan</label>
        <textarea name="pesan" rows="5" placeholder="Tulis pesan, pertanyaan, atau saran Anda..."
          class="w-full px-4 py-3 rounded-md bg-[#0B1D33] border border-[#2E4A6B] focus:ring-2 focus:ring-[#C6A15B] focus:border-[#C6A15B] focus:outline-none placeholder-slate-500 text-slate-100 resize-none transition"
          required></textarea>
      </div>

      <div class="pt-2 flex justify-center sm:justify-end">
        <button type="submit"
          class="w-full sm:w-auto px-8 py-3 bg-[#C6A15B] hover:bg-[#B08F4D] rounded-md font-semibold text-[#0B1D33] transition-all duration-300 active:scale-95 shadow-md shadow-black/20">
          Kirim Pesan
        </button>
      </div>

    </form>
  </section>

  <!-- Footer kecil -->
  <footer class="text-center text-slate-500 text-xs sm:text-sm py-6 border-t border-[#1B3350]">
    &copy; 2026 Desa Sijambur. Semua hak dilindungi.
  </footer>

</body>

</html>