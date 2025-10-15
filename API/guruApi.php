<?php
header('Content-Type: application/json');
include "../service/koneksi.php";

// Ambil semua data guru
$result = mysqli_query($db, "SELECT nama_guru, mata_pelajaran FROM guru_data ORDER BY nama_guru ASC");

$guruList = [];
while ($row = mysqli_fetch_assoc($result)) {
    $guruList[] = $row;
}

echo json_encode($guruList);
