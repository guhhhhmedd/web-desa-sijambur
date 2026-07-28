<?php
// Terapkan keamanan cookie sebelum session dimulai
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');

session_start();
include "service/koneksi.php";

// Generate CSRF Token jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Redirect jika sudah login
if (isset($_SESSION["is_login"])) {
    if ($_SESSION["role"] === "admin") {
        header("Location: Admin/admin.php");
    } else {
        header("Location: body/body.php");
    }
    exit();
}

$error_message = '';

// Fitur Sederhana Brute Force Mitigation (Maksimal 5x percobaan gagal)
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = time();
}

if ($_SESSION['login_attempts'] >= 5) {
    $time_left = 15 * 60 - (time() - $_SESSION['last_attempt_time']);
    if ($time_left > 0) {
        $minutes = ceil($time_left / 60);
        $error_message = "Terlalu banyak percobaan gagal. Silakan coba lagi dalam $minutes menit.";
    } else {
        // Reset percobaan jika durasi penalti sudah selesai
        $_SESSION['login_attempts'] = 0;
    }
}

if (isset($_POST['login']) && empty($error_message)) {
    // 1. Validasi CSRF Token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error_message = "Validasi keamanan gagal (Invalid CSRF Token). Silakan muat ulang halaman.";
    } else {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if (empty($username) || empty($password)) {
            $error_message = "Username dan Password wajib diisi!";
        } else {
            // Prepared Statement untuk mencegah SQL Injection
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
                } elseif (hash('sha256', $password) === $stored_password) {
                    $valid = true;
                    // Auto-rehash password lama ke password_hash modern
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $update = $db->prepare("UPDATE register SET password = ? WHERE username = ?");
                    $update->bind_param("ss", $newHash, $username);
                    $update->execute();
                    $update->close();
                }

                if ($valid) {
                    // Mencegah Session Hijacking
                    session_regenerate_id(true);

                    // Set Sesi Login
                    $_SESSION["username"] = $data["username"];
                    $_SESSION["is_login"] = true;
                    $_SESSION["role"] = $data["role"];

                    // Reset hitungan percobaan gagal
                    unset($_SESSION['login_attempts']);
                    unset($_SESSION['last_attempt_time']);

                    if ($data["role"] === "admin") {
                        header("Location: Admin/admin.php");
                    } else {
                        header("Location: body/body.php");
                    }
                    exit();
                } else {
                    $_SESSION['login_attempts']++;
                    $_SESSION['last_attempt_time'] = time();
                    // Pesan generik agar tidak membocorkan keberadaan username
                    $error_message = "Username atau password yang Anda masukkan salah.";
                }
            } else {
                $_SESSION['login_attempts']++;
                $_SESSION['last_attempt_time'] = time();
                $error_message = "Username atau password yang Anda masukkan salah.";
            }

            $stmt->close();
        }
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk - Portal Resmi Desa Sijambur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="h-full flex items-center justify-center p-4 sm:p-6 lg:p-8">

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl shadow-slate-200/60 overflow-hidden border border-slate-100 grid md:grid-cols-5 min-h-[580px]">

        <!-- PANEL KIRI: VISUAL & BRANDING -->
        <div class="md:col-span-2 relative bg-emerald-900 text-white p-8 sm:p-10 flex flex-col justify-between overflow-hidden">
            
            <!-- Pattern Background / Hiasan -->
            <div class="absolute -top-16 -left-16 w-60 h-60 bg-emerald-700/40 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -right-20 w-72 h-72 bg-teal-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center border border-white/10 p-1.5 shadow-sm">
                        <img src="aset/logo.png" alt="Logo Desa Sijambur" class="w-full h-full object-contain" onerror="this.src='https://via.placeholder.com/40'">
                    </div>
                    <div>
                        <h1 class="font-bold text-base tracking-wide">Desa Sijambur</h1>
                        <p class="text-[11px] text-emerald-200/80 uppercase tracking-wider font-semibold">Ronggur Nihuta</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 my-8">
                <span class="inline-block px-3 py-1 bg-emerald-800/80 text-emerald-200 rounded-full text-xs font-medium mb-4 border border-emerald-700/50">
                    Sistem Layanan Publik
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-white mb-3">
                    Masuk ke Portal Resmi
                </h2>
                <p class="text-emerald-100/80 text-xs sm:text-sm leading-relaxed">
                    Akses layanan administratif, pengajuan dokumen, serta pemantauan program pembangunan Desa Sijambur.
                </p>
            </div>

            <div class="relative z-10 text-xs text-emerald-300/60 font-medium">
                &copy; <?= date('Y') ?>  Desa Sijambur
            </div>
        </div>

        <!-- PANEL KANAN: FORM LOGIN -->
        <div class="md:col-span-3 p-8 sm:p-12 flex flex-col justify-between bg-white">
            
            <div>
                <!-- Brand logo khusus Mobile -->
                <div class="flex md:hidden items-center gap-2.5 mb-8">
                    <img src="aset/logo.png" alt="Logo Desa" class="w-8 h-8 object-contain">
                    <span class="font-bold text-slate-800 text-sm">Desa Sijambur</span>
                </div>

                <div class="mb-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Selamat Datang</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Silahkan masuk dengan akun Anda untuk mengakses sistem.</p>
                </div>

                <!-- Alert Error Notifikasi -->
                <?php if (!empty($error_message)): ?>
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 flex items-start gap-3">
                        <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <p class="text-xs sm:text-sm font-medium text-rose-800 leading-snug">
                            <?= htmlspecialchars($error_message) ?>
                        </p>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" class="space-y-4">
                    <!-- CSRF Token Hidden Input -->
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Username</label>
                        <div class="relative rounded-xl border border-slate-200 focus-within:border-emerald-600 focus-within:ring-4 focus-within:ring-emerald-600/10 transition-all">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4.418 0-8 2.239-8 5v1h16v-1c0-2.761-3.582-5-8-5z"/>
                                </svg>
                            </div>
                            <input type="text" name="username" id="username" required autocomplete="username"
                                placeholder="Masukkan username"
                                class="w-full pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 bg-transparent rounded-xl focus:outline-none">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                        <div class="relative rounded-xl border border-slate-200 focus-within:border-emerald-600 focus-within:ring-4 focus-within:ring-emerald-600/10 transition-all">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 10-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input type="password" name="password" id="password" required autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="w-full pl-10 pr-11 py-2.5 text-sm text-slate-800 placeholder-slate-400 bg-transparent rounded-xl focus:outline-none">
                            
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition" tabindex="-1">
                                <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 012.132-3.362m3.132-2.548A9.958 9.958 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.973 9.973 0 01-1.63 3.017M14.121 14.121L9.879 9.879m4.242 4.242L18 18m-3.879-3.879L3 3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" name="login"
                        class="w-full mt-2 py-3 px-4 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-semibold rounded-xl text-sm transition-all shadow-lg shadow-emerald-900/10 flex items-center justify-center gap-2">
                        <span>Masuk ke Akun</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Footer Navigasi -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2 mt-6">
                <a href="dashboard.php" class="hover:text-emerald-700 font-medium inline-flex items-center gap-1 transition">
                    ← Kembali ke Beranda
                </a>
            </div>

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