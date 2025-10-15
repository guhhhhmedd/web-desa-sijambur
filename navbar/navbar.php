<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar SMKN 13 Medan</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    #slide-image {
      transition: opacity 0.5s ease-in-out;
    }

    /* === ANIMASI MASUK === */
    @keyframes fadeLeft {
      0% {
        opacity: 0;
        transform: translateX(40px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-out {
      opacity: 0;
      animation: fadeLeft 1s ease-out forwards;
    }
  </style>
</head>

<body class="bg-gray-100">

  <!-- NAVBAR UTAMA -->
  <nav class="bg-sky-900 text-white shadow-md fixed w-full top-0 z-50 py-2">
    <div class="container mx-auto flex justify-between items-center px-4 py-3">

      <!-- Logo -->
      <div class="text-2xl font-bold">
        <a href="<?= $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] ?>/projectmpti/dashboard.php">SMKN 13
          Medan</a>
      </div>

      <!-- Tombol Hamburger -->
      <button id="menu-btn" class="md:hidden text-3xl focus:outline-none">
        ☰
      </button>

      <!-- Menu Utama -->
      <ul id="menu"
        class="hidden md:flex md:space-x-6 md:items-center absolute md:static top-full right-4 md:right-auto bg-sky-700 md:bg-transparent w-56 md:w-auto rounded-lg md:rounded-none mt-2 md:mt-0 z-40">
        <li><a href="/projectmpti/dashboard.php"
            class="block py-2 px-4 hover:bg-blue-800 rounded-md md:hover:bg-transparent">Home</a></li>
        <li><a href="/projectmpti/login.php"
            class="block py-2 px-4 hover:bg-blue-800 rounded-md md:hover:bg-transparent">Login</a>
        </li>


        <!-- dropdown profil sekolah -->
        <!-- Dropdown Profil Sekolah -->
        <li class="relative group">
          <button id="profil-btn"
            class="w-full text-left flex justify-between items-center py-2 px-4 hover:bg-blue-800 md:hover:bg-transparent">
            Profil Sekolah
          </button>
          <ul id="menu-profil"
            class="hidden md:absolute md:group-hover:block bg-sky-900 rounded-lg md:mt-0 mt-2 md:shadow-md md:w-48 max-h-64 overflow-y-auto">
            <?php
            include __DIR__ . '/../service/koneksi.php';
            $profilData = mysqli_query($db, "SELECT * FROM profil_data ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($profilData)): ?>
              <li>
                <a href="/projectmpti/page/ProfilUrl.php?slug=<?= $row['slug'] ?>"
                  class="block px-4 py-2 hover:bg-blue-700">
                  <?= htmlspecialchars($row['nama_profil']) ?>
                </a>
              </li>
            <?php endwhile; ?>
          </ul>
        </li>



        <!-- Dropdown Jurusan -->
        <li class="relative group">
          <button id="jurusan-btn"
            class="w-full text-left flex justify-between items-center py-2 px-4 hover:bg-blue-800 md:hover:bg-transparent">
            Jurusan
          </button>
          <ul id="jurusan-menu"
            class="hidden md:absolute md:group-hover:block bg-sky-900 rounded-lg md:mt-0 mt-2 md:shadow-md md:w-48 max-h-64 overflow-y-auto">
            <?php
            include_once __DIR__ . '/../service/koneksi.php';
            $jurusanList = mysqli_query($db, "SELECT * FROM jurusan_data ORDER BY nama_jurusan ASC");
            while ($row = mysqli_fetch_assoc($jurusanList)): ?>
              <li>
                <a href="/projectmpti/page/JurusanUrl.php?id=<?= $row['id'] ?>" class="block px-4 py-2 hover:bg-blue-700">
                  <?= htmlspecialchars($row['nama_jurusan']) ?>
                </a>
              </li>
            <?php endwhile; ?>
          </ul>
        </li>

        <li><a href="/projectmpti/navbar/contact.php" class="block py-2 px-4 hover:bg-sky-900 rounded-md md:hover:bg-transparent">Kontak</a></li>
      </ul>
    </div>
  </nav>

  <!-- SPASI AGAR KONTEN TIDAK KETUTUP NAVBAR -->
  <div class="pt-20"></div>

  <!-- BAR KONTAK (di bawah navbar) -->
  <div class="animate-out relative bg-red-600 text-white text-sm py-3 w-[65%] md:w-[40%] overflow-hidden ml-auto mb-4" style="animation-delay: 0.2s;">
    <div class="container mx-auto flex flex-col md:flex-row justify-center md:justify-end items-center 
              space-y-1 md:space-y-0 md:space-x-6 px-6">
      <span class="flex items-center gap-2">☏ <span>+62 812 3456 7890</span></span>
      <span class="flex items-center gap-2">✉️ <span>info@smkn13medan.sch.id</span></span>
    </div>

    <!-- Segitiga masuk ke dalam -->
    <span class="absolute top-0 right-[-20]  w-0 h-0 
               border-t-[32px] border-t-transparent 
               border-b-[32px] border-b-transparent 
               border-l-[20px] border-l-white
                md:border-t-[24px] md:border-b-[24px] md:border-l-[24px]"></span>
  </div>


  <!-- KONTEN HALAMAN -->


  <script>
    // Toggle menu utama
    const menuBtn = document.getElementById('menu-btn');
    const menu = document.getElementById('menu');
    menuBtn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
    });

    // Dropdown Jurusan di mobile
    const jurusanBtn = document.getElementById('jurusan-btn');
    const jurusanMenu = document.getElementById('jurusan-menu');
    jurusanBtn.addEventListener('click', (e) => {
      if (window.innerWidth < 768) {
        e.preventDefault();
        jurusanMenu.classList.toggle('hidden');
      }
    });

    const profilBtn = document.getElementById('profil-btn');
    const profilMenu = document.getElementById('menu-profil')
    profilBtn.addEventListener('click', (e) => {
      if (window.innerWidth < 768) {
        e.preventDefault();
        profilMenu.classList.toggle('hidden');
      }
    });
  </script>

</body>

</html>