<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Info Desa Sijambur</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <style>
    .info-card {
      position: relative;
      overflow: hidden;
      transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease;
    }

    .info-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.18);
    }

    .info-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--accent-from), var(--accent-to));
    }

    .icon-badge {
      transition: transform 0.35s ease;
    }

    .info-card:hover .icon-badge {
      transform: scale(1.08) rotate(-4deg);
    }
  </style>
</head>

<body>

  <!-- Section ditarik naik agar "melayang" di atas slideshow, gaya kartu fitur ala Tokopedia/Traveloka -->
  <section class="relative -mt-24 z-20 pb-4">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">

      <!-- Grid untuk layar besar -->
      <div class="hidden md:grid grid-cols-3 gap-6">

        <!-- VISI & MISI -->
        <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 px-6 pt-8 pb-7 text-center"
          style="--accent-from:#0284c7; --accent-to:#0c4a6e;">
          <div class="icon-badge flex items-center justify-center w-16 h-16 rounded-2xl bg-sky-50 mx-auto mb-5">
            <svg width="32" height="32" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="28" cy="28" r="26" stroke="#0c4a6e" stroke-width="2" />
              <path d="M28 14v10l7 4" stroke="#0c4a6e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <circle cx="28" cy="28" r="2.5" fill="#0c4a6e" />
            </svg>
          </div>
          <h3 class="text-xs font-bold tracking-widest text-sky-700 uppercase mb-2">Visi &amp; Misi</h3>
          <p class="text-sm text-gray-600 leading-relaxed">
            MEWUJUDKAN DESA SIJAMBUR YANG MANDIRI, SEJAHTERA, DAN BERBUDAYA MELALUI GOTONG ROYONG DAN PARTISIPASI AKTIF SELURUH WARGA.
          </p>
        </div>

        <!-- POTENSI DESA -->
        <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 px-6 pt-8 pb-7 text-center"
          style="--accent-from:#16a34a; --accent-to:#15803d;">
          <div class="icon-badge flex items-center justify-center w-16 h-16 rounded-2xl bg-green-50 mx-auto mb-5">
            <svg width="32" height="32" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M28 48c8-6 14-14 14-22a14 14 0 10-28 0c0 8 6 16 14 22z" stroke="#15803d" stroke-width="2" stroke-linejoin="round" />
              <path d="M28 40V20M28 26l-6-5M28 30l7-6" stroke="#15803d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </div>
          <h3 class="text-xs font-bold tracking-widest text-green-700 uppercase mb-2">Potensi Desa</h3>
          <p class="text-sm text-gray-600 leading-relaxed">
            DESA SIJAMBUR MEMILIKI POTENSI ALAM DAN PERTANIAN YANG MELIMPAH, MENJADI SUMBER PENGHIDUPAN UTAMA SEBAGIAN BESAR WARGA.
          </p>
        </div>

        <!-- UMKM & PROGRAM DESA -->
        <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 px-6 pt-8 pb-7 text-center"
          style="--accent-from:#d97706; --accent-to:#b45309;">
          <div class="icon-badge flex items-center justify-center w-16 h-16 rounded-2xl bg-amber-50 mx-auto mb-5">
            <svg width="32" height="32" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 22l2-10h32l2 10" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M10 22a4 4 0 008 0 4 4 0 008 0 4 4 0 008 0 4 4 0 008 0" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M12 26v18h32V26" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M23 44V34h10v10" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </div>
          <h3 class="text-xs font-bold tracking-widest text-amber-700 uppercase mb-2">UMKM &amp; Program Desa</h3>
          <p class="text-sm text-gray-600 leading-relaxed">
            DESA SIJAMBUR TERUS MENDUKUNG PERTUMBUHAN UMKM WARGA MELALUI BERBAGAI PROGRAM PEMBERDAYAAN DAN PELATIHAN USAHA.
          </p>
        </div>

      </div>

      <!-- Slider untuk layar kecil -->
      <div class="md:hidden">
        <div class="swiper">
          <div class="swiper-wrapper pb-8">

            <!-- Slide 1: VISI & MISI -->
            <div class="swiper-slide">
              <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 px-6 pt-8 pb-7 text-center"
                style="--accent-from:#0284c7; --accent-to:#0c4a6e;">
                <div class="icon-badge flex items-center justify-center w-16 h-16 rounded-2xl bg-sky-50 mx-auto mb-5">
                  <svg width="32" height="32" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="28" cy="28" r="26" stroke="#0c4a6e" stroke-width="2" />
                    <path d="M28 14v10l7 4" stroke="#0c4a6e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="28" cy="28" r="2.5" fill="#0c4a6e" />
                  </svg>
                </div>
                <h3 class="text-xs font-bold tracking-widest text-sky-700 uppercase mb-2">Visi &amp; Misi</h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                  MEWUJUDKAN DESA SIJAMBUR YANG MANDIRI, SEJAHTERA, DAN BERBUDAYA MELALUI GOTONG ROYONG DAN PARTISIPASI AKTIF SELURUH WARGA.
                </p>
              </div>
            </div>

            <!-- Slide 2: POTENSI DESA -->
            <div class="swiper-slide">
              <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 px-6 pt-8 pb-7 text-center"
                style="--accent-from:#16a34a; --accent-to:#15803d;">
                <div class="icon-badge flex items-center justify-center w-16 h-16 rounded-2xl bg-green-50 mx-auto mb-5">
                  <svg width="32" height="32" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M28 48c8-6 14-14 14-22a14 14 0 10-28 0c0 8 6 16 14 22z" stroke="#15803d" stroke-width="2" stroke-linejoin="round" />
                    <path d="M28 40V20M28 26l-6-5M28 30l7-6" stroke="#15803d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </div>
                <h3 class="text-xs font-bold tracking-widest text-green-700 uppercase mb-2">Potensi Desa</h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                  DESA SIJAMBUR MEMILIKI POTENSI ALAM DAN PERTANIAN YANG MELIMPAH, MENJADI SUMBER PENGHIDUPAN UTAMA WARGA.
                </p>
              </div>
            </div>

            <!-- Slide 3: UMKM & PROGRAM DESA -->
            <div class="swiper-slide">
              <div class="info-card bg-white rounded-2xl shadow-lg border border-gray-100 px-6 pt-8 pb-7 text-center"
                style="--accent-from:#d97706; --accent-to:#b45309;">
                <div class="icon-badge flex items-center justify-center w-16 h-16 rounded-2xl bg-amber-50 mx-auto mb-5">
                  <svg width="32" height="32" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 22l2-10h32l2 10" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M10 22a4 4 0 008 0 4 4 0 008 0 4 4 0 008 0 4 4 0 008 0" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12 26v18h32V26" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M23 44V34h10v10" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </div>
                <h3 class="text-xs font-bold tracking-widest text-amber-700 uppercase mb-2">UMKM &amp; Program Desa</h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                  DESA SIJAMBUR MENDUKUNG PERTUMBUHAN UMKM WARGA MELALUI PROGRAM PEMBERDAYAAN DAN PELATIHAN USAHA.
                </p>
              </div>
            </div>

          </div>
          <!-- Navigasi -->
          <div class="swiper-pagination"></div>
        </div>
      </div>

    </div>
  </section>

  <!-- SwiperJS Script -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
    const swiper = new Swiper('.swiper', {
      loop: true,
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
    });
  </script>

</body>

</html>