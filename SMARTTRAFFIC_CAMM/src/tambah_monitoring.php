<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$error = "";

if(isset($_POST['simpan'])){

    $user_id = $_SESSION['id'];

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

    $namaFile = $_FILES['foto_bukti']['name'];
    $tmp = $_FILES['foto_bukti']['tmp_name'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png'];

    if(empty($lokasi) || empty($waktu) || empty($jumlah) || empty($deskripsi)){

        $error = "Semua field wajib diisi";

    } elseif(!is_numeric($jumlah)){

        $error = "Jumlah kendaraan harus berupa angka";

    } elseif(!in_array($ext, $allowed)){

        $error = "Format file harus JPG, JPEG, atau PNG";

    } else {

        move_uploaded_file($tmp, 'uploads/'.$namaFile);

        $query = "INSERT INTO monitoring
        (user_id,lokasi_cctv,waktu_monitoring,jumlah_kendaraan,status_kemacetan,deskripsi,foto_bukti)

        VALUES

        ('$user_id','$lokasi','$waktu','$jumlah','$status','$deskripsi','$namaFile')";

        mysqli_query($conn, $query);

        header("Location: monitoring.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Tambah Monitoring</title>

    <link rel="stylesheet" href="assets/style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="card p-4">

        <h2>Tambah Monitoring</h2>

        <?php if($error != "") { ?>

            <div class="alert alert-danger">
                <?= $error; ?>
            </div>

        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">

                <label>Lokasi CCTV</label>

                <input type="text"
                       name="lokasi_cctv"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Waktu Monitoring</label>

                <input type="datetime-local"
                       name="waktu_monitoring"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Jumlah Kendaraan</label>

                <input type="number"
                       name="jumlah_kendaraan"
                       class="form-control"
                       min="0"
                       required>

            </div>

            <div class="mb-3">

                <label>Deskripsi</label>

                <textarea name="deskripsi"
                          class="form-control"
                          required></textarea>

            </div>

            <div class="mb-3">

                <label>Foto Bukti</label>

                <input type="file"
                       name="foto_bukti"
                       class="form-control"
                       accept=".jpg,.jpeg,.png"
                       required>

                <small class="text-muted">
                    Hanya file JPG, JPEG, dan PNG yang diizinkan
                </small>

            </div>

            <button type="submit"
                    name="simpan"
                    class="btn btn-success">

                Simpan

            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>