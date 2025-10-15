<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');
$current_date = date('Y-m-d');
$ppdb_start_date = '2024-07-01';
$ppdb_end_date = '2024-07-29';

// Tentukan status PPDB
$ppdb_open = ($current_date >= $ppdb_start_date && $current_date <= $ppdb_end_date);

if (!isset($_SESSION['ppdb_status'])) {
    $_SESSION['ppdb_status'] = $ppdb_open ? 'open' : 'closed';
}

// Fungsi untuk memeriksa apakah PPDB ditutup
function isPPDBClosed() {
    // Gunakan variabel global $_SESSION di dalam fungsi
    return isset($_SESSION['ppdb_status']) && $_SESSION['ppdb_status'] === 'closed';
}

// Jika Anda perlu memeriksa status PPDB terbuka
function isPPDBOpen() {
    // Gunakan variabel global $_SESSION di dalam fungsi
    return isset($_SESSION['ppdb_status']) && $_SESSION['ppdb_status'] === 'open';
}

// Debugging untuk memastikan status PPDB


?>
