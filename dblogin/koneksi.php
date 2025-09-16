<?php
$Koneksi = mysqli_connect("localhost","root","","dblogin");
if (!$Koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>