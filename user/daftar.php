

<?php
session_start(); 
include '../dbconnect.php';
include '../cek.php';
if ($role !== 'User') {
    header("location:../login.php");
};

$userid = $_SESSION['userid'];
include 'submit.php';

//cek dulu sudah pernah submit belum
$cekdulu = mysqli_query($conn, "SELECT * FROM data_peserta WHERE userid='$userid'");
$lihathasil = mysqli_num_rows($cekdulu);

//kalau udah pernah submit
if ($lihathasil > 0) {
    header("location:mydata.php");
} else {
};

?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Richard's Lab: Pendaftaran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="../assets/images/icon/favicon.ico">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/themify-icons.css">
    <link rel="stylesheet" href="../assets/css/metisMenu.css">
    <link rel="stylesheet" href="../assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../assets/css/slicknav.min.css">
    <link rel="stylesheet" href="../assets/select2-4.0.6-rc.1/dist/css/select2.min.css">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-144808195-1"></script>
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
            </div>`
            <div class="main-menu">
                <div class="menu-inner">
                    <nav>
                        <ul class="metismenu" id="menu">
                            <li><a href="index.php"><span>Dashboard</span></a></li>
                            <li class="active">
                                <a href="form.html"><i class="ti-layout"></i><span>Pendaftaran</span></a>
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
                                        Selamat datang di sistem informasi Penerimaan Peserta Didik Baru (PPDB) Online.
                                        <br>Sistem ini disusun oleh Richard's Lab
                                        <br><br>
                                        Panduan Pendaftaran:
                                        <br>1. Isi seluruh formulir yang ditampilkan kemudian periksa kembali, pastikan tidak ada data yang salah.
                                        <br>2. Klik submit, kemudian klik Confirm. Setelah di-confirm, data tidak dapat diubah kembali.
                                        <br>3. Jika sudah, bukti pendaftaran akan ditampilkan dan dapat diunduh menjadi PDF
                                        <br>
                                        <br>*Note: Pihak sekolah baru akan menerima data Anda setelah Anda klik 'Confirm'
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="post" enctype="multipart/form-data">
                    <div class="container mt-5 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-sm-flex justify-content-between align-items-center mb-4">
                                    <h2>Data Pribadi</h2>
                                    <p class="text-danger">* Data yang telah diinput tidak dapat diubah kembali, harap isi dengan teliti dan benar</p>
                                </div>
                                <div class="market-status-table mt-4">
                                    <div class="table-responsive" style="overflow-x:hidden;">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label>NIK*</label>
                                            <input name="nik" type="text" class="form-control" placeholder="NIK" maxlength="16" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Nama Lengkap</label>
                                        <input name="nama_lengkap" type="text" class="form-control" placeholder="Nama Lengkap" maxlength="40" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Nama Panggilan</label>
                                        <input name="nama_panggilan" type="text" class="form-control" placeholder="Nama Panggilan" maxlength="20" required>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Jenis Kelamin*</label>
                                        <select class="form-control" name="jenis_kelamin" required>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Agama*</label>
                                        <select class="form-control" name="agama" required>
                                            <option value="Islam">Islam</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Tempat Lahir*</label>
                                        <input name="tempat_lahir" type="text" class="form-control" placeholder="Tempat Lahir" maxlength="20" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Tanggal Lahir*</label>
                                        <input name="tanggal_lahir" type="date" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Anak Ke-</label>
                                        <input name="anak_ke" type="number" class="form-control" placeholder="Anak Ke-" min="1" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Jumlah Saudara</label>
                                        <input name="jumlah_saudara" type="number" class="form-control" placeholder="Jumlah Saudara" min="0" required>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" placeholder="Alamat" rows="3" required></textarea>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Status Keluarga</label>
                                        <select class="form-control" name="status_keluarga" required>
                                            <option value="Anak Kandung">Anak Kandung</option>
                                            <option value="Anak Tiri">Anak Tiri</option>
                                            <option value="Anak Angkat">Anak Angkat</option>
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
                                <h4>Data Ayah</h4>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label>NIK Ayah*</label>
                                            <input name="nik_ayah" type="text" class="form-control" placeholder="nik_ayah" maxlength="16">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label>Nama Ayah*</label>
                                            <input name="nama_ayah" type="text" class="form-control" placeholder="nama_ayah" maxlength="40">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Tempat Lahir*</label>
                                        <input name="tempat_lahir_ayah" type="text" class="form-control" placeholder="Tempat Lahir Ayah" maxlength="20" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Tanggal Lahir*</label>
                                        <input name="tanggal_lahir_ayah" type="date" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Agama Ayah*</label>
                                        <select class="form-control" name="agama_ayah" required>
                                            <option value="Islam">Islam</option>

                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Pekerjaan Ayah</label>
                                        <select class="form-control" name="pekerjaan_ayah">
                                            <option value="Tidak Bekerja">Tidak Bekerja</option>
                                            <option value="PNS">PNS</option>
                                            <option value="Wiraswasta">Wiraswasta</option>
                                            <option value="Pegawai Swasta">Pegawai Swasta</option>
                                            <option value="PHL">Pekerja Harian Lepas</option>
                                            <option value="TNI/Polri">TNI/Polri</option>
                                            <option value="Buruh">Buruh</option>
                                            <option value="Pensiun">Pensiun</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Pendidikan Ayah</label>
                                        <select class="form-control" name="pendidikan_ayah">
                                            <option value="SD">SD</option>
                                            <option value="SMP">SMP</option>
                                            <option value="SMA">SMA/SMK/Sederajat</option>
                                            <option value="S1">S1/Sederajat</option>
                                            <option value="S2">S2</option>
                                            <option value="S3">S3</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Alamat Lengkap</label>
                                    <textarea name="alamat_ayah" class="form-control" placeholder="Alamat Ayah" rows="3" required></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label>No Telepon Ayah</label>
                                    <input name="no_telepon_ayah" type="text" class="form-control" placeholder="No Telepon Ayah" maxlength="15">
                                </div>

                                <hr>

                                <!-- Data Ibu -->
                                <h4>Data Ibu</h4>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label>NIK Ibu*</label>
                                            <input name="nik_ibu" type="text" class="form-control" placeholder="nik_ibu" maxlength="16">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label>Nama Ibu*</label>
                                            <input name="nama_ibu" type="text" class="form-control" placeholder="nama_ibu" maxlength="40">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Tempat Lahir*</label>
                                        <input name="tempat_lahir_ibu" type="text" class="form-control" placeholder="Tempat Lahir Ibu" maxlength="20" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Tanggal Lahir*</label>
                                        <input name="tanggal_lahir_ibu" type="date" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Agama Ibu*</label>
                                        <select class="form-control" name="agama_ibu" required>
                                            <option value="Islam">Islam</option>

                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Pekerjaan Ibu</label>
                                        <select class="form-control" name="pekerjaan_ibu">
                                            <option value="Tidak Bekerja">Ibu Rumah Tangga</option>
                                            <option value="PNS">PNS</option>
                                            <option value="Wiraswasta">Wiraswasta</option>
                                            <option value="Pegawai Swasta">Pegawai Swasta</option>
                                            <option value="PHL">Pekerja Harian Lepas</option>
                                            <option value="TNI/Polri">TNI/Polri</option>
                                            <option value="Buruh">Buruh</option>
                                            <option value="Pensiun">Pensiun</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row mb-3">
                                    <div class="col-md-6">
                                        <label>Pendidikan Ibu</label>
                                        <select class="form-control" name="pendidikan_ibu">
                                            <option value="SD">SD</option>
                                            <option value="SMP">SMP</option>
                                            <option value="SMA">SMA/SMK/Sederajat</option>
                                            <option value="S1">S1/Sederajat</option>
                                            <option value="S2">S2</option>
                                            <option value="S3">S3</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Alamat Lengkap</label>
                                    <textarea name="alamat_ibu" class="form-control" placeholder="Alamat Ibu" rows="3" required></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label>No Telepon Ibu</label>
                                    <input name="no_telepon_ibu" type="text" class="form-control" placeholder="No Telepon Ibu" maxlength="15">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" name="submit" class="btn btn-primary" value="Simpan">
                        </div>
                    </div>
            </div>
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
    <script src="../assets/select2-4.0.6-rc.1/dist/js/select2.min.js"></script>
    <script src="../assets/select2-4.0.6-rc.1/dist/js/i18n/id.js"></script>
    <script src="../assets/js/app.js"></script>
</body>

</html>