<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}
include 'koneksi.php';
// Handle tambah surat masuk
if (isset($_POST['tambah_klip'])) {
  $nomor_berturut = $_POST['nomor_berturut'][0];
  $nomor_surat    = $_POST['nomor_surat'][0];
  $pengirim       = $_POST['pengirim'];
  $perihal        = $_POST['perihal'][0];
  $tanggal        = $_POST['tanggal'][0];
  $jumlah         = $_POST['jumlah'][0];

  // Upload file
  $file_name = '';
  if (isset($_FILES['file']['name'][0]) && $_FILES['file']['name'][0] != '') {
      $file_tmp  = $_FILES['file']['tmp_name'][0];
      $file_name = time() . "_" . basename($_FILES['file']['name'][0]);
      move_uploaded_file($file_tmp, "uploads/" . $file_name);
  }

  // Simpan ke database
  $sql = "INSERT INTO surat_masuk (nomor_berturut, nomor_surat, pengirim, perihal, tanggal_surat, jumlah, file)
          VALUES ('$nomor_berturut','$nomor_surat','$pengirim','$perihal','$tanggal','$jumlah','$file_name')";
  mysqli_query($Koneksi, $sql) or die(mysqli_error($Koneksi));

  header("Location: surat_masuk.php");
  exit;
}

// Handle hapus surat
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $r = mysqli_query($Koneksi, "SELECT file FROM surat_masuk WHERE nomor_berturut={$id}");
    if ($row = mysqli_fetch_assoc($r)) {
        if (!empty($row['file']) && file_exists("uploads/" . $row['file'])) {
            unlink("uploads/" . $row['file']);
        }
    }
    mysqli_query($Koneksi, "DELETE FROM surat_masuk WHERE nomor_berturut={$id}");
    header("Location: surat_masuk.php");
    exit;
}

// Ambil data surat masuk
$data = mysqli_query($Koneksi, "SELECT * FROM surat_masuk ORDER BY nomor_berturut DESC");

