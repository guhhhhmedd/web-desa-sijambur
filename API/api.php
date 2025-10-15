<?php
include "../service/koneksi.php";

$query = mysqli_query($db, "SELECT * FROM pengumuman ORDER BY tanggal DESC");
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
  $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
  