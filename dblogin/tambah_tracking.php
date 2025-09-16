<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_surat = $_POST['nomor_surat'];
    $jenis = $_POST['jenis'];
    $tanggal = $_POST['tanggal'];
    $asal_surat = $_POST['asal_surat'];
    $tujuan_surat = $_POST['tujuan_surat'];
    $perihal = $_POST['perihal'];
    $status = $_POST['status'];

    // Upload file
    $fileName = '';
    if (!empty($_FILES['file']['name'])) {
        $fileName = time().'_'.basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], 'uploads/'.$fileName);
    }

    $sql = "INSERT INTO tracking_surat (nomor_surat, jenis, tanggal, asal_surat, tujuan_surat, perihal, status, file)
            VALUES ('$nomor_surat', '$jenis', '$tanggal', '$asal_surat', '$tujuan_surat', '$perihal', '$status', '$fileName')";
    mysqli_query($Koneksi, $sql);

    header('Location: tracking_surat.php');
    exit;
}
?>
