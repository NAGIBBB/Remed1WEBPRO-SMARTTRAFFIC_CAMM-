<?php
session_start();
include 'koneksi.php';

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    if(empty($email) || empty($password)){

        $error = "Email dan password wajib diisi";

    } else {

        $query = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0){

            $data = mysqli_fetch_assoc($result);

            if(password_verify($password, $data['password'])){

                $_SESSION['id'] = $data['id'];
                $_SESSION['nama'] = $data['nama'];

                header("Location: dashboard.php");
                exit;

            } else {

                $error = "Password salah";

            }

        } else {

            $error = "Email tidak ditemukan";

        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    <link rel="stylesheet" href="assets/style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card p-4 col-md-6 mx-auto">

        <h2 class="text-center mb-4">Login</h2>

        <?php if(isset($_SESSION['logout'])) { ?>

            <div class="alert alert-success">
                <?= $_SESSION['logout']; ?>
            </div>

        <?php unset($_SESSION['logout']); } ?>

        <?php if($error != "") { ?>

            <div class="alert alert-danger">
                <?= $error ?>
            </div>

        <?php } ?>

        <form method="POST">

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
                    name="login"
                    class="btn btn-success w-100">

                Login

            </button>

        </form>

        <p class="mt-3 text-center">

            Belum punya akun?

            <a href="register.php">Register</a>

        </p>

    </div>

</div>

</body>
</html>