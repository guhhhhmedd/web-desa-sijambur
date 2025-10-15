<?php
include "service/koneksi.php";
session_start();

$is_success = false;
$register_message = "";

if (isset($_POST["register"])) {
    // Ambil dan filter input
    $email = trim($_POST["email"]);
    $username = trim($_POST["username"]);
    $alamat = trim($_POST["alamat"]);
    $password = $_POST["password"];
    $role = "user"; // default role

    // Validasi dasar
    if (empty($email) || empty($username) || empty($alamat) || empty($password)) {
        $register_message = "Semua kolom wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_message = "Format email tidak valid!";
    } else {
        // Hash password lebih aman pakai password_hash
        $hash_password = password_hash($password, PASSWORD_DEFAULT);

        // Cek apakah email atau username sudah ada
        $stmt = $db->prepare("SELECT * FROM register WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $register_message = "Email atau username sudah digunakan.";
        } else {
            // Simpan user baru
            $stmt = $db->prepare("INSERT INTO register (email, username, alamat, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $email, $username, $alamat, $hash_password, $role);

            if ($stmt->execute()) {
                $register_message = "Pendaftaran berhasil! Silakan login.";
                $is_success = true;
            } else {
                $register_message = "Terjadi kesalahan saat menyimpan data.";
            }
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
    <title>Register Akun</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-center text-2xl font-bold text-gray-900 mb-6">Daftar Akun Baru</h2>

        <?php if ($register_message): ?>
            <div class="text-center mb-4 <?= $is_success ? 'text-green-600' : 'text-red-600' ?>">
                <?= htmlspecialchars($register_message) ?>
                <?php if ($is_success): ?>
                    <a href="login.php" class="text-indigo-600 hover:underline ml-2">Login</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form class="space-y-5 bg-white p-6 rounded-lg shadow-md border border-gray-200" action="" method="POST"
            autocomplete="off">

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-800">Email</label>
                <input type="email" name="email" id="email" required class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 
      placeholder-gray-400 px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="username" class="block text-sm font-semibold text-gray-800">Username</label>
                <input type="text" name="username" id="username" required class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 
      placeholder-gray-400 px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-semibold text-gray-800">Alamat</label>
                <input type="text" name="alamat" id="alamat" required class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 
      placeholder-gray-400 px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-800">Password</label>
                <input type="password" name="password" id="password" required minlength="6" class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 
      placeholder-gray-400 px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <button type="submit" name="register"
                class="w-full bg-blue-600 text-white font-semibold py-2 rounded-md shadow hover:bg-blue-700 transition">
                Daftar Sekarang
            </button>

            <p class="text-center text-sm text-gray-600 mt-6">
                Sudah punya akun?
                <a href="login.php" class="font-semibold text-blue-600 hover:text-blue-800">Login di sini</a>
            </p>
        </form>

    </div>

</body>

</html>