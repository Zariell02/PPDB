<!doctype html>
<html class="no-js" lang="en">

<?php 
    include '../dbconnect.php';
    include '../cek.php';
    if($role!=='Admin'){
        header("location:../login.php");
    }
?>

<html>
<head>
<title>Data Formulir</title>
<link rel="icon" type="image/png" href="favicon.png">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-144808195-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-144808195-1');
</script>


<style>
     body {
            padding: 0;
            margin: 0;
        }
        .container {
            margin: 0;
            padding: 0;
        }
        .data-tables {
            margin: 0;
            padding: 0;
        }
        table {
            margin: 0;
            padding: 0;
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        thead th {
            background-color: #f2f2f2;
        }
        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tbody tr:hover {
            background-color: #ddd;
        }
        .scrollable-table {
            overflow-y: scroll;
            height: 400px; /* Sesuaikan tinggi sesuai kebutuhan */
        }
    </style>



</head>

<body>
    <div class="container">
    <h2>Data Formulir</h2>
    <h4>TK AL-FURQON</h4>
    <div class="data-tables datatable-dark">
        <table id="dataTable3" class="display" style="width:100%">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nik</th>
                    <th>Nama Lengkap</th>
                    <th>Nama Panggilan</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Agama</th>
                    <th>Anak Ke</th>
                    <th>Jumlah Saudara</th>
                    <th>Status Keluarga</th>
                    <th>Alamat</th>
                    <th>Nik Ayah</th>
                    <th>Nama Ayah</th>
                    <th>Tempat Lahir Ayah</th>
                    <th>Tanggal Lahir Ayah</th>
                    <th>Agama Ayah</th>
                    <th>Pekerjaan Ayah</th>
                    <th>Pendidikan Ayah</th>
                    <th>Alamat Ayah</th>
                    <th>No Telepon Ayah</th>
                    <th>Nik Ibu</th>
                    <th>Nama Ibu</th>
                    <th>Tempat Lahir Ibu</th>
                    <th>Tanggal Lahir Ibu</th>
                    <th>Agama Ibu</th>
                    <th>Pekerjaan Ibu</th>
                    <th>Pendidikan Ibu</th>
                    <th>Alamat Ibu</th>
                    <th>No Telepon Ibu</th>
                    <th>Status</th>
                    <th>Tanggal Konfirmasi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $form=mysqli_query($conn,"SELECT * FROM data_peserta ORDER BY userdataid ASC");
                $no=1;
                while($p=mysqli_fetch_array($form)) {
                ?>
                    <tr>
                        <td><?php echo $no++ ?></td>
                        <td><?php echo $p['nik'] ?></td>
                        <td><?php echo $p['nama_lengkap'] ?></td>
                        <td><?php echo $p['nama_panggilan'] ?></td>
                        <td><?php echo $p['tempat_lahir'] ?></td>
                        <td><?php echo $p['tanggal_lahir'] ?></td>
                        <td><?php echo $p['jenis_kelamin'] ?></td>
                        <td><?php echo $p['agama'] ?></td>
                        <td><?php echo $p['anak_ke'] ?></td>
                        <td><?php echo $p['jumlah_saudara'] ?></td>
                        <td><?php echo $p['status_keluarga'] ?></td>
                        <td><?php echo $p['alamat'] ?></td>
                        <td><?php echo $p['nik_ayah'] ?></td>
                        <td><?php echo $p['nama_ayah'] ?></td>
                        <td><?php echo $p['tempat_lahir_ayah'] ?></td>
                        <td><?php echo $p['tanggal_lahir_ayah'] ?></td>
                        <td><?php echo $p['agama_ayah'] ?></td>
                        <td><?php echo $p['pekerjaan_ayah'] ?></td>
                        <td><?php echo $p['pendidikan_ayah'] ?></td>
                        <td><?php echo $p['alamat_ayah'] ?></td>
                        <td><?php echo $p['no_telepon_ayah'] ?></td>
                        <td><?php echo $p['nik_ibu'] ?></td>
                        <td><?php echo $p['nama_ibu'] ?></td>
                        <td><?php echo $p['tempat_lahir_ibu'] ?></td>
                        <td><?php echo $p['tanggal_lahir_ibu'] ?></td>
                        <td><?php echo $p['agama_ibu'] ?></td>
                        <td><?php echo $p['pekerjaan_ibu'] ?></td>
                        <td><?php echo $p['pendidikan_ibu'] ?></td>
                        <td><?php echo $p['alamat_ibu'] ?></td>
                        <td><?php echo $p['no_telepon_ibu'] ?></td>
                        <td><?php echo $p['status'] ?></td>
                        <td><?php echo $p['tglkonfirmasi'] ?></td>
                    </tr>        
                <?php 
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#dataTable3').DataTable({
        dom: 'Bfrtip',
        buttons: [
           'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
});
</script>

<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>

</body>

</html>
