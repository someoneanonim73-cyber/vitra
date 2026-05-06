<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan hanya admin yang sudah login yang bisa mengakses halaman admin
$isAdminLoggedIn = isset($_SESSION['login'], $_SESSION['admin_logged_in'])
    && $_SESSION['login'] === true
    && $_SESSION['admin_logged_in'] === true;

if (!$isAdminLoggedIn) {
    header("Location: ../login-admin.php");
    exit();
}
?>
