<?php
// include "../service/koneksi.php"; 
include '../service/koneksi.php';
/** @var mysqli $db */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($db, $_POST['nama']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $pesan = mysqli_real_escape_string($db, $_POST['pesan']);

    $query = "INSERT INTO pesan_user (nama, email, pesan, tanggal) 
              VALUES ('$nama', '$email', '$pesan', NOW())";

    if (mysqli_query($db, $query)) {
        echo "<script>
                alert('Pesan kamu berhasil dikirim! 😊');
                window.location.href='../dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengirim pesan. Coba lagi nanti.');
                window.location.href='../dashboard.php';
              </script>";
    }
}
?>
