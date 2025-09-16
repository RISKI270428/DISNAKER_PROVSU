<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor = mysqli_real_escape_string($Koneksi, $_POST['nomor_surat']);
    $asal  = mysqli_real_escape_string($Koneksi, $_POST['asal_surat']);
    $tujuan= mysqli_real_escape_string($Koneksi, $_POST['tujuan']);
    $tanggal = $_POST['tanggal'];
    $perihal = mysqli_real_escape_string($Koneksi, $_POST['perihal']);

    $filename = '';
    if (!empty($_FILES['file']['name'])) {
        $filename = time().'_'.basename($_FILES['file']['name']);
        $target = 'uploads/'.$filename;
        move_uploaded_file($_FILES['file']['tmp_name'], $target);
    }

    $sql = "INSERT INTO surat_keluar (nomor_surat, asal_surat, tujuan, tanggal, perihal, file)
            VALUES ('{$nomor}','{$asal}','{$tujuan}','{$tanggal}','{$perihal}','{$filename}')";
    mysqli_query($Koneksi, $sql);
}

header('Location: surat_keluar.php');
exit;
?>