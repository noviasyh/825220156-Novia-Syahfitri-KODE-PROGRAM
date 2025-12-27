<?php
include "../includes/config.php";

// --- helper sederhana ---
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

// proses submit
if (isset($_POST['simpan'])) {
  $namaBarang      = trim($_POST['namaBarang'] ?? '');
  $deskripsiBarang = trim($_POST['deskripsiBarang'] ?? '');
  $stok            = max(0, (int)($_POST['stok'] ?? 0));
  $now             = date('Y-m-d H:i:s');

  if ($namaBarang === '') {
    echo "<script>alert('Nama Barang wajib diisi');history.back();</script>";
    exit;
  }

  // ==== Upload gambar ====
  // Folder upload relatif dari file ini: admin/uploads/
  $fsDir  = __DIR__ . "/uploads/";   // path di filesystem
  $webDir = "uploads/";              // path yang disimpan di DB (relatif dari folder admin)

  if (!is_dir($fsDir)) {
    @mkdir($fsDir, 0777, true);
  }

  $gambarBarang = null;
  if (!empty($_FILES['gambarBarang']['name']) && is_uploaded_file($_FILES['gambarBarang']['tmp_name'])) {
    $ext  = strtolower(pathinfo($_FILES['gambarBarang']['name'], PATHINFO_EXTENSION));
    $name = time() . '_' . bin2hex(random_bytes(4)) . ($ext ? '.'.$ext : '');
    if (move_uploaded_file($_FILES['gambarBarang']['tmp_name'], $fsDir . $name)) {
      // simpan relatif agar mudah dipakai dari halaman lain di /admin
      $gambarBarang = $webDir . $name;         // contoh: uploads/1730abcd_pulpen.jpg
    }
  }

  // ==== Insert tanpa idBarang dulu ====
  $sql = "INSERT INTO stokbarang (namaBarang, deskripsiBarang, gambarBarang, stok, tanggalTambah, tanggalUpdate)
          VALUES (?, ?, ?, ?, ?, ?)";
  $stmt = mysqli_prepare($connection, $sql);
  mysqli_stmt_bind_param($stmt, "sssiss", $namaBarang, $deskripsiBarang, $gambarBarang, $stok, $now, $now);

  if (!mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Gagal menyimpan: ".h(mysqli_error($connection))."');history.back();</script>";
    exit;
  }
// ambil id terakhir yang baru diinsert ke database
$lastId = mysqli_insert_id($connection);

// format kode idBarang (contoh: PMR0005)
$idBarangKode = 'PMR' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

// tidak perlu UPDATE karena idBarang sudah auto_increment
echo "<script>
        alert('Barang berhasil disimpan dengan ID: $idBarangKode');
        window.location.href = 'stokbarang.php';
      </script>";
exit;
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Stok Barang</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <!-- Navbar global Anda -->
  <link rel="stylesheet" href="../skripsi/navbar.css">
  <!-- Style halaman ini -->
  <link rel="stylesheet" href="stokbarang.css?v=2" />
</head>
<body>
  <!-- NAVBAR (HTML saja; styling dari navbar.css) -->
  <header class="app-header py-3 shadow-sm">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="brand">LOGO</div>
      <ul class="nav d-none d-md-flex gap-3">
        <li class="nav-item"><a class="nav-link active" href="status.php">Status Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link" href="datasiswa.php">Data Siswa</a></li>
        <li class="nav-item"><a class="nav-link" href="schedulemark.html">Kegiatan Marketing</a></li>
        <li class="nav-item"><a class="nav-link" href="stokbarang.php">Stok Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="akun.php">Akun</a></li>
      </ul>
      <button class="btn btn-login" onclick="location.href='indexadmin.php'">Dashboard</button>
    </div>
  </header>

  <main class="shell py-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-semibold text-secondary m-0">Tambah Stok Barang</h5>
        <a href="stokbarang.php" class="btn btn-outline-secondary">Kembali</a>
      </div>

      <div class="card-soft p-4 shadow-drop">
        <form action="" method="post" enctype="multipart/form-data">
          <div class="row align-items-center g-4">
            <div class="col-12 col-md-3 text-center">
              <div class="img-preview border rounded-4 p-3 bg-light">
                <img id="preview" src="https://via.placeholder.com/120x120?text=Foto" class="img-fluid rounded" alt="Preview" />
              </div>
              <input type="file" name="gambarBarang" id="gambarBarang" accept="image/*" class="form-control mt-3" />
            </div>

            <div class="col-12 col-md-9">
              <div class="row g-3">
                <!-- ID Barang DIHILANGKAN (otomatis) -->
                <div class="col-12 col-md-6">
                  <label class="form-label small fw-semibold">Nama Barang</label>
                  <input type="text" name="namaBarang" class="form-control" required />
                </div>
                <div class="col-12">
                  <label class="form-label small fw-semibold">Deskripsi Barang</label>
                  <textarea name="deskripsiBarang" class="form-control" rows="2"></textarea>
                </div>

                <div class="col-12 d-flex align-items-center gap-2 flex-wrap">
                  <button type="button" class="btn btn-outline-secondary" id="minusBtn">−</button>
                  <input type="number" name="stok" id="stokInput" class="form-control text-center" style="max-width: 120px" value="0" min="0" />
                  <button type="button" class="btn btn-outline-secondary" id="plusBtn">+</button>

                  <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // plus/minus stok
    const stokInput = document.getElementById("stokInput");
    document.getElementById("plusBtn").addEventListener("click", () => {
      stokInput.value = parseInt(stokInput.value || 0) + 1;
    });
    document.getElementById("minusBtn").addEventListener("click", () => {
      stokInput.value = Math.max(0, parseInt(stokInput.value || 0) - 1);
    });
    // preview gambar
    document.getElementById("gambarBarang").addEventListener("change", (e) => {
      const f = e.target.files?.[0]; if(!f) return;
      const r = new FileReader();
      r.onload = ev => document.getElementById("preview").src = ev.target.result;
      r.readAsDataURL(f);
    });
  </script>
</body>
</html>