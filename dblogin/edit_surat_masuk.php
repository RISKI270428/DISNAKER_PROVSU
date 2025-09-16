<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}
include 'koneksi.php';

// Redirect otomatis jika parameter tidak ada
if (!isset($_GET['nomor_berturut'])) {
    header("Location: surat_masuk.php");
    exit;
}

$id = (int)$_GET['nomor_berturut'];
$result = mysqli_query($Koneksi, "SELECT * FROM surat_masuk WHERE nomor_berturut=$id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan!");
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_surat   = mysqli_real_escape_string($Koneksi, $_POST['nomor_surat']);
    $pengirim      = mysqli_real_escape_string($Koneksi, $_POST['pengirim']);
    $tanggal_surat = mysqli_real_escape_string($Koneksi, $_POST['tanggal_surat']);
    $perihal       = mysqli_real_escape_string($Koneksi, $_POST['perihal']);

    $file = $data['file'];

    if (!empty($_FILES['file']['name'])) {
        $namaFile = time() . "_" . basename($_FILES['file']['name']);
        $tujuan = "uploads/" . $namaFile;

        // Validasi tipe file
        $allowed = ['pdf','doc','docx','xls','xlsx'];
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, $allowed)) {
            die("<script>alert('Format file tidak diperbolehkan!');window.history.back();</script>");
        }

        if (move_uploaded_file($_FILES['file']['tmp_name'], $tujuan)) {
            if (!empty($file) && file_exists("uploads/" . $file)) {
                unlink("uploads/" . $file);
            }
            $file = $namaFile;
        }
    }

    $update = "UPDATE surat_masuk 
               SET nomor_surat='$nomor_surat',
                   pengirim='$pengirim',
                   tanggal_surat='$tanggal_surat',
                   perihal='$perihal',
                   file='$file'
               WHERE nomor_berturut=$id";

    if (mysqli_query($Koneksi, $update)) {
        echo "<script>alert('Update Berhasil!');window.location='surat_masuk.php';</script>";
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($Koneksi);
    }
}
?>

