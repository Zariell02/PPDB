<?php
include('../dbconnect.php');
$u = $_GET['u'];
$cekdulu = mysqli_query($conn, "select * from data_peserta where nama_lengkap='$u'");
$ambil = mysqli_fetch_array($cekdulu);

require_once("../dompdf/autoload.inc.php");

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$html = '<style>
            body { font-family: Arial, sans-serif; }
            .container { margin: 0px; }
            .header { text-align: center; margin-bottom: 0px; }
            .header h3 { margin: 0; }
            th, td { padding: 5px; text-align: left; margin:10px;}
            
           
         </style>';
$html .= '<div class="container">';
$html .= '<div class="header"><h3>YAYASAN MASJID AL-FURQON</h3></div><br>';
$html .= '<div class="header"><h3>Daftar Pendaftaran TK AL-FURQON (Berbasis Online)</h3></div>';
$html .= '<div class="header"><h4>Jl.Penegak II No.1 Palmeriam Matraman</h4></div><br>';
$html .= '<div class="header"><h4>Telp : 8515385-Jakarta Timur</h4></div><br><br>';
$html .= '<hr><br>';

$html .= '<h2>Data Pribadi</h2><br><br>';
$html .= '<table>
             <tr>
              <th>NIK</th>
              <td>' . $ambil['nik'] . '</td>
            </tr>
            <tr>
              <th>Nama Lengkap</th>
              <td>' . $ambil['nama_lengkap'] . '</td>
            </tr>
            <tr>
              <th>Nama Panggilan</th>
              <td>' . $ambil['nama_panggilan'] . '</td>
            </tr>
            <tr>
              <th>Jenis Kelamin</th>
              <td>' . $ambil['jenis_kelamin'] . '</td>
            </tr>
            <tr>
              <th>Tempat Lahir</th>
              <td>' . $ambil['tempat_lahir'] . '</td>
            </tr>
            <tr>
              <th>Tanggal Lahir</th>
              <td>' . $ambil['tanggal_lahir'] . '</td>
            </tr>
            <tr>
              <th>Alamat Lengkap</th>
              <td>' . $ambil['alamat'] . '</td>
            </tr>
            <tr>
              <th>Agama</th>
              <td>' . $ambil['agama'] . '</td>
            </tr>
            <tr>
              <th>Anak Ke-</th>
              <td>' . $ambil['anak_ke'] . '</td>
            </tr>
            <tr>
              <th>Jumlah Saudara</th>
              <td>' . $ambil['jumlah_saudara'] . '</td>
            </tr>
            <tr>
              <th>Status Keluarga</th>
              <td>' . $ambil['status_keluarga'] . '</td>
            </tr>
          </table>';

$html .= '<h2>Data Orang Tua</h2> <br><br> ';
$html .= '<table>
            <tr>
              <th>NIK Ayah</th>
              <td>' . $ambil['nik_ayah'] . '</td>
            </tr>
            <tr>
              <th>Nama Ayah</th>
              <td>' . $ambil['nama_ayah'] . '</td>
            </tr>
            <tr>
              <th>Pendidikan Ayah</th>
              <td>' . $ambil['pendidikan_ayah'] . '</td>
            </tr>
            <tr>
              <th>Pekerjaan Ayah</th>
              <td>' . $ambil['pekerjaan_ayah'] . '</td>
            </tr>
            <tr>
              <th>Alamat Ayah</th>
              <td>' . $ambil['alamat_ayah'] . '</td>
            </tr>
            <tr>
              <th>No Telepon Ayah</th>
              <td>' . $ambil['no_telepon_ayah'] . '</td>
            </tr>
            <tr>
              <th>NIK_Ibu</th>
              <td>' . $ambil['nik_ibu'] . '</td>
            </tr>
            <tr>
              <th>Nama Ibu</th>
              <td>' . $ambil['nama_ibu'] . '</td>
            </tr>
            <tr>
              <th>Pendidikan Ibu</th>
              <td>' . $ambil['pendidikan_ibu'] . '</td>
            </tr>
            <tr>
              <th>Pekerjaan Ibu</th>
              <td>' . $ambil['pekerjaan_ibu'] . '</td>
            </tr>
            <tr>
              <th>Alamat Ibu</th>
              <td>' . $ambil['alamat_ibu'] . '</td>
            </tr>
            <tr>
              <th>No Telepon Ibu</th>
              <td>' . $ambil['no_telepon_ibu'] . '</td>
            </tr>
          </table>';

$html .= '</div>';
$html .= '</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream($u . '.pdf');
