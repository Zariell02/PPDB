<!doctype html>
<html class="no-js" lang="en">

<?php
include '../dbconnect.php';
include '../cek.php';
if ($role !== 'User') {
    header("location:../login.php");
    exit();
}
$userid = $_SESSION['userid'];

//cek dulu sudah pernah submit belum
$cekdulu = mysqli_query($conn, "SELECT * FROM data_peserta WHERE userid='$userid'");
$ambil = mysqli_fetch_array($cekdulu);
$status = $ambil['status'];

//kalau udah pernah verify
if ($status != 'Verified') {
    header("location:mydata.php");
    exit();
}
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>PPDB TK AL-FURQON</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="../assets/images/icon/favicon.ico">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/themify-icons.css">
    <link rel="stylesheet" href="../assets/css/metisMenu.css">
    <link rel="stylesheet" href="../assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../assets/css/slicknav.min.css">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-144808195-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-144808195-1');
    </script>
    <!-- amchart css -->
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
    <!-- others css -->
    <link rel="stylesheet" href="../assets/css/typography.css">
    <link rel="stylesheet" href="../assets/css/default-css.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <!-- modernizr css -->
    <script src="../assets/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
    <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
    <!-- preloader area start -->
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <!-- preloader area end -->
    <!-- page container area start -->
    <div class="page-container">
        <!-- sidebar menu area start -->
        <div class="sidebar-menu">
            <div class="sidebar-header d-flex justify-content-center align-items-center">
                <a href="index.php" class="text-center text-decoration-none">
                    <span class="h4 font-weight-bold text-primary">PPDB <br> TK AL-FURQON</span>
                </a>
            </div>
            <div class="main-menu">
                <div class="menu-inner">
                    <nav>
                        <ul class="metismenu" id="menu">
                            <li><a href="index.php"><span>Dashboard</span></a></li>
                            <li class="active">
                                <a href="daftar.php"><i class="ti-layout"></i><span>Pendaftaran</span></a>
                            </li>
                            <li>
                                <a href="../logout.php"><span>Logout</span></a>

                            </li>

                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <!-- sidebar menu area end -->
        <!-- main content area start -->
        <div class="main-content">
            <!-- header area start -->
            <div class="header-area">
                <div class="row align-items-center">
                    <!-- nav and search button -->
                    <div class="col-md-6 col-sm-8 clearfix">
                        <div class="nav-btn pull-left">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                    <!-- profile info & task notification -->
                    <div class="col-md-6 col-sm-4 clearfix">
                        <ul class="notification-area pull-right">
                            <li>
                                <h3>
                                    <div class="date">
                                        <script type='text/javascript'>
                                            <!--
                                            var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                            var myDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                            var date = new Date();
                                            var day = date.getDate();
                                            var month = date.getMonth();
                                            var thisDay = date.getDay(),
                                                thisDay = myDays[thisDay];
                                            var yy = date.getYear();
                                            var year = (yy < 1000) ? yy + 1900 : yy;
                                            document.write(thisDay + ', ' + day + ' ' + months[month] + ' ' + year);
                                            //
                                            -->
                                        </script></b>
                                    </div>
                                </h3>

                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- header area end -->

            <!-- page title area end -->
            <div class="main-content-inner">

                <!-- panduan -->
                <div class="row mt-5 mb-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-sm-flex justify-content-between align-items-center">
                                    <h2>Pendaftaran</h2>
                                </div>
                                <div class="market-status-table mt-4">
                                    <div class="table-responsive">
                                        Selamat! Data Anda sudah tersimpan. Nama Anda adalah: <?php echo $ambil['nama_lengkap']; ?>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <p>Untuk informasi lebih lanjut mengenai syarat dan biaya pendaftaran, silakan kunjungi <a href="link_syarats">syarat dan biaya pendaftaran</a>.</p>
                                    <p>Untuk pertanyaan atau bantuan segera, Anda juga dapat menghubungi admin melalui WhatsApp dengan menekan tombol di bawah ini:</p>
                                    <a href="https://api.whatsapp.com/send?phone=nomor_admin" class="btn btn-success">Hubungi Admin via WhatsApp</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!------------------ Pisahin ------------------->
                <form method="post" enctype="multipart/form-data">
                    <div class="container mt-5 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-sm-flex justify-content-between align-items-center mb-4">
                                    <h2>Data Pribadi</h2>
                                    <p class="text-danger">* Data yang telah diinput tidak dapat diubah kembali, harap isi dengan teliti dan benar</p>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label>NIK</label>
                                            <input name="nik" type="text" class="form-control" maxlength="16" value="<?php echo $ambil['nik'] ?>" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label>Nama Lengkap</label>
                                            <input name="namalengkap" type="text" class="form-control" maxlength="50" value="<?php echo $ambil['nama_lengkap'] ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Nama Panggilan</label>
                                        <input name="nama_panggilan" type="text" class="form-control" value="<?php echo $ambil['nama_panggilan'] ?>" disabled>
                                    </div>
                                </div>
                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Jenis Kelamin*</label>
                                        <select class="form-control" name="jenis_kelamin" required disabled>
                                            <option value="L" <?php if (isset($ambil['jenis_kelamin']) && $ambil['jenis_kelamin'] == 'L') echo 'selected'; ?>>Laki-laki</option>
                                            <option value="P" <?php if (isset($ambil['jenis_kelamin']) && $ambil['jenis_kelamin'] == 'P') echo 'selected'; ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Agama*</label>
                                        <select class="form-control" name="agama" required disabled>
                                            <option value="Islam" <?php if (isset($ambil['agama']) && $ambil['agama'] == 'Islam') echo 'selected'; ?>>Islam</option>
                                            <option value="Kristen" <?php if (isset($ambil['agama']) && $ambil['agama'] == 'Kristen') echo 'selected'; ?>>Kristen</option>
                                            <option value="Katolik" <?php if (isset($ambil['agama']) && $ambil['agama'] == 'Katolik') echo 'selected'; ?>>Katolik</option>
                                            <option value="Buddha" <?php if (isset($ambil['agama']) && $ambil['agama'] == 'Buddha') echo 'selected'; ?>>Buddha</option>
                                            <option value="Hindu" <?php if (isset($ambil['agama']) && $ambil['agama'] == 'Hindu') echo 'selected'; ?>>Hindu</option>
                                            <option value="Konghucu" <?php if (isset($ambil['agama']) && $ambil['agama'] == 'Konghucu') echo 'selected'; ?>>Konghucu</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Tempat Lahir*</label>
                                        <input name="tempat_lahir" type="text" class="form-control" value="<?php echo $ambil['tempat_lahir'] ?>" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Tanggal Lahir*</label>
                                        <input name="tanggal_lahir" type="date" class="form-control" value="<?php echo $ambil['tanggal_lahir'] ?>" disabled>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Anak Ke-</label>
                                        <input name="anak_ke" type="number" class="form-control" value="<?php echo $ambil['anak_ke'] ?>" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Jumlah Saudara</label>
                                        <input name="jumlah_saudara" type="number" class="form-control" value="<?php echo $ambil['jumlah_saudara'] ?>" disabled>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" readonly><?php echo $ambil['alamat'] ?></textarea>
                                </div>


                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Status Keluarga</label>
                                        <select class="form-control" name="status_keluarga" required disabled>
                                            <option value="Anak Kandung" <?php if (isset($ambil['status_keluarga']) && $ambil['status_keluarga'] == 'Anak Kandung') echo 'selected'; ?>>Anak Kandung</option>
                                            <option value="Anak Tiri" <?php if (isset($ambil['status_keluarga']) && $ambil['status_keluarga'] == 'Anak Tiri') echo 'selected'; ?>>Anak Tiri</option>
                                            <option value="Anak Angkat" <?php if (isset($ambil['status_keluarga']) && $ambil['status_keluarga'] == 'Anak Angkat') echo 'selected'; ?>>Anak Angkat</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="container mt-5 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-sm-flex justify-content-between align-items-center mb-4">
                                    <h2>Data Orang Tua</h2>
                                </div>

                                <!-- Data Ayah -->
                                <div class="market-status-table mt-4">
                                    <div class="table-responsive" style="overflow-x:hidden;">
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group">
                                                    <label>NIK Ayah</label>
                                                    <input name="ayahnik" type="text" class="form-control" value="<?php echo $ambil['nik_ayah'] ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label>Nama Ayah</label>
                                                    <input name="ayahnama" type="text" class="form-control" value="<?php echo $ambil['nama_ayah'] ?>" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-row mb-3">
                                            <div class="col-md-6">
                                                <label>Tempat Lahir*</label>
                                                <input name="tempat_lahir_ayah" type="text" class="form-control" value="<?php echo $ambil['tempat_lahir_ayah'] ?>" disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Tanggal Lahir*</label>
                                                <input name="tanggal_lahir_ayah" type="date" class="form-control" value="<?php echo $ambil['tanggal_lahir_ayah'] ?>" disabled>
                                            </div>
                                        </div>

                                        <div class="form-row mb-3">
                                            <div class="col-md-6">
                                                <label>Agama Ayah*</label>
                                                <select class="form-control" name="agama_ayah" required disabled>
                                                    <option value="Islam" <?php if (isset($ambil['agama_ayah']) && $ambil['agama_ayah'] == 'Islam') echo 'selected'; ?>>Islam</option>
                                                    <option value="Kristen" <?php if (isset($ambil['agama_ayah']) && $ambil['agama_ayah'] == 'Kristen') echo 'selected'; ?>>Kristen</option>
                                                    <option value="Katolik" <?php if (isset($ambil['agama_ayah']) && $ambil['agama_ayah'] == 'Katolik') echo 'selected'; ?>>Katolik</option>
                                                    <option value="Buddha" <?php if (isset($ambil['agama_ayah']) && $ambil['agama_ayah'] == 'Buddha') echo 'selected'; ?>>Buddha</option>
                                                    <option value="Hindu" <?php if (isset($ambil['agama_ayah']) && $ambil['agama_ayah'] == 'Hindu') echo 'selected'; ?>>Hindu</option>
                                                    <option value="Konghucu" <?php if (isset($ambil['agama_ayah']) && $ambil['agama_ayah'] == 'Konghucu') echo 'selected'; ?>>Konghucu</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Pekerjaan Ayah</label>
                                                <select class="form-control" name="pekerjaan_ayah" disabled>
                                                    <option value="Tidak Bekerja" <?php if (isset($ambil['pekerjaan_ayah']) && $ambil['pekerjaan_ayah'] == 'Tidak Bekerja') echo 'selected'; ?>>Tidak Bekerja</option>
                                                    <option value="PNS" <?php if (isset($ambil['pekerjaan_ayah']) && $ambil['pekerjaan_ayah'] == 'PNS') echo 'selected'; ?>>PNS</option>
                                                    <option value="Wiraswasta" <?php if (isset($ambil['pekerjaan_ayah']) && $ambil['pekerjaan_ayah'] == 'Wiraswasta') echo 'selected'; ?>>Wiraswasta</option>
                                                    <option value="Pegawai Swasta" <?php if (isset($ambil['pekerjaan_ayah']) && $ambil['pekerjaan_ayah'] == 'Pegawai Swasta') echo 'selected'; ?>>Pegawai Swasta</option>
                                                    <option value="PHL" <?php if (isset($ambil['pekerjaan_ayah']) && $ambil['pekerjaan_ayah'] == 'PHL') echo 'selected'; ?>>Pekerja Harian Lepas</option>
                                                    <option value="TNI/Polri" <?php if (isset($ambil['pekerjaan_ayah']) && $ambil['pekerjaan_ayah'] == 'TNI/Polri') echo 'selected'; ?>>TNI/Polri</option>
                                                    <option value="Buruh" <?php if (isset($ambil['pekerjaan_ayah']) && $ambil['pekerjaan_ayah'] == 'Buruh') echo 'selected'; ?>>Buruh</option>
                                                    <option value="Pensiun" <?php if (isset($ambil['pekerjaan_ayah']) && $ambil['pekerjaan_ayah'] == 'Pensiun') echo 'selected'; ?>>Pensiun</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-row mb-3">
                                            <div class="col-md-6">
                                                <label>Pendidikan Ayah</label>
                                                <select class="form-control" name="pendidikan_ayah" disabled>
                                                    <option value="SD" <?php if (isset($ambil['pendidikan_ayah']) && $ambil['pendidikan_ayah'] == 'SD') echo 'selected'; ?>>SD</option>
                                                    <option value="SMP" <?php if (isset($ambil['pendidikan_ayah']) && $ambil['pendidikan_ayah'] == 'SMP') echo 'selected'; ?>>SMP</option>
                                                    <option value="SMA" <?php if (isset($ambil['pendidikan_ayah']) && $ambil['pendidikan_ayah'] == 'SMA') echo 'selected'; ?>>SMA/SMK/Sederajat</option>
                                                    <option value="S1" <?php if (isset($ambil['pendidikan_ayah']) && $ambil['pendidikan_ayah'] == 'S1') echo 'selected'; ?>>S1/Sederajat</option>
                                                    <option value="S2" <?php if (isset($ambil['pendidikan_ayah']) && $ambil['pendidikan_ayah'] == 'S2') echo 'selected'; ?>>S2</option>
                                                    <option value="S3" <?php if (isset($ambil['pendidikan_ayah']) && $ambil['pendidikan_ayah'] == 'S3') echo 'selected'; ?>>S3</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label>Alamat Lengkap</label>
                                            <textarea name="alamat_ayah" class="form-control" readonly><?php echo $ambil['alamat_ayah'] ?></textarea>
                                        </div>

                                        <hr>

                                        <!-- Data Ibu -->
                                        <h4>Data Ibu</h4>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group">
                                                    <label>NIK Ibu</label>
                                                    <input name="ibunik" type="text" class="form-control" value="<?php echo $ambil['nik_ibu'] ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label>Nama Ibu</label>
                                                    <input name="ibunama" type="text" class="form-control" value="<?php echo $ambil['nama_ibu'] ?>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-row mb-3">
                                            <div class="col-md-6">
                                                <label>Tempat Lahir*</label>
                                                <input name="tempat_lahir_ibu" type="text" class="form-control" value="<?php echo $ambil['tempat_lahir_ibu'] ?>" disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Tanggal Lahir*</label>
                                                <input name="tanggal_lahir_ibu" type="date" class="form-control" value="<?php echo $ambil['tanggal_lahir_ibu'] ?>" disabled>
                                            </div>
                                        </div>

                                        <div class="form-row mb-3">
                                            <div class="col-md-6">
                                                <label>Agama Ibu*</label>
                                                <select class="form-control" name="agama_ibu" required disabled>
                                                    <option value="Islam" <?php if (isset($ambil['agama_ibu']) && $ambil['agama_ibu'] == 'Islam') echo 'selected'; ?>>Islam</option>
                                                    <option value="Kristen" <?php if (isset($ambil['agama_ibu']) && $ambil['agama_ibu'] == 'Kristen') echo 'selected'; ?>>Kristen</option>
                                                    <option value="Katolik" <?php if (isset($ambil['agama_ibu']) && $ambil['agama_ibu'] == 'Katolik') echo 'selected'; ?>>Katolik</option>
                                                    <option value="Buddha" <?php if (isset($ambil['agama_ibu']) && $ambil['agama_ibu'] == 'Buddha') echo 'selected'; ?>>Buddha</option>
                                                    <option value="Hindu" <?php if (isset($ambil['agama_ibu']) && $ambil['agama_ibu'] == 'Hindu') echo 'selected'; ?>>Hindu</option>
                                                    <option value="Konghucu" <?php if (isset($ambil['agama_ibu']) && $ambil['agama_ibu'] == 'Konghucu') echo 'selected'; ?>>Konghucu</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Pekerjaan Ibu</label>
                                                <select class="form-control" name="pekerjaan_ibu" disabled>
                                                    <option value="Tidak Bekerja" <?php if (isset($ambil['pekerjaan_ibu']) && $ambil['pekerjaan_ibu'] == 'Tidak Bekerja') echo 'selected'; ?>>Ibu Rumah Tangga</option>
                                                    <option value="PNS" <?php if (isset($ambil['pekerjaan_ibu']) && $ambil['pekerjaan_ibu'] == 'PNS') echo 'selected'; ?>>PNS</option>
                                                    <option value="Wiraswasta" <?php if (isset($ambil['pekerjaan_ibu']) && $ambil['pekerjaan_ibu'] == 'Wiraswasta') echo 'selected'; ?>>Wiraswasta</option>
                                                    <option value="Pegawai Swasta" <?php if (isset($ambil['pekerjaan_ibu']) && $ambil['pekerjaan_ibu'] == 'Pegawai Swasta') echo 'selected'; ?>>Pegawai Swasta</option>
                                                    <option value="PHL" <?php if (isset($ambil['pekerjaan_ibu']) && $ambil['pekerjaan_ibu'] == 'PHL') echo 'selected'; ?>>Pekerja Harian Lepas</option>
                                                    <option value="TNI/Polri" <?php if (isset($ambil['pekerjaan_ibu']) && $ambil['pekerjaan_ibu'] == 'TNI/Polri') echo 'selected'; ?>>TNI/Polri</option>
                                                    <option value="Buruh" <?php if (isset($ambil['pekerjaan_ibu']) && $ambil['pekerjaan_ibu'] == 'Buruh') echo 'selected'; ?>>Buruh</option>
                                                    <option value="Pensiun" <?php if (isset($ambil['pekerjaan_ibu']) && $ambil['pekerjaan_ibu'] == 'Pensiun') echo 'selected'; ?>>Pensiun</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-row mb-3">
                                            <div class="col-md-6">
                                                <label>Pendidikan Ibu</label>
                                                <select class="form-control" name="pendidikan_ibu" disabled>
                                                    <option value="SD" <?php if (isset($ambil['pendidikan_ibu']) && $ambil['pendidikan_ibu'] == 'SD') echo 'selected'; ?>>SD</option>
                                                    <option value="SMP" <?php if (isset($ambil['pendidikan_ibu']) && $ambil['pendidikan_ibu'] == 'SMP') echo 'selected'; ?>>SMP</option>
                                                    <option value="SMA" <?php if (isset($ambil['pendidikan_ibu']) && $ambil['pendidikan_ibu'] == 'SMA') echo 'selected'; ?>>SMA/SMK/Sederajat</option>
                                                    <option value="S1" <?php if (isset($ambil['pendidikan_ibu']) && $ambil['pendidikan_ibu'] == 'S1') echo 'selected'; ?>>S1/Sederajat</option>
                                                    <option value="S2" <?php if (isset($ambil['pendidikan_ibu']) && $ambil['pendidikan_ibu'] == 'S2') echo 'selected'; ?>>S2</option>
                                                    <option value="S3" <?php if (isset($ambil['pendidikan_ibu']) && $ambil['pendidikan_ibu'] == 'S3') echo 'selected'; ?>>S3</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label>Alamat Lengkap</label>
                                            <textarea name="alamat_ibu" class="form-control" readonly><?php echo $ambil['alamat_ibu'] ?></textarea>
                                        </div>


                                        <div class="form-group mb-3">
                                            <label>No Telepon Ibu</label>
                                            <input name="no_telepon_ibu" type="text" class="form-control" value="<?php echo $ambil['no_telepon_ibu'] ?>" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="report.php?u=<?php echo $ambil['nama_lengkap'] ?>" class="btn btn-primary">Lihat Bukti Pendaftaran</a>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            </form>
        </div>
        <!-- row area start-->
    </div>
    </div>
    <!-- main content area end -->
    <!-- footer area start-->
    <footer>
        <div class="footer-area">
            <p>PPDB Online TK AL-FURQON</p>
        </div>
    </footer>
    <!-- footer area end-->
    </div>
    <!-- page container area end -->

    <!-- jquery latest version -->
    <script src="../assets/js/vendor/jquery-2.2.4.min.js"></script>
    <!-- bootstrap 4 js -->
    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/owl.carousel.min.js"></script>
    <script src="../assets/js/metisMenu.min.js"></script>
    <script src="../assets/js/jquery.slimscroll.min.js"></script>
    <script src="../assets/js/jquery.slicknav.min.js"></script>

    <!-- start chart js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.2/Chart.min.js"></script>
    <!-- start highcharts js -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <!-- start zingchart js -->
    <script src="https://cdn.zingchart.com/zingchart.min.js"></script>
    <script>
        zingchart.MODULESDIR = "https://cdn.zingchart.com/modules/";
        ZC.LICENSE = ["569d52cefae586f634c54f86dc99e6a9", "ee6b7db5b51705a13dc2339db3edaf6d"];
    </script>
    <!-- all line chart activation -->
    <script src="../assets/js/line-chart.js"></script>
    <!-- all pie chart -->
    <script src="../assets/js/pie-chart.js"></script>
    <!-- others plugins -->
    <script src="../assets/js/plugins.js"></script>
    <script src="../assets/js/scripts.js"></script>
</body>

</html>