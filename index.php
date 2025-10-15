<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TK Al Furqon</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#header">
                <img src="./assets/img/portfolio/Logo Tk-alfuqron.png" alt="Logo" class="d-inline-block align-top">
                TK Al Furqon
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="#deskripsi">Deskripsi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#daftar">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fasilitas">Fasilitas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
                <button class="btn btn-outline-primary ml-2"
                onclick="location.href='Login.php';">LOGIN</button>
            </div>
    </nav>

    <header class="text-white text-center py-5" id="header">
        <div class="container">
            <h1>Selamat Datang Calon Siswa dan Siswi TK Al Fuqron</h1>
            <h3>Pendaftaran TK Al Furqon Telah Dibuka</h3>
        </div>
    </header>

    <section class="container my-5 text-center" id="deskripsi">
        <h1 class="text-center section-title">Deskripsi</h1>
        <p>TK Al Furqon adalah lembaga pendidikan yang berfokus pada
            pengembangan karakter anak usia dini melalui pendekatan
            holistik. Kurikulum TK Al Furqon mencakup kegiatan belajar yang
            melibatkan aspek kognitif, motorik, sosial, dan emosional.
            Anak-anak diajak untuk mengeksplorasi lingkungan mereka melalui
            permainan edukatif, seni, dan kegiatan fisik. Selain itu,
            nilai-nilai moral dan agama juga ditanamkan sejak dini untuk
            membentuk karakter yang baik. Guru-guru yang berpengalaman dan
            peduli memastikan setiap anak mendapatkan perhatian individu
            untuk mendukung perkembangan mereka secara optimal.</p>
    </section>

    <section class="container my-5 text-center">
        <h1 class="text-center section-title">Program Unggulan</h1>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card" onclick="handleClick(event, 'deskripsi1')">
                    <div class="card-body">
                        <h5 class="card-title">Hafalan Surat Al-Quran</h5>
                        <p id="deskripsi1" class="card-text d-none">Di TK
                            kami, kami percaya bahwa menghafal surat-surat
                            pilihan dari Al-Quran bukan hanya sekadar
                            pengajaran, tetapi juga membangun fondasi
                            spiritual yang kokoh bagi anak-anak. Kami
                            mengajak para orangtua untuk bergabung dalam
                            perjalanan ini, di mana anak-anak belajar dengan
                            penuh semangat untuk menghafal dan memahami
                            makna surat-surat suci. Dengan metode pengajaran
                            yang menyenangkan dan pendekatan yang penuh
                            perhatian, kami berkomitmen untuk memberikan
                            pengalaman belajar yang bermakna dan
                            menginspirasi..</p>
                    </div>
                </div>
            </div>
            <div Class="col-md-4 mb-4">
                <div Class="card" onclick="handleClick(event, 'deskripsi2')">
                    <div Class="card-body">
                        <h5 Class="card-title">Hafalan Doa</h5>
                        <p id="deskripsi2" class="card-text d-none"> Di TK
                            kami, kami menekankan pentingnya mengajarkan
                            doa-doa harian kepada anak-anak sejak usia dini.
                            Melalui proses yang hangat dan penuh keceriaan,
                            kami membantu anak-anak memahami makna dan
                            manfaat dari setiap doa yang mereka pelajari.
                            Doa-doa ini tidak hanya sebagai ucapan, tetapi
                            juga sebagai pengingat akan kebaikan dan
                            perlindungan Allah SWT dalam setiap langkah
                            hidup mereka..</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card" onclick="handleClick(event, 'deskripsi3')">
                    <div class="card-body">
                        <h5 class="card-title">Hafalan Hadist</h5>
                        <p id="deskripsi3" class="card-text d-none">Kami di
                            TK mengajarkan hadits-hadits ringan kepada
                            anak-anak sebagai sumber inspirasi dan pedoman
                            dalam kehidupan sehari-hari. Dengan pendekatan
                            yang interaktif dan penuh keterlibatan,
                            anak-anak diajak untuk memahami pesan moral dan
                            nilai-nilai kebaikan yang terkandung dalam
                            setiap hadits yang mereka pelajari. Kami yakin,
                            dengan memperkenalkan hadits sejak dini, kami
                            membantu membangun karakter yang kuat dan luhur
                            pada generasi masa depan.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card" onclick="handleClick(event, 'deskripsi4')">
                    <div class="card-body">
                        <h5 class="card-title">Hafalaan Bacaan Al-Quran</h5>
                        <p id="deskripsi4" class="card-text d-none">Pada TK
                            kami, kami memandang pentingnya memperkenalkan
                            bacaan Al-Quran dengan cara yang menyenangkan
                            dan menarik bagi anak-anak. Dengan metode yang
                            terarah dan penuh kesabaran, anak-anak kami
                            diajak untuk memahami arti dan hukum tajwid
                            dalam setiap ayat yang mereka baca. Melalui
                            perjalanan ini, kami tidak hanya membantu mereka
                            menguasai teknik membaca Al-Quran dengan baik,
                            tetapi juga menghidupkan makna dan keindahan
                            ayat-ayat suci.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card" onclick="handleClick(event, 'deskripsi5')">
                    <div class="card-body">
                        <h5 class="card-title">Iqro</h5>
                        <p id="deskripsi5" class="card-text d-none">Program
                            Iqro di TK kami dirancang khusus untuk membangun
                            fondasi membaca yang kuat dan mantap bagi
                            anak-anak. Dengan pendekatan yang berorientasi
                            pada keceriaan dan keberhasilan, kami membantu
                            anak-anak memulai langkah pertama mereka dalam
                            membaca Al-Quran dengan benar dan lancar. Dalam
                            suasana yang penuh dukungan dan pujian, setiap
                            pencapaian mereka dalam membaca huruf dan kata
                            menjadi momen kebanggaan dan kegembiraan
                            bersama.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card" onclick="handleClick(event, 'deskripsi6')">
                    <div class="card-body">
                        <h5 class="card-title">Sholat Dhuha Berjamaah</h5>
                        <p id="deskripsi6" class="card-text d-none">Di TK
                            kami, kami mendorong kebersamaan dalam beribadah
                            dengan mengajak anak-anak untuk melaksanakan
                            sholat Dhuha secara berjamaah. Kami tidak hanya
                            mengajarkan tata cara sholat dengan benar,
                            tetapi juga mengenalkan makna kebersamaan dalam
                            beribadah kepada Allah SWT. Dalam atmosfer yang
                            hangat dan penuh semangat, anak-anak diajak
                            untuk merasakan keindahan sholat bersama, di
                            mana kebersamaan dalam ibadah menjadi pengalaman
                            yang menguatkan ikatan mereka dengan Allah dan
                            satu sama lain.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container my-5 text-center" id="galeri">
        <h1 class="text-center section-title">Galeri</h1>
        <div class="row">
            <div class="col-md-4 mb-3">
                <img src="./assets/img/portfolio/f1.jpg" class="img-fluid shadow-sm" alt="Gambar 1">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/portfolio/f9.jpg" class="img-fluid shadow-sm" alt="Gambar 2">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/portfolio/f2.jpg" class="img-fluid shadow-sm" alt="Gambar 3">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/portfolio/f8.jpg" class="img-fluid shadow-sm" alt="Gambar 4">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/portfolio/f6.jpg" class="img-fluid shadow-sm" alt="Gambar 5">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/portfolio/f7.jpg" class="img-fluid shadow-sm" alt="Gambar 6">
            </div>
        </div>
    </section>

    <section class="container my-5 text-center" id="fasilitas">
        <h1 class="text-center section-title">Fasilitas</h1>
        <div class="row">
            <div class="col-md-4 mb-3">
                <img src="./assets/img/Fasilitas/Fasilitas1.jpg" class="img-fluid shadow-sm" alt="Gambar 1">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/Fasilitas/Fasilitas3.jpg" class="img-fluid shadow-sm" alt="Gambar 2">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/Fasilitas/Fasilitas4.jpg" class="img-fluid shadow-sm" alt="Gambar 3">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/Fasilitas/Fasilitas5.jpg" class="img-fluid shadow-sm" alt="Gambar 4">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/Fasilitas/Fasilitas6.jpg" class="img-fluid shadow-sm" alt="Gambar 5">
            </div>
            <div class="col-md-4 mb-3">
                <img src="./assets/img/Fasilitas/Fasilitas7.jpg" class="img-fluid shadow-sm" alt="Gambar 6">
            </div>
        </div>
    </section>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 mx-auto">
                <div class="card">
                    <section class="container my-5 text-center" id="daftar">
                        <h1 class="section-title">Daftar Sekarang</h1>
                        <p>Untuk Pendaftaran Para Calon Siswa/i Bisa Klik
                            tombol daftar
                            dan buat akun untuk peserta yang ingin
                            daftar.sebagai catatan
                            1 akun hanya untuk satu peserta saja yang
                            daftar.
                        </p>a
                        <div class="d-flex justify-content-center">
                                <button class="btn btn-primary btn-lg"
                                    onclick="location.href='Login.php';">Daftar
                                    Sekarang</button>
                            </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5 text-center">
        <section id="kontak">
            <h1 class="section-title">Kontak/Informasi</h1>
            <div class="contact-info">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <h3>Lokasi</h3>
                        <p>Jl. Penegak II, No. 1, RT 10/RW 11, Palmeriam,
                            Matraman, Jakarta Timur.</p>
                        <h3>Email</h3>
                        <p>tkalfurqon04@gmail.com</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer class="py-3">
        <div class="container text-center">
            <p>&copy; 2024 TK Al Furqon. All rights reserved.</p>
        </div>
    </footer>
    <script src="./js/script.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>