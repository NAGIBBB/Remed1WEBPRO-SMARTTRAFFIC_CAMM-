<?php
session_start();
include 'koneksi.php';

$error = "";

if(isset($_POST['register'])){

    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    if(empty($nama) || empty($email) || empty($password)){

        $error = "Semua field wajib diisi";

    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $error = "Format email tidak valid";

    } elseif(strlen($password) < 6){

        $error = "Password minimal 6 karakter";

    } else {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users(nama,email,password)
                  VALUES('$nama','$email','$passwordHash')";

        if(mysqli_query($conn, $query)){

            header("Location: login.php");
            exit;

        } else {

            $error = "Registrasi gagal";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link rel="stylesheet" href="assets/style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card p-4 col-md-6 mx-auto">

        <h2 class="text-center">Register</h2>

        <?php if($error != "") { ?>

            <div class="alert alert-danger">
                <?= $error ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label>Nama</label>

                <input type="text"
                       name="nama"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control">
            </div>

            <button type="submit"
                    name="register"
                    class="btn btn-primary w-100">

                Register

            </button>

        </form>

        <p class="mt-3 text-center">

            Sudah punya akun?

            <a href="login.php">Login</a>

        </p>

    </div>

</div>

</body>
</html>