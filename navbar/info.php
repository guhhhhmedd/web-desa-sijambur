<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Responsive Grid & Slider</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- SwiperJS CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<body class="bg-indigo-800">

  <section class="bg-gray-900 py-12">
    <div class="max-w-4lg mx-auto px-6">
      
      <!-- Grid untuk layar besar -->
      <div class="hidden md:grid grid-cols-3 gap-8 text-center">
        
        <div class="bg-white px-4 rounded-lg shadow-md hover:scale-95 transition">
          <div class="flex justify-center mb-4">
            <img src="aset/aset6.jpeg" alt="Ikon Berkarakter" class="w-16 h-16">
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">VISI</h3>
          <p class="text-gray-800">
            MENJADI SMK YANG BERKARAKTER, UNGGUL, BERPRESTASI, BERBUDAYA, MENGHASILKAN INSAN YANG BERTAQWA, PROFESIONAL MAMPU BERWIRAUSAHA BERDASARKAN IMAN DAN TAQWA.
          </p>
        </div>

        <div class="bg-white px-4 rounded-xl shadow-md hover:scale-95 transition">
          <div class="flex justify-center mb-4">
            <img src="aset/aset7.jpeg" alt="Ikon Terampil" class="w-16 h-16">
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">AKREDITASI</h3>
          <p class="text-gray-800">
            SMK NEGERI 13 MEDAN mendapatkan Akreditasi A.
          </p>
        </div>
    
        <div class="bg-white px-4 rounded-lg shadow-md hover:scale-95 transition">
          <div class="flex justify-center mb-4">
            <img src="aset/aset8.jpeg" alt="Ikon Mandiri" class="w-16 h-16">
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">PROGRAM KEAHLIAN</h3>
          <p class="text-gray-800">
            SMK NEGERI 13 MEDAN memiliki lebih dari 5 Jurusan yang bisa dipilih oleh peserta didik sesuai dengan minat masing-masing.
          </p>
        </div>

      </div>

      <!-- Slider untuk layar kecil -->
      <div class="md:hidden">
        <div class="swiper">
          <div class="swiper-wrapper">

            <!-- Slide 1 -->
            <div class="swiper-slide bg-white p-6 rounded-xl shadow-md text-center">
              <div class="flex justify-center mb-4">
                <img src="aset/aset6.jpeg" alt="Ikon Berkarakter" class="w-16 h-16">
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-2">VISI</h3>
              <p class="text-gray-800">
                MENJADI SMK YANG BERKARAKTER, UNGGUL, BERPRESTASI, BERBUDAYA, MENGHASILKAN INSAN YANG BERTAQWA, PROFESIONAL MAMPU BERWIRAUSAHA BERDASARKAN IMAN DAN TAQWA.
              </p>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide bg-white p-6 rounded-xl shadow-md text-center">
              <div class="flex justify-center mb-4">
                <img src="aset/aset7.jpeg" alt="Ikon Terampil" class="w-16 h-16">
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-2">AKREDITASI</h3>
              <p class="text-gray-800">
                SMK NEGERI 13 MEDAN mendapatkan Akreditasi A.
              </p>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide bg-white p-6 rounded-xl shadow-md text-center">
              <div class="flex justify-center mb-4">
                <img src="aset/aset8.jpeg" alt="Ikon Mandiri" class="w-16 h-16">
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-2">PROGRAM KEAHLIAN</h3>
              <p class="text-gray-800">
                SMK NEGERI 13 MEDAN memiliki lebih dari 5 Jurusan yang bisa dipilih oleh peserta didik.
              </p>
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
      },
    });
  </script>

</body>

</html>
