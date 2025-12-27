<?php
require_once __DIR__ . '/../includes/config.php';

// Ambil ID dari URL
$idSekolah = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idSekolah <= 0) {
    echo "ID sekolah tidak valid.";
    exit;
}

// Ambil data dari database
$stmt = $connection->prepare("SELECT * FROM datasiswa WHERE idsekolah = ?");
$stmt->bind_param("i", $idSekolah);
$stmt->execute();
$result  = $stmt->get_result();
$sekolah = $result->fetch_assoc();
$stmt->close();

if (!$sekolah) {
    echo "Data tidak ditemukan!";
    exit;
}

// =====================
// PROSES UPDATE (EDIT)
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $namaSekolah      = trim($_POST['namaSekolah'] ?? '');
    $tanggalKegiatan  = trim($_POST['tanggalKegiatan'] ?? '');
    $feb   = (int)($_POST['feb']   ?? 0);
    $fikom = (int)($_POST['fikom'] ?? 0);
    $fti   = (int)($_POST['fti']   ?? 0);
    $ft    = (int)($_POST['ft']    ?? 0);
    $fpsi  = (int)($_POST['fpsi']  ?? 0);
    $fh    = (int)($_POST['fh']    ?? 0);
    $fsrd  = (int)($_POST['fsrd']  ?? 0);
    $fk    = (int)($_POST['fk']    ?? 0);

    // Hitung ulang totalSiswa
    $totalSiswa = $feb + $fikom + $fti + $ft + $fpsi + $fh + $fsrd + $fk;

    // (opsional) validasi format tanggal YYYY-MM-DD
    if ($namaSekolah === '' || $tanggalKegiatan === '') {
        echo "Nama sekolah dan tanggal kegiatan wajib diisi.";
        exit;
    }

    $stmt = $connection->prepare("
        UPDATE datasiswa
        SET namaSekolah = ?,
            feb = ?, fikom = ?, fti = ?, ft = ?,
            fpsi = ?, fh = ?, fsrd = ?, fk = ?,
            totalSiswa = ?, tanggalKegiatan = ?
        WHERE idsekolah = ?
    ");
    $stmt->bind_param(
        "siiiiiiiiisii",
        $namaSekolah,
        $feb, $fikom, $fti, $ft,
        $fpsi, $fh, $fsrd, $fk,
        $totalSiswa,
        $tanggalKegiatan,
        $idSekolah
    );
    $stmt->execute();
    $stmt->close();

    // Redirect supaya data yang ditampilkan fresh
    header("Location: detailsiswa.php?id=" . $idSekolah . "&updated=1");
    exit;
}

