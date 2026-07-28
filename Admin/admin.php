<?php
session_start();

include '../service/koneksi.php';
/** @var mysqli $db */

if (!isset($_SESSION['admin_logged_in'])) {
  $_SESSION['admin_logged_in'] = true;
}

if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: ../dashboard.php");
  exit;
}

/* SLIDESHOW */
if (isset($_POST['upload_slideshow'])) {
  $file = $_FILES['image'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/upload/";
  $target = $target_dir . $filename;
  if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
  if (move_uploaded_file($file['tmp_name'], $target)) {
    mysqli_query($db, "INSERT INTO slideshow (file_path) VALUES ('$filename')");
  }
  header("Location: admin.php#slideshow");
  exit;
}

if (isset($_GET['delete_slideshow'])) {
  $id = intval($_GET['delete_slideshow']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM slideshow WHERE id=$id"));
  $file_path = "../aset/upload/" . $row['file_path'];
  if (file_exists($file_path)) unlink($file_path);
  mysqli_query($db, "DELETE FROM slideshow WHERE id=$id");
  header("Location: admin.php#slideshow");
  exit;
}

/* GALLERY / BERITA  */
if (isset($_POST['upload_gallery'])) {
  $title = $_POST['title'];
  $description = $_POST['description'];
  $file = $_FILES['image'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/gallery/";
  $target = $target_dir . $filename;
  if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
  if (move_uploaded_file($file['tmp_name'], $target)) {
    $stmt = $db->prepare("INSERT INTO gallery (filename, title, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $filename, $title, $description);
    $stmt->execute();
  }
  header("Location: admin.php#gallery");
  exit;
}

if (isset($_GET['delete_gallery'])) {
  $id = intval($_GET['delete_gallery']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM gallery WHERE id=$id"));
  $file_path = "../aset/gallery/" . $row['filename'];
  if (file_exists($file_path)) unlink($file_path);
  mysqli_query($db, "DELETE FROM gallery WHERE id=$id");
  header("Location: admin.php#gallery");
  exit;
}

if (isset($_POST['update_gallery'])) {
  $id = intval($_POST['id']);
  $title = $_POST['title'];
  $description = $_POST['description'];

  $old = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM gallery WHERE id=$id"));
  $filename = $old['filename'];

  // kalau admin upload gambar baru, ganti file lama
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "../aset/gallery/";
    $new_filename = time() . '_' . $_FILES['image']['name'];
    $target = $target_dir . $new_filename;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
      $old_path = $target_dir . $filename;
      if (file_exists($old_path)) unlink($old_path);
      $filename = $new_filename;
    }
  }

  $stmt = $db->prepare("UPDATE gallery SET title=?, description=?, filename=? WHERE id=?");
  $stmt->bind_param("sssi", $title, $description, $filename, $id);
  $stmt->execute();
  header("Location: admin.php#gallery");
  exit;
}

$editGallery = null;
if (isset($_GET['edit_gallery'])) {
  $id = intval($_GET['edit_gallery']);
  $res = mysqli_query($db, "SELECT * FROM gallery WHERE id=$id");
  $editGallery = mysqli_fetch_assoc($res);
}

/* BERITA */
if (isset($_POST['upload_berita'])) {
  $title = $_POST['title'];
  $description = $_POST['description'];
  $file = $_FILES['image'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/gallery/";
  $target = $target_dir . $filename;
  if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
  if (move_uploaded_file($file['tmp_name'], $target)) {
    $stmt = $db->prepare("INSERT INTO berita (title, description, filename) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $filename);
    $stmt->execute();
  }
  header("Location: admin.php#berita");
  exit;
}

if (isset($_GET['delete_berita'])) {
  $id = intval($_GET['delete_berita']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM berita WHERE id=$id"));
  $file_path = "../aset/gallery/" . $row['filename'];
  if (file_exists($file_path)) unlink($file_path);
  mysqli_query($db, "DELETE FROM berita WHERE id=$id");
  header("Location: admin.php#berita");
  exit;
}

if (isset($_POST['update_berita'])) {
  $id = intval($_POST['id']);
  $title = $_POST['title'];
  $description = $_POST['description'];

  $old = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM berita WHERE id=$id"));
  $filename = $old['filename'];

  // kalau admin upload gambar baru, ganti file lama
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "../aset/gallery/";
    $new_filename = time() . '_' . $_FILES['image']['name'];
    $target = $target_dir . $new_filename;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
      $old_path = $target_dir . $filename;
      if (file_exists($old_path)) unlink($old_path);
      $filename = $new_filename;
    }
  }

  $stmt = $db->prepare("UPDATE berita SET title=?, description=?, filename=? WHERE id=?");
  $stmt->bind_param("sssi", $title, $description, $filename, $id);
  $stmt->execute();
  header("Location: admin.php#berita");
  exit;
}

$editBerita = null;
if (isset($_GET['edit_berita'])) {
  $id = intval($_GET['edit_berita']);
  $res = mysqli_query($db, "SELECT * FROM berita WHERE id=$id");
  $editBerita = mysqli_fetch_assoc($res);
}

/* UMKM DESA (dulu Jurusan)  */
if (isset($_POST['upload_umkm'])) {
  $nama = $_POST['nama_usaha'];
  $kategori = $_POST['kategori_usaha'];
  $deskripsi = $_POST['deskripsi'];
  $file = $_FILES['gambar'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/umkm/";
  $target = $target_dir . $filename;
  if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
  if (move_uploaded_file($file['tmp_name'], $target)) {
    $stmt = $db->prepare("INSERT INTO umkm_data (nama_usaha, kategori_usaha, gambar, deskripsi) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $kategori, $filename, $deskripsi);
    $stmt->execute();
  }
  header("Location: admin.php#umkm");
  exit;
}

if (isset($_GET['delete_umkm'])) {
  $id = intval($_GET['delete_umkm']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM umkm_data WHERE id=$id"));
  $file_path = "../aset/umkm/" . $row['gambar'];
  if (file_exists($file_path)) unlink($file_path);
  mysqli_query($db, "DELETE FROM umkm_data WHERE id=$id");
  header("Location: admin.php#umkm");
  exit;
}

if (isset($_POST['update_umkm'])) {
  $id = intval($_POST['id']);
  $nama = $_POST['nama_usaha'];
  $kategori = $_POST['kategori_usaha'];
  $deskripsi = $_POST['deskripsi'];

  $old = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM umkm_data WHERE id=$id"));
  $filename = $old['gambar'];

  if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "../aset/umkm/";
    $new_filename = time() . '_' . $_FILES['gambar']['name'];
    $target = $target_dir . $new_filename;
    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
      $old_path = $target_dir . $filename;
      if (file_exists($old_path)) unlink($old_path);
      $filename = $new_filename;
    }
  }

  $stmt = $db->prepare("UPDATE umkm_data SET nama_usaha=?, kategori_usaha=?, gambar=?, deskripsi=? WHERE id=?");
  $stmt->bind_param("ssssi", $nama, $kategori, $filename, $deskripsi, $id);
  $stmt->execute();
  header("Location: admin.php#umkm");
  exit;
}

$editUmkm = null;
if (isset($_GET['edit_umkm'])) {
  $id = intval($_GET['edit_umkm']);
  $res = mysqli_query($db, "SELECT * FROM umkm_data WHERE id=$id");
  $editUmkm = mysqli_fetch_assoc($res);
}

/*  PROFIL DESA */
if (isset($_POST['upload_profil'])) {
  $nama_profil = $_POST['nama_profil'];
  $slug = strtolower(str_replace(' ', '-', trim($nama_profil)));
  $isi_halaman = $_POST['isi_halaman'];
  $cek = mysqli_query($db, "SELECT * FROM profil_data WHERE slug='$slug'");
  if (mysqli_num_rows($cek) > 0) {
    $stmt = $db->prepare("UPDATE profil_data SET isi_halaman=? WHERE slug=?");
    $stmt->bind_param("ss", $isi_halaman, $slug);
  } else {
    $stmt = $db->prepare("INSERT INTO profil_data (nama_profil, slug, isi_halaman) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama_profil, $slug, $isi_halaman);
  }
  $stmt->execute();
  header("Location: admin.php#profil");
  exit;
}

if (isset($_GET['delete_profil'])) {
  $id = intval($_GET['delete_profil']);
  mysqli_query($db, "DELETE FROM profil_data WHERE id=$id");
  header("Location: admin.php#profil");
  exit;
}

/*  PENGUMUMAN  */
if (isset($_POST['simpan'])) {
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $dibuat_oleh = $_POST['dibuat_oleh'];
  mysqli_query($db, "INSERT INTO pengumuman (judul, isi, tanggal, dibuat_oleh) VALUES ('$judul', '$isi', '$tanggal', '$dibuat_oleh')");
  header("Location: admin.php#pengumuman");
  exit;
}

if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($db, "DELETE FROM pengumuman WHERE id='$id'");
  header("Location: admin.php#pengumuman");
  exit;
}

if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $dibuat_oleh = $_POST['dibuat_oleh'];
  mysqli_query($db, "UPDATE pengumuman SET judul='$judul', isi='$isi', tanggal='$tanggal', dibuat_oleh='$dibuat_oleh' WHERE id='$id'");
  header("Location: admin.php#pengumuman");
  exit;
}

$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $res = mysqli_query($db, "SELECT * FROM pengumuman WHERE id='$id'");
  $editData = mysqli_fetch_assoc($res);
}

/* PERANGKAT DESA (dulu Guru) */
$msg = "";
if (isset($_POST['submit'])) {
  $nama = mysqli_real_escape_string($db, $_POST['nama_perangkat']);
  $jabatan = mysqli_real_escape_string($db, $_POST['jabatan']);

  $foto = null;
  if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "../aset/perangkat/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $foto = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], $target_dir . $foto);
  }

  if ($nama && $jabatan) {
    $stmt = $db->prepare("INSERT INTO perangkat_desa (nama_perangkat, jabatan, foto) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $jabatan, $foto);
    $insert = $stmt->execute();
    $msg = $insert ? "Data perangkat desa berhasil ditambahkan." : "Terjadi kesalahan: " . mysqli_error($db);
  } else {
    $msg = "Semua field harus diisi!";
  }
}

if (isset($_GET['delete_perangkat'])) {
  $id = intval($_GET['delete_perangkat']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM perangkat_desa WHERE id=$id"));
  if (!empty($row['foto'])) {
    $file_path = "../aset/perangkat/" . $row['foto'];
    if (file_exists($file_path)) unlink($file_path);
  }
  mysqli_query($db, "DELETE FROM perangkat_desa WHERE id=$id");
  header("Location: admin.php#perangkatDesa");
  exit;
}

if (isset($_POST['update_perangkat'])) {
  $id = intval($_POST['id']);
  $nama = $_POST['nama_perangkat'];
  $jabatan = $_POST['jabatan'];

  $old = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM perangkat_desa WHERE id=$id"));
  $foto = $old['foto'];

  if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "../aset/perangkat/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $new_foto = time() . '_' . $_FILES['foto']['name'];
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_dir . $new_foto)) {
      if (!empty($foto) && file_exists($target_dir . $foto)) unlink($target_dir . $foto);
      $foto = $new_foto;
    }
  }

  $stmt = $db->prepare("UPDATE perangkat_desa SET nama_perangkat=?, jabatan=?, foto=? WHERE id=?");
  $stmt->bind_param("sssi", $nama, $jabatan, $foto, $id);
  $stmt->execute();
  header("Location: admin.php#perangkatDesa");
  exit;
}

$editPerangkat = null;
if (isset($_GET['edit_perangkat'])) {
  $id = intval($_GET['edit_perangkat']);
  $res = mysqli_query($db, "SELECT * FROM perangkat_desa WHERE id=$id");
  $editPerangkat = mysqli_fetch_assoc($res);
}

$perangkatList = [];
$resultPerangkat = mysqli_query($db, "SELECT * FROM perangkat_desa ORDER BY nama_perangkat ASC");
while ($row = mysqli_fetch_assoc($resultPerangkat)) {
  $perangkatList[] = $row;
}

/* WISATA DESA  */
if (isset($_POST['upload_wisata'])) {
  $nama = $_POST['nama'];
  $lokasi = $_POST['lokasi'];
  $deskripsi = $_POST['deskripsi'];
  $file = $_FILES['gambar'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/wisata/";
  $target = $target_dir . $filename;
  if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
  if (move_uploaded_file($file['tmp_name'], $target)) {
    $stmt = $db->prepare("INSERT INTO wisata_desa (nama, lokasi, deskripsi, gambar) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $lokasi, $deskripsi, $filename);
    $stmt->execute();
  }
  header("Location: admin.php#wisata");
  exit;
}

if (isset($_GET['delete_wisata'])) {
  $id = intval($_GET['delete_wisata']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM wisata_desa WHERE id=$id"));
  $file_path = "../aset/wisata/" . $row['gambar'];
  if (file_exists($file_path)) unlink($file_path);
  mysqli_query($db, "DELETE FROM wisata_desa WHERE id=$id");
  header("Location: admin.php#wisata");
  exit;
}

if (isset($_POST['update_wisata'])) {
  $id = intval($_POST['id']);
  $nama = $_POST['nama'];
  $lokasi = $_POST['lokasi'];
  $deskripsi = $_POST['deskripsi'];

  $old = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM wisata_desa WHERE id=$id"));
  $filename = $old['gambar'];

  if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "../aset/wisata/";
    $new_filename = time() . '_' . $_FILES['gambar']['name'];
    $target = $target_dir . $new_filename;
    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
      $old_path = $target_dir . $filename;
      if (file_exists($old_path)) unlink($old_path);
      $filename = $new_filename;
    }
  }

  $stmt = $db->prepare("UPDATE wisata_desa SET nama=?, lokasi=?, deskripsi=?, gambar=? WHERE id=?");
  $stmt->bind_param("ssssi", $nama, $lokasi, $deskripsi, $filename, $id);
  $stmt->execute();
  header("Location: admin.php#wisata");
  exit;
}

$editWisata = null;
if (isset($_GET['edit_wisata'])) {
  $id = intval($_GET['edit_wisata']);
  $res = mysqli_query($db, "SELECT * FROM wisata_desa WHERE id=$id");
  $editWisata = mysqli_fetch_assoc($res);
}

/* PETA / LOKASI DESA  */
if (isset($_POST['upload_lokasi'])) {
  $nama = $_POST['nama'];
  $keterangan = $_POST['keterangan'];
  $lat = $_POST['latitude'];
  $lng = $_POST['longitude'];
  $stmt = $db->prepare("INSERT INTO lokasi_desa (nama, keterangan, latitude, longitude) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssdd", $nama, $keterangan, $lat, $lng);
  $stmt->execute();
  header("Location: admin.php#peta");
  exit;
}

if (isset($_GET['delete_lokasi'])) {
  $id = intval($_GET['delete_lokasi']);
  mysqli_query($db, "DELETE FROM lokasi_desa WHERE id=$id");
  header("Location: admin.php#peta");
  exit;
}

if (isset($_POST['update_lokasi'])) {
  $id = intval($_POST['id']);
  $nama = $_POST['nama'];
  $keterangan = $_POST['keterangan'];
  $lat = $_POST['latitude'];
  $lng = $_POST['longitude'];
  $stmt = $db->prepare("UPDATE lokasi_desa SET nama=?, keterangan=?, latitude=?, longitude=? WHERE id=?");
  $stmt->bind_param("ssddi", $nama, $keterangan, $lat, $lng, $id);
  $stmt->execute();
  header("Location: admin.php#peta");
  exit;
}

$editLokasi = null;
if (isset($_GET['edit_lokasi'])) {
  $id = intval($_GET['edit_lokasi']);
  $res = mysqli_query($db, "SELECT * FROM lokasi_desa WHERE id=$id");
  $editLokasi = mysqli_fetch_assoc($res);
}

$lokasiList = [];
$resultLokasi = mysqli_query($db, "SELECT * FROM lokasi_desa ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($resultLokasi)) {
  $lokasiList[] = $row;
}

/* STATISTIK PENDUDUK  */
if (isset($_POST['update_statistik'])) {
  $jumlah_penduduk = intval($_POST['jumlah_penduduk']);
  $jumlah_kk = intval($_POST['jumlah_kk']);
  $laki_laki = intval($_POST['laki_laki']);
  $perempuan = intval($_POST['perempuan']);
  $usia_0_14 = intval($_POST['usia_0_14']);
  $usia_15_24 = intval($_POST['usia_15_24']);
  $usia_25_54 = intval($_POST['usia_25_54']);
  $usia_55_64 = intval($_POST['usia_55_64']);
  $usia_65_plus = intval($_POST['usia_65_plus']);

  $cek = mysqli_query($db, "SELECT id FROM statistik_penduduk LIMIT 1");
  if (mysqli_num_rows($cek) > 0) {
    $stmt = $db->prepare("UPDATE statistik_penduduk SET jumlah_penduduk=?, jumlah_kk=?, laki_laki=?, perempuan=?, usia_0_14=?, usia_15_24=?, usia_25_54=?, usia_55_64=?, usia_65_plus=? WHERE id=1");
    $stmt->bind_param("iiiiiiiii", $jumlah_penduduk, $jumlah_kk, $laki_laki, $perempuan, $usia_0_14, $usia_15_24, $usia_25_54, $usia_55_64, $usia_65_plus);
  } else {
    $stmt = $db->prepare("INSERT INTO statistik_penduduk (jumlah_penduduk, jumlah_kk, laki_laki, perempuan, usia_0_14, usia_15_24, usia_25_54, usia_55_64, usia_65_plus) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiiiiiii", $jumlah_penduduk, $jumlah_kk, $laki_laki, $perempuan, $usia_0_14, $usia_15_24, $usia_25_54, $usia_55_64, $usia_65_plus);
  }
  $stmt->execute();
  header("Location: admin.php#statistik");
  exit;
}

$statistik = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM statistik_penduduk LIMIT 1"));
if (!$statistik) {
  $statistik = [
    'jumlah_penduduk' => 0,
    'jumlah_kk' => 0,
    'laki_laki' => 0,
    'perempuan' => 0,
    'usia_0_14' => 0,
    'usia_15_24' => 0,
    'usia_25_54' => 0,
    'usia_55_64' => 0,
    'usia_65_plus' => 0
  ];
}

/* DATA UNTUK TAMPILAN  */
$query = mysqli_query($db, "SELECT * FROM pesan_user ORDER BY tanggal DESC");
$slideshow = mysqli_query($db, "SELECT * FROM slideshow ORDER BY id DESC");
$gallery = mysqli_query($db, "SELECT * FROM gallery ORDER BY id DESC");
$berita = mysqli_query($db, "SELECT * FROM berita ORDER BY id DESC");
$umkm = mysqli_query($db, "SELECT * FROM umkm_data ORDER BY id DESC");
$result = mysqli_query($db, "SELECT * FROM pengumuman ORDER BY tanggal DESC");
$wisata = mysqli_query($db, "SELECT * FROM wisata_desa ORDER BY id DESC");

$jml_slide = mysqli_num_rows(mysqli_query($db, "SELECT id FROM slideshow"));
$jml_gallery = mysqli_num_rows(mysqli_query($db, "SELECT id FROM gallery"));
$jml_berita = mysqli_num_rows(mysqli_query($db, "SELECT id FROM berita"));
$jml_pesan = mysqli_num_rows(mysqli_query($db, "SELECT id FROM pesan_user"));
$jml_perangkat = mysqli_num_rows(mysqli_query($db, "SELECT id FROM perangkat_desa"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Desa Sijambur</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Inter', system-ui, sans-serif;
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 9px 14px;
      border-radius: 8px;
      font-size: 13.5px;
      color: #64748b;
      transition: all .15s;
      margin: 1px 0;
      text-decoration: none;
    }

    .nav-link:hover {
      background: #f1f5f9;
      color: #1e293b;
    }

    .nav-link.active {
      background: #eff6ff;
      color: #2563eb;
      font-weight: 500;
    }

    .section-card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 24px;
      margin-bottom: 20px;
    }

    .section-title {
      font-size: 15px;
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 18px;
    }

    .form-label {
      font-size: 12px;
      font-weight: 500;
      color: #64748b;
      margin-bottom: 5px;
      display: block;
    }

    .form-input {
      width: 100%;
      padding: 8px 11px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      font-size: 13.5px;
      color: #1e293b;
      background: #fff;
      outline: none;
      transition: border .15s;
    }

    .form-input:focus {
      border-color: #93c5fd;
      box-shadow: 0 0 0 3px #eff6ff;
    }

    textarea.form-input {
      resize: vertical;
      min-height: 90px;
    }

    .btn {
      padding: 8px 16px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      border: none;
      transition: all .15s;
    }

    .btn-primary {
      background: #2563eb;
      color: #fff;
    }

    .btn-primary:hover {
      background: #1d4ed8;
    }

    .btn-warning {
      background: #f59e0b;
      color: #fff;
    }

    .btn-warning:hover {
      background: #d97706;
    }

    .btn-danger {
      background: #ef4444;
      color: #fff;
    }

    .btn-danger:hover {
      background: #dc2626;
    }

    .btn-secondary {
      background: #f1f5f9;
      color: #475569;
    }

    .btn-secondary:hover {
      background: #e2e8f0;
    }

    .img-card {
      position: relative;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid #e2e8f0;
      aspect-ratio: 4/3;
      background: #f8fafc;
    }

    .img-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .img-card .del-btn {
      position: absolute;
      top: 7px;
      right: 7px;
      background: rgba(239, 68, 68, .9);
      color: #fff;
      padding: 3px 9px;
      border-radius: 6px;
      font-size: 11px;
      opacity: 0;
      transition: opacity .15s;
      text-decoration: none;
    }

    .img-card .edit-btn {
      position: absolute;
      top: 7px;
      right: 62px;
      background: rgba(245, 158, 11, .9);
      color: #fff;
      padding: 3px 9px;
      border-radius: 6px;
      font-size: 11px;
      opacity: 0;
      transition: opacity .15s;
      text-decoration: none;
    }

    .img-card:hover .del-btn,
    .img-card:hover .edit-btn {
      opacity: 1;
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13.5px;
    }

    .data-table th {
      text-align: left;
      padding: 10px 14px;
      font-size: 12px;
      font-weight: 500;
      color: #64748b;
      border-bottom: 1px solid #e2e8f0;
      background: #f8fafc;
    }

    .data-table td {
      padding: 11px 14px;
      color: #1e293b;
      border-bottom: 1px solid #f1f5f9;
    }

    .data-table tbody tr:last-child td {
      border-bottom: none;
    }

    .data-table tbody tr:hover td {
      background: #fafafa;
    }

    .badge {
      display: inline-block;
      padding: 2px 9px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 500;
    }

    .badge-blue {
      background: #eff6ff;
      color: #2563eb;
    }

    .badge-green {
      background: #f0fdf4;
      color: #16a34a;
    }

    .stat-card {
      background: #f8fafc;
      border-radius: 10px;
      padding: 16px 18px;
    }

    .sidebar-section-label {
      font-size: 10.5px;
      font-weight: 600;
      color: #94a3b8;
      letter-spacing: .6px;
      text-transform: uppercase;
      padding: 14px 14px 4px;
    }

    .upload-zone {
      border: 1.5px dashed #cbd5e1;
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      color: #94a3b8;
      font-size: 13px;
      cursor: pointer;
      transition: border-color .15s;
    }

    .upload-zone:hover {
      border-color: #93c5fd;
      color: #60a5fa;
    }
  </style>
</head>

<body class="bg-slate-100 min-h-screen flex">

  <!-- TOMBOL MOBILE -->
  <button id="menu-btn" class="md:hidden fixed top-4 left-4 z-50 bg-white border border-slate-200 text-slate-700 px-3 py-2 rounded-lg shadow-sm text-sm font-medium">
    ☰ Menu
  </button>

  <!-- SIDEBAR -->
  <aside id="sidebar" class="fixed top-0 left-0 h-screen w-60 bg-white border-r border-slate-200
    flex flex-col transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40 overflow-y-auto">

    <!-- Brand -->
    <div class="px-5 py-5 border-b border-slate-100">
      <p class="font-semibold text-slate-800 text-[15px]">Admin Panel</p>
      <p class="text-xs text-slate-400 mt-0.5">Website Desa Sijambur</p>
    </div>

    <nav class="flex-1 px-3 py-3">
      <p class="sidebar-section-label">Konten</p>
      <a href="#slideshow" class="nav-link active" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <rect x="1" y="2" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.3" />
          <path d="M6 6l4 2-4 2V6z" fill="currentColor" />
        </svg>
        Slideshow
      </a>
      <a href="#berita" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <rect x="1" y="2" width="14" height="12" rx="2" stroke="currentColor" stroke-width="1.3" />
          <path d="M4 6h8M4 8.5h8M4 11h5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
        </svg>
        Berita
      </a>
      <a href="#gallery" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <rect x="1" y="1" width="6.5" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.3" />
          <rect x="8.5" y="1" width="6.5" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.3" />
          <rect x="1" y="8.5" width="6.5" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.3" />
          <rect x="8.5" y="8.5" width="6.5" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.3" />
        </svg>
        Galeri
      </a>
      <a href="#umkm" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <rect x="1" y="1" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.3" />
          <path d="M5 11v3M11 11v3M3 14h10" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
        </svg>
        UMKM / Potensi Desa
      </a>
      <a href="#profil" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <circle cx="8" cy="5.5" r="3" stroke="currentColor" stroke-width="1.3" />
          <path d="M2 14c0-3.314 2.686-6 6-6s6 2.686 6 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
        </svg>
        Profil Desa
      </a>
      <a href="#wisata" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <path d="M2 12l3.5-5 2.5 3 2-2.5L14 12" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
          <circle cx="5" cy="4.5" r="1.3" stroke="currentColor" stroke-width="1.3" />
        </svg>
        Wisata Desa
      </a>
      <a href="#peta" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <path d="M8 15s5-4.5 5-8.5A5 5 0 003 6.5C3 10.5 8 15 8 15z" stroke="currentColor" stroke-width="1.3" />
          <circle cx="8" cy="6.5" r="1.7" stroke="currentColor" stroke-width="1.3" />
        </svg>
        Peta Desa
      </a>
      <a href="#statistik" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <path d="M2 14V8M6.5 14V4M11 14v-6M15 14V2" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
        </svg>
        Statistik Penduduk
      </a>

      <p class="sidebar-section-label">Interaksi</p>
      <a href="#pesan" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <rect x="1" y="1" width="14" height="11" rx="2" stroke="currentColor" stroke-width="1.3" />
          <path d="M4 15l4-3 4 3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Pesan Masuk
      </a>
      <a href="#pengumuman" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <path d="M8 1v8M5 6l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
          <rect x="2" y="12" width="12" height="3" rx="1" stroke="currentColor" stroke-width="1.3" />
        </svg>
        Pengumuman
      </a>
      <a href="#perangkatDesa" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <circle cx="6" cy="5" r="2.5" stroke="currentColor" stroke-width="1.3" />
          <path d="M1 13c0-2.761 2.239-5 5-5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
          <path d="M11 8v6M14 11h-6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
        </svg>
        Perangkat Desa (SOTK)
      </a>
    </nav>

    <!-- Logout -->
    <div class="px-3 py-4 border-t border-slate-100">
      <a href="?logout=1" class="nav-link text-red-500 hover:bg-red-50 hover:text-red-600">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16">
          <path d="M10 8H2m0 0l3-3M2 8l3 3M9 4V3a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2h3a2 2 0 002-2v-1" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Logout
      </a>
    </div>
  </aside>

  <!-- OVERLAY MOBILE -->
  <div id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden md:hidden" onclick="closeSidebar()"></div>

  <!-- KONTEN UTAMA -->
  <main class="flex-1 md:ml-60 p-6 pt-16 md:pt-8 min-h-screen">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-xl font-semibold text-slate-800">Dashboard Admin</h1>
        <p class="text-sm text-slate-400 mt-0.5"><?= date('l, d F Y') ?></p>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Slideshow</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_slide ?></p>
      </div>
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Berita</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_berita ?></p>
      </div>
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Galeri</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_gallery ?></p>
      </div>
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Pesan Masuk</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_pesan ?></p>
      </div>
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Perangkat Desa</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_perangkat ?></p>
      </div>
    </div>

    <!-- SLIDESHOW  -->
    <div class="section-card" id="slideshow">
      <p class="section-title">Slideshow</p>
      <form method="POST" enctype="multipart/form-data">
        <div class="grid md:grid-cols-2 gap-5">
          <div>
            <label class="form-label">Upload gambar baru</label>
            <label class="upload-zone block">
              <input type="file" name="image" required class="hidden" id="ss-file" onchange="showFileName(this,'ss-name')">
              <div id="ss-name">
                <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24">
                  <path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                  <rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5" />
                </svg>
                Klik untuk pilih file<br>
                <span class="text-xs">JPG, PNG, WebP</span>
              </div>
            </label>
            <button type="submit" name="upload_slideshow" class="btn btn-primary mt-3">Upload Slideshow</button>
          </div>
          <div>
            <label class="form-label">Gambar tersimpan</label>
            <div class="grid grid-cols-3 gap-2">
              <?php while ($row = mysqli_fetch_assoc($slideshow)): ?>
                <div class="img-card">
                  <img src="../aset/upload/<?= htmlspecialchars($row['file_path']) ?>" alt="">
                  <a href="?delete_slideshow=<?= $row['id'] ?>" class="del-btn" onclick="return confirm('Hapus gambar ini?')">Hapus</a>
                </div>
              <?php endwhile; ?>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- BERITA  -->
    <div class="section-card" id="berita">
      <p class="section-title"><?= $editBerita ? 'Edit Berita' : 'Tambah Berita' ?></p>
      <form method="POST" enctype="multipart/form-data">
        <?php if ($editBerita): ?>
          <input type="hidden" name="id" value="<?= $editBerita['id'] ?>">
        <?php endif; ?>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Judul berita</label>
            <input type="text" name="title" class="form-input" placeholder="Judul berita" value="<?= htmlspecialchars($editBerita['title'] ?? '') ?>" required>
          </div>
          <div>
            <label class="form-label">Deskripsi</label>
            <input type="text" name="description" class="form-input" placeholder="Deskripsi singkat / isi berita" value="<?= htmlspecialchars($editBerita['description'] ?? '') ?>" required>
          </div>
        </div>
        <label class="form-label">Gambar <?= $editBerita ? '(kosongkan jika tidak ingin mengganti gambar)' : '' ?></label>
        <label class="upload-zone block mb-3">
          <input type="file" name="image" <?= $editBerita ? '' : 'required' ?> class="hidden" onchange="showFileName(this,'berita-name')">
          <div id="berita-name">
            <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
              <rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5" />
            </svg>
            <?= $editBerita ? 'Klik untuk ganti file (opsional)' : 'Klik untuk pilih file' ?>
          </div>
        </label>
        <div class="flex gap-2">
          <?php if ($editBerita): ?>
            <button type="submit" name="update_berita" class="btn btn-warning">Simpan Perubahan</button>
            <a href="admin.php#berita" class="btn btn-secondary">Batal</a>
          <?php else: ?>
            <button type="submit" name="upload_berita" class="btn btn-primary">Upload Berita</button>
          <?php endif; ?>
        </div>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Berita</p>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <?php while ($row = mysqli_fetch_assoc($berita)): ?>
          <div class="img-card" style="aspect-ratio:unset">
            <img src="../aset/gallery/<?= htmlspecialchars($row['filename']) ?>" class="w-full h-36 object-cover" alt="">
            <a href="?edit_berita=<?= $row['id'] ?>#berita" class="edit-btn">Edit</a>
            <a href="?delete_berita=<?= $row['id'] ?>" class="del-btn" onclick="return confirm('Hapus berita ini?')">Hapus</a>
            <div class="p-2">
              <p class="text-xs font-semibold text-slate-700 truncate"><?= htmlspecialchars($row['title']) ?></p>
              <p class="text-xs text-slate-400 truncate"><?= htmlspecialchars($row['description']) ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- GALLERY  -->
    <div class="section-card" id="gallery">
      <p class="section-title"><?= $editGallery ? 'Edit Galeri' : 'Tambah Galeri' ?></p>
      <form method="POST" enctype="multipart/form-data">
        <?php if ($editGallery): ?>
          <input type="hidden" name="id" value="<?= $editGallery['id'] ?>">
        <?php endif; ?>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-input" placeholder="Judul gambar" value="<?= htmlspecialchars($editGallery['title'] ?? '') ?>">
          </div>
          <div>
            <label class="form-label">Deskripsi</label>
            <input type="text" name="description" class="form-input" placeholder="Deskripsi singkat" value="<?= htmlspecialchars($editGallery['description'] ?? '') ?>">
          </div>
        </div>
        <label class="form-label">Gambar <?= $editGallery ? '(kosongkan jika tidak ingin mengganti gambar)' : '' ?></label>
        <label class="upload-zone block mb-3">
          <input type="file" name="image" <?= $editGallery ? '' : 'required' ?> class="hidden" onchange="showFileName(this,'gal-name')">
          <div id="gal-name">
            <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
              <rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5" />
            </svg>
            <?= $editGallery ? 'Klik untuk ganti file (opsional)' : 'Klik untuk pilih file' ?>
          </div>
        </label>
        <div class="flex gap-2">
          <?php if ($editGallery): ?>
            <button type="submit" name="update_gallery" class="btn btn-warning">Simpan Perubahan</button>
            <a href="admin.php#gallery" class="btn btn-secondary">Batal</a>
          <?php else: ?>
            <button type="submit" name="upload_gallery" class="btn btn-primary">Upload Gambar</button>
          <?php endif; ?>
        </div>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Gambar Galeri</p>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <?php while ($row = mysqli_fetch_assoc($gallery)): ?>
          <div class="img-card" style="aspect-ratio:unset">
            <img src="../aset/gallery/<?= htmlspecialchars($row['filename']) ?>" class="w-full h-36 object-cover" alt="">
            <a href="?edit_gallery=<?= $row['id'] ?>#gallery" class="edit-btn">Edit</a>
            <a href="?delete_gallery=<?= $row['id'] ?>" class="del-btn" onclick="return confirm('Hapus gambar ini?')">Hapus</a>
            <div class="p-2">
              <p class="text-xs font-semibold text-slate-700 truncate"><?= htmlspecialchars($row['title']) ?></p>
              <p class="text-xs text-slate-400 truncate"><?= htmlspecialchars($row['description']) ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- UMKM DESA -->
    <div class="section-card" id="umkm">
      <p class="section-title"><?= $editUmkm ? 'Edit UMKM' : 'Tambah UMKM' ?></p>
      <form method="POST" enctype="multipart/form-data">
        <?php if ($editUmkm): ?>
          <input type="hidden" name="id" value="<?= $editUmkm['id'] ?>">
        <?php endif; ?>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Nama usaha</label>
            <input type="text" name="nama_usaha" class="form-input" placeholder="Contoh: Kerajinan Bambu Sijambur" value="<?= htmlspecialchars($editUmkm['nama_usaha'] ?? '') ?>" required>
          </div>
          <div>
            <label class="form-label">Kategori usaha</label>
            <input type="text" name="kategori_usaha" class="form-input" placeholder="Contoh: Kerajinan, Kuliner, Pertanian" value="<?= htmlspecialchars($editUmkm['kategori_usaha'] ?? '') ?>" required>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label">Deskripsi usaha</label>
          <textarea name="deskripsi" class="form-input" placeholder="Deskripsi singkat tentang usaha ini..." required><?= htmlspecialchars($editUmkm['deskripsi'] ?? '') ?></textarea>
        </div>
        <label class="form-label">Gambar usaha <?= $editUmkm ? '(kosongkan jika tidak ingin mengganti gambar)' : '' ?></label>
        <label class="upload-zone block mb-3">
          <input type="file" name="gambar" <?= $editUmkm ? '' : 'required' ?> class="hidden" onchange="showFileName(this,'umkm-name')">
          <div id="umkm-name">
            <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
              <rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5" />
            </svg>
            <?= $editUmkm ? 'Klik untuk ganti file (opsional)' : 'Klik untuk pilih file' ?>
          </div>
        </label>
        <div class="flex gap-2">
          <?php if ($editUmkm): ?>
            <button type="submit" name="update_umkm" class="btn btn-warning">Simpan Perubahan</button>
            <a href="admin.php#umkm" class="btn btn-secondary">Batal</a>
          <?php else: ?>
            <button type="submit" name="upload_umkm" class="btn btn-primary">Simpan UMKM</button>
          <?php endif; ?>
        </div>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar UMKM</p>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <?php while ($row = mysqli_fetch_assoc($umkm)): ?>
          <div class="img-card" style="aspect-ratio:unset">
            <img src="../aset/umkm/<?= htmlspecialchars($row['gambar']) ?>" class="w-full h-36 object-cover" alt="">
            <a href="?edit_umkm=<?= $row['id'] ?>#umkm" class="edit-btn">Edit</a>
            <a href="?delete_umkm=<?= $row['id'] ?>" class="del-btn" onclick="return confirm('Hapus UMKM ini?')">Hapus</a>
            <div class="p-2">
              <p class="text-xs font-semibold text-slate-700"><?= htmlspecialchars($row['nama_usaha']) ?></p>
              <p class="text-xs text-slate-400"><?= htmlspecialchars($row['kategori_usaha']) ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!--  PROFIL DESA -->
    <div class="section-card" id="profil">
      <p class="section-title">Profil Desa</p>
      <form method="POST">
        <div class="mb-4">
          <label class="form-label">Judul profil</label>
          <input type="text" name="nama_profil" class="form-input" placeholder="Contoh: Sejarah Desa, Visi & Misi" required>
        </div>
        <div class="mb-4">
          <label class="form-label">Isi halaman</label>
          <textarea name="isi_halaman" class="form-input" style="min-height:120px" required></textarea>
        </div>
        <button type="submit" name="upload_profil" class="btn btn-primary">Simpan Profil</button>
      </form>
      <p class="text-xs text-slate-400 mt-2">Catatan: mengisi judul profil yang sama dengan yang sudah ada akan memperbarui isi halaman tersebut (slug sama = update).</p>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Profil</p>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3">
        <?php
        $profil = mysqli_query($db, "SELECT * FROM profil_data ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($profil)): ?>
          <div class="border border-slate-100 rounded-xl p-4 bg-slate-50">
            <p class="text-sm font-semibold text-slate-700 mb-1"><?= htmlspecialchars($row['nama_profil']) ?></p>
            <p class="text-xs text-slate-400 mb-3 line-clamp-2"><?= substr(strip_tags($row['isi_halaman']), 0, 100) ?>...</p>
            <div class="flex justify-between items-center">
              <a href="../page/profilUrl.php?slug=<?= $row['slug'] ?>" target="_blank" class="text-xs text-blue-500 hover:underline">Lihat halaman</a>
              <a href="?delete_profil=<?= $row['id'] ?>" onclick="return confirm('Hapus profil ini?')" class="text-xs text-red-400 hover:underline">Hapus</a>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- WISATA DESA -->
    <div class="section-card" id="wisata">
      <p class="section-title"><?= $editWisata ? 'Edit Wisata Desa' : 'Tambah Wisata Desa' ?></p>
      <form method="POST" enctype="multipart/form-data">
        <?php if ($editWisata): ?>
          <input type="hidden" name="id" value="<?= $editWisata['id'] ?>">
        <?php endif; ?>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Nama tempat wisata</label>
            <input type="text" name="nama" class="form-input" placeholder="Contoh: Air Terjun Sijambur" value="<?= htmlspecialchars($editWisata['nama'] ?? '') ?>" required>
          </div>
          <div>
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-input" placeholder="Contoh: Dusun I" value="<?= htmlspecialchars($editWisata['lokasi'] ?? '') ?>">
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" class="form-input" placeholder="Deskripsi singkat tempat wisata..."><?= htmlspecialchars($editWisata['deskripsi'] ?? '') ?></textarea>
        </div>
        <label class="form-label">Gambar <?= $editWisata ? '(kosongkan jika tidak ingin mengganti gambar)' : '' ?></label>
        <label class="upload-zone block mb-3">
          <input type="file" name="gambar" <?= $editWisata ? '' : 'required' ?> class="hidden" onchange="showFileName(this,'wisata-name')">
          <div id="wisata-name">
            <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
              <rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5" />
            </svg>
            <?= $editWisata ? 'Klik untuk ganti file (opsional)' : 'Klik untuk pilih file' ?>
          </div>
        </label>
        <div class="flex gap-2">
          <?php if ($editWisata): ?>
            <button type="submit" name="update_wisata" class="btn btn-warning">Simpan Perubahan</button>
            <a href="admin.php#wisata" class="btn btn-secondary">Batal</a>
          <?php else: ?>
            <button type="submit" name="upload_wisata" class="btn btn-primary">Simpan Wisata</button>
          <?php endif; ?>
        </div>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Wisata Desa</p>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <?php while ($row = mysqli_fetch_assoc($wisata)): ?>
          <div class="img-card" style="aspect-ratio:unset">
            <img src="../aset/wisata/<?= htmlspecialchars($row['gambar']) ?>" class="w-full h-36 object-cover" alt="">
            <a href="?edit_wisata=<?= $row['id'] ?>#wisata" class="edit-btn">Edit</a>
            <a href="?delete_wisata=<?= $row['id'] ?>" class="del-btn" onclick="return confirm('Hapus tempat wisata ini?')">Hapus</a>
            <div class="p-2">
              <p class="text-xs font-semibold text-slate-700"><?= htmlspecialchars($row['nama']) ?></p>
              <p class="text-xs text-slate-400"><?= htmlspecialchars($row['lokasi']) ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- PETA / LOKASI DESA -->
    <div class="section-card" id="peta">
      <p class="section-title"><?= $editLokasi ? 'Edit Titik Lokasi' : 'Tambah Titik Lokasi' ?></p>
      <p class="text-xs text-slate-400 mb-4">Koordinat bisa diambil dari Google Maps: klik kanan pada lokasi → pilih angka koordinat yang muncul paling atas.</p>
      <form method="POST">
        <?php if ($editLokasi): ?>
          <input type="hidden" name="id" value="<?= $editLokasi['id'] ?>">
        <?php endif; ?>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Nama lokasi</label>
            <input type="text" name="nama" class="form-input" placeholder="Contoh: Kantor Desa Sijambur" value="<?= htmlspecialchars($editLokasi['nama'] ?? '') ?>" required>
          </div>
          <div>
            <label class="form-label">Keterangan</label>
            <input type="text" name="keterangan" class="form-input" placeholder="Contoh: Pusat pemerintahan desa" value="<?= htmlspecialchars($editLokasi['keterangan'] ?? '') ?>">
          </div>
          <div>
            <label class="form-label">Latitude</label>
            <input type="text" name="latitude" class="form-input" placeholder="Contoh: 2.5089000" value="<?= htmlspecialchars($editLokasi['latitude'] ?? '') ?>" required>
          </div>
          <div>
            <label class="form-label">Longitude</label>
            <input type="text" name="longitude" class="form-input" placeholder="Contoh: 98.6832000" value="<?= htmlspecialchars($editLokasi['longitude'] ?? '') ?>" required>
          </div>
        </div>
        <div class="flex gap-2">
          <?php if ($editLokasi): ?>
            <button type="submit" name="update_lokasi" class="btn btn-warning">Simpan Perubahan</button>
            <a href="admin.php#peta" class="btn btn-secondary">Batal</a>
          <?php else: ?>
            <button type="submit" name="upload_lokasi" class="btn btn-primary">Tambah Titik Lokasi</button>
          <?php endif; ?>
        </div>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Titik Lokasi (<?= count($lokasiList) ?> titik)</p>
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Keterangan</th>
              <th>Koordinat</th>
              <th class="text-center" style="width:120px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lokasiList as $l): ?>
              <tr>
                <td class="font-medium"><?= htmlspecialchars($l['nama']) ?></td>
                <td class="text-slate-500"><?= htmlspecialchars($l['keterangan']) ?></td>
                <td class="text-slate-400 text-sm"><?= $l['latitude'] ?>, <?= $l['longitude'] ?></td>
                <td class="text-center">
                  <div class="flex gap-1 justify-center">
                    <a href="?edit_lokasi=<?= $l['id'] ?>#peta" class="btn btn-warning" style="padding:5px 10px;font-size:12px">Edit</a>
                    <a href="?delete_lokasi=<?= $l['id'] ?>" onclick="return confirm('Hapus titik lokasi ini?')" class="btn btn-danger" style="padding:5px 10px;font-size:12px">Hapus</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- STATISTIK PENDUDUK -->
    <div class="section-card" id="statistik">
      <p class="section-title">Statistik Penduduk</p>
      <p class="text-xs text-slate-400 mb-4">Data ini cuma 1 baris, jadi tinggal update angkanya tiap ada data terbaru (misal habis sensus atau update dari kantor desa).</p>
      <form method="POST">
        <p class="text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wide">Ringkasan</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
          <div>
            <label class="form-label">Jumlah Penduduk</label>
            <input type="number" name="jumlah_penduduk" class="form-input" value="<?= $statistik['jumlah_penduduk'] ?>" required>
          </div>
          <div>
            <label class="form-label">Jumlah KK</label>
            <input type="number" name="jumlah_kk" class="form-input" value="<?= $statistik['jumlah_kk'] ?>" required>
          </div>
          <div>
            <label class="form-label">Laki-laki</label>
            <input type="number" name="laki_laki" class="form-input" value="<?= $statistik['laki_laki'] ?>" required>
          </div>
          <div>
            <label class="form-label">Perempuan</label>
            <input type="number" name="perempuan" class="form-input" value="<?= $statistik['perempuan'] ?>" required>
          </div>
        </div>

        <p class="text-xs font-semibold text-slate-500 mb-2 uppercase tracking-wide">Kelompok Usia</p>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-5">
          <div>
            <label class="form-label">0-14 tahun</label>
            <input type="number" name="usia_0_14" class="form-input" value="<?= $statistik['usia_0_14'] ?>" required>
          </div>
          <div>
            <label class="form-label">15-24 tahun</label>
            <input type="number" name="usia_15_24" class="form-input" value="<?= $statistik['usia_15_24'] ?>" required>
          </div>
          <div>
            <label class="form-label">25-54 tahun</label>
            <input type="number" name="usia_25_54" class="form-input" value="<?= $statistik['usia_25_54'] ?>" required>
          </div>
          <div>
            <label class="form-label">55-64 tahun</label>
            <input type="number" name="usia_55_64" class="form-input" value="<?= $statistik['usia_55_64'] ?>" required>
          </div>
          <div>
            <label class="form-label">65+ tahun</label>
            <input type="number" name="usia_65_plus" class="form-input" value="<?= $statistik['usia_65_plus'] ?>" required>
          </div>
        </div>

        <button type="submit" name="update_statistik" class="btn btn-primary">Simpan Statistik</button>
      </form>
    </div>

    <!-- PESAN  -->
    <div class="section-card" id="pesan">
      <p class="section-title">Pesan dari Pengunjung</p>
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th style="width:40px">No</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Pesan</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1;
            while ($row = mysqli_fetch_assoc($query)): ?>
              <tr>
                <td class="text-slate-400 text-center"><?= $no++ ?></td>
                <td class="font-medium"><?= htmlspecialchars($row['nama']) ?></td>
                <td class="text-slate-500"><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['pesan']) ?></td>
                <td class="text-slate-400 text-sm whitespace-nowrap"><?= $row['tanggal'] ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- PENGUMUMAN -->
    <div class="section-card" id="pengumuman">
      <p class="section-title"><?= $editData ? 'Edit Pengumuman' : 'Tambah Pengumuman' ?></p>
      <form method="POST">
        <?php if ($editData): ?>
          <input type="hidden" name="id" value="<?= $editData['id'] ?>">
        <?php endif; ?>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Judul pengumuman</label>
            <input type="text" name="judul" class="form-input" placeholder="Judul pengumuman" value="<?= htmlspecialchars($editData['judul'] ?? '') ?>" required>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="form-label">Tanggal</label>
              <input type="date" name="tanggal" class="form-input" value="<?= $editData['tanggal'] ?? '' ?>" required>
            </div>
            <div>
              <label class="form-label">Dibuat oleh</label>
              <input type="text" name="dibuat_oleh" class="form-input" placeholder="Nama" value="<?= htmlspecialchars($editData['dibuat_oleh'] ?? '') ?>" required>
            </div>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label">Isi pengumuman</label>
          <textarea name="isi" class="form-input" required><?= htmlspecialchars($editData['isi'] ?? '') ?></textarea>
        </div>
        <div class="flex gap-2">
          <?php if ($editData): ?>
            <button type="submit" name="update" class="btn btn-warning">Simpan Perubahan</button>
            <a href="admin.php#pengumuman" class="btn btn-secondary">Batal</a>
          <?php else: ?>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan Pengumuman</button>
          <?php endif; ?>
        </div>
      </form>

      <hr class="my-6 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Pengumuman</p>
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th>Judul</th>
              <th>Isi</th>
              <th>Tanggal</th>
              <th>Dibuat oleh</th>
              <th class="text-center" style="width:120px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td class="font-medium"><?= htmlspecialchars($row['judul']) ?></td>
                <td class="text-slate-500 text-sm"><?= nl2br(htmlspecialchars($row['isi'])) ?></td>
                <td class="text-slate-400 text-sm whitespace-nowrap"><?= htmlspecialchars($row['tanggal']) ?></td>
                <td class="text-slate-500"><?= htmlspecialchars($row['dibuat_oleh']) ?></td>
                <td class="text-center">
                  <div class="flex gap-1 justify-center">
                    <a href="?edit=<?= $row['id'] ?>#pengumuman" class="btn btn-warning" style="padding:5px 10px;font-size:12px">Edit</a>
                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus pengumuman ini?')" class="btn btn-danger" style="padding:5px 10px;font-size:12px">Hapus</a>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- PERANGKAT DESA  -->
    <div class="section-card" id="perangkatDesa">
      <p class="section-title"><?= $editPerangkat ? 'Edit Perangkat Desa' : 'Tambah Perangkat Desa' ?></p>

      <?php if ($msg): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm mb-4">
          <?= $msg ?>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <?php if ($editPerangkat): ?>
          <input type="hidden" name="id" value="<?= $editPerangkat['id'] ?>">
        <?php endif; ?>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Nama perangkat</label>
            <input type="text" name="nama_perangkat" class="form-input" placeholder="Nama lengkap perangkat desa" value="<?= htmlspecialchars($editPerangkat['nama_perangkat'] ?? '') ?>" required>
          </div>
          <div>
            <label class="form-label">Jabatan</label>
            <input type="text" name="jabatan" class="form-input" placeholder="Contoh: Kepala Desa, Sekretaris Desa, Kaur Keuangan" value="<?= htmlspecialchars($editPerangkat['jabatan'] ?? '') ?>" required>
          </div>
        </div>
        <label class="form-label">Foto <?= $editPerangkat ? '(kosongkan jika tidak ingin mengganti foto)' : '(opsional)' ?></label>
        <label class="upload-zone block mb-3">
          <input type="file" name="foto" class="hidden" onchange="showFileName(this,'perangkat-name')">
          <div id="perangkat-name">
            <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24">
              <path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
              <rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5" />
            </svg>
            <?= $editPerangkat ? 'Klik untuk ganti foto (opsional)' : 'Klik untuk pilih foto (opsional)' ?>
          </div>
        </label>
        <div class="flex gap-2">
          <?php if ($editPerangkat): ?>
            <button type="submit" name="update_perangkat" class="btn btn-warning">Simpan Perubahan</button>
            <a href="admin.php#perangkatDesa" class="btn btn-secondary">Batal</a>
          <?php else: ?>
            <button type="submit" name="submit" class="btn btn-primary">Tambah Perangkat</button>
          <?php endif; ?>
        </div>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Perangkat Desa (<?= count($perangkatList) ?> orang)</p>
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th style="width:40px">No</th>
              <th style="width:56px">Foto</th>
              <th>Nama Perangkat</th>
              <th>Jabatan</th>
              <th class="text-center" style="width:120px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($perangkatList as $i => $p): ?>
              <tr>
                <td class="text-slate-400 text-center"><?= $i + 1 ?></td>
                <td>
                  <?php if (!empty($p['foto'])): ?>
                    <img src="../aset/perangkat/<?= htmlspecialchars($p['foto']) ?>" class="w-9 h-9 rounded-full object-cover">
                  <?php else: ?>
                    <div class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-xs text-slate-400">
                      <?= strtoupper(substr($p['nama_perangkat'], 0, 1)) ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td class="font-medium"><?= htmlspecialchars($p['nama_perangkat']) ?></td>
                <td><span class="badge badge-blue"><?= htmlspecialchars($p['jabatan']) ?></span></td>
                <td class="text-center">
                  <div class="flex gap-1 justify-center">
                    <a href="?edit_perangkat=<?= $p['id'] ?>#perangkatDesa" class="btn btn-warning" style="padding:5px 10px;font-size:12px">Edit</a>
                    <a href="?delete_perangkat=<?= $p['id'] ?>" onclick="return confirm('Yakin hapus perangkat desa ini?')" class="btn btn-danger" style="padding:5px 10px;font-size:12px">Hapus</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>

  <script>
    const btn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    btn.addEventListener('click', () => {
      sidebar.classList.toggle('-translate-x-full');
      overlay.classList.toggle('hidden');
    });

    function closeSidebar() {
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
    }

    function setActive(el) {
      document.querySelectorAll('.nav-link').forEach(a => a.classList.remove('active'));
      el.classList.add('active');
      closeSidebar();
    }

    function showFileName(input, targetId) {
      const el = document.getElementById(targetId);
      if (input.files && input.files[0]) {
        el.innerHTML = '<span style="color:#2563eb;font-weight:500">✓ ' + input.files[0].name + '</span>';
      }
    }

    // Tandai nav aktif berdasarkan scroll
    const sections = document.querySelectorAll('[id]');
    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(s => {
        if (window.scrollY >= s.offsetTop - 100) current = s.id;
      });
      document.querySelectorAll('.nav-link').forEach(a => {
        a.classList.toggle('active', a.getAttribute('href') === '#' + current);
      });
    });
  </script>
</body>

</html>