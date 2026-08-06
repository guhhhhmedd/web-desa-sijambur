<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami - Desa Sijambur</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; }

    @keyframes fadeUp {
      0% { opacity: 0; transform: translateY(40px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up { opacity: 0; animation: fadeUp .9s ease-out forwards; }

    .blob {
      position: absolute;
      border-radius: 9999px;
      filter: blur(70px);
      opacity: .35;
      pointer-events: none;
      z-index: 0;
    }

    .card-soft {
      box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
    }

    .input-pill {
      transition: border-color .2s ease, box-shadow .2s ease;
    }
    .input-pill:focus {
      border-color: #10b981;
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
    }

    .btn-pill-primary {
      background: linear-gradient(90deg, #10b981, #3b82f6);
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
      transition: transform .2s ease, box-shadow .2s ease;
    }
    .btn-pill-primary:hover {
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 12px 28px rgba(16, 185, 129, 0.45);
    }
  </style>
</head>

<body class="bg-white min-h-screen flex flex-col">

  <!-- navbar -->
  <?php include "../navbar/navbar.php"; ?>

  <!-- Hero kecil -->
  <section class="relative pt-12 pb-8 px-4 text-center overflow-hidden">
    <div class="blob w-72 h-72 bg-emerald-200 -top-16 -left-10"></div>
    <div class="blob w-72 h-72 bg-blue-200 -top-10 right-0"></div>
    <div class="relative">
      <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3 animate-fade-up" style="animation-delay:.1s;">
        Hubungi Kami
      </h1>
      <p class="text-gray-500 max-w-xl mx-auto animate-fade-up" style="animation-delay:.2s;">
        Ada pertanyaan, saran, atau ingin melaporkan sesuatu? Kirimkan pesan ke perangkat Desa Sijambur lewat form di bawah ini.
      </p>
    </div>
  </section>

  <!-- Konten: info + form -->
  <section class="flex-1 px-4 pb-16">
    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-5 gap-8 items-start">

      <!-- Info kontak -->
      <div class="md:col-span-2 space-y-4 animate-fade-up" style="animation-delay:.1s;">
        <div class="bg-white rounded-3xl card-soft p-6 flex items-start gap-4">
          <div class="w-11 h-11 shrink-0 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M21 10c0 6-9 12-9 12s-9-6-9-12a9 9 0 0118 0z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="2"/></svg>
          </div>
          <div>
            <p class="text-sm font-semibold text-gray-900">Alamat Kantor Desa</p>
            <p class="text-sm text-gray-500 mt-1">Jl. Desa Sijambur No. 1, Kec. ..., Kab. ..., Sumatera Utara</p>
          </div>
        </div>

        <div class="bg-white rounded-3xl card-soft p-6 flex items-start gap-4">
          <div class="w-11 h-11 shrink-0 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.362 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0122 16.92z" stroke="currentColor" stroke-width="2"/></svg>
          </div>
          <div>
            <p class="text-sm font-semibold text-gray-900">Telepon / WhatsApp</p>
            <p class="text-sm text-gray-500 mt-1">0812-3456-7890</p>
          </div>
        </div>

        <div class="bg-white rounded-3xl card-soft p-6 flex items-start gap-4">
          <div class="w-11 h-11 shrink-0 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z" stroke="currentColor" stroke-width="2"/><path d="M22 6l-10 7L2 6" stroke="currentColor" stroke-width="2"/></svg>
          </div>
          <div>
            <p class="text-sm font-semibold text-gray-900">Email</p>
            <p class="text-sm text-gray-500 mt-1">desasijambur@gmail.com</p>
          </div>
        </div>

        <div class="bg-white rounded-3xl card-soft p-6 flex items-start gap-4">
          <div class="w-11 h-11 shrink-0 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 6v6l4 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          </div>
          <div>
            <p class="text-sm font-semibold text-gray-900">Jam Pelayanan</p>
            <p class="text-sm text-gray-500 mt-1">Senin - Jumat, 08.00 - 16.00 WIB</p>
          </div>
        </div>
      </div>

      <!-- Form -->
      <form action="/websitedesasijambur/page/pesan.php" method="POST"
        class="md:col-span-3 bg-white rounded-3xl card-soft p-6 sm:p-10 space-y-5 animate-fade-up" style="animation-delay:.2s;">

        <div>
          <label class="block text-gray-700 mb-2 text-sm font-medium">Nama Anda</label>
          <input type="text" name="nama" placeholder="Masukkan nama lengkap"
            class="input-pill w-full px-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 focus:outline-none placeholder-gray-400 text-gray-800"
            required>
        </div>

        <div>
          <label class="block text-gray-700 mb-2 text-sm font-medium">Email Anda</label>
          <input type="email" name="email" placeholder="nama@email.com"
            class="input-pill w-full px-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 focus:outline-none placeholder-gray-400 text-gray-800"
            required>
        </div>

        <div>
          <label class="block text-gray-700 mb-2 text-sm font-medium">Pesan</label>
          <textarea name="pesan" rows="5" placeholder="Tulis pesan, pertanyaan, atau saran Anda..."
            class="input-pill w-full px-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 focus:outline-none placeholder-gray-400 text-gray-800 resize-none"
            required></textarea>
        </div>

        <div class="pt-2 flex justify-center sm:justify-end">
          <button type="submit"
            class="btn-pill-primary w-full sm:w-auto px-8 py-3 rounded-full font-semibold text-white active:scale-95">
            Kirim Pesan
          </button>
        </div>
      </form>

    </div>
  </section>

  <!-- Footer kecil -->
  <footer class="text-center text-gray-400 text-xs sm:text-sm py-6 border-t border-gray-100">
    &copy; 2026 Desa Sijambur. Semua hak dilindungi.
  </footer>

</body>

</html>