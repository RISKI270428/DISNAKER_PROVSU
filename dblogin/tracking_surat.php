<?php
session_start();
include 'koneksi.php';

// Reset pencarian
if (isset($_GET['reset'])) {
    $keyword = '';
} else {
    $keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($Koneksi, $_GET['keyword']) : '';
}

// Query surat masuk
if ($keyword != '') {
    $sql = "SELECT * FROM surat_masuk 
            WHERE CONCAT_WS(' ', nomor_berturut, nomor_surat, tanggal_surat, pengirim, perihal, file) 
            LIKE '%$keyword%'
            ORDER BY nomor_berturut DESC";
} else {
    $sql = "SELECT * FROM surat_masuk ORDER BY nomor_berturut DESC";
}
$data = mysqli_query($Koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cari Surat Masuk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
.btn-hapus { background:red; color:#fff; }
.modal-header { background:#009846; color:#fff; }

/* Table */
.table-custom { width:95%; margin:0 auto 40px auto; border-collapse:collapse; box-shadow:0 0 5px rgba(0,0,0,0.2); }
.table-custom th, .table-custom td { padding:12px; text-align:center; border:2px solid #fff; }
.table-custom th { background:#009846; color:#fff; }
.table-custom td { background:#fdfdfd; color:#000; }
.table-custom tr:nth-child(even) td { background:#e9f7ef; }
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <div class="left">
    <div class="arrow-box">
      <img src="https://seeklogo.com/images/S/sumatera-utara-logo-F50D251657-seeklogo.com.png" alt="Logo">
      <div class="text">
        <div class="title">DINAS KETENAGAKERJAAN</div>
        <div class="subtitle">PROVINSI SUMATERA UTARA</div>
      </div>
    </div>
    <a href="dashboard.php">Home</a>
    <a href="surat_masuk.php">Surat Masuk</a>
    <a href="tracking_surat.php" class="active">Cari Surat Masuk</a>
    <a href="surat_arsip.php">Surat Arsip</a>
    <a href="cari_arsip.php">Cari Arsip</a>
  </div>
  <a href="logout.php" class="logout">Log Out</a>
</div>

<!-- Search -->
<div class="search-box">
  <form method="GET">
    <input type="text" name="keyword" placeholder="Cari surat masuk..." value="<?= htmlspecialchars($keyword); ?>">
    <button type="submit" class="btn-cari">Cari</button>
    <?php if($keyword != ''): ?>
      <a href="tracking_surat.php?reset=1" class="btn-hapus">Reset</a>
    <?php endif; ?>
  </form>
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
          <input type="hidden" id="edit_nomor_berturut" name="nomor_berturut">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nomor Surat</label>
              <input type="text" class="form-control" id="edit_nomor_surat" name="nomor_surat">
            </div>
            <div class="col-md-6">
              <label class="form-label">Pengirim</label>
              <input type="text" class="form-control" id="edit_pengirim" name="pengirim">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Surat</label>
              <input type="date" class="form-control" id="edit_tanggal_surat" name="tanggal_surat">
            </div>
            <div class="col-md-6">
              <label class="form-label">Perihal</label>
              <input type="text" class="form-control" id="edit_perihal" name="perihal">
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

function editSurat(nomor_berturut, nomor_surat, pengirim, tanggal_surat, perihal) {
  document.getElementById('edit_nomor_berturut').value = nomor_berturut;
  document.getElementById('edit_nomor_surat').value = nomor_surat;
  document.getElementById('edit_pengirim').value = pengirim;
  document.getElementById('edit_tanggal_surat').value = tanggal_surat;
  document.getElementById('edit_perihal').value = perihal;
}
</script>

</body>
</html>
