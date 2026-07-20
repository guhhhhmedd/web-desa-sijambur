<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar Desa Sijambur</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    #slide-image {
      transition: opacity 0.5s ease-in-out;
    }

    /* === ANIMASI MASUK NAVBAR & BAR KONTAK === */
    @keyframes fadeLeft {
      0% {
        opacity: 0;
        transform: translateX(40px);
      }

      100% {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes fadeDown {
      0% {
        opacity: 0;
        transform: translateY(-16px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-out {
      opacity: 0;
      animation: fadeLeft 0.8s ease-out forwards;
    }

    .navbar-enter {
      animation: fadeDown 0.6s ease-out forwards;
    }

    /* Navbar berubah warna/shadow saat discroll */
    nav.scrolled {
      background-color: rgba(12, 40, 68, 0.95);
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    /* === DROPDOWN — tampilan diperbagus === */
    .dropdown-panel-fixed {
      position: fixed;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-6px) scale(0.97);
      transform-origin: top left;
      pointer-events: none;
      transition: opacity 0.2s ease, transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), visibility 0.2s;
      z-index: 2147483647;
    }

    .dropdown-panel-fixed.dropdown-open {
      opacity: 1;
      visibility: visible;
      transform: translateY(0) scale(1);
      pointer-events: auto;
    }

    /* Caret kecil di atas dropdown yang menunjuk ke tombol */
    .dropdown-panel-fixed::before {
      content: "";
      position: absolute;
      top: -6px;
      left: 22px;
      width: 12px;
      height: 12px;
      background: inherit;
      border-left: 1px solid rgba(255, 255, 255, 0.1);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      transform: rotate(45deg);
      border-radius: 2px 0 0 0;
    }

    @media (max-width: 767px) {
      .dropdown-panel-fixed::before {
        display: none;
      }
    }

    /* Item di dalam dropdown: highlight garis kiri saat hover */
    .dropdown-menu-item {
      position: relative;
      overflow: hidden;
    }

    .dropdown-menu-item::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 3px;
      background: #38bdf8;
      transform: scaleY(0);
      transition: transform 0.2s ease;
    }

    .dropdown-menu-item:hover::before {
      transform: scaleY(1);
    }

    /* Panah chevron ikut berputar saat dropdown terbuka */
    .chevron {
      transition: transform 0.25s ease;
    }

    .chevron.rotate-180 {
      transform: rotate(180deg);
    }

    /* Garis bawah hover pada menu desktop */
    .nav-link {
      position: relative;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      left: 1rem;
      right: 1rem;
      bottom: 4px;
      height: 2px;
      background: #38bdf8;
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.25s ease;
    }

    .nav-link:hover::after {
      transform: scaleX(1);
    }

    /* Mobile menu slide */
    #menu {
      transition: max-height 0.35s ease, opacity 0.3s ease;
      overflow: hidden;
    }

    /* Scrollbar tipis untuk dropdown panjang */
    .thin-scroll::-webkit-scrollbar {
      width: 5px;
    }

    .thin-scroll::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.25);
      border-radius: 10px;
    }
  </style>
</head>