// =====================
// PROSES DELETE
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $stmt = $connection->prepare("DELETE FROM datasiswa WHERE idsekolah = ?");
    $stmt->bind_param("i", $idSekolah);
    $stmt->execute();
    $stmt->close();

    header("Location: datasiswa.php?deleted=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Sekolah</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- CSS kamu -->
  <link rel="stylesheet" href="datasiswa.css">
</head>
<body>

  <!-- ✅ Navbar -->
  <header class="app-header py-3 shadow-sm">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="brand">LOGO</div>
      <ul class="nav d-none d-md-flex gap-3">
        <li class="nav-item"><a class="nav-link active" href="statuskegiatan.php">Status Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link" href="datasiswa.php">Data Siswa</a></li>
        <li class="nav-item"><a class="nav-link" href="schedulemark.html">Kegiatan Marketing</a></li>
        <li class="nav-item"><a class="nav-link" href="stokbarang.php">Stok Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="akun.php">Managemen Akun</a></li>
      </ul>
      <button class="btn btn-login" onclick="location.href='indexadmin.php'">Dashboard</button>
    </div>
  </header>

  <main class="container mt-5">

    <!-- ✅ Detail (READ-ONLY) -->
    <div class="card p-4 shadow-sm">
      <h3 class="mb-3">Detail Sekolah</h3>

      <p><strong>Nama Sekolah:</strong> <?= htmlspecialchars($sekolah['namaSekolah']) ?></p>
      <p><strong>Tanggal Kegiatan:</strong> <?= htmlspecialchars($sekolah['tanggalKegiatan'] ?? '') ?></p>
      <p>FEB: <?= (int)$sekolah['feb'] ?></p>
      <p>FIKOM: <?= (int)$sekolah['fikom'] ?></p>
      <p>FTI: <?= (int)$sekolah['fti'] ?></p>
      <p>FT: <?= (int)$sekolah['ft'] ?></p>
      <p>FPsi: <?= (int)$sekolah['fpsi'] ?></p>
      <p>FH: <?= (int)$sekolah['fh'] ?></p>
      <p>FSRD: <?= (int)$sekolah['fsrd'] ?></p>
      <p>FK: <?= (int)$sekolah['fk'] ?></p>
      <p><strong>Total Siswa:</strong> <?= (int)$sekolah['totalSiswa'] ?></p>

      <form method="POST" class="mt-3 d-flex gap-2">
        <button type="button" class="btn btn-primary" onclick="showEditForm()">Edit</button>

        <button type="submit"
                name="delete"
                class="btn btn-danger"
                onclick="return confirm('Yakin ingin menghapus data ini?')">
          Hapus
        </button>

        <a href="datasiswa.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>

    <!-- ✅ Form Edit -->
    <div id="editForm" class="card p-4 mt-4 shadow-sm" style="display:none;">
      <h3 class="mb-3">Edit Data Sekolah</h3>

      <form method="POST">
        <input type="hidden" name="update" value="1">

        <div class="mb-3">
          <label class="form-label">Nama Sekolah</label>
          <input type="text"
                 name="namaSekolah"
                 class="form-control"
                 value="<?= htmlspecialchars($sekolah['namaSekolah']) ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Kegiatan</label>
          <input type="date"
                 name="tanggalKegiatan"
                 class="form-control"
                 value="<?= htmlspecialchars($sekolah['tanggalKegiatan'] ?? '') ?>"
                 required>
        </div>

        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">FEB</label>
            <input type="number" name="feb" class="form-control"
                   value="<?= (int)$sekolah['feb'] ?>" min="0">
          </div>
          <div class="col-md-3">
            <label class="form-label">FIKOM</label>
            <input type="number" name="fikom" class="form-control"
                   value="<?= (int)$sekolah['fikom'] ?>" min="0">
          </div>
          <div class="col-md-3">
            <label class="form-label">FTI</label>
            <input type="number" name="fti" class="form-control"
                   value="<?= (int)$sekolah['fti'] ?>" min="0">
          </div>
          <div class="col-md-3">
            <label class="form-label">FT</label>
            <input type="number" name="ft" class="form-control"
                   value="<?= (int)$sekolah['ft'] ?>" min="0">
          </div>
        </div>

        <div class="row g-3 mt-2">
          <div class="col-md-3">
            <label class="form-label">FPsi</label>
            <input type="number" name="fpsi" class="form-control"
                   value="<?= (int)$sekolah['fpsi'] ?>" min="0">
          </div>
          <div class="col-md-3">
            <label class="form-label">FH</label>
            <input type="number" name="fh" class="form-control"
                   value="<?= (int)$sekolah['fh'] ?>" min="0">
          </div>
          <div class="col-md-3">
            <label class="form-label">FSRD</label>
            <input type="number" name="fsrd" class="form-control"
                   value="<?= (int)$sekolah['fsrd'] ?>" min="0">
          </div>
          <div class="col-md-3">
            <label class="form-label">FK</label>
            <input type="number" name="fk" class="form-control"
                   value="<?= (int)$sekolah['fk'] ?>" min="0">
          </div>
        </div>

        <div class="mt-3 d-flex gap-2">
          <button type="submit" class="btn btn-success">Simpan Perubahan</button>
          <button type="button" class="btn btn-secondary" onclick="cancelEdit()">Batal</button>
        </div>
      </form>
    </div>

  </main>

  <script>
    function showEditForm() {
      document.querySelector('.card').style.display = 'none';
      document.getElementById('editForm').style.display = 'block';
    }
    function cancelEdit() {
      document.querySelector('.card').style.display = 'block';
      document.getElementById('editForm').style.display = 'none';
    }
  </script>

</body>
</html>
