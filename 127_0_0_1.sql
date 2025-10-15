-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Okt 2025 pada 15.27
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kelompok_4`
--
CREATE DATABASE IF NOT EXISTS `kelompok_4` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `kelompok_4`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelompok_4`
--

CREATE TABLE `kelompok_4` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kelompok_4`
--

INSERT INTO `kelompok_4` (`id`, `email`, `username`, `alamat`, `password`, `role`) VALUES
(1, 'admin123@gmail.com', 'admin', 'medan', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'admin'),
(2, 'supriono@gmail.com', 'teguhajalah', 'tembong', 'a11dd6e9b2887debb617ddbdb8e89becabc69c1cc98bdcff1a708b9a15d537b5', 'user'),
(3, 'jalu@gmail.com', 'alul', 'tualang', '8381f4db49d721f07d48c3a5caced41b522a914ebb3a2668f6efff2270e1f1cc', 'user'),
(4, 'hhahaha@gmail.com', 'apalah', 'medan', '0a1d4156cf574caf8439d0ec921c8cf32abc0c228999dc8e0dccaf1c3e866fb8', 'user');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga` int(55) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `deskripsi`, `gambar`, `kategori`, `created_at`) VALUES
(1, 'ini cuma ss roblox', 2147483647, 'ini cuma ss roblox tes tes', 'Screenshot 2025-09-02 120225.png', 'barang gak ada cuma foto', '2025-09-05 07:39:03'),
(2, 'ini cuma ss xampp', 2147483647, 'tadinya mau iseng aja', 'Screenshot 2025-08-21 210847.png', 'entah nilai aja sendiri', '2025-09-05 07:41:27'),
(3, 'etefefefefef', 2147483647, 'dedededede', 'Screenshot 2025-08-31 123535.png', 'adsdas', '2025-09-05 07:43:24'),
(4, 'next', 2147483647, 'lelelelelelle', 'Screenshot 2025-08-26 182944.png', 'lalallalalala', '2025-09-05 07:43:58');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kelompok_4`
--
ALTER TABLE `kelompok_4`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kelompok_4`
--
ALTER TABLE `kelompok_4`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- Database: `mpti`
--
CREATE DATABASE IF NOT EXISTS `mpti` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mpti`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp(),
  `uploaded_by` int(11) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gallery`
--