<body class="bg-gray-100">

  <!-- NAVBAR UTAMA -->
  <nav id="navbar" class="navbar-enter bg-gradient-to-r from-sky-950 via-sky-900 to-sky-800 text-white fixed w-full top-0 z-50 py-2 transition-colors duration-300">
    <div class="container mx-auto flex justify-between items-center px-4 py-3">

      <!-- Logo -->
      <a href="<?= $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] ?>/websitedesasijambur/dashboard.php"
        class="flex items-center gap-2 tracking-wide">
        <img src="/websitedesasijambur/aset/logo.png" alt="Logo Desa Sijambur" class="w-12 h-12 object-contain">
        <div class="flex flex-col leading-tight">
          <span class="text-xl md:text-2xl font-bold">Desa Sijambur</span>
          <span class="text-xs text-sky-300/80 font-normal">Kec. Ronggur Nihuta</span>
        </div>
      </a>

      <!-- Tombol Hamburger -->
      <button id="menu-btn" class="md:hidden text-3xl focus:outline-none w-9 h-9 flex flex-col justify-center items-center gap-1.5" aria-label="Menu">
        <span class="hamburger-line block w-6 h-0.5 bg-white transition-all duration-300"></span>
        <span class="hamburger-line block w-6 h-0.5 bg-white transition-all duration-300"></span>
        <span class="hamburger-line block w-6 h-0.5 bg-white transition-all duration-300"></span>
      </button>

      <!-- Menu Utama -->
      <ul id="menu"
        class="hidden md:flex md:space-x-2 md:items-center absolute md:static top-full right-4 md:right-auto left-4 md:left-auto bg-sky-900/95 backdrop-blur md:bg-transparent w-auto md:w-auto rounded-xl md:rounded-none mt-2 md:mt-0 z-40 shadow-xl md:shadow-none border border-white/5 md:border-0 max-h-[80vh] md:max-h-none overflow-y-auto md:overflow-visible">

        <li>
          <a href="/websitedesasijambur/dashboard.php" class="nav-link block py-3 px-4 hover:bg-white/10 md:hover:bg-transparent rounded-md md:rounded-none transition-colors">
            Home
          </a>
        </li>

        <!-- Dropdown Profil desa -->
        <li class="relative dropdown-item">
          <button id="profil-btn" type="button"
            class="nav-link w-full text-left flex justify-between items-center gap-2 py-3 px-4 hover:bg-white/10 md:hover:bg-transparent rounded-md md:rounded-none transition-colors">
            Profil Desa
            <svg xmlns="http://www.w3.org/2000/svg" class="chevron w-4 h-4 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <!-- data-dropdown menandai konten ini akan dipindah ke <body> oleh JS -->
          <ul id="menu-profil" data-dropdown
            class="thin-scroll bg-sky-950 rounded-xl shadow-2xl shadow-black/50 w-56 md:w-56 max-h-64 overflow-y-auto border border-white/10 py-2 divide-y divide-white/5">
            <?php
            include_once __DIR__ . '/../service/koneksi.php';
            $profilData = mysqli_query($db, "SELECT * FROM profil_data ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($profilData)): ?>
              <li class="dropdown-menu-item">
                <a href="/websitedesasijambur/page/ProfilUrl.php?slug=<?= $row['slug'] ?>"
                  class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-sky-100 hover:bg-white/5 hover:text-white transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-sky-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                  </svg>
                  <?= htmlspecialchars($row['nama_profil']) ?>
                </a>
              </li>
            <?php endwhile; ?>
          </ul>
        </li>

        <!-- Dropdown UMKM Desa -->
        <li class="relative dropdown-item">
          <button id="umkm-btn" type="button"
            class="nav-link w-full text-left flex justify-between items-center gap-2 py-3 px-4 hover:bg-white/10 md:hover:bg-transparent rounded-md md:rounded-none transition-colors">
            UMKM Desa
            <svg xmlns="http://www.w3.org/2000/svg" class="chevron w-4 h-4 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <ul id="umkm-menu" data-dropdown
            class="thin-scroll bg-sky-950 rounded-xl shadow-2xl shadow-black/50 w-56 md:w-56 max-h-64 overflow-y-auto border border-white/10 py-2 divide-y divide-white/5">
            <?php
            include_once __DIR__ . '/../service/koneksi.php';
            $umkmList = mysqli_query($db, "SELECT * FROM umkm_data ORDER BY nama_usaha ASC");
            while ($row = mysqli_fetch_assoc($umkmList)): ?>
              <li class="dropdown-menu-item">
                <a href="/websitedesasijambur/page/Umkm.php?id=<?= $row['id'] ?>"
                  class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-sky-100 hover:bg-white/5 hover:text-white transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-sky-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                  </svg>
                  <?= htmlspecialchars($row['nama_usaha']) ?>
                </a>
              </li>
            <?php endwhile; ?>
          </ul>
        </li>

        <li>
          <a href="/websitedesasijambur/navbar/contact.php" class="nav-link block py-3 px-4 hover:bg-white/10 md:hover:bg-transparent rounded-md md:rounded-none transition-colors">
            Kontak
          </a>
        </li>
        <li class="md:ml-2">
          <a href="/websitedesasijambur/login.php"
            class="block text-center py-2 px-5 my-1 md:my-0 bg-sky-500 hover:bg-sky-400 text-sky-950 font-semibold rounded-full transition-colors shadow-md shadow-sky-500/30">
            Login
          </a>
        </li>
      </ul>
    </div>
  </nav>

  <div class="pt-20"></div>

  <!-- BAR KONTAK (di bawah navbar) -->
  <div class="animate-out relative bg-gradient-to-r from-red-600 to-red-500 text-white text-sm py-3 w-[85%] md:w-[38%] rounded-l-full shadow-lg overflow-hidden ml-auto mb-6" style="animation-delay: 0.3s;">
    <div class="container mx-auto flex flex-col md:flex-row justify-center md:justify-end items-center 
              space-y-1 md:space-y-0 md:space-x-6 px-6">
      <span class="flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
          <path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.5.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.9 21 3 13.1 3 3.9c0-.6.4-1 1-1H7.2c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.5.1.4 0 .8-.2 1L6.6 10.8z" />
        </svg>
        <span>+62 812 3456 7890</span>
      </span>
      <span class="flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
          <path d="M2 5.5A2.5 2.5 0 014.5 3h15A2.5 2.5 0 0122 5.5v13a2.5 2.5 0 01-2.5 2.5h-15A2.5 2.5 0 012 18.5v-13zm2.2.3l7.3 5.7a1 1 0 001.2 0l7.3-5.7A.5.5 0 0019.5 5h-15a.5.5 0 00-.3.8z" />
        </svg>
        <span>info@Sijambur.go.id</span>
      </span>
    </div>
  </div>


  <!-- KONTEN HALAMAN -->


  <script>
    // Navbar berubah tampilan saat discroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 20) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Toggle menu utama + animasi hamburger jadi X
    const menuBtn = document.getElementById('menu-btn');
    const menu = document.getElementById('menu');
    const lines = menuBtn.querySelectorAll('.hamburger-line');
    let menuOpen = false;

    menuBtn.addEventListener('click', () => {
      menuOpen = !menuOpen;
      menu.classList.toggle('hidden');
      lines[0].style.transform = menuOpen ? 'translateY(6px) rotate(45deg)' : '';
      lines[1].style.opacity = menuOpen ? '0' : '1';
      lines[2].style.transform = menuOpen ? 'translateY(-6px) rotate(-45deg)' : '';
    });

    // === DROPDOWN: dipindah ke <body>, posisi dihitung manual, kebal dari overflow/z-index masalah ===
    document.querySelectorAll('.dropdown-item').forEach((item) => {
      const btn = item.querySelector('button');
      const originalPanel = item.querySelector('[data-dropdown]');
      const chevron = item.querySelector('.chevron');
      let closeTimer = null;

      // Pindahkan panel dropdown ke akhir <body> supaya lepas dari semua parent
      originalPanel.classList.add('dropdown-panel-fixed');
      document.body.appendChild(originalPanel);
      const panel = originalPanel;

      function positionPanel() {
        const rect = btn.getBoundingClientRect();
        if (window.innerWidth >= 768) {
          panel.style.top = (rect.bottom + 10) + 'px';
          panel.style.left = rect.left + 'px';
          panel.style.width = '';
        } else {
          // di mobile, tampil full width menempel di bawah tombol
          panel.style.top = rect.bottom + 'px';
          panel.style.left = '16px';
          panel.style.width = 'calc(100% - 32px)';
        }
      }

      function openDropdown() {
        clearTimeout(closeTimer);
        document.querySelectorAll('.dropdown-panel-fixed.dropdown-open').forEach((p) => {
          if (p !== panel) p.classList.remove('dropdown-open');
        });
        document.querySelectorAll('.chevron.rotate-180').forEach((c) => {
          if (c !== chevron) c.classList.remove('rotate-180');
        });
        positionPanel();
        panel.classList.add('dropdown-open');
        chevron.classList.add('rotate-180');
      }

      function closeDropdown(immediate = false) {
        const doClose = () => {
          panel.classList.remove('dropdown-open');
          chevron.classList.remove('rotate-180');
        };
        if (immediate) {
          doClose();
        } else {
          closeTimer = setTimeout(doClose, 150);
        }
      }

      // Desktop: hover (baik di tombol maupun di panel-nya sendiri)
      item.addEventListener('mouseenter', () => {
        if (window.innerWidth >= 768) openDropdown();
      });
      item.addEventListener('mouseleave', () => {
        if (window.innerWidth >= 768) closeDropdown();
      });
      panel.addEventListener('mouseenter', () => {
        if (window.innerWidth >= 768) clearTimeout(closeTimer);
      });
      panel.addEventListener('mouseleave', () => {
        if (window.innerWidth >= 768) closeDropdown();
      });

      // Mobile & fallback: klik
      btn.addEventListener('click', (e) => {
        if (window.innerWidth < 768) {
          e.preventDefault();
          const isOpen = panel.classList.contains('dropdown-open');
          document.querySelectorAll('.dropdown-panel-fixed.dropdown-open').forEach((p) => p.classList.remove('dropdown-open'));
          document.querySelectorAll('.chevron.rotate-180').forEach((c) => c.classList.remove('rotate-180'));
          if (!isOpen) openDropdown();
        }
      });

      // Reposisi ulang kalau window di-resize atau discroll (karena posisinya fixed)
      window.addEventListener('resize', () => {
        if (panel.classList.contains('dropdown-open')) positionPanel();
      });
      window.addEventListener('scroll', () => {
        if (panel.classList.contains('dropdown-open')) positionPanel();
      });
    });

    // Tutup semua dropdown kalau klik di luar area menu/panel
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.dropdown-item') && !e.target.closest('.dropdown-panel-fixed')) {
        document.querySelectorAll('.dropdown-panel-fixed.dropdown-open').forEach((p) => p.classList.remove('dropdown-open'));
        document.querySelectorAll('.chevron.rotate-180').forEach((c) => c.classList.remove('rotate-180'));
      }
    });
  </script>

</body>

</html>