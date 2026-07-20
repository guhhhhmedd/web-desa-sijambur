<?php
session_start();
include "service/koneksi.php";

// Jika sudah login, langsung arahkan ke halaman sesuai role
if (isset($_SESSION["is_login"])) {
  if ($_SESSION["role"] === "admin") {
    header("Location: Admin/admin.php");
  } else {
    header("Location: body/body.php");
  }
  exit();
}

if (isset($_POST['login'])) {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  // Validasi input
  if (empty($username) || empty($password)) {
    echo "<script>alert('Username dan Password wajib diisi!');</script>";
  } else {
    // Gunakan prepared statement untuk keamanan
    $stmt = $db->prepare("SELECT * FROM register WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      $data = $result->fetch_assoc();
      $stored_password = $data['password'];

      $valid = false;

      if (password_verify($password, $stored_password)) {
        $valid = true;
      } 
      elseif (hash('sha256', $password) === $stored_password) {
        $valid = true;

        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $db->prepare("UPDATE register SET password = ? WHERE username = ?");
        $update->bind_param("ss", $newHash, $username);
        $update->execute();
        $update->close();
      }

      // Jika password valid
      if ($valid) {
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;
        $_SESSION["role"] = $data["role"];

        // Arahkan sesuai role
        if ($data["role"] === "admin") {
          header("Location: Admin/admin.php");
        } else {
          header("Location: body/body.php");
        }
        exit();
      } else {
        echo "<script>alert('Password salah!');</script>";
      }
    } else {
      echo "<script>alert('Username tidak ditemukan!');</script>";
    }

    $stmt->close();
  }

  $db->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Desa Sijambur</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @keyframes fadeUp {
      0% { opacity: 0; transform: translateY(24px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-up {
      opacity: 0;
      animation: fadeUp 0.7s ease-out forwards;
    }

    .input-field:focus-within {
      box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    .blob {
      position: absolute;
      border-radius: 9999px;
      filter: blur(60px);
      opacity: 0.35;
    }
  </style>
</head>

<body class="bg-gray-50 min-h-screen flex items-center justify-center overflow-x-hidden p-4">

  <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid md:grid-cols-2 animate-fade-up">

    <!-- PANEL KIRI: BRANDING -->
    <div class="relative hidden md:flex flex-col justify-between bg-gradient-to-br from-sky-950 via-sky-900 to-sky-800 text-white p-10 overflow-hidden">
      <div class="blob w-64 h-64 bg-sky-400 -top-10 -left-10"></div>
      <div class="blob w-72 h-72 bg-sky-300 bottom-0 right-0"></div>

      <div class="relative z-10">
        <div class="flex items-center gap-3">
          <img src="aset/logo.png" alt="Logo Desa Sijambur" class="w-12 h-12 object-contain">
          <div class="flex flex-col leading-tight">
            <span class="text-lg font-bold">Desa Sijambur</span>
            <span class="text-xs text-sky-300/80">Kec. Ronggur Nihuta</span>
          </div>
        </div>
      </div>

      <div class="relative z-10">
        <h2 class="text-2xl font-bold leading-snug mb-3">
          Selamat Datang Kembali
        </h2>
        <p class="text-sky-200/90 text-sm leading-relaxed">
          Masuk untuk mengelola dan mengakses informasi seputar kegiatan, potensi, serta layanan Desa Sijambur.
        </p>
      </div>

      <div class="relative z-10 text-xs text-sky-300/70">
        &copy; <?= date('Y') ?> Desa Sijambur. 
      </div>
    </div>

    <!-- PANEL KANAN: FORM LOGIN -->
    <div class="p-8 sm:p-10 flex flex-col justify-center">

      <!-- Logo mini untuk mobile (panel kiri disembunyikan) -->
      <div class="flex md:hidden items-center gap-2 justify-center mb-6">
        <img src="aset/logo.png" alt="Logo Desa Sijambur" class="w-9 h-9 object-contain">
        <span class="font-bold text-gray-900">Desa Sijambur</span>
      </div>

      <h2 class="text-2xl font-bold text-gray-900 mb-1">Masuk ke Akun Anda</h2>
      <p class="text-sm text-gray-500 mb-8">Silakan isi username dan password untuk melanjutkan.</p>

      <form class="space-y-5" action="login.php" method="POST">

        <!-- Username -->
        <div>
          <label for="username" class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
          <div class="input-field flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-2.5 transition-shadow focus-within:border-sky-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4.418 0-8 2.239-8 5v1h16v-1c0-2.761-3.582-5-8-5z" />
            </svg>
            <input type="text" name="username" id="username" required placeholder="Masukkan username"
              class="w-full text-sm text-gray-900 placeholder-gray-400 focus:outline-none bg-transparent">
          </div>
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
          <div class="input-field flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-2.5 transition-shadow focus-within:border-sky-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 10-8 0v4h8z" />
            </svg>
            <input type="password" name="password" id="password" required placeholder="Masukkan password"
              class="w-full text-sm text-gray-900 placeholder-gray-400 focus:outline-none bg-transparent">
            <button type="button" id="togglePassword" class="text-gray-400 hover:text-gray-600 shrink-0" tabindex="-1" aria-label="Tampilkan password">
              <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 012.132-3.362m3.132-2.548A9.958 9.958 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.973 9.973 0 01-1.63 3.017M14.121 14.121L9.879 9.879m4.242 4.242L18 18m-3.879-3.879L3 3" />
              </svg>
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between text-xs text-gray-500">
          <label class="flex items-center gap-1.5 cursor-pointer">
            <input type="checkbox" class="rounded border-gray-300 text-sky-600 focus:ring-sky-500">
            Ingat saya
          </label>
        </div>

        <button type="submit" name="login"
          class="w-full flex justify-center items-center gap-2 bg-sky-900 hover:bg-sky-800 text-white py-2.5 px-4 rounded-lg text-sm font-semibold transition-colors shadow-md shadow-sky-900/20">
          Masuk Sekarang
        </button>

        <div class="pt-2 space-y-3">
          <p class="text-center text-sm">
            <a href="dashboard.php" class="text-gray-500 hover:text-gray-700 font-medium">
              ← Kembali ke Menu
            </a>
          </p>
          <p class="text-center text-sm text-gray-500">
            Belum punya akun?
            <a href="register.php" class="font-semibold text-sky-600 hover:text-sky-700">Daftar di sini</a>
          </p>
        </div>
      </form>
    </div>
  </div>

  <script>
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    toggleBtn.addEventListener('click', () => {
      const isPassword = passwordInput.type === 'password';
      passwordInput.type = isPassword ? 'text' : 'password';
      eyeOpen.classList.toggle('hidden', isPassword);
      eyeClosed.classList.toggle('hidden', !isPassword);
    });
  </script>

</body>
</html>