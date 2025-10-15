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

      // 1️⃣ Cek apakah password menggunakan bcrypt (password_hash)
      if (password_verify($password, $stored_password)) {
        $valid = true;
      } 
      // 2️⃣ Cek apakah password menggunakan SHA256 (lama)
      elseif (hash('sha256', $password) === $stored_password) {
        $valid = true;

        // 3️⃣ Jika benar tapi masih pakai SHA256, upgrade ke password_hash
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $db->prepare("UPDATE register SET password = ? WHERE username = ?");
        $update->bind_param("ss", $newHash, $username);
        $update->execute();
        $update->close();
      }

      // 4️⃣ Jika password valid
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
  <title>Login</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center overflow-x-hidden">
  <div class="w-full max-w-md bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-center text-2xl font-bold text-gray-900 mb-6">Login Akun Anda</h2>

    <form class="space-y-4" action="login.php" method="POST">

      <div>
        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
        <input type="text" name="username" id="username" required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm 
          focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" id="password" required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm 
          focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
      </div>

      <div>
        <button type="submit" name="login"
          class="w-full flex justify-center bg-indigo-600 text-white py-2 px-4 rounded-md 
          hover:bg-indigo-700 text-sm font-semibold">
          Masuk Sekarang
        </button>

        <p class=" mt-10 text-center text-sm text-gray-500 font-semibold text-indigo-600 hover:text-indigo-500">
          <a href="dashboard.php"> 
            kembali ke Menu
          </a>
        </p>
        <p class="mt-10 text-center text-sm text-gray-500">
          Belum punya akun?
          <a href="register.php" class="font-semibold text-indigo-600 hover:text-indigo-500">Klik di sini</a>
        </p>
      </div>
    </form>
  </div>
</body>
</html>
