<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}

include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Cek file yang terkait dengan surat ini
    $res = mysqli_query($Koneksi, "SELECT file FROM surat_masuk WHERE id = $id");
    if ($row = mysqli_fetch_assoc($res)) {
        if (!empty($row['file']) && file_exists("uploads/" . $row['file'])) {
            unlink("uploads/" . $row['file']); // hapus file fisik
        }
    }

    // Hapus data dari database
    $query = "DELETE FROM surat_masuk WHERE id = $id";
    if (mysqli_query($Koneksi, $query)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='surat_masuk.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='surat_masuk.php';</script>";
    }
} else {
    header("Location: surat_masuk.php");
    exit;
}
?>
