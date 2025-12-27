<?php
// koneksi
include("../includes/config.php");

// helper aman & path gambar
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function img_path($s){
  $s = trim((string)($s ?? ''));
  if ($s === '') return '../assets/img/placeholder.svg';

  // normalisasi delimiter & "./"
  $s = str_replace('\\','/',$s);
  $s = preg_replace('#^(\./)+#','',$s);

  // jika URL penuh (http/https), kembalikan apa adanya
  if (preg_match('#^https?://#i', $s)) return $s;

  // kalau tersimpan "admin/uploads/xxx" -> hilangkan "admin/"
  if (strpos($s, 'admin/') === 0) {
    $s = substr($s, 6); // buang "admin/"
  }

  // kalau belum diawali "uploads/" dan bukan absolute, anggap di uploads/
  if ($s[0] !== '/' && strpos($s, 'uploads/') !== 0) {
    $s = 'uploads/' . $s;
  }

  // verifikasi file benar-benar ada (cek di filesystem)
  $fs = ($s[0] === '/')
          ? rtrim($_SERVER['DOCUMENT_ROOT'],'/') . $s
          : __DIR__ . '/' . $s;

  if (!file_exists($fs)) {
    return '../assets/img/placeholder.svg';
  }

  // kembalikan path yang bisa dipakai <img src> dari file admin/
  return $s; // contoh: "uploads/1761927385_pulpen.jpg"
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stok Barang - Admin</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Navbar style global milik Anda -->
  <link rel="stylesheet" href="../skripsi/navbar.css">
  <!-- Style khusus halaman stok barang -->
  <link rel="stylesheet" href="stokbarang.css">
</head>
<body>

<!-- NAVBAR (punya Anda, hanya HTML-nya – stylenya sudah di navbar.css) -->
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
      <button class="btn btn-login" onclick="location.href='indexadmin.php'">Login</button>
    </div>
  </header>



<main class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-semibold text-secondary m-0">Stok Barang</h4>
      <a href="addstokbarang.php" class="btn add-btn">+ Tambah Barang</a>
    </div>

    <div class="row g-4">
      <?php
      $q = mysqli_query($connection, "SELECT * FROM stokbarang ORDER BY tanggalUpdate DESC");
      if ($q && mysqli_num_rows($q) > 0):
        while($row = mysqli_fetch_assoc($q)):
          $img = img_path($row['gambarBarang'] ?? '');
      ?>
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="item-card shadow-sm h-100">
          <?php
  // ambil id yang tersedia (pakai idBarang, kalau tidak ada coba idStok)
  $idDetail = isset($row['idBarang']) ? (int)$row['idBarang'] : (int)($row['idStok'] ?? 0);
?>
<a class="info-btn" href="detailbarang.php?id=<?= (int)$idDetail ?>" title="Detail">i</a>

          <img src="<?= h($img) ?>"
               alt="<?= h($row['namaBarang']) ?>"
               onerror="this.onerror=null;this.src='../assets/img/placeholder.svg';">
          <h6 class="mb-1"><?= h($row['namaBarang']) ?></h6>
          <?php if (!empty($row['deskripsiBarang'])): ?>
            <div class="desc"><?= h($row['deskripsiBarang']) ?></div>
          <?php else: ?>
            <div class="desc">&nbsp;</div>
          <?php endif; ?>
          <!-- Hanya tampilkan stok (tanpa tombol ±) -->
          <div class="qty-line">
            <span class="qty-pill"><?= (int)$row['stok'] ?></span>
          </div>
        </div>
      </div>
      <?php endwhile; else: ?>
        <p class="text-muted text-center">Belum ada data stok barang.</p>
      <?php endif; ?>
    </div>
  </div>
</main>

</body>
</html>
