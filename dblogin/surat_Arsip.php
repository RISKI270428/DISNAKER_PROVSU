<?php
session_start();
include 'koneksi.php';

// Handle form tambah klip
if (isset($_POST['tambah_klip'])) {
    $no_berkas   = $_POST['no_berkas'];
    $no_item     = $_POST['no_item_arsip'];
    $kode        = $_POST['kode_klasifikasi'];
    $uraian      = $_POST['uraian_informasi'];
    $tanggal     = $_POST['tanggal'];
    $jumlah      = $_POST['jumlah'];
    $keterangan  = $_POST['keterangan'];
    $files       = $_FILES['file'];
    $total_item  = count($no_item);

    for ($i = 0; $i < $total_item; $i++) {
        $file_name = "";
        if ($files['name'][$i] != "") {
            $file_name = time() . '_' . $files['name'][$i];
            move_uploaded_file($files['tmp_name'][$i], "uploads/" . $file_name);
        }

        $sql = "INSERT INTO surat_arsip 
                (no_berkas, no_item_arsip, kode_klasifikasi, uraian_informasi, tanggal, jumlah, keterangan, file)
                VALUES 
                ('{$no_berkas[$i]}','{$no_item[$i]}','{$kode[$i]}','{$uraian[$i]}','{$tanggal[$i]}','{$jumlah[$i]}','{$keterangan[$i]}','{$file_name}')";
        mysqli_query($Koneksi, $sql);
    }
    header("Location: surat_Arsip.php");
    exit;
}

