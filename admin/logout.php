<?php
session_start();

unset($_SESSION['login'], $_SESSION['admin_logged_in'], $_SESSION['admin_username']);

// Hapus semua session jika sudah tidak ada data lain yang dipakai
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: ../login-admin.php");
exit();
?>
