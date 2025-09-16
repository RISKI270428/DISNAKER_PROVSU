<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}
include 'koneksi.php';

// Hitung total surat masuk
$total_surat_masuk = mysqli_fetch_assoc(
    mysqli_query($Koneksi, "SELECT COUNT(*) AS total FROM surat_masuk")
)['total'];

// Hitung total surat arsip
$total_surat_arsip = mysqli_fetch_assoc(
    mysqli_query($Koneksi, "SELECT COUNT(*) AS total FROM surat_arsip")
)['total'];

// Total semua surat
$total_surat = $total_surat_masuk + $total_surat_arsip;

// Hitung surat masuk belum approve
$total_masuk = mysqli_fetch_assoc(
    mysqli_query($Koneksi, "SELECT COUNT(*) AS total 
                            FROM tracking_surat 
                            WHERE jenis='Masuk' AND status='Proses'")
)['total'];

// Hitung surat arsip sukses
$total_arsip = mysqli_fetch_assoc(
    mysqli_query($Koneksi, "SELECT COUNT(*) AS total 
                            FROM tracking_surat 
                            WHERE jenis='arsip' AND status='Selesai'")
)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Sistem Surat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body {
      background:#f5f7fa;
      display:flex;
      flex-direction:column;
      min-height:100vh;
    }
    .navbar { background:#009846; }
    .navbar .nav-link { color:#fff!important; }
    .card {
      border-radius:12px;
      color:#fff;
      transition: all 0.3s ease-in-out;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .card-yellow { color:#000!important; }
    .greeting {
      background:#fff;
      border-radius:12px;
      padding:28px;
      text-align:center;
      margin-top:20px;
    }
    .navbar a {
      color:#fff;
      text-decoration:none;
      font-weight:bold;
      padding:5px 8px;
    }
    /* Header Disnaker */
    .header {
      background:#009846;
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding:15px 40px;
      color:#fff;
    }
    .header .arrow-box {
      display:flex;
      align-items:center;
    }
    .header .arrow-box img {
      height:60px;
      margin-right:15px;
    }
    .header .title {
      font-size:20px;
      font-weight:bold;
      line-height:1.2;
    }
    .header .title span {
      display:block;
      font-size:14px;
      font-weight:normal;
    }
    footer {
      background:#009846;
      color:#fff;
      text-align:center;
      padding:12px;
      margin-top:auto;
      position:sticky;
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header">
  <div class="arrow-box">
    <img src="https://seeklogo.com/images/S/sumatera-utara-logo-F50D251657-seeklogo.com.png" alt="Logo">
    <div class="title">
      DINAS KETENAGAKERJAAN
      <span>PROVINSI SUMATERA UTARA</span>
    </div>
  </div>
  <div class="fw-bold">SISTEM SURAT MENYURAT</div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Disnaker Sumut</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item active"><a class="nav-link text-white" href="dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="surat_masuk.php">Surat Masuk</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="tracking_surat.php">Cari Surat Masuk</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="surat_Arsip.php">Surat Arsip</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="cari_arsip.php">Cari Arsip</a></li>
      </ul>
    </div>
    <div class="d-flex align-items-center">
      <div class="me-3 text-white fw-bold">
        PENGGUNA: <?= strtoupper($_SESSION['username']); ?>
      </div>
      <a href="logout.php" class="btn btn-danger">Log Out</a>
    </div>
  </div>
</nav>

<div class="container mt-4 flex-grow-1">
  <div class="row g-3">
    <!-- Card Total Surat -->
    <div class="col-md-4">
      <div class="card bg-primary text-white p-4 shadow-sm h-100 d-flex justify-content-center align-items-center text-center" style="min-height: 150px;">
        <div>
          <i class="fa fa-envelope-open-text fa-3x mb-2"></i>
          <h4 class="mb-1"><?= $total_surat; ?></h4>
          <p class="mb-0">Total Surat</p>
        </div>
      </div>
    </div>

    <!-- Card Total Surat Masuk -->
    <div class="col-md-4">
      <div class="card bg-info text-white p-4 shadow-sm h-100 d-flex justify-content-center align-items-center text-center" style="min-height: 150px;">
        <div>
          <i class="fa fa-inbox fa-3x mb-2"></i>
          <h4 class="mb-1"><?= $total_surat_masuk; ?></h4>
          <p class="mb-0">Surat Masuk</p>
        </div>
      </div>
    </div>

    <!-- Card Total Surat Arsip -->
    <div class="col-md-4">
      <div class="card bg-warning card-yellow text-white p-4 shadow-sm h-100 d-flex justify-content-center align-items-center text-center" style="min-height: 150px;">
        <div>
          <i class="fa fa-paper-plane fa-3x mb-2"></i>
          <h4 class="mb-1"><?= $total_surat_arsip; ?></h4>
          <p class="mb-0">Surat Arsip</p>
        </div>
      </div>
    </div>
  </div>
</div>



  <!-- Greeting -->
  <div class="greeting shadow-sm">
    <img src="https://static.vecteezy.com/system/resources/previews/028/569/170/original/single-man-icon-people-icon-user-profile-symbol-person-symbol-businessman-stock-vector.jpg" alt="Logo" style="max-height:60px;"><br><br>
    <h4>Halo, <b><?= strtoupper($_SESSION['username']); ?></b></h4>
    <p>Selamat datang di Web Aplikasi Surat Menyurat.</p>
    <small><?= date('l, d F Y'); ?></small>
  </div>
</div>

<!-- Footer -->
<footer>
  &copy; <?= date('Y'); ?> DINAS KETENAGAKERJAAN PROVINSI SUMATERA UTARA <br>
  Sistem Informasi Surat Menyurat
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