$data = mysqli_query($Koneksi, "SELECT * FROM surat_arsip ORDER BY no_berkas DESC, id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Arsip Surat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { margin:0; font-family: Arial, sans-serif; background:#f4f4f4; }
/* Navbar */
.navbar { background:#009846; padding:12px 20px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; }
.navbar .left { display:flex; align-items:center; gap:15px; flex-wrap:wrap; }
.navbar a { color:#fff; text-decoration:none; font-weight:bold; padding:5px 8px; }
.navbar a.active { border-bottom:3px solid #fff; }
.logout { background:red; color:#fff; padding:6px 14px; border-radius:12px; font-weight:bold; }
/* Arrow Box */
.arrow-box { background:#fff; padding:8px 18px; border-radius:4px 0 0 4px; display:flex; align-items:center; position:relative; }
.arrow-box::after { content:""; position:absolute; top:0; right:-20px; width:0; height:0; border-top:30px solid transparent; border-bottom:30px solid transparent; border-left:20px solid #fff; }
.arrow-box img { height:45px; margin-right:15px; }
.arrow-box .text .title { font-weight:bold; font-size:15px; color:#009846; }
.arrow-box .text .subtitle { font-size:12px; color:#009846; }
/* Search Box */
.search-box { margin:25px auto; text-align:center; }
.search-box input { width:50%; padding:10px 15px; border-radius:20px; border:1px solid #009846; outline:none; font-size:15px; }
.search-box button, .search-box a { padding:10px 20px; border:none; border-radius:20px; margin-left:5px; cursor:pointer; font-weight:bold; text-decoration:none; display:inline-block; }
.btn-cari { background:#2962ff; color:#fff; }
.btn-reset { background:red; color:#fff; }
/* Table */
.table-responsive { overflow-x:auto;}
.table-custom { width:100%; border-collapse:collapse; min-width:900px; }
.table-custom th, .table-custom td { padding:12px; text-align:center; border:2px solid #fff; }
.table-custom th { background:#009846; color:#fff; }
.table-custom td { background:#fff; color:#000; vertical-align:middle; }
.table-custom tr:nth-child(even) td { background:#e9f7ef; }
/* Uraian Informasi rata kiri dan wrap text */
.table-custom td.uraian { text-align:left; max-width:300px; word-wrap:break-word; }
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
        <a href="surat_masuk.php">Surat Masuk</a>
        <a href="tracking_surat.php">Cari Surat Masuk</a>
        <a href="surat_Arsip.php" class="active">Arsip Surat</a>
        <a href="cari_arsip.php">Cari Arsip</a>
    </div>
    <a href="logout.php" class="logout">LogOut</a>
</div>

<div class="container mt-3">
    <!-- Judul + Tombol -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-center flex-grow-1">Data Arsip Surat</h2>
        <a href="#" class="btn btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
            Tambah Klip Baru
        </a>
    </div>

    <!-- Table -->
<div class="table-responsive">
<table class="table-custom">
  <tr>
    <th>No Berkas</th>
    <th>No Item Arsip</th>
    <th>Kode Klasifikasi</th>
    <th>Uraian Informasi</th>
    <th>Tanggal</th>
    <th>Jumlah</th>
    <th>File</th>
    <th>Aksi</th>
  </tr>
  <?php if ($data && mysqli_num_rows($data) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($data)): ?>
      <tr>
        
        <td><?= htmlspecialchars($row['no_berkas']); ?></td>
        <td><?= htmlspecialchars($row['no_item_arsip']); ?></td>
        <td><?= htmlspecialchars($row['kode_klasifikasi']); ?></td>
        <td class="uraian"><?= htmlspecialchars($row['uraian_informasi']); ?></td>
        <td><?= htmlspecialchars($row['tanggal']); ?></td>
        <td><?= htmlspecialchars($row['jumlah']); ?></td>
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
          <button class="btn btn-sm btn-warning"
            data-bs-toggle="modal"
            data-bs-target="#modalEdit"
            onclick="editSurat(
              '<?= $row['no_berkas']; ?>',
              '<?= htmlspecialchars($row['no_item_arsip'], ENT_QUOTES); ?>',
              '<?= htmlspecialchars($row['kode_klasifikasi'], ENT_QUOTES); ?>',
              '<?= htmlspecialchars($row['uraian_informasi'], ENT_QUOTES); ?>',
              '<?= $row['tanggal']; ?>',
              '<?= htmlspecialchars($row['jumlah'], ENT_QUOTES); ?>'
            )">Edit</button>
          <button class="btn btn-sm btn-danger" onclick="if(confirm('Yakin hapus surat ini?')) window.location.href='hapus_surat.php?id=<?= $row['no_berkas']; ?>'">Hapus</button>
        </td>
      </tr>
      <?php endwhile; ?>
  <?php else: ?>
      <tr>
        <td colspan="9" style="color:red; font-weight:bold;">Data arsip tidak ditemukan</td>
      </tr>
  <?php endif; ?>
</table>
</div>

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
              <input type="text" name="no_berkas[]" placeholder="No Berkas" class="form-control mb-1" required>    
              <input type="text" name="no_item_arsip[]" placeholder="No Item" class="form-control mb-1" required>
              <input type="text" name="kode_klasifikasi[]" placeholder="Kode Klasifikasi" class="form-control mb-1" required>
              <textarea name="uraian_informasi[]" placeholder="Perihal" class="form-control mb-1" rows="3" required></textarea>

              <input type="date" name="tanggal[]" class="form-control mb-1" required>
              <input type="text" name="jumlah[]" placeholder="Jumlah" class="form-control mb-1" required>
              
              <select name="keterangan[]" class="form-control mb-1" required>
                <option value="">-- Pilih Keterangan --</option>
                <option value="Asli">Asli</option>
                <option value="Copy">Copy</option>
                <option value="Rahasia">Rahasia</option>
                <option value="Penting">Penting</option>
              </select>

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

<script>
    function editSurat(no_berkas, no_item_arsip, kode_klasifikasi, uraian_informasi, tanggal, jumlah){
        document.getElementById('edit_no_berkas').value = no_berkas;
        document.getElementById('edit_no_item_arsip').value = no_item_arsip;
        document.getElementById('edit_kode_klasifikasi').value = kode_klasifikasi;
        document.getElementById('edit_uraian_informasi').value = uraian_informasi;
        document.getElementById('edit_tanggal').value = tanggal;
        document.getElementById('edit_jumlah').value = jumlah;
    }
    function previewFile(filePath) {
        document.getElementById('iframePreview').src = filePath;
        document.getElementById('downloadLink').href = filePath;
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
