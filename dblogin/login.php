<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($Koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($Koneksi, $_POST['password']);

    // Query cek user
    $sql = "SELECT * FROM tbllogin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($Koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('Username atau Password salah!'); window.location='login.html';</script>";
        exit;
    }
} else {
    // Jika langsung akses tanpa POST
    header("Location: login.html");
    exit;
}
?>
