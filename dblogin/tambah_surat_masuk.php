<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}

include 'koneksi.php';

// Ambil data dari form
$nomor_berturut   = mysqli_real_escape_string($Koneksi, $_POST['nomor_berturut']);
$nomor_surat      = mysqli_real_escape_string($Koneksi, $_POST['nomor_surat']);
$pengirim       = mysqli_real_escape_string($Koneksi, $_POST['pengirim']);
$tanggal_surat    = mysqli_real_escape_string($Koneksi, $_POST['tanggal_surat']);
$perihal          = mysqli_real_escape_string($Koneksi, $_POST['perihal']);

// Upload file jika ada
$filename = "";
if (!empty($_FILES['file']['name'])) {
    $target_dir  = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $filename    = time() . "_" . basename($_FILES["file"]["name"]);
    $target_file = $target_dir . $filename;

    if (!move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
        echo "<script>alert('Gagal upload file!'); window.location='surat_masuk.php';</script>";
        exit;
    }
}

// Simpan ke database
$query = "INSERT INTO surat_masuk 
          (nomor_berturut, nomor_surat, pengirim, tanggal_surat, perihal, file) 
          VALUES 
          ('$nomor_berturut', '$nomor_surat', '$pengirim', '$tanggal_surat', '$perihal', '$filename')";

if (mysqli_query($Koneksi, $query)) {
    echo "<script>alert('Data berhasil ditambahkan!'); window.location='surat_masuk.php';</script>";
} else {
    echo "Error: " . mysqli_error($Koneksi);
}
?>
