<?php
session_start();

$_SESSION['logout'] = "Berhasil logout";

session_destroy();

session_start();
$_SESSION['logout'] = "Berhasil logout";

header("Location: login.php");
exit;
?>