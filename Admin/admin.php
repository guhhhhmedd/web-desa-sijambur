<?php
session_start();
include '../service/koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
  $_SESSION['admin_logged_in'] = true;
}

if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: ../dashboard.php");
  exit;
}

/* ==============================================================
    SLIDESHOW
============================================================== */
if (isset($_POST['upload_slideshow'])) {
  $file = $_FILES['image'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/upload/";
  $target = $target_dir . $filename;
  if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
  if (move_uploaded_file($file['tmp_name'], $target)) {
    mysqli_query($db, "INSERT INTO slideshow (file_path) VALUES ('$filename')");
  }
  header("Location: admin.php"); exit;
}

if (isset($_GET['delete_slideshow'])) {
  $id = intval($_GET['delete_slideshow']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM slideshow WHERE id=$id"));
  $file_path = "../aset/upload/" . $row['file_path'];
  if (file_exists($file_path)) unlink($file_path);
  mysqli_query($db, "DELETE FROM slideshow WHERE id=$id");
  header("Location: admin.php"); exit;
}

/* ==============================================================
    GALLERY
============================================================== */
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
  header("Location: admin.php"); exit;
}

if (isset($_GET['delete_gallery'])) {
  $id = intval($_GET['delete_gallery']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM gallery WHERE id=$id"));
  $file_path = "../aset/gallery/" . $row['filename'];
  if (file_exists($file_path)) unlink($file_path);
  mysqli_query($db, "DELETE FROM gallery WHERE id=$id");
  header("Location: admin.php"); exit;
}

/* ==============================================================
    JURUSAN
============================================================== */
if (isset($_POST['upload_jurusan'])) {
  $nama = $_POST['nama_jurusan'];
  $kode = $_POST['kode_jurusan'];
  $deskripsi = $_POST['deskripsi'];
  $file = $_FILES['gambar'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/jurusan/";
  $target = $target_dir . $filename;
  if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
  if (move_uploaded_file($file['tmp_name'], $target)) {
    $stmt = $db->prepare("INSERT INTO jurusan_data (nama_jurusan, kode_jurusan, gambar, deskripsi) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $kode, $filename, $deskripsi);
    $stmt->execute();
  }
  header("Location: admin.php"); exit;
}

if (isset($_GET['delete_jurusan'])) {
  $id = intval($_GET['delete_jurusan']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM jurusan_data WHERE id=$id"));
  $file_path = "../aset/jurusan/" . $row['gambar'];
  if (file_exists($file_path)) unlink($file_path);
  mysqli_query($db, "DELETE FROM jurusan_data WHERE id=$id");
  header("Location: admin.php"); exit;
}

/* ==============================================================
    PROFIL SEKOLAH
============================================================== */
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
  header("Location: admin.php"); exit;
}

if (isset($_GET['delete_profil'])) {
  $id = intval($_GET['delete_profil']);
  mysqli_query($db, "DELETE FROM profil_data WHERE id=$id");
  header("Location: admin.php"); exit;
}

/* ==============================================================
    PENGUMUMAN
============================================================== */
if (isset($_POST['simpan'])) {
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $dibuat_oleh = $_POST['dibuat_oleh'];
  mysqli_query($db, "INSERT INTO pengumuman (judul, isi, tanggal, dibuat_oleh) VALUES ('$judul', '$isi', '$tanggal', '$dibuat_oleh')");
  header("Location: admin.php"); exit;
}

if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($db, "DELETE FROM pengumuman WHERE id='$id'");
  header("Location: admin.php"); exit;
}

if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $dibuat_oleh = $_POST['dibuat_oleh'];
  mysqli_query($db, "UPDATE pengumuman SET judul='$judul', isi='$isi', tanggal='$tanggal', dibuat_oleh='$dibuat_oleh' WHERE id='$id'");
  header("Location: admin.php"); exit;
}

$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $result = mysqli_query($db, "SELECT * FROM pengumuman WHERE id='$id'");
  $editData = mysqli_fetch_assoc($result);
}

/* ==============================================================
    DATA GURU
============================================================== */
$msg = "";
if (isset($_POST['submit'])) {
  $nama = mysqli_real_escape_string($db, $_POST['nama_guru']);
  $mapel = mysqli_real_escape_string($db, $_POST['mata_pelajaran']);
  if ($nama && $mapel) {
    $insert = mysqli_query($db, "INSERT INTO guru_data (nama_guru, mata_pelajaran) VALUES ('$nama', '$mapel')");
    $msg = $insert ? "Data guru berhasil ditambahkan." : "Terjadi kesalahan: " . mysqli_error($db);
  } else {
    $msg = "Semua field harus diisi!";
  }
}

$guruList = [];
$resultGuru = mysqli_query($db, "SELECT * FROM guru_data ORDER BY nama_guru ASC");
while ($row = mysqli_fetch_assoc($resultGuru)) {
  $guruList[] = $row;
}

/* ==============================================================
    AMBIL DATA
============================================================== */
$query     = mysqli_query($db, "SELECT * FROM pesan_user ORDER BY tanggal DESC");
$slideshow = mysqli_query($db, "SELECT * FROM slideshow ORDER BY id DESC");
$gallery   = mysqli_query($db, "SELECT * FROM gallery ORDER BY id DESC");
$result    = mysqli_query($db, "SELECT * FROM pengumuman ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Inter', system-ui, sans-serif; }
    .nav-link {
      display: flex; align-items: center; gap: 10px;
      padding: 9px 14px; border-radius: 8px; font-size: 13.5px;
      color: #64748b; transition: all .15s; margin: 1px 0; text-decoration: none;
    }
    .nav-link:hover { background: #f1f5f9; color: #1e293b; }
    .nav-link.active { background: #eff6ff; color: #2563eb; font-weight: 500; }
    .section-card {
      background: #fff; border: 1px solid #e2e8f0;
      border-radius: 12px; padding: 24px; margin-bottom: 20px;
    }
    .section-title { font-size: 15px; font-weight: 600; color: #1e293b; margin-bottom: 18px; }
    .form-label { font-size: 12px; font-weight: 500; color: #64748b; margin-bottom: 5px; display: block; }
    .form-input {
      width: 100%; padding: 8px 11px; border: 1px solid #e2e8f0;
      border-radius: 8px; font-size: 13.5px; color: #1e293b;
      background: #fff; outline: none; transition: border .15s;
    }
    .form-input:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px #eff6ff; }
    textarea.form-input { resize: vertical; min-height: 90px; }
    .btn { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; border: none; transition: all .15s; }
    .btn-primary { background: #2563eb; color: #fff; }
    .btn-primary:hover { background: #1d4ed8; }
    .btn-warning { background: #f59e0b; color: #fff; }
    .btn-warning:hover { background: #d97706; }
    .btn-danger { background: #ef4444; color: #fff; }
    .btn-danger:hover { background: #dc2626; }
    .btn-secondary { background: #f1f5f9; color: #475569; }
    .btn-secondary:hover { background: #e2e8f0; }
    .img-card { position: relative; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; aspect-ratio: 4/3; background: #f8fafc; }
    .img-card img { width: 100%; height: 100%; object-fit: cover; }
    .img-card .del-btn {
      position: absolute; top: 7px; right: 7px; background: rgba(239,68,68,.9);
      color: #fff; padding: 3px 9px; border-radius: 6px; font-size: 11px;
      opacity: 0; transition: opacity .15s; text-decoration: none;
    }
    .img-card:hover .del-btn { opacity: 1; }
    .data-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .data-table th { text-align: left; padding: 10px 14px; font-size: 12px; font-weight: 500; color: #64748b; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .data-table td { padding: 11px 14px; color: #1e293b; border-bottom: 1px solid #f1f5f9; }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover td { background: #fafafa; }
    .badge { display: inline-block; padding: 2px 9px; border-radius: 20px; font-size: 11px; font-weight: 500; }
    .badge-blue { background: #eff6ff; color: #2563eb; }
    .badge-green { background: #f0fdf4; color: #16a34a; }
    .stat-card { background: #f8fafc; border-radius: 10px; padding: 16px 18px; }
    .sidebar-section-label { font-size: 10.5px; font-weight: 600; color: #94a3b8; letter-spacing: .6px; text-transform: uppercase; padding: 14px 14px 4px; }
    .upload-zone {
      border: 1.5px dashed #cbd5e1; border-radius: 10px; padding: 20px;
      text-align: center; color: #94a3b8; font-size: 13px; cursor: pointer;
      transition: border-color .15s;
    }
    .upload-zone:hover { border-color: #93c5fd; color: #60a5fa; }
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
      <p class="text-xs text-slate-400 mt-0.5">Website Sekolah</p>
    </div>

    <nav class="flex-1 px-3 py-3">
      <p class="sidebar-section-label">Konten</p>
      <a href="#slideshow" class="nav-link active" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16"><rect x="1" y="2" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.3"/><path d="M6 6l4 2-4 2V6z" fill="currentColor"/></svg>
        Slideshow
      </a>
      <a href="#gallery" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16"><rect x="1" y="1" width="6.5" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.3"/><rect x="8.5" y="1" width="6.5" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.3"/><rect x="1" y="8.5" width="6.5" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.3"/><rect x="8.5" y="8.5" width="6.5" height="6.5" rx="1.5" stroke="currentColor" stroke-width="1.3"/></svg>
        Berita / Galeri
      </a>
      <a href="#jurusan" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16"><rect x="1" y="1" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.3"/><path d="M5 11v3M11 11v3M3 14h10" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
        Jurusan
      </a>
      <a href="#profil" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16"><circle cx="8" cy="5.5" r="3" stroke="currentColor" stroke-width="1.3"/><path d="M2 14c0-3.314 2.686-6 6-6s6 2.686 6 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
        Profil Sekolah
      </a>

      <p class="sidebar-section-label">Interaksi</p>
      <a href="#pesan" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16"><rect x="1" y="1" width="14" height="11" rx="2" stroke="currentColor" stroke-width="1.3"/><path d="M4 15l4-3 4 3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Pesan Masuk
      </a>
      <a href="#pengumuman" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16"><path d="M8 1v8M5 6l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/><rect x="2" y="12" width="12" height="3" rx="1" stroke="currentColor" stroke-width="1.3"/></svg>
        Pengumuman
      </a>
      <a href="#daftarGuru" class="nav-link" onclick="setActive(this)">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16"><circle cx="6" cy="5" r="2.5" stroke="currentColor" stroke-width="1.3"/><path d="M1 13c0-2.761 2.239-5 5-5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/><path d="M11 8v6M14 11h-6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
        Daftar Guru
      </a>
    </nav>

    <!-- Logout -->
    <div class="px-3 py-4 border-t border-slate-100">
      <a href="?logout=1" class="nav-link text-red-500 hover:bg-red-50 hover:text-red-600">
        <svg width="15" height="15" fill="none" viewBox="0 0 16 16"><path d="M10 8H2m0 0l3-3M2 8l3 3M9 4V3a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2h3a2 2 0 002-2v-1" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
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
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
      <?php
        $jml_slide = mysqli_num_rows(mysqli_query($db, "SELECT id FROM slideshow"));
        $jml_gallery = mysqli_num_rows(mysqli_query($db, "SELECT id FROM gallery"));
        $jml_pesan = mysqli_num_rows(mysqli_query($db, "SELECT id FROM pesan_user"));
        $jml_guru = mysqli_num_rows(mysqli_query($db, "SELECT id FROM guru_data"));
      ?>
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Slideshow</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_slide ?></p>
      </div>
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Berita / Galeri</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_gallery ?></p>
      </div>
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Pesan Masuk</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_pesan ?></p>
      </div>
      <div class="stat-card">
        <p class="text-xs text-slate-400 mb-1">Data Guru</p>
        <p class="text-2xl font-semibold text-slate-800"><?= $jml_guru ?></p>
      </div>
    </div>

    <!-- ===================== SLIDESHOW ===================== -->
    <div class="section-card" id="slideshow">
      <p class="section-title">Slideshow</p>
      <form method="POST" enctype="multipart/form-data">
        <div class="grid md:grid-cols-2 gap-5">
          <div>
            <label class="form-label">Upload gambar baru</label>
            <label class="upload-zone block">
              <input type="file" name="image" required class="hidden" id="ss-file" onchange="showFileName(this,'ss-name')">
              <div id="ss-name">
                <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5"/></svg>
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

    <!-- ===================== GALLERY / BERITA ===================== -->
    <div class="section-card" id="gallery">
      <p class="section-title">Berita / Galeri</p>
      <form method="POST" enctype="multipart/form-data">
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Judul berita</label>
            <input type="text" name="title" class="form-input" placeholder="Judul berita atau gambar">
          </div>
          <div>
            <label class="form-label">Deskripsi</label>
            <input type="text" name="description" class="form-input" placeholder="Deskripsi singkat">
          </div>
        </div>
        <label class="form-label">Gambar</label>
        <label class="upload-zone block mb-3">
          <input type="file" name="image" required class="hidden" onchange="showFileName(this,'gal-name')">
          <div id="gal-name">
            <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5"/></svg>
            Klik untuk pilih file
          </div>
        </label>
        <button type="submit" name="upload_gallery" class="btn btn-primary">Upload Berita</button>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Gambar Berita</p>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <?php while ($row = mysqli_fetch_assoc($gallery)): ?>
          <div class="img-card" style="aspect-ratio:unset">
            <img src="../aset/gallery/<?= htmlspecialchars($row['filename']) ?>" class="w-full h-36 object-cover" alt="">
            <a href="?delete_gallery=<?= $row['id'] ?>" class="del-btn" onclick="return confirm('Hapus gambar ini?')">Hapus</a>
            <div class="p-2">
              <p class="text-xs font-semibold text-slate-700 truncate"><?= htmlspecialchars($row['title']) ?></p>
              <p class="text-xs text-slate-400 truncate"><?= htmlspecialchars($row['description']) ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- ===================== JURUSAN ===================== -->
    <div class="section-card" id="jurusan">
      <p class="section-title">Data Jurusan</p>
      <form method="POST" enctype="multipart/form-data">
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Nama jurusan</label>
            <input type="text" name="nama_jurusan" class="form-input" placeholder="Contoh: Teknik Komputer Jaringan" required>
          </div>
          <div>
            <label class="form-label">Kode jurusan</label>
            <input type="text" name="kode_jurusan" class="form-input" placeholder="Contoh: TKJ, RPL, MM" required>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label">Deskripsi jurusan</label>
          <textarea name="deskripsi" class="form-input" placeholder="Deskripsi singkat tentang jurusan ini..." required></textarea>
        </div>
        <label class="form-label">Gambar jurusan</label>
        <label class="upload-zone block mb-3">
          <input type="file" name="gambar" required class="hidden" onchange="showFileName(this,'jrs-name')">
          <div id="jrs-name">
            <svg class="mx-auto mb-1" width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M12 16V8m0 0l-3 3m3-3l3 3" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><rect x="3" y="3" width="18" height="18" rx="4" stroke="#94a3b8" stroke-width="1.5"/></svg>
            Klik untuk pilih file
          </div>
        </label>
        <button type="submit" name="upload_jurusan" class="btn btn-primary">Simpan Jurusan</button>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Jurusan</p>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <?php
          $jurusan = mysqli_query($db, "SELECT * FROM jurusan_data ORDER BY id DESC");
          while ($row = mysqli_fetch_assoc($jurusan)): ?>
          <div class="img-card" style="aspect-ratio:unset">
            <img src="../aset/jurusan/<?= htmlspecialchars($row['gambar']) ?>" class="w-full h-36 object-cover" alt="">
            <a href="?delete_jurusan=<?= $row['id'] ?>" class="del-btn" onclick="return confirm('Hapus jurusan ini?')">Hapus</a>
            <div class="p-2">
              <p class="text-xs font-semibold text-slate-700"><?= htmlspecialchars($row['nama_jurusan']) ?></p>
              <p class="text-xs text-slate-400"><?= htmlspecialchars($row['kode_jurusan']) ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- ===================== PROFIL SEKOLAH ===================== -->
    <div class="section-card" id="profil">
      <p class="section-title">Profil Sekolah</p>
      <form method="POST">
        <div class="mb-4">
          <label class="form-label">Judul profil</label>
          <input type="text" name="nama_profil" class="form-input" placeholder="Contoh: Sejarah Sekolah, Visi & Misi" required>
        </div>
        <div class="mb-4">
          <label class="form-label">Isi halaman</label>
          <textarea name="isi_halaman" class="form-input" style="min-height:120px" required></textarea>
        </div>
        <button type="submit" name="upload_profil" class="btn btn-primary">Simpan Profil</button>
      </form>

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

    <!-- ===================== PESAN ===================== -->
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
            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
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

    <!-- ===================== PENGUMUMAN ===================== -->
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
            <a href="admin.php" class="btn btn-secondary">Batal</a>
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
                    <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning" style="padding:5px 10px;font-size:12px">Edit</a>
                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus pengumuman ini?')" class="btn btn-danger" style="padding:5px 10px;font-size:12px">Hapus</a>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ===================== DAFTAR GURU ===================== -->
    <div class="section-card" id="daftarGuru">
      <p class="section-title">Data Guru</p>

      <?php if ($msg): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm mb-4">
          <?= $msg ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div class="grid md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="form-label">Nama guru</label>
            <input type="text" name="nama_guru" class="form-input" placeholder="Nama lengkap guru" required>
          </div>
          <div>
            <label class="form-label">Mata pelajaran</label>
            <input type="text" name="mata_pelajaran" class="form-input" placeholder="Contoh: Matematika, Bahasa Indonesia" required>
          </div>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Tambah Guru</button>
      </form>

      <hr class="my-5 border-slate-100">
      <p class="text-sm font-medium text-slate-600 mb-3">Daftar Guru (<?= count($guruList) ?> orang)</p>
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th style="width:40px">No</th>
              <th>Nama Guru</th>
              <th>Mata Pelajaran</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($guruList as $i => $guru): ?>
              <tr>
                <td class="text-slate-400 text-center"><?= $i + 1 ?></td>
                <td class="font-medium"><?= htmlspecialchars($guru['nama_guru']) ?></td>
                <td><span class="badge badge-blue"><?= htmlspecialchars($guru['mata_pelajaran']) ?></span></td>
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