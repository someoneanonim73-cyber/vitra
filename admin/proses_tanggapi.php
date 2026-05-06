<?php
include 'auth.php';
include __DIR__ . '/../koneksi.php';

$id = $_POST['id'];
$tanggapan = $_POST['tanggapan'];
$status = $_POST['status'];

mysqli_query($koneksi, "UPDATE aspirasi SET status='$status', feedback='$tanggapan' WHERE id_pelaporan='$id'");

header("Location: dashboard.php?page=pengaduan");
?>
