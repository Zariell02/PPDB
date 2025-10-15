<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include './dbconnect.php';
include './php/check_ppdb_status.php';

$alert = '';
if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];

    if ($role == 'Admin') {
        error_log("Redirecting to admin");
        header("Location: admin");
        exit();
    } else {
        if (isPPDBClosed()) {
            error_log("PPDB closed, redirecting to ppdb_closed.php");
            header("Location: ppdb_closed.php");
            exit();
        } else {
            error_log("Redirecting to user");
            header("Location: user");
            exit();
        }
    }
}

if (isset($_POST['btn-login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (!preg_match("/@gmail\.com$/", $email)) {
        echo "<div class='alert alert-warning'>Email harus menggunakan @gmail.com</div>
              <meta http-equiv='refresh' content='2'>";
    } else {
        // Log domain check for debugging purposes
        error_log("Email domain is @gmail.com");

        // Check for admin account
        $cariadmin = mysqli_query($conn, "SELECT * FROM admin WHERE adminemail='$email'");
        $cekadmin = mysqli_num_rows($cariadmin);

        if ($cekadmin > 0) {
            $data = mysqli_fetch_assoc($cariadmin);
            if ($password == $data['adminpassword']) {
                $_SESSION['email'] = $data['adminemail'];
                $_SESSION['role'] = "Admin";
    
                header("Location: admin");
                exit();
            } else {
                echo "<div class='alert alert-warning'>Username atau Password salah</div>
                      <meta http-equiv='refresh' content='2'>";
            }
        } else {
            // Check for user account
            if (isPPDBOpen()) {
                $cariuser = mysqli_query($conn, "SELECT * FROM user WHERE useremail='$email'");
                $cekuser = mysqli_num_rows($cariuser);

      

                if ($cekuser > 0) {
                    $data = mysqli_fetch_assoc($cariuser);
                    error_log("User Data: " . print_r($data, true));
                    if ($password == $data['userpassword']) {
                        $_SESSION['email'] = $data['useremail'];
                        $_SESSION['userid'] = $data['userid'];
                        $_SESSION['role'] = "User";
            
                        header("Location: user");
                        exit();
                    } else {
                        echo "<div class='alert alert-warning'>Username atau Password salah</div>
                              <meta http-equiv='refresh' content='2'>";
                    }
                } else {
                    echo "<div class='alert alert-warning'>Username atau Password salah</div>
                          <meta http-equiv='refresh' content='2'>";
                }
            } else {
                echo "<div class='alert alert-warning'>PPDB sudah ditutup</div>
                      <meta http-equiv='refresh' content='2'>";
            }
        }
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
	<title>Login PPDB</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="images/icons/favicon.ico" />
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	<!--===============================================================================================-->
</head>

<body style="background-color: #666666;">

	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">

				<!-- Notifikasi -->
				<div id="notification" class="alert alert-danger" role="alert" style="display: none;"></div>
				<form class="login100-form validate-form" method="post" action="">
					<span class="login100-form-title p-b-43">
						Login PPDB
					</span>

					<div class="wrap-input100 validate-input" data-validate="Valid email is required: ex@abc.xyz">
						<input type="email" class="input100" type="text" name="email">
						<span class="focus-input100"></span>
						<span class="label-input100">Email</span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Password is required">
						<input type="password" class="input100" type="password" name="password">
						<span class="focus-input100"></span>
						<span class="label-input100">Password</span>
					</div>

					<div class="flex-sb-m w-full p-t-3 p-b-32">
						<div class="contact100-form-checkbox">
							<input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
							<label class="label-checkbox100" for="ckb1">
								Remember me
							</label>
						</div>

						<div>
							<a href="#" class="txt1">
								Forgot Password?
							</a>
						</div>
					</div>
					<div class="container-login100-form-btn">
                        <button type="submit" class="login100-form-btn" name="btn-login">
                            Login
                        </button>
                    </div>

                    <?php if (!$ppdb_open): ?>
                    <div class="container-daftar100-form-btn">
                        <a class="login100-form-btn" href="./php/ppdb_closed.php">
                            Daftar (Closed)
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="container-daftar100-form-btn">
                        <a class="login100-form-btn" href="./Daftar.php">
                            Daftar
                        </a>
                    </div>
                    <?php endif; ?>


					<div class="container-daftar100-form-btn">
						<a class="login100-form-btn" href="./index.php">
							Home
						</a>
					</div>
				</form>

				<div class="login100-more" style="background-image: url('./assets/img/portfolio/f7.jpg');">
				</div>
			</div>
		</div>
	</div>

	<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/countdowntime/countdowntime.js"></script>
	<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>

</html>