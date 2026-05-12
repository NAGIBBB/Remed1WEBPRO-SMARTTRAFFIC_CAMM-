<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM monitoring WHERE id='$id'"));

if(isset($_POST['update'])){

    $lokasi = $_POST['lokasi_cctv'];
    $waktu = $_POST['waktu_monitoring'];
    $jumlah = $_POST['jumlah_kendaraan'];
    $deskripsi = $_POST['deskripsi'];

    if($jumlah <= 20){
        $status = "Lancar";
    } elseif($jumlah <= 50){
        $status = "Padat";
    } else {
        $status = "Macet";
    }

    $namaFile = $data['foto_bukti'];

    if($_FILES['foto_bukti']['name'] != ""){

        $namaBaru = $_FILES['foto_bukti']['name'];
        $tmp = $_FILES['foto_bukti']['tmp_name'];

        move_uploaded_file($tmp, 'uploads/'.$namaBaru);

        $namaFile = $namaBaru;
    }

    $query = "UPDATE monitoring SET
                lokasi_cctv='$lokasi',
                waktu_monitoring='$waktu',
                jumlah_kendaraan='$jumlah',
                status_kemacetan='$status',
                deskripsi='$deskripsi',
                foto_bukti='$namaFile'
                WHERE id='$id'";

    mysqli_query($conn, $query);

    header("Location: monitoring.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="card p-4">
        <h2>Edit Monitoring</h2>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Lokasi CCTV</label>
                <input type="text"
                       name="lokasi_cctv"
                       class="form-control"
                       value="<?= $data['lokasi_cctv']; ?>">
            </div>

            <div class="mb-3">
                <label>Waktu Monitoring</label>
                <input type="datetime-local"
                       name="waktu_monitoring"
                       class="form-control"
                       value="<?= date('Y-m-d\TH:i', strtotime($data['waktu_monitoring'])); ?>">
            </div>

            <div class="mb-3">
                <label>Jumlah Kendaraan</label>
 <input type="number"
                       name="jumlah_kendaraan"
                       class="form-control"
                       value="<?= $data['jumlah_kendaraan']; ?>">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"><?= $data['deskripsi']; ?></textarea>
            </div>

            <div class="mb-3">
                <label>Foto Baru</label>
                <input type="file"
                       name="foto_bukti"
                       class="form-control">
            </div>

            <button type="submit"
                    name="update"
                    class="btn btn-primary">
                Update
            </button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