INSERT INTO `gallery` (`id`, `filename`, `title`, `description`, `uploaded_at`, `uploaded_by`, `status`) VALUES
(1, '1759507713_aset10.jpg', 'kegiatan hari pahlawan ', 'para guru dan murid berkumpul di lapangan yang telah disediakan', '2025-10-03 23:08:33', NULL, 1),
(2, '1759508086_aset11.jpg', 'tes ni', 'tes ya', '2025-10-03 23:14:46', NULL, 1),
(3, '1759636062_aset14.jpg', 'jalan jalan', 'ini lgi jalan ajalandasn fnewifnainin ifnewfnon fniewpjipj enfpejfpanskn eifpqnapskdnef nfiewpfnpaksnicefpanpasniefap aknfaopfnkancwebfask fnbkytisknfbala;scnncbvwowpfs nweifpncknvopewvnsda.foqepfna,nksdvniewqpskafn,dsmnfewjfeqle,a, feinasnckhepw;anejbfeuwlams enfpl\'e dnoedkadnei kqio qnwdkqow dqw wqd qwhdios acn eif a;aas', '2025-10-05 10:47:42', NULL, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru_data`
--

CREATE TABLE `guru_data` (
  `id` int(11) NOT NULL,
  `nama_guru` varchar(255) NOT NULL,
  `mata_pelajaran` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `guru_data`
--

INSERT INTO `guru_data` (`id`, `nama_guru`, `mata_pelajaran`) VALUES
(1, 'heni', 'rpl'),
(2, 'heri', 'olahraga'),
(3, 'heni', 'tik');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurusan_data`
--

CREATE TABLE `jurusan_data` (
  `id` int(11) NOT NULL,
  `nama_jurusan` varchar(100) NOT NULL,
  `kode_jurusan` varchar(50) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurusan_data`
--

INSERT INTO `jurusan_data` (`id`, `nama_jurusan`, `kode_jurusan`, `gambar`, `deskripsi`) VALUES
(5, 'Teknik Instalasi Tenaga Listrik', 'TITL', '1760258277_Screenshot 2025-10-12 153734.png', 'Selamat datang dan Selamat belajar di jurusan Teknik Instalasi Tenaga Listrik, di Jurusan ini memiliki  fasilitas yang sangat baik, dalam menjadikan  SMK unggul membentuk SDM bermutu. Selain itu Teknik Instalasi Tenaga Listrik  memiliki guru â€“ guru yang kompeten di setiap  kompetensi yang di berikan.\r\nListrik sangat berperan penting dalam kehidupan kita. Energi  listrik sangat membantu kita dalam menyelesaikan kegiatan sehari-hari.\r\n\r\nJurusan Teknik Instalasi Tenaga Listrik mendidik peserta didik dengan keahlian dan ketrampilan dalam Perencanaan  dan Pemasangan Instalasi Penerangan dan Tenaga serta Pemasangan dan pengoperasian  motor listrik dengan kendali Elektromekanik, Elektronik dan PLC (Programable Logic Controller),  Merawat dan memperbaiki Alat Rumah Tangga Listrik dan Teknik  Pendingin, serta menggulung ulang motor  listrik, agar  lulusannya dapat  bekerja, baik secara mandiri maupun di Dunia Industri sebagai  tenaga  kerja  tingkat  Menengah.\r\n'),
(6, 'Teknik Otomasi Industri', 'TOI', '1760258622_Screenshot 2025-10-12 154053.png', 'Teknik Otomasi Industri (TOI) adalah suatu jurusan teknik yang menerapkan sistem pengajaran yang mengarah ke bidang perakitan sistem-sistem di dunia industri yang berbasis otomatis/automatic. Kompetensi ini berdasarkan SK Dirjen 2018 ditempuh dalam 4 tahun masa belajar dan termasuk dalam rumpun bidang keahlian Teknik Ketenagalistrikan. Sebagai kompetensi keahlian yang Pertama di SMKN 13 Medan, Serta Sumatera Utara kompetensi ini cukup banyak diminati siswa. Hal tersebut seiring dengan pangsa pasar pekerjaan yang bisa dimiliki oleh siswa dari TOI yakni operator, teknisi, dan sebagainya. Dari jurusan ini diharapkan lulusannya dapat merakit, memperbaiki, dan merawat mesin-mesin di industri yang sesuai dengan kebutuhan, adapun beberapa kompetensi yang diajarkan di bidang otomasi industri'),
(7, 'Teknik Pengelasan', 'TP', '1760259224_las.png', 'Jurusan Pengelasan merupakan salah satu kompetensi keahlian di bidang teknik yang mempelajari tentang teknologi penyambungan logam menggunakan berbagai metode, seperti las listrik, las gas, MIG, TIG, dan las otomatis.\r\nSiswa jurusan ini dibekali keterampilan membaca gambar teknik, memahami sifat logam, serta menguasai teknik pengelasan dan pemotongan logam dengan aman dan tepat.\r\nSelain keterampilan praktik, siswa juga dilatih untuk memahami standar keselamatan kerja (K3), pengujian hasil las, serta pemeliharaan peralatan las agar hasil kerja memenuhi standar industri.\r\nLulusan jurusan Pengelasan memiliki peluang kerja yang luas di berbagai sektor industri seperti perkapalan, konstruksi, manufaktur, pertambangan, migas, hingga otomotif. Dengan kemampuan teknis dan kedisiplinan tinggi, lulusan jurusan ini siap bersaing di dunia kerja maupun menjadi teknisi profesional dan wirausaha di bidang fabrikasi logam.\r\n'),
(8, 'Desain Grafika', 'DG', '1760259446_dg.webp', 'Jurusan Desain Grafika merupakan bidang keahlian yang berfokus pada perancangan dan produksi karya visual untuk media cetak maupun digital. Siswa jurusan ini mempelajari bagaimana menggabungkan elemen gambar, teks, warna, dan layout agar mampu menyampaikan pesan secara efektif dan menarik.\r\nDalam pembelajaran, siswa dibekali keterampilan menggunakan berbagai perangkat lunak desain seperti Adobe Photoshop, Illustrator, CorelDRAW, dan software grafis lainnya, serta memahami konsep estetika, tipografi, fotografi, dan ilustrasi digital.\r\nSelain itu, siswa juga mempelajari proses pra-cetak, pencetakan, hingga finishing produk grafis seperti brosur, poster, kemasan, dan media promosi lainnya.\r\nMelalui praktik langsung dan proyek kreatif, mereka dilatih untuk berpikir kritis, kreatif, dan komunikatif.\r\nLulusan jurusan Desain Grafika memiliki peluang karier yang luas, baik di industri periklanan, penerbitan, percetakan, media massa, hingga desain digital dan animasi.\r\nDengan keterampilan yang dimiliki, lulusan juga berpotensi menjadi freelancer atau wirausahawan kreatif di bidang desain visual dan multimedia.\r\n\r\n'),
(9, 'Teknik Komputer Jaringan', 'TKJ', '1760259613_tkj.webp', 'Jurusan Teknik Komputer dan Jaringan (TKJ) adalah bidang keahlian yang mempelajari cara merancang, membangun, mengoperasikan, serta memelihara jaringan komputer dan sistem komunikasi data. Siswa jurusan ini dibekali kemampuan instalasi jaringan LAN, MAN, dan WAN, konfigurasi perangkat jaringan seperti router, switch, dan server, serta pengelolaan keamanan jaringan dan sistem operasi. Selain itu, siswa juga mempelajari perakitan dan perawatan komputer, instalasi software dan sistem operasi berbasis Windows maupun Linux, serta pemanfaatan internet untuk kebutuhan administrasi, bisnis, dan komunikasi digital. Melalui praktik langsung di laboratorium dan proyek jaringan, siswa TKJ dilatih menjadi pribadi yang teliti, logis, serta mampu bekerja sama dalam tim teknis. Lulusan jurusan TKJ memiliki peluang karier yang luas di bidang teknologi informasi, telekomunikasi, perkantoran, hingga startup digital. Mereka dapat berprofesi sebagai teknisi jaringan, administrator server, teknisi komputer, IT support, atau bahkan menjadi wirausahawan di bidang jasa komputer dan jaringan.\r\n\r\n'),
(10, 'Bisnis Daring dan Pemasaran', 'BDP', '1760259827_bdp.webp', 'Jurusan Bisnis Daring dan Pemasaran (BDP) adalah kompetensi keahlian yang mempelajari cara merancang, mengelola, dan memasarkan produk atau jasa secara konvensional maupun digital. Siswa jurusan ini dibekali kemampuan dalam strategi pemasaran, komunikasi bisnis, pelayanan pelanggan, kewirausahaan, serta pengelolaan toko online dan media promosi digital. Di era teknologi saat ini, siswa BDP juga mempelajari digital marketing, e-commerce, content creation, serta analisis pasar online menggunakan berbagai platform seperti marketplace, media sosial, dan website bisnis. Selain itu, siswa dilatih untuk menguasai desain promosi visual, fotografi produk, dan pembuatan konten iklan yang menarik agar dapat bersaing di dunia usaha modern. Lulusan jurusan BDP memiliki peluang karier yang luas di bidang perdagangan, periklanan, digital marketing, dan kewirausahaan.\r\nMereka dapat berprofesi sebagai staf marketing, admin online shop, sales representative, content creator, digital marketer, atau membangun bisnis daring sendiri secara mandiri dan kreatif.\r\n\r\n'),
(11, 'Akuntansi dan Keuangan Lembaga', 'AKL', '1760260059_ak.webp', 'Jurusan Akuntansi dan Keuangan Lembaga (AKL) merupakan bidang keahlian yang mempelajari cara mengelola keuangan, melakukan pencatatan transaksi, menyusun laporan keuangan, serta memahami sistem akuntansi di berbagai jenis lembaga.\r\nSiswa dibekali kemampuan dalam menghitung, menganalisis, dan melaporkan kondisi keuangan perusahaan atau instansi dengan teliti dan sesuai standar akuntansi yang berlaku. Selain akuntansi manual, siswa juga diajarkan menggunakan perangkat lunak akuntansi modern seperti MYOB, Accurate, dan software keuangan lainnya, serta memahami perpajakan, administrasi perbankan, dan audit keuangan.\r\nMereka juga dilatih untuk memiliki ketelitian, tanggung jawab, integritas, dan etika profesional dalam mengelola data keuangan. Lulusan jurusan AKL memiliki peluang karier yang luas di bidang perkantoran, perbankan, lembaga keuangan, dan perusahaan swasta maupun negeri. Mereka dapat berprofesi sebagai staf administrasi, akuntan junior, kasir, teller bank, auditor, analis keuangan, atau bahkan mendirikan jasa pembukuan dan konsultasi keuangan secara mandiri.\r\n\r\n');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konten_jurusan`
--

CREATE TABLE `konten_jurusan` (
  `id` int(11) NOT NULL,
  `kode_jurusan` varchar(50) DEFAULT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `konten_jurusan`
--

INSERT INTO `konten_jurusan` (`id`, `kode_jurusan`, `judul`, `gambar`, `deskripsi`) VALUES
(1, 'rpl', 'ini adalah juurusan rpl', '1759640734_aset16.jpg', 'ya inilah jurusan rpl');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `dibuat_oleh` varchar(50) DEFAULT 'Admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `tanggal`, `dibuat_oleh`) VALUES
(1, 'Upacara Bendera', 'Dilaksanakan Senin pukul 08.00 WIB di lapangan utama.', '2025-10-10', 'Admin'),
(2, 'Lomba Kebersihan', 'Setiap kelas wajib ikut berpartisipasi minggu depan.', '2025-10-15', 'Bu Rina'),
(3, 'Kegiatan Pramuka', 'Wajib untuk seluruh siswa kelas X.', '2025-10-18', 'Pak Hendra'),
(7, 'pengumuman kelulusan', 'siswa bisa melihat pengumuman kelulusan di depan pintu masuk sekolah', '2025-02-12', 'kepala sekolah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan_user`
--

CREATE TABLE `pesan_user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesan_user`
--

INSERT INTO `pesan_user` (`id`, `nama`, `email`, `pesan`, `tanggal`) VALUES
(1, 'ini cuma ss roblox', 'teguharif5505@gmail.com', 'sss', '2025-10-06 23:30:18'),
(2, 'ini cuma ss roblox', 'teguharif5505@gmail.com', 'halo halo', '2025-10-06 23:38:28'),
(3, 'sedededede', 'jalu@gmail.com', 'dadsads', '2025-10-07 16:25:33'),
(4, 'ini cuma ss', 'teguharif5505@gmail.com', 'wkwkwkwkkwk', '2025-10-07 16:28:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_data`
--

CREATE TABLE `profil_data` (
  `id` int(11) NOT NULL,
  `nama_profil` varchar(100) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `isi_halaman` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `profil_data`
--

INSERT INTO `profil_data` (`id`, `nama_profil`, `slug`, `isi_halaman`) VALUES
(1, 'Sejarah Sekolah', 'sejarah-sekolah', 'Pendirian\r\n\r\nSMKN 13 Medan didirikan pada tanggal 7 Januari 1988. Pendidikan kejuruan di Medan sudah ada sejak lama, namun seiring dengan perkembangan industri dan kebutuhan akan tenaga kerja yang terampil, didirikanlah SMKN 13 Medan sebagai upaya untuk memberikan pendidikan kejuruan yang berkualitas kepada para generasi muda.\r\n\r\nPerkembangan\r\n\r\nSejak didirikan, SMKN 13 Medan terus mengalami perkembangan yang signifikan. Pada awalnya, sekolah ini hanya memiliki beberapa program kejuruan, seperti otomotif dan tata boga. Namun seiring berjalannya waktu, SMKN 13 Medan berhasil melengkapi program kejuruan yang ditawarkan, seperti teknik elektro, akuntansi, dan teknik mesin.\r\n\r\nPrestasi\r\n\r\nSMKN 13 Medan juga dikenal memiliki berbagai prestasi yang membanggakan. Sekolah ini telah meraih berbagai penghargaan, baik di tingkat nasional maupun regional, dalam bidang kejuruan yang mereka ajarkan. Para siswa SMKN 13 Medan juga telah berhasil meraih medali emas dalam berbagai kompetisi kejuruan, seperti kompetisi robotik dan kompetisi memasak.\r\n\r\nProgram Keterampilan\r\n\r\nSelain menyelenggarakan program kejuruan yang terstruktur, SMKN 13 Medan juga memiliki program keterampilan yang bertujuan untuk mengembangkan kreativitas dan bakat siswa dalam berbagai bidang. Beberapa program keterampilan yang ditawarkan antara lain seni musik, seni tari, dan seni rupa.\r\n\r\nKerjasama dengan Industri\r\n\r\nSMKN 13 Medan juga menjalin kerjasama dengan berbagai industri dan perusahaan di sekitar kota Medan. Kerjasama ini bertujuan untuk memberikan kesempatan kepada siswa untuk mendapatkan pengalaman kerja di dunia nyata, sehingga mereka siap untuk terjun ke dunia kerja setelah lulus.'),
(10, 'Visi dan Misi', 'visi-dan-misi', 'Visi :\r\nMENJADI SMK YANG BERKARAKTER, UNGGUL, BERPRESTASI, BERBUDAYA, MENGHASILKAN INSAN YANG BERTAQWA, PROFESIONAL MAMPU BERWIRAUSAHA BERDASARKAN IMAN DAN TAQWA.\r\n\r\n\r\nMisi :\r\n1.MENYIAPKAN INFRASTRUKTUR DAN SARANA PRASARANA YANG MEMENUHI STANDAR UNTUK SETIAP KOMPETENSI KEAHLIAN,\r\n2.MENYELENGGARAKAN PEMBELAJARAN BERBASIS TEKNOLOGI DAN INFORMASI,\r\n3.MENERAPKAN SISTEM PENJAMIN MUTU STANDAR NASIONAL PENDIDIKAN, 4.MENINGKATKAN MANAJEMEN LEMBAGA PROFESIONAL DAN LINGKUNGAN KERJA KONDUSIF,\r\n5.MEMBEKALI GURU DAN TENAGA KEPENDIDIKAN AGAR MEMILIKI KOMPETENSI, KUALITAS DAN PROFESIONALITAS,\r\n6.MEMBEKALI PESERTA DIDIK DENGAN PENGETAHUAN DAN KETERAMPILAN AGAR MAMPU MENGEMBANGKAN DIRI SEHINGGA MENJADI SDM YANG BERKUALITAS DAN PROFESIONAL SESUAI KOMPETENSI KEAHLIAN,\r\n7.MEWUJUDKAN LINGKUNGAN SEKOLAH YANG BERSIH DAN HIJAU,\r\n8.MENJALIN HUBUNGAN KERJA SAMA DENGAN LEMBAGA TERKAIT DAN MENINGKATKAN KEMITRAAN DENGAN DUNIA USAHA DAN DUNIA INDUSTRI,\r\n9.MENINGKATKAN PERAN SERTA MASYARAKAT DALAM PENGEMBANGAN SEKOLAH DAN MEMPEDOMANI PERATURAN PERUNDANG-UNDANGAN DAN PERATURAN TERKAIT DALAM MELAKSANAKAN KEGIATAN PEMBELAJARAN.\r\nTujuan :\r\n1.MENGEMBANGKAN ORGANISASI SEKOLAH YANG TERSISTEM UNTUK MENJADI LEMBAGA PENDIDIKAN DAN LATIHAN YANG BERMUTU DAN PROFESIONAL SERTA SELALU MENGUPAYAKAN PENINGKATAN KUALITAS SDM DAN ETOS KERJA SESUAI PERKEMBANGAN IPTEK,\r\n2.MENYIAPKAN LULUSAN YANG MEMILIKI IMAN DAN TAQWA, BERKEPRIBADIAN UNGGUL DAN MAMPU MENGEMBANGKAN DIRI UNTUK MENJADI MANUSIA YANG BERKARAKTER DAN MAMPU MENJADI TELADAN DI MASYARAKAT,\r\n3.MENGEMBANGKAN KEMITRAAN DAN KERJASAMA YANG SALING MENGUNTUNGKAN DENGAN INSTITUSI PASANGAN DAN MASYARAKAT DALAM BISNIS DAN UNIT PRODUKSI,\r\n4.MENGHASILKAN TAMATAN YANG BERKOMPETEN, PROFESIONAL DAN MAMPU MEMENUHI KEBUTUHAN PASAR KERJA,\r\n5.MENGHASILKAN TAMATAN YANG KOMPETEN, PROFESIONAL DAN MAMPU BERWIRAUSAHA, INOVATIF, KREATIF DAN BERDAYA SAING,\r\n6.MENYIAPKAN PESERTA DIDIK UNTUK MELANJUTKAN PENDIDIKAN KEJENJANG YANG LEBIH TINGGI.\r\n\r\n'),
(13, 'Daftar Nama Pengajar', 'daftar-nama-pengajar', '10 AKL 1	Yenni Sumeliyanti\r\n10 AKL 2	Juhrah\r\n10 BDP	Nurgahana Rambe\r\n10 DGK	Hefni Lidia Lubis\r\n10 PHT 1	Nurul Huda\r\n10 PHT 2	Wakhida Inayati\r\n10 PTV	Martha Evi Beatriks Sihombing\r\n10 TIL 1	Rini Prima Sinondang Ritonga\r\n10 TIL 2	Wagito\r\n10 TKJ 1	ALPONSO LUMBAN GAOL\r\n10 TKJ 2	Hasmayuni\r\n10 TOI 1	Lia Junita Sihombing\r\n10 TOI 2	Johan Permana\r\n10 TPL	Syafriadi\r\n11 AKL 1	Sri Wahyuni Siregar\r\n11 AKL 2	Fera Lusiana Nasution\r\n11 BDP	Citra Evi Marito N\r\n11 DGK	Aprilna Rosmauli Sianipar\r\n11 PHT 1	MELISA SARA SIMANJUNTAK\r\n11 PHT 2	Rusmaida Bancin, S.pd\r\n11 PTV	Khairiah\r\n11 TIL 1	Jhonpilihan Simanullang\r\n11 TIL 2	Wadiah Nur\r\n11 TKJ 1	Fernando Silaban\r\n11 TKJ 2	MAWADDAH ARIYANTI\r\n11 TOI 1	Rini Winingsih\r\n11 TOI 2	RANGGI SAPUTRA\r\n11 TPL	ISWANDI IDRIS\r\n12 AKL 1	Hamidah Pasaribu\r\n12 AKL 2	Judycarlan Sianipar\r\n12 BDP	TIARMA TANJUNG\r\n12 DGK	Ismayanti Harahap\r\n12 PHT	Ionessy Loriva Simatupang\r\n12 PTV	Mei Riana Ritonga\r\n12 TIL 1	Ady Alexander Barus\r\n12 TIL 2	Oky Juan Syahada Rohadi\r\n12 TKJ 1	Parlindungan Haloho\r\n12 TKJ 2	Roma Putri Anna Maria Simangunsong\r\n12 TOI	Harpa Arihta Tarigan\r\n12 TPL	Rima Hayati\r\n13 PTV	Devi Tri Gustanti\r\n13 TOI 1	NADYA LUGIANO\r\n13 TOI 2	Samsuddin Tanjung');

-- --------------------------------------------------------

--
-- Struktur dari tabel `register`
--

CREATE TABLE `register` (
  `ID` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `register`
--

INSERT INTO `register` (`ID`, `email`, `username`, `alamat`, `password`, `role`) VALUES
(1, 'admin123@gmail.com', 'admin', 'medan', '$2y$10$2rb7EGCJXMrKy8amYKObde5Yn/hP6aI9emULclzMVdgpmCm28FBpu', 'admin'),
(2, 'teguharif5505@gmail.com', 'apalah', 'medan', '0a1d4156cf574caf8439d0ec921c8cf32abc0c228999dc8e0dccaf1c3e86', 'user'),
(3, 'hhahaha@gmail.com', 'apalah1', 'medan', '99fe3971e82387c4f2d1959fb6e5b132ee21f0c8f0e07871fc28bd4881e2', 'user'),
(4, 'hhffahaha@gmail.com', 'guh', 'medan', '8adc754deabcaf8e1f192abf0f06ac70dc0fcf1a2a652df9926f43fd20d5', 'user'),
(5, 'teguharif55055@gmail.com', 'guhu', 'medan', '$2y$10$HavOHHfxzb1xFl30o2EnFOZr2.5rfXWIGPewXMu9rxlKvIQZ281iC', 'user'),
(6, 'jalu@gmail.com', 'padel', 'tualang', '$2y$10$oi3b26OTNN1RHtRR7GNBUuRR8vi7wrrJeG51w2/Rbq6RMdIeaWLW.', 'user'),
(7, 'www.jjj@gmail.com', '   ', 'dddd', '0aad7da77d2ed59c396c99a74e49f3a4524dcdbcb5163251b1433d640247aeb4', 'user'),
(8, 'ddd@gmail.com', 'le', 'tembong', '61098a4bf2a5e216533e5f2994d8f290308b310f2efa046548a96302afe412ea', 'user'),
(9, 'joo@gmail.com', 'jojo', 'purbalingga', '$2y$10$YiKaR3N92mUJeuOQ0uQA3ej78b4xls6CoV9aHJxC974feneVcB.Ai', 'user'),
(10, 'panjol@gmail.com', 'panjol', 'sei nelayan', '$2y$10$BqRD8WGSoHFKFNzvrI65DeFFkp3QhUvO//2Z3dA.4Q3zGOgrgjQ0y', 'user'),
(11, 'teguhaja@gmail.com', 'Teguh1', 'Medan', '$2y$10$JedO.8bruIGBqeLX9t.pLuHFr5s8EedpPLECxXmdheD1484PmolBS', 'user');

-- --------------------------------------------------------

--
-- Struktur dari tabel `register_backup`
--

CREATE TABLE `register_backup` (
  `ID` int(11) NOT NULL DEFAULT 0,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `register_backup`
--

INSERT INTO `register_backup` (`ID`, `email`, `username`, `alamat`, `password`, `role`) VALUES
(1, 'admin123@gmail.com', 'admin', 'medan', 'admin123', 'admin'),
(2, 'teguharif5505@gmail.com', 'apalah', 'medan', '0a1d4156cf574caf8439d0ec921c8cf32abc0c228999dc8e0dccaf1c3e86', 'user'),
(3, 'hhahaha@gmail.com', 'apalah1', 'medan', '99fe3971e82387c4f2d1959fb6e5b132ee21f0c8f0e07871fc28bd4881e2', 'user'),
(4, 'hhffahaha@gmail.com', 'guh', 'medan', '8adc754deabcaf8e1f192abf0f06ac70dc0fcf1a2a652df9926f43fd20d5', 'user'),
(5, 'teguharif55055@gmail.com', 'guhu', 'medan', '6db4bc191c0560175ab5c89eda432fb1528677e350b54553fb1d61b29e356e20', 'user');

-- --------------------------------------------------------

--
-- Struktur dari tabel `slideshow`
--

CREATE TABLE `slideshow` (
  `id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `slideshow`
--

INSERT INTO `slideshow` (`id`, `file_path`, `created_at`) VALUES
(8, '1759481238_aset4.jpg', '2025-10-03 08:47:18'),
(9, '1759481281_aset9.jpg', '2025-10-03 08:48:01'),
(11, '1759636892_aset18.jpg', '2025-10-05 04:01:32'),
(12, '1759636908_aset17.jpg', '2025-10-05 04:01:48'),
(13, '1759636913_aset19.jpg', '2025-10-05 04:01:53');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `guru_data`
--
ALTER TABLE `guru_data`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jurusan_data`
--
ALTER TABLE `jurusan_data`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `konten_jurusan`
--
ALTER TABLE `konten_jurusan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_jurusan` (`kode_jurusan`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesan_user`
--
ALTER TABLE `pesan_user`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `profil_data`
--
ALTER TABLE `profil_data`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `slideshow`
--
ALTER TABLE `slideshow`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `guru_data`
--
ALTER TABLE `guru_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `jurusan_data`
--
ALTER TABLE `jurusan_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `konten_jurusan`
--
ALTER TABLE `konten_jurusan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pesan_user`
--
ALTER TABLE `pesan_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `profil_data`
--
ALTER TABLE `profil_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `register`
--
ALTER TABLE `register`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `slideshow`
--
ALTER TABLE `slideshow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
--
-- Database: `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Dumping data untuk tabel `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"mpti\",\"table\":\"register\"},{\"db\":\"mpti\",\"table\":\"guru_data\"},{\"db\":\"mpti\",\"table\":\"profil_data\"},{\"db\":\"mpti\",\"table\":\"konten_jurusan\"},{\"db\":\"mpti\",\"table\":\"pengumuman\"},{\"db\":\"mpti\",\"table\":\"gallery\"},{\"db\":\"mpti\",\"table\":\"slideshow\"},{\"db\":\"mpti\",\"table\":\"register_backup\"},{\"db\":\"kelompok_4\",\"table\":\"kelompok_4\"},{\"db\":\"mpti\",\"table\":\"REGISTER\"}]');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Dumping data untuk tabel `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2025-10-15 13:27:18', '{\"Console\\/Mode\":\"collapse\",\"lang\":\"id\",\"NavigationWidth\":182}');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Struktur dari tabel `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Indeks untuk tabel `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Indeks untuk tabel `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Indeks untuk tabel `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Indeks untuk tabel `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Indeks untuk tabel `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Indeks untuk tabel `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Indeks untuk tabel `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Indeks untuk tabel `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Indeks untuk tabel `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Indeks untuk tabel `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Indeks untuk tabel `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Indeks untuk tabel `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Indeks untuk tabel `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Indeks untuk tabel `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Indeks untuk tabel `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Indeks untuk tabel `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Indeks untuk tabel `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- Database: `teguhmediansyah`
--
CREATE DATABASE IF NOT EXISTS `teguhmediansyah` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `teguhmediansyah`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_website`
--

CREATE TABLE `data_website` (
  `id` int(11) NOT NULL,
  `nim` int(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `mataKuliah` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_website`
--

INSERT INTO `data_website` (`id`, `nim`, `nama`, `mataKuliah`) VALUES
(1, 523315103, 'irfan jauhari', 'pemrograman web'),
(2, 523315102, 'irfan bachdim', 'sistem informasi'),
(5, 523315101, 'kipli', 'multimedia'),
(6, 523315104, 'adit', 'IOT');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `data_website`
--
ALTER TABLE `data_website`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `data_website`
--
ALTER TABLE `data_website`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- Database: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
