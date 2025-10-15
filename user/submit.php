<?php
if (isset($_POST['submit'])) {
    $nik = $_POST['nik'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $nama_panggilan = $_POST['nama_panggilan'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $anak_ke = $_POST['anak_ke'];
    $jumlah_saudara = $_POST['jumlah_saudara'];
    $status_keluarga = $_POST['status_keluarga'];
    $alamat = $_POST['alamat'];

    $nik_ayah = $_POST['nik_ayah'];
    $nama_ayah = $_POST['nama_ayah'];
    $tempat_lahir_ayah = $_POST['tempat_lahir_ayah'];
    $tanggal_lahir_ayah = $_POST['tanggal_lahir_ayah'];
    $agama_ayah = $_POST['agama_ayah'];
    $pekerjaan_ayah = $_POST['pekerjaan_ayah'];
    $pendidikan_ayah = $_POST['pendidikan_ayah'];
    $alamat_ayah = $_POST['alamat_ayah'];
    $no_telepon_ayah = $_POST['no_telepon_ayah'];

    $nik_ibu = $_POST['nik_ibu'];
    $nama_ibu = $_POST['nama_ibu'];
    $tempat_lahir_ibu = $_POST['tempat_lahir_ibu'];
    $tanggal_lahir_ibu = $_POST['tanggal_lahir_ibu'];
    $agama_ibu = $_POST['agama_ibu'];
    $pekerjaan_ibu = $_POST['pekerjaan_ibu'];
    $pendidikan_ibu = $_POST['pendidikan_ibu'];
    $alamat_ibu = $_POST['alamat_ibu'];
    $no_telepon_ibu = $_POST['no_telepon_ibu'];


    $userid = $_SESSION['userid'];
    $result = mysqli_query($conn, "SELECT userid FROM user WHERE userid = '$userid'");
    if (mysqli_num_rows($result) == 0) {
        die('User ID does not exist.');
    }

    $submitdata = mysqli_query($conn, "INSERT INTO data_peserta (userid,nik,nama_lengkap, nama_panggilan, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, anak_ke, jumlah_saudara, status_keluarga, alamat, nik_ayah, nama_ayah, tempat_lahir_ayah, tanggal_lahir_ayah, agama_ayah, pekerjaan_ayah, pendidikan_ayah, alamat_ayah, no_telepon_ayah, nik_ibu, nama_ibu, tempat_lahir_ibu, tanggal_lahir_ibu, agama_ibu, pekerjaan_ibu, pendidikan_ibu, alamat_ibu, no_telepon_ibu) 
    VALUES ('$userid','$nik','$nama_lengkap', '$nama_panggilan', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$agama', $anak_ke, $jumlah_saudara, '$status_keluarga', '$alamat','$nik_ayah', '$nama_ayah', '$tempat_lahir_ayah', '$tanggal_lahir_ayah', '$agama_ayah', '$pekerjaan_ayah', '$pendidikan_ayah', '$alamat_ayah', '$no_telepon_ayah', '$nik_ibu', '$nama_ibu', '$tempat_lahir_ibu', '$tanggal_lahir_ibu', '$agama_ibu', '$pekerjaan_ibu', '$pendidikan_ibu', '$alamat_ibu', '$no_telepon_ibu')");

    if ($submitdata) {
        echo "<div class='alert alert-success'>Berhasil submit data.</div>
              <meta http-equiv='refresh' content='2; url=daftar.php'/>";
    } else {
        echo "<div class='alert alert-warning'>Gagal submit data: " . mysqli_error($conn) . "</div>
                      <meta http-equiv='refresh' content='3; url=daftar.php'/>";
    }
}

// Update logic
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $alamat = $_POST['alamat'];
    $alamat_ayah = $_POST['alamat_ayah'];
    $alamat_ibu = $_POST['alamat_ibu'];
    $no_telepon_ayah = $_POST['no_telepon_ayah'];
    $pekerjaan_ayah = $_POST['pekerjaan_ayah'];
    $pendidikan_ayah = $_POST['pendidikan_ayah'];
    $no_telepon_ibu = $_POST['no_telepon_ibu'];
    $pekerjaan_ibu = $_POST['pekerjaan_ibu'];
    $pendidikan_ibu = $_POST['pendidikan_ibu'];

    $update = mysqli_query($conn, "UPDATE data_peserta SET alamat='$alamat',alamat_ayah='$alamat_ayah' , alamat_ibu='$alamat_ibu', no_telepon_ayah='$no_telepon_ayah', pekerjaan_ayah='$pekerjaan_ayah', pendidikan_ayah='$pendidikan_ayah', no_telepon_ibu='$no_telepon_ibu', pekerjaan_ibu='$pekerjaan_ibu', pendidikan_ibu='$pendidikan_ibu' WHERE userid='$id'");

    if ($update) {
        echo "<div class='alert alert-success'>Berhasil update data.</div>";
        echo "<meta http-equiv='refresh' content='1; url=mydata.php'/>";
    } else {
        echo "<div class='alert alert-warning'>Gagal update data. Silakan coba lagi nanti.</div>";
        echo "<meta http-equiv='refresh' content='3; url=mydata.php'/>";
    }
}

// Confirm logic
date_default_timezone_set("Asia/Bangkok");
$today = date("Y-m-d"); //now

if (isset($_POST['ok'])) {
    $id = $_POST['id'];
    $updateaja = mysqli_query($conn, "UPDATE data_peserta SET status='Verified', tglkonfirmasi='$today' WHERE userid='$id'");

    if ($updateaja) {
        echo "<div class='alert alert-success'>Berhasil konfirmasi data.</div>";
        echo "<meta http-equiv='refresh' content='1; url=mydata.php'/>";
    } else {
        echo "<div class='alert alert-warning'>Gagal konfirmasi data. Silakan coba lagi nanti.</div>";
        echo "<meta http-equiv='refresh' content='3; url=mydata.php'/>";
    }
}
