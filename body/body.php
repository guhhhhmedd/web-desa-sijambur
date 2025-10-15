<?php
session_start();
include "../service/koneksi.php";

// Cek login
if (!isset($_SESSION["is_login"])) {
  header("Location: login.php");
  exit;
}

// Proses logout
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: ../dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    html,
    body {
      overflow: ;
      height: 100%;
    }
  </style>
</head>


<body class="bg-gray-100 font-sans py-12 overflow-x-hidden">


  <!-- Tombol Hamburger (muncul di HP) -->
  <button onclick="toggleSidebar()"
    class="fixed top-4 left-4 z-50 bg-indigo-700 hover:bg-indigo-800 text-white px-4 py-2 rounded-md md:hidden transition">
    ☰
  </button>

  <div class="flex w-screen h-screen relative">

    <!-- Sidebar -->
    <aside id="sidebar"
      class="bg-gradient-to-br from-gray-300 via-indigo-800 to-indigo-700 min-h-screen text-white flex flex-col w-64 p-5 justify-between fixed top-0 left-0 h-full transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-40">
      <div>
        <div class="flex items-center space-x-3 mb-8">
          <h2 class="text-lg font-bold uppercase">Dashboard Siswa</h2>
        </div>
        <nav class="space-y-2">
          <button data-page="beranda"
            class="w-full text-left flex items-center gap-3 hover:bg-blue-800 px-4 py-2 rounded-lg transition">
            🏠 <span>Beranda</span>
          </button>
          <button data-page="guru"
            class="w-full text-left flex items-center gap-3 hover:bg-blue-800 px-4 py-2 rounded-lg transition">
            👨‍🏫 <span>Data Guru</span>
          </button>
          <button data-page="pengumuman"
            class="w-full text-left flex items-center gap-3 hover:bg-blue-800 px-4 py-2 rounded-lg transition">
            📢 <span>Pengumuman</span>
          </button>
          <button data-page="kontak"
            class="w-full text-left flex items-center gap-3 hover:bg-blue-800 px-4 py-2 rounded-lg transition">
            ☎ <span>Kontak</span>
          </button>
          <a href="?logout=1" class="flex items-center gap-3 hover:bg-red-700 px-4 py-2 rounded-lg transition">
            ➜ <span>Logout</span>
          </a>
        </nav>
      </div>
      <div class="text-sm text-gray-200 border-t border-gray-600 pt-3">
        © 2025 SMKN 13 Medan
      </div>
    </aside>

    <!-- Overlay (gelap saat sidebar dibuka di HP) -->
    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black bg-opacity-50 hidden z-30 md:hidden">
    </div>

    <!-- Konten -->
    <main class="flex-1 md:ml-64 w-full h-full relative z-10 mt-6">
      <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-3">
          <h1 class="text-2xl font-semibold text-gray-800 px-4">Selamat Datang di Dashboard Siswa</h1>
        </div>
        <div class="flex items-center gap-3">
          <span class="text-gray-700 px-5">Halo, <b><?= htmlspecialchars($_SESSION["username"]) ?></b></span>
        </div>
      </div>

      <!-- Isi Konten -->
      <div id="content"
        class="bg-gradient-to-br from-gray-300 via-gray-800 to-gray-700 text-white p-10 h-screen overflow-y-auto">
        
        <h1 class="text-2xl font-semibold text-white mb-6">Beranda</h1>
        <p class="text-gray-200">Selamat datang di Dashboard Siswa 👋</p>
        </>
    </main>
  </div>

  <script>
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    const content = document.getElementById("content");

    function toggleSidebar() {
      const hidden = sidebar.classList.toggle("-translate-x-full");
      overlay.classList.toggle("hidden", hidden);
    }

    // Template halaman
    const pages = {
      beranda: `
        <h1 class="text-2xl font-semibold text-white mb-6">Beranda</h1>
        <p class="text-gray-200">Selamat datang di Dashboard Siswa 👋</p>
      `,
      guru: `
        <h1 class="text-2xl font-semibold text-white mb-6">Data Guru</h1>
        <div id="guru-list" class="space-y-3"></div>
      `,
      pengumuman: `
        <h1 class="text-2xl font-semibold text-white mb-6">Pengumuman</h1>
        <div id="pengumuman-list" class="space-y-3"></div>
      `,
      kontak: `
        <h1 class="text-2xl font-semibold text-white mb-6">Kontak</h1>
        <p class="text-gray-200 mb-2">📍 Alamat: Jl. Pendidikan No. 13, Medan</p>
        <p class="text-gray-200 mb-2">☎ Telepon: (061) 1234567</p>
        <p class="text-gray-200">✉ Email: info@smkn13medan.sch.id</p>
      `
    };

    // Event klik tombol sidebar
    document.querySelectorAll("button[data-page]").forEach(btn => {
      btn.addEventListener("click", async () => {
        const page = btn.getAttribute("data-page");
        content.innerHTML = pages[page];

        if (page === "guru") {
          try {
            const res = await fetch("../API/guruApi.php");
            const guru = await res.json();
            const listDiv = document.getElementById("guru-list");
            listDiv.innerHTML = guru.length
              ? guru.map(g => `
                <div class="bg-white rounded-lg shadow p-4 border-l-4">
                  <h2 class="font-semibold text-blue-800">${g.nama_guru}</h2>
                  <p class="text-gray-700">${g.mata_pelajaran}</p>
                </div>`).join("")
              : `<p class="text-gray-400 italic">Belum ada data guru.</p>`;
          } catch {
            document.getElementById("guru-list").innerHTML = `<p class="text-red-500">Gagal memuat data guru.</p>`;
          }
        }

        if (page === "pengumuman") {
          try {
            const res = await fetch("../API/api.php");
            const pengumuman = await res.json();
            const listDiv = document.getElementById("pengumuman-list");
            listDiv.innerHTML = pengumuman.length
              ? pengumuman.map(p => `
                <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-700">
                  <h2 class="font-semibold text-blue-800">${p.judul}</h2>
                  <p class="text-sm text-gray-600 mb-1">${p.tanggal} | oleh ${p.dibuat_oleh}</p>
                  <p class="text-gray-700">${p.isi}</p>
                </div>`).join("")
              : `<p class="text-gray-400 italic">Belum ada pengumuman.</p>`;
          } catch {
            document.getElementById("pengumuman-list").innerHTML = `<p class="text-red-500">Gagal memuat pengumuman.</p>`;
          }
        }

        toggleSidebar(); // tutup sidebar otomatis di HP
      });
    });
  </script>

  </>

</html>