// Hitung total surat masuk
$result = mysqli_query($Koneksi, "SELECT COUNT(*) AS total_masuk FROM surat_masuk");
$row_total = mysqli_fetch_assoc($result);
$total_masuk = $row_total['total_masuk'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Surat Masuk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin:0;
      font-family: Arial, sans-serif;
      background:#f5f3f3;
    }
    /* Navbar */
    .navbar {
      background:#009846;
      padding:10px 20px;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    .navbar .left {
      display:flex;
      align-items:center;
      gap:15px;
    }
    .arrow-box {
      background:#fff;
      padding:8px 15px;
      border-radius:4px 0 0 4px;
      position:relative;
      display:flex;
      align-items:center;
    }
    .arrow-box::after {
      content:"";
      position:absolute;
      top:0;
      right:-20px;
      border-top:30px solid transparent;
      border-bottom:30px solid transparent;
      border-left:20px solid #fff;
    }
    .arrow-box img {
      height:40px;
      margin-right:10px;
    }
    .arrow-box .text {
      color:#009846;
      font-size:13px;
      font-weight:bold;
      line-height:1.2;
    }
    .navbar a {
      color:#fff;
      text-decoration:none;
      font-weight:bold;
      padding:5px 8px;
    }
    .navbar a.active {
      border-bottom:3px solid #fff;
    }
    .logout {
      background:red;
      color:#fff;
      padding:6px 14px;
      border-radius:12px;
      text-decoration:none;
      font-weight:bold;
    }
    /* Container */
    .container {
      padding:20px;
    }
    .add-btn {
      background:#2962ff;
      color:#fff;
      padding:10px 20px;
      border:none;
      border-radius:20px;
      cursor:pointer;
      font-weight:bold;
      text-decoration:none;
      display:inline-block;
    }
    /* Table */
    .table-responsive {overflow-x:auto;}
    .table-custom { width:100%; border-collapse:collapse; min-width:900px; }
    .table-custom th, .table-custom td { padding:10px; text-align:center; border:2px solid #fff; }
    .table-custom th { background:#009846; color:#fff; }
    .table-custom td { background:#fff; color:#000; vertical-align:middle; }
    .table-custom tr:nth-child(even) td { background:#e9f7ef; }
    
    table {
      width:100%;
      border-collapse:collapse;
      table-layout:fixed;
      min-width:700px;
    }
    th, td {
      padding:10px;
      text-align:center;
      border:2px solid #fff;
      word-wrap:break-word;
    }

    td.perihal {
      width:25%;
      text-align:left;
      padding-left:10px;
    }
    th.perihal{
      width:25%;
      text-align:center;
      padding-left:10px;
    }
    th {
      background:#009846;
      color:#fff;
    }
    tr:nth-child(even) td {
      background:#e9f7ef;
      color:#000;
    }
    tr:nth-child(odd) td {
      background:#fdfdfd;
      color:#000;
    }
    .btn-action {
      padding:5px 10px;
      border-radius:6px;
      font-size:12px;
      text-decoration:none;
      margin:2px;
      display:inline-block;
    }
    .btn-edit { background:#f9a825; color:#fff; }
    .btn-delete { background:#d32f2f; color:#fff; }
    .btn-view { background:#2962ff; color:#fff; }
    .modal-header { background:#009846; color:#fff; }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <div class="left">
    <div class="arrow-box">
      <img src="https://seeklogo.com/images/S/sumatera-utara-logo-F50D251657-seeklogo.com.png" alt="Logo">
      <div class="text">
        DINAS KETENAGAKERJAAN<br>PROVINSI SUMATERA UTARA
      </div>
    </div>
    <a href="dashboard.php">Home</a>
    <a href="surat_masuk.php" class="active">Surat Masuk</a>
    <a href="tracking_surat.php">Cari Surat Masuk</a>
    <a href="surat_arsip.php">Surat Arsip</a>
    <a href="cari_arsip.php">Cari Arsip</a>
  </div>
  <a href="logout.php" class="logout">LogOut</a>
</div>

<div class="container">
  <!-- Judul + Button -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="text-center flex-grow-1">Data Surat Masuk</h2>
    <a href="#" class="add-btn" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Surat</a>
  </div>

 <!-- Table -->
<table class="table-custom">
  <tr>
    <th>Nomor Berturut</th>
    <th>Nomor Surat</th>
    <th>Pengirim</th>
    <th>Tanggal Surat</th>
    <th>Perihal</th>
    <th>File</th>
    <th>Aksi</th>
  </tr>
  <?php
  if ($data && mysqli_num_rows($data) > 0) {
      while ($row = mysqli_fetch_assoc($data)) { ?>
      <tr>
        <td><?= htmlspecialchars($row['nomor_berturut']); ?></td>
        <td><?= htmlspecialchars($row['nomor_surat']); ?></td>
        <td><?= htmlspecialchars($row['pengirim']); ?></td>
        <td><?= htmlspecialchars($row['tanggal_surat']); ?></td>
        <td><?= htmlspecialchars($row['perihal']); ?></td>
        <td>
          <?php if(!empty($row['file'])): ?>
            <button class="btn btn-primary btn-sm" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modalPreview"
                    onclick="previewFile('uploads/<?= htmlspecialchars($row['file']); ?>')">
              Lihat
            </button>
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
        <td>
          <button 
            class="btn btn-sm btn-warning"
            data-bs-toggle="modal"
            data-bs-target="#modalEdit"
            onclick="editSurat(
              '<?= $row['nomor_berturut']; ?>',
              '<?= htmlspecialchars($row['nomor_surat'], ENT_QUOTES); ?>',
              '<?= htmlspecialchars($row['pengirim'], ENT_QUOTES); ?>',
              '<?= $row['tanggal_surat']; ?>',
              '<?= htmlspecialchars($row['perihal'], ENT_QUOTES); ?>'
            )">
            Edit
          </button>
          <button class="btn btn-sm btn-danger" onclick="if(confirm('Yakin hapus surat ini?')) window.location.href='hapus_surat.php?id=<?= $row['nomor_berturut']; ?>'">Hapus</button>
        </td>
      </tr>
  <?php }
  } else { ?>
      <tr>
        <td colspan="8" style="color:red; font-weight:bold;">Data tidak ditemukan</td>
      </tr>
  <?php } ?>
</table>

<!-- Modal Preview -->
<div class="modal fade" id="modalPreview" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Dokumen</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="height:80vh;">
        <iframe id="iframePreview" src="" style="width:100%; height:100%;" frameborder="0"></iframe>
      </div>
      <div class="modal-footer">
        <a id="downloadLink" href="#" class="btn btn-success" download>Download</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal Tambah Klip -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header" style="background:#009846; color:#fff;">
          <h5 class="modal-title">Tambah Klip Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div id="items_container">
            <div class="item_row mb-2">
              <input type="text" name="nomor_berturut[]" placeholder="No Berturut" class="form-control mb-1" required>    
              <input type="text" name="nomor_surat[]" placeholder="No Surat" class="form-control mb-1" required>
              <input type="text" name="pengirim" placeholder="pengirim" class="form-control mb-1" required>
              <textarea name="perihal[]" placeholder="Perihal" class="form-control mb-1" rows="3" required></textarea>
              <input type="date" name="tanggal[]" class="form-control mb-1" required>
              <input type="text" name="jumlah[]" placeholder="Jumlah" class="form-control mb-1" required>

              <input type="file" name="file[]" class="form-control mb-1">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="tambah_klip" class="btn btn-primary">Simpan Klip</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
    <div class="modal-header bg-success text-white">
  <h5 class="modal-title w-100 text-center">Edit Arsip</h5>
  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

      <div class="modal-body">
        <form id="formEdit" method="POST" action="update_surat.php" enctype="multipart/form-data">
          <input type="hidden" id="edit_no_berkas" name="no_berkas">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">No Item Arsip</label>
              <input type="text" class="form-control" id="edit_no_item_arsip" name="no_item_arsip">
            </div>
            <div class="col-md-6">
              <label class="form-label">Kode Klasifikasi</label>
              <input type="text" class="form-control" id="edit_kode_klasifikasi" name="kode_klasifikasi">
            </div>
            <div class="col-12">
              <label class="form-label">Uraian Informasi</label>
              <textarea class="form-control" id="edit_uraian_informasi" name="uraian_informasi" rows="3"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal</label>
              <input type="date" class="form-control" id="edit_tanggal" name="tanggal">
            </div>
            <div class="col-md-6">
              <label class="form-label">Jumlah</label>
              <input type="number" class="form-control" id="edit_jumlah" name="jumlah">
            </div>
            <div class="col-12">
              <label class="form-label">Upload File Baru (opsional)</label>
              <input type="file" class="form-control" name="file">
              <small class="text-muted">Jika upload file baru, file lama akan otomatis diganti.</small>
            </div>
          </div>

          <div class="mt-4 text-end">
            <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function previewFile(fileUrl) {
  let ext = fileUrl.split('.').pop().toLowerCase();
  let iframe = document.getElementById('iframePreview');
  let downloadLink = document.getElementById('downloadLink');
  downloadLink.href = fileUrl;

  if (ext === 'pdf') {
    iframe.src = fileUrl;
  } else if (['doc','docx','xls','xlsx','ppt','pptx'].includes(ext)) {
    let fullUrl = window.location.origin + "/" + fileUrl;
    iframe.src = "https://docs.google.com/gview?url=" + encodeURIComponent(fullUrl) + "&embedded=true";
  } else {
    iframe.src = fileUrl;
  }
}
var modalEdit = document.getElementById('modalEdit');
modalEdit.addEventListener('show.bs.modal', function (event) {
  var button = event.relatedTarget;
  var id = button.getAttribute('data-id');
  var nomor = button.getAttribute('data-nomor');
  var pengirim = button.getAttribute('data-pengirim');
  var tanggal = button.getAttribute('data-tanggal');
  var perihal = button.getAttribute('data-perihal');

  document.getElementById('edit_nomor_berturut').value = id;
  document.getElementById('edit_nomor_surat').value = nomor;
  document.getElementById('edit_pengirim').value = pengirim;
  document.getElementById('edit_tanggal_surat').value = tanggal;
  document.getElementById('edit_perihal').value = perihal;
});
</script>

</body>
</html>
