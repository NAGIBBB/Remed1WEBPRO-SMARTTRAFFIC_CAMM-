<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$nama = $_SESSION['nama'];

$total = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM monitoring WHERE user_id='$user_id'"));

$lancar = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM monitoring
     WHERE status_kemacetan='Lancar' AND user_id='$user_id'"));

$padat = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM monitoring
     WHERE status_kemacetan='Padat' AND user_id='$user_id'"));

$macet = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM monitoring
     WHERE status_kemacetan='Macet' AND user_id='$user_id'"));

$dataTerbaru = mysqli_query($conn,
    "SELECT * FROM monitoring
     WHERE user_id='$user_id'
     ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link rel="stylesheet" href="assets/style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <h2>Selamat Datang, <?= $nama; ?></h2>

    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card p-3 bg-primary text-white">
                <h4>Total Monitoring</h4>
                <h2><?= $total['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 bg-success text-white">
                <h4>Lancar</h4>
                <h2><?= $lancar['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 bg-warning text-dark">
                <h4>Padat</h4>
                <h2><?= $padat['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 bg-danger text-white">
                <h4>Macet</h4>
                <h2><?= $macet['total']; ?></h2>
            </div>
        </div>

    </div>

    <div class="card mt-4 p-3">

        <h4>Data Monitoring Terbaru</h4>

        <table class="table table-bordered table-striped">

            <tr>
                <th>Lokasi</th>
                <th>Waktu</th>
                <th>Status</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($dataTerbaru)) { ?>

            <tr>
                <td><?= $row['lokasi_cctv']; ?></td>
                <td><?= $row['waktu_monitoring']; ?></td>
                <td><?= $row['status_kemacetan']; ?></td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>