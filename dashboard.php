<?php
include "service/koneksi.php";

$query_slide = mysqli_query($db, "SELECT file_path FROM slideshow");
$images = [];
while ($row = mysqli_fetch_assoc($query_slide)) {
    $images[] = "aset/upload/" . $row['file_path'];
}

// Jika database kosong, beri gambar default agar tidak error
if (empty($images)) {
    $images = ['aset/default.jpg'];
}

$query_gallery = mysqli_query($db, "SELECT * FROM gallery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Desa Sijambur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #slide-image {
            transition: opacity 0.5s ease-in-out;
        }

        @keyframes fadeUp {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-up {
            opacity: 0;
            animation: fadeUp 1s ease-out forwards;
        }
    </style>
</head>

<body class="bg-white">

    <?php include "navbar/navbar.php"; ?>



    <div class="text-center py-5 -mt-9">
        <h1 class="text-3xl font-bold text-gray-800 mb-4 animate-fade-up" style="animation-delay: 0.1s;">
            Selamat Datang di Website Desa Sijambur
        </h1>
        <p class="text-gray-600 max-w-2xl mx-auto animate-fade-up" style="animation-delay: 0.2s;">
            Website resmi untuk Informasi, dan kegiatan Pengurus Desa.
        </p>
    </div>

    <!-- SLIDESHOW -->
    <div class="relative w-full h-[440px] overflow-hidden">
        <img id="slide-image" src="<?= !empty($images) ? $images[0] : 'aset/default.jpg' ?>"
            class="w-full h-full object-cover rounded-lg">
        <div class="absolute inset-0 bg-black/40"></div>
    </div>

    <?php include "navbar/info.php"; ?>

    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

            <!-- Teks Sambutan -->
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6 animate-fade-up"
                    style="animation-delay: 0.2s;">
                    SAMBUTAN KEPALA DESA SIJAMBUR
                </h2>

                <p id="sambutan-text"
                    class="text-gray-700 leading-relaxed text-justify overflow-hidden max-h-40 transition-all duration-500 animate-fade-up"
                    style="animation-delay: 0.3s;">
                    Assalamu’alaikum Warahmatullahi Wabarakatuh,
                    Salam sejahtera untuk kita semua, Shalom, Om Swastiastu, Namo Buddhaya, Salam Kebajikan.
                    <br><br>
                    Puji syukur kepada Tuhan Yang Maha Esa yang telah memberikan rahmat dan anugerahNya
                    sehingga website Desa Sijambur ini dapat terbit. Salah satu tujuan dari website ini adalah
                    untuk menjawab akan setiap kebutuhan informasi dengan memanfaatkan sarana teknologi informasi
                    yang ada.......
                </p>

                <div class="mt-3 animate-fade-up" style="animation-delay: 0.4s;">
                    <a href="/websitedesasijambur/page/readmore.php" class="text-indigo-600 hover:text-indigo-800 underline">
                        Baca selengkapnya →
                    </a>
                </div>
            </div>

            <!-- Foto Kepala Desa -->
            <div class="flex justify-center animate-fade-up" style="animation-delay: 0.5s;">
                <img src="aset/contoh.png" alt="Kepala Desa"
                    class="rounded-lg shadow-lg w-[370px] h-auto object-contain">
            </div>
        </div>
    </section>

    <?php include "page/peta.php"; ?>

    <?php include "page/sotk.php"; ?>

    <?php include "page/statistik.php"; ?>

    <?php include "page/berita.php"; ?>

    <?php include "page/potensi.php"; ?>

    <?php include "page/wisata.php"; ?>

    <?php include "page/galleri.php"; ?>

    <?php include "footer/footer.php"; ?>

    <script>
        const images = <?php echo json_encode($images); ?>;
        let current = 0;
        const slideImage = document.getElementById("slide-image");

        if (images.length > 1) {
            setInterval(() => {
                current = (current + 1) % images.length;
                slideImage.style.opacity = 0;
                setTimeout(() => {
                    slideImage.src = images[current];
                    slideImage.style.opacity = 1;
                }, 500);
            }, 4000); // ganti gambar tiap 4 detik
        }


        function searchText() {
            const searchValue = document.getElementById("searchInput").value.trim();
            const content = document.body; // cari di seluruh halaman
            removeHighlights(content);

            if (searchValue === "") return;

            highlightText(content, searchValue);
        }

        function highlightText(node, text) {
            const walker = document.createTreeWalker(node, NodeFilter.SHOW_TEXT, null, false);
            const regex = new RegExp(text, "gi");

            let textNode;
            while ((textNode = walker.nextNode())) {
                if (textNode.parentNode && !["SCRIPT", "STYLE"].includes(textNode.parentNode.tagName)) {
                    const val = textNode.nodeValue;
                    if (val.match(regex)) {
                        const span = document.createElement("span");
                        span.innerHTML = val.replace(regex, match => `<mark class="bg-yellow-300 underline">${match}</mark>`);
                        textNode.parentNode.replaceChild(span, textNode);
                    }
                }
            }
        }

        function removeHighlights(node) {
            const marks = node.querySelectorAll("mark");
            marks.forEach(mark => {
                mark.outerHTML = mark.innerText;
            });
        }
    </script>

</body>

</html>