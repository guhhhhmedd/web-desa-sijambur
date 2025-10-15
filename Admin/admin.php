<?php
session_start();
include '../service/koneksi.php';

// ==== CEK LOGIN (sementara auto login) ====
if (!isset($_SESSION['admin_logged_in'])) {
  $_SESSION['admin_logged_in'] = true;
}

// ==== LOGOUT ====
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

  if (!is_dir($target_dir))
    mkdir($target_dir, 0777, true);

  if (move_uploaded_file($file['tmp_name'], $target)) {
    mysqli_query($db, "INSERT INTO slideshow (file_path) VALUES ('$filename')");
  }
  header("Location: admin.php");
  exit;
}

if (isset($_GET['delete_slideshow'])) {
  $id = intval($_GET['delete_slideshow']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM slideshow WHERE id=$id"));
  $file_path = "../aset/upload/" . $row['file_path'];
  if (file_exists($file_path))
    unlink($file_path);
  mysqli_query($db, "DELETE FROM slideshow WHERE id=$id");
  header("Location: admin.php");
  exit;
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

  if (!is_dir($target_dir))
    mkdir($target_dir, 0777, true);

  if (move_uploaded_file($file['tmp_name'], $target)) {
    $stmt = $db->prepare("INSERT INTO gallery (filename, title, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $filename, $title, $description);
    $stmt->execute();
  }
  header("Location: admin.php");
  exit;
}

if (isset($_GET['delete_gallery'])) {
  $id = intval($_GET['delete_gallery']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM gallery WHERE id=$id"));
  $file_path = "../aset/gallery/" . $row['filename'];
  if (file_exists($file_path))
    unlink($file_path);
  mysqli_query($db, "DELETE FROM gallery WHERE id=$id");
  header("Location: admin.php");
  exit;
}

/* ==============================================================
    KONTEN JURUSAN (BARU DITAMBAHKAN)
============================================================== */
// ==== UPLOAD DATA JURUSAN ====
if (isset($_POST['upload_jurusan'])) {
  $nama = $_POST['nama_jurusan'];
  $kode = $_POST['kode_jurusan'];
  $deskripsi = $_POST['deskripsi'];
  $file = $_FILES['gambar'];
  $filename = time() . '_' . $file['name'];
  $target_dir = "../aset/jurusan/";
  $target = $target_dir . $filename;

  if (!is_dir($target_dir))
    mkdir($target_dir, 0777, true);

  if (move_uploaded_file($file['tmp_name'], $target)) {
    $stmt = $db->prepare("INSERT INTO jurusan_data (nama_jurusan, kode_jurusan, gambar, deskripsi) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $kode, $filename, $deskripsi);
    $stmt->execute();
  }
  header("Location: admin.php");
  exit;
}

// ==== HAPUS DATA JURUSAN ====
if (isset($_GET['delete_jurusan'])) {
  $id = intval($_GET['delete_jurusan']);
  $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM jurusan_data WHERE id=$id"));
  $file_path = "../aset/jurusan/" . $row['gambar'];
  if (file_exists($file_path))
    unlink($file_path);
  mysqli_query($db, "DELETE FROM jurusan_data WHERE id=$id");
  header("Location: admin.php");
  exit;
}

// ==============================================================
// ini pesan
// ==============================================================
$query = mysqli_query($db, "SELECT * FROM pesan_user ORDER BY tanggal DESC");

/* ==============================================================
    PROFIL SEKOLAH
============================================================== */
// ==== UPLOAD PROFIL SEKOLAH ====
if (isset($_POST['upload_profil'])) {
  $nama_profil = $_POST['nama_profil'];
  $slug = strtolower(str_replace(' ', '-', trim($nama_profil))); // otomatis bikin slug dari nama profil
  $isi_halaman = $_POST['isi_halaman'];

  // cek apakah profil dengan slug sama sudah ada (biar bisa update)
  $cek = mysqli_query($db, "SELECT * FROM profil_data WHERE slug='$slug'");
  if (mysqli_num_rows($cek) > 0) {
    // update isi profil
    $stmt = $db->prepare("UPDATE profil_data SET isi_halaman=? WHERE slug=?");
    $stmt->bind_param("ss", $isi_halaman, $slug);
  } else {
    // tambah baru
    $stmt = $db->prepare("INSERT INTO profil_data (nama_profil, slug, isi_halaman) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama_profil, $slug, $isi_halaman);
  }

  $stmt->execute();
  header("Location: admin.php");
  exit;
}

// ==== HAPUS PROFIL SEKOLAH ====
if (isset($_GET['delete_profil'])) {
  $id = intval($_GET['delete_profil']);
  mysqli_query($db, "DELETE FROM profil_data WHERE id=$id");
  header("Location: admin.php");
  exit;
}

// ==============================================================
// ini pengumuman
// ==============================================================
if (isset($_POST['simpan'])) {
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $dibuat_oleh = $_POST['dibuat_oleh'];

  mysqli_query($db, "INSERT INTO pengumuman (judul, isi, tanggal, dibuat_oleh) 
                     VALUES ('$judul', '$isi', '$tanggal', '$dibuat_oleh')");
  header("Location: admin.php");
  exit;
}

// --- HAPUS DATA ---
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($db, "DELETE FROM pengumuman WHERE id='$id'");
  header("Location: admin.php");
  exit;
}

// --- EDIT DATA (UPDATE) ---
if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $dibuat_oleh = $_POST['dibuat_oleh'];

  mysqli_query($db, "UPDATE pengumuman SET 
                      judul='$judul', 
                      isi='$isi', 
                      tanggal='$tanggal',
                      dibuat_oleh='$dibuat_oleh'
                    WHERE id='$id'");
  header("Location: admin.php");
  exit;
}

// --- AMBIL DATA UNTUK DIEDIT ---
$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $result = mysqli_query($db, "SELECT * FROM pengumuman WHERE id='$id'");
  $editData = mysqli_fetch_assoc($result);
}

// =============================================================
//  data guru
// =============================================================

// Proses simpan data
$msg = "";
if (isset($_POST['submit'])) {
  $nama = mysqli_real_escape_string($db, $_POST['nama_guru']);
  $mapel = mysqli_real_escape_string($db, $_POST['mata_pelajaran']);

  if ($nama && $mapel) {
    $insert = mysqli_query($db, "INSERT INTO guru_data (nama_guru, mata_pelajaran) VALUES ('$nama', '$mapel')");
    if ($insert) {
      $msg = "Data guru berhasil ditambahkan.";
    } else {
      $msg = "Terjadi kesalahan: " . mysqli_error($db);
    }
  } else {
    $msg = "Semua field harus diisi!";
  }
}

// Ambil data guru untuk ditampilkan
$guruList = [];
$resultGuru = mysqli_query($db, "SELECT * FROM guru_data ORDER BY nama_guru ASC");
while ($row = mysqli_fetch_assoc($resultGuru)) {
  $guruList[] = $row;
}


/* ==============================================================
    AMBIL DATA
============================================================== */
$slideshow = mysqli_query($db, "SELECT * FROM slideshow ORDER BY id DESC");
$gallery = mysqli_query($db, "SELECT * FROM gallery ORDER BY id DESC");
$jurusan = mysqli_query($db, "SELECT * FROM konten_jurusan ORDER BY id DESC");
$result = mysqli_query($db, "SELECT * FROM pengumuman ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-300 min-h-screen flex flex-col md:flex-row">
  <!-- Tombol Toggle Sidebar (muncul hanya di mobile) -->
  <button id="menu-btn" class="md:hidden fixed top-4 left-4 z-50 bg-sky-500 text-white px-3 py-2 rounded-lg shadow">
    ☰ Menu
  </button>

  <!-- SIDEBAR -->
  <aside id="sidebar" class="fixed inset-0 md:inset-auto md:fixed md:top-0 md:left-0 md:h-screen w-64 bg-sky-500 
  text-white flex flex-col transform -translate-x-full md:translate-x-0 transition-transform 
  duration-300 z-40 overflow-y-auto">
    <div class="text-xl mt-8 px-4 py-4 font-bold border-b border-white/30 sticky top-0 bg-sky-500">
      Dashboard Admin
    </div>
    <nav class="space-y-2 p-2">
      <a href="#slideshow" class="block py-2 px-4 hover:bg-blue-500 rounded">Slideshow</a>
      <a href="#gallery" class="block py-2 px-4 hover:bg-blue-500 rounded">Berita</a>
      <a href="#jurusan" class="block py-2 px-4 hover:bg-blue-500 rounded">Jurusan</a>
      <a href="#profil" class="block py-2 px-4 hover:bg-blue-500 rounded">Profil Sekolah</a>
      <a href="#pesan" class="block py-2 px-4 hover:bg-blue-500 rounded">Pesan</a>
      <a href="#pengumuman" class="block py-2 px-4 hover:bg-blue-500 rounded">Pengumuman</a>
      <a href="#daftarGuru" class="block py-2 px-4 hover:bg-blue-500 rounded">Daftar Guru</a>
      <a href="?logout=1" class="block py-2 px-4 mt-4 bg-black hover:bg-gray-700 rounded text-center">Logout</a>
    </nav>
  </aside>



  <!-- KONTEN UTAMA -->
  <main class="flex-1 p-6 mt-14 md:mt-0 md:ml-64">


    <!-- SLIDESHOW -->
    <section id="slideshow" class="mb-8 bg-white p-6 rounded shadow">
      <h2 class="text-xl font-semibold mb-4">Upload Gambar Slideshow</h2>
      <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
        <input type="file" name="image" class="border p-2 rounded" required>
        <button type="submit" name="upload_slideshow"
          class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Upload</button>
      </form>

      <h3 class="text-lg font-semibold mt-6 mb-3">Daftar Slideshow</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php while ($row = mysqli_fetch_assoc($slideshow)): ?>
          <div class="relative group">
            <img src="../aset/upload/<?= htmlspecialchars($row['file_path']) ?>"
              class="w-full h-40 object-cover rounded shadow">
            <a href="?delete_slideshow=<?= $row['id'] ?>" onclick="return confirm('Hapus gambar ini?')"
              class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-sm opacity-0 group-hover:opacity-100 transition">Hapus</a>
          </div>
        <?php endwhile; ?>
      </div>
    </section>

    <!-- GALLERY -->
    <section id="gallery" class="mb-8 bg-white p-6 rounded shadow">
      <h2 class="text-xl font-semibold mb-4">Upload Gambar Berita</h2>
      <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-3 mb-6">
        <input type="text" name="title" placeholder="Judul Gambar" class="border p-2 rounded">
        <textarea name="description" placeholder="Deskripsi" class="border p-2 rounded"></textarea>
        <input type="file" name="image" required class="border p-2 rounded">
        <button type="submit" name="upload_gallery"
          class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Upload</button>
      </form>

      <h3 class="text-lg font-semibold mb-3">Daftar Gambar Berita</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php while ($row = mysqli_fetch_assoc($gallery)): ?>
          <div class="relative group">
            <img src="../aset/gallery/<?= htmlspecialchars($row['filename']) ?>"
              class="w-full h-40 object-cover rounded shadow">
            <a href="?delete_gallery=<?= $row['id'] ?>" onclick="return confirm('Hapus gambar ini?')"
              class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-sm opacity-0 group-hover:opacity-100 transition">Hapus</a>
            <div class="p-2">
              <h4 class="font-semibold text-sm"><?= htmlspecialchars($row['title']) ?></h4>
              <p class="text-gray-600 text-xs"><?= htmlspecialchars($row['description']) ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </section>

    <!-- FORM UPLOAD DATA JURUSAN -->
    <section id="jurusan" class="bg-white p-6 rounded shadow mt-8">
      <h2 class="text-xl font-semibold mb-4">Tambah Data Jurusan</h2>
      <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-3 mb-6">
        <input type="text" name="nama_jurusan" placeholder="Nama Jurusan" class="border p-2 rounded" required>
        <input type="text" name="kode_jurusan" placeholder="Kode Jurusan (misal: TKJ, RPL, dll)"
          class="border p-2 rounded" required>
        <textarea name="deskripsi" placeholder="Deskripsi Jurusan" class="border p-2 rounded" required></textarea>
        <input type="file" name="gambar" required class="border p-2 rounded">
        <button type="submit" name="upload_jurusan"
          class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Upload</button>
      </form>

      <h3 class="text-lg font-semibold mb-3">Daftar Jurusan</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php
        $jurusan = mysqli_query($db, "SELECT * FROM jurusan_data ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($jurusan)): ?>
          <div class="relative group bg-gray-50 rounded shadow overflow-hidden">
            <img src="../aset/jurusan/<?= htmlspecialchars($row['gambar']) ?>" class="w-full h-40 object-cover">
            <div class="p-2">
              <h4 class="font-semibold text-sm"><?= htmlspecialchars($row['nama_jurusan']) ?></h4>
              <p class="text-gray-600 text-xs"><?= htmlspecialchars($row['kode_jurusan']) ?></p>
            </div>
            <a href="?delete_jurusan=<?= $row['id'] ?>" onclick="return confirm('Hapus jurusan ini?')"
              class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-sm opacity-0 group-hover:opacity-100 transition">
              Hapus
            </a>
          </div>
        <?php endwhile; ?>
      </div>
    </section>


    <!-- PROFIL SEKOLAH -->
    <section id="profil" class="bg-white p-6 rounded shadow mt-8">
      <h2 class="text-xl font-semibold mb-4">Kelola Profil Sekolah</h2>
      <form method="POST" class="flex flex-col gap-3 mb-6">
        <input type="text" name="nama_profil" placeholder="Judul Profil (misal: Sejarah Sekolah, Visi & Misi)"
          class="border p-2 rounded" required>
        <textarea name="isi_halaman" placeholder="Isi Halaman" class="border p-2 rounded h-40" required></textarea>
        <button type="submit" name="upload_profil"
          class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Simpan</button>
      </form>

      <h3 class="text-lg font-semibold mb-3">Daftar Profil Sekolah</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php
        $profil = mysqli_query($db, "SELECT * FROM profil_data ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($profil)): ?>
          <div class="relative group bg-gray-50 rounded shadow p-3">
            <h4 class="font-semibold text-sm mb-1"><?= htmlspecialchars($row['nama_profil']) ?></h4>
            <p class="text-gray-600 text-xs mb-3"><?= substr(strip_tags($row['isi_halaman']), 0, 100) ?>...</p>
            <div class="flex justify-between">
              <a href="../page/profilUrl.php?slug=<?= $row['slug'] ?>" target="_blank"
                class="text-blue-500 text-xs hover:underline">Lihat</a>
              <a href="?delete_profil=<?= $row['id'] ?>" onclick="return confirm('Hapus profil ini?')"
                class="text-red-500 text-xs hover:underline">Hapus</a>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </section>

    <div id="pesan" class="mt-10 p-5 bg-white rounded-lg shadow">
      <h2 class="text-xl font-bold mb-4 text-gray-800">📩 Pesan dari Pengunjung</h2>

      <table class="min-w-full border border-gray-300 text-sm">
        <thead class="bg-gray-200">
          <tr>
            <th class="py-2 px-4 border">No</th>
            <th class="py-2 px-4 border">Nama</th>
            <th class="py-2 px-4 border">Email</th>
            <th class="py-2 px-4 border">Pesan</th>
            <th class="py-2 px-4 border">Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($query)) { ?>
            <tr class="hover:bg-gray-50">
              <td class="py-2 px-4 border text-center"><?= $no++; ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['nama']); ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['email']); ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['pesan']); ?></td>
              <td class="py-2 px-4 border text-center"><?= $row['tanggal']; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>


    <section id="pengumuman" class="bg-white p-6 rounded shadow mt-8">
      <div class="max-w-5xl mx-auto bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4 text-center text-blue-800">Manajemen Pengumuman</h1>

        <!-- Form Tambah / Edit -->
        <form method="POST" class="space-y-3 mb-6">
          <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
          <?php endif; ?>

          <input type="text" name="judul" placeholder="Judul Pengumuman" value="<?= $editData['judul'] ?? '' ?>"
            required class="border p-2 w-full rounded">

          <textarea name="isi" placeholder="Isi Pengumuman" required
            class="border p-2 w-full rounded"><?= $editData['isi'] ?? '' ?></textarea>

          <input type="date" name="tanggal" value="<?= $editData['tanggal'] ?? '' ?>" required
            class="border p-2 w-full rounded">

          <input type="text" name="dibuat_oleh" placeholder="Dibuat oleh" value="<?= $editData['dibuat_oleh'] ?? '' ?>"
            required class="border p-2 w-full rounded">

          <div class="flex gap-3">
            <?php if ($editData): ?>
              <button type="submit" name="update" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                Update Pengumuman
              </button>
              <a href="pengumuman.php" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                Batal
              </a>
            <?php else: ?>
              <button type="submit" name="simpan" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">
                Simpan
              </button>
            <?php endif; ?>
          </div>
        </form>

        <!-- Tabel Pengumuman -->
        <div class="overflow-x-auto">
          <table class="w-full border text-sm text-left">
            <thead class="bg-blue-800 text-white">
              <tr>
                <th class="p-3 border">Judul</th>
                <th class="p-3 border">Isi</th>
                <th class="p-3 border">Tanggal</th>
                <th class="p-3 border">Dibuat oleh</th>
                <th class="p-3 border text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr class="border hover:bg-gray-50">
                  <td class="p-2 border"><?= htmlspecialchars($row['judul']) ?></td>
                  <td class="p-2 border"><?= nl2br(htmlspecialchars($row['isi'])) ?></td>
                  <td class="p-2 border"><?= htmlspecialchars($row['tanggal']) ?></td>
                  <td class="p-2 border"><?= htmlspecialchars($row['dibuat_oleh']) ?></td>
                  <td class="p-2 border text-center">
                    <a href="?edit=<?= $row['id'] ?>"
                      class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</a>
                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus pengumuman ini?')"
                      class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Hapus</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section id="daftarGuru">

      <h1 class="text-2xl font-bold mb-4">Kelola Data Guru</h1>

      <?php if ($msg): ?>
        <div class="bg-green-200 text-green-800 p-3 rounded mb-4"><?= $msg ?></div>
      <?php endif; ?>

      <!-- Form input guru -->
      <form method="POST" class="mb-6 bg-white p-4 rounded shadow space-y-4">
        <div>
          <label class="block font-semibold mb-1">Nama Guru</label>
          <input type="text" name="nama_guru" class="w-full border rounded p-2" required>
        </div>
        <div>
          <label class="block font-semibold mb-1">Mata Pelajaran</label>
          <input type="text" name="mata_pelajaran" class="w-full border rounded p-2" required>
        </div>
        <button type="submit" name="submit"
          class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Simpan</button>
      </form>

      <!-- Tabel data guru -->
      <table class="w-full bg-white rounded shadow overflow-hidden">
        <thead class="bg-blue-800 text-white">
          <tr>
            <th class="p-3 text-left">Nama Guru</th>
            <th class="p-3 text-left">Mata Pelajaran</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($guruList as $guru): ?>
            <tr class="border-b">
              <td class="p-3"><?= htmlspecialchars($guru['nama_guru']) ?></td>
              <td class="p-3"><?= htmlspecialchars($guru['mata_pelajaran']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>




  </main>

</body>
<script>
  const btn = document.getElementById('menu-btn');
  const sidebar = document.getElementById('sidebar');

  btn.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
  });
</script>


</html>