<!-- cek apakah sudah login -->
	<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
	if(!isset($_SESSION['role'])){
		header("location:login.php");
	} else {
		$role = $_SESSION['role'];
	}
	?>