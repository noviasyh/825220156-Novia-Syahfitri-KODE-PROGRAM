<?php
session_start();

/* STATUS KEGIATAN - Menampilkan semua kegiatan dan barang yang dipilih */

// Pastikan session berupa array
if (!isset($_SESSION['kegiatan']) || !is_array($_SESSION['kegiatan'])) {
    $_SESSION['kegiatan'] = [];
}
if (!isset($_SESSION['barang']) || !is_array($_SESSION['barang'])) {
    $_SESSION['barang'] = [];
}

// Koneksi ke Database
require_once __DIR__ . '/../includes/config.php';

// --------- HANDLE DELETE (HAPUS KEGIATAN) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $hapusId = (int) $_POST['hapus_id'];

    // Hapus kegiatan yang idschedule-nya sama dengan $hapusId
    $_SESSION['kegiatan'] = array_values(array_filter(
        $_SESSION['kegiatan'],
        function ($k) use ($hapusId) {
            $idSchedule = $k['idschedule'] ?? $k['idSchedule'] ?? $k['id_schedule'] ?? 0;
            return (int)$idSchedule !== $hapusId;
        }
    ));

    // Hapus barang yang terkait kegiatan ini juga
    $_SESSION['barang'] = array_values(array_filter(
        $_SESSION['barang'],
        function ($b) use ($hapusId) {
            $idSchedule = $b['idschedule'] ?? $b['idSchedule'] ?? $b['id_schedule'] ?? 0;
            return (int)$idSchedule !== $hapusId;
        }
    ));

    // Hapus dari database tabel kegiatan_status (sesuai kolom `idschedule` di DB)
    $deleteQuery = $connection->prepare("DELETE FROM kegiatan_status WHERE idschedule = ?");
    $deleteQuery->bind_param("i", $hapusId);
    $deleteQuery->execute();

    header('Location: statuskegiatan.php');
    exit;
}

// Masukkan kegiatan baru ke dalam tabel kegiatan_status jika kegiatan tidak ada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kegiatan_id'])) {
    $kegiatan_id = $_POST['kegiatan_id'];
    $status = $_POST['status'] ?? 'Pending'; // Status bisa ditentukan

    // Masukkan ke dalam tabel kegiatan_status
    // Catatan: tabel `kegiatan_status` di database berisi kolom `idschedule`, `team`, `tanggal_kegiatan`, `waktu_input`.
    // Jika tujuan hanya menyimpan referensi schedule, masukkan `idschedule` saja.
    $insertQuery = $connection->prepare("INSERT INTO kegiatan_status (idschedule) VALUES (?)");
    $insertQuery->bind_param("i", $kegiatan_id);
    $insertQuery->execute();
}

$kegiatanList = $_SESSION['kegiatan'];
$barangList   = $_SESSION['barang'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Status Kegiatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="statuskegiatan.css" />
</head>
<body>
    <!-- NAVIGATION BAR -->
    <header class="app-header py-3 shadow-sm">
      <div class="container d-flex align-items-center justify-content-between">
        <div class="brand">LOGO</div>
        <ul class="nav d-none d-md-flex gap-3">
          <li class="nav-item"><a class="nav-link active" href="statuskegiatan.php">Status Kegiatan</a></li>
          <li class="nav-item"><a class="nav-link" href="datasiswa.php">Data Siswa</a></li>
          <li class="nav-item"><a class="nav-link" href="schedulemark.php">Kegiatan Marketing</a></li>
          <li class="nav-item"><a class="nav-link" href="stokbarang.php">Stok Barang</a></li>
          <li class="nav-item"><a class="nav-link" href="akun.php">Managemen Akun</a></li>
        </ul>
        <button class="btn btn-login" onclick="location.href='indexadmin.php'">Login</button>
      </div>
    </header>

    <!-- CONTENT -->
    <div class="container mt-4">
      <?php if (empty($kegiatanList)): ?>
        <p>Tidak ada kegiatan.</p>
      <?php else: ?>
        <?php foreach ($kegiatanList as $k): ?>

          <?php
            $id = (int)($k['idschedule'] ?? $k['idSchedule'] ?? $k['id_schedule'] ?? 0);
            $barangUntukKegiatan = array_filter($barangList, fn($b) => (int)($b['idschedule'] ?? 0) === $id);

            $namaBarang = [];
            foreach ($barangUntukKegiatan as $b) {
                $nama = $b['nama'] ?? $b['namaBarang'] ?? $b['nama_barang'] ?? $b['barang'] ?? null;
                if ($nama) $namaBarang[] = $nama;
            }

            $tampilBarang = $namaBarang ? implode(', ', $namaBarang) : 'Tidak ada barang dipilih.';

            $team     = $k['team'] ?? '-';
            $location = $k['location'] ?? '-';
            $date     = $k['date'] ?? '-';
            $tipe     = $k['tipe'] ?? 'Booth';

            // Encode barang untuk dikirim ke halaman detail
            $barangEncoded = urlencode(json_encode($barangUntukKegiatan));
          ?>

          <div class="card-activity mb-3 p-3 border rounded"
               data-link="detailkegiatan.php?kegiatan_id=<?= $id ?>&tim_id=<?= urlencode($team) ?>&barang=<?= $barangEncoded ?>">
            <div class="row align-items-center">
              <div class="col-md-10">
                <span class="school-name"><?= htmlspecialchars($team) ?></span><br>
                <span class="location-text"><?= htmlspecialchars($location) ?></span>

                <div class="time-info mt-2">
                  <?= htmlspecialchars($date) ?> | <?= htmlspecialchars($tipe) ?>
                </div>

                <div class="item-info mt-2">
                  <?= htmlspecialchars($tampilBarang) ?>
                </div>
              </div>

              <div class="col-md-2 text-end">
                <form method="post" class="d-inline">
                  <input type="hidden" name="hapus_id" value="<?= $id ?>">
                  <button type="submit"
                          class="btn btn-sm btn-outline-danger btn-delete"
                          onclick="return confirm('Yakin ingin menghapus kegiatan ini?');">
                    Hapus
                  </button>
                </form>
              </div>
            </div>
          </div>

        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <script>
      document.querySelectorAll('.card-activity').forEach(function(card) {
        card.addEventListener('click', function(e) {
          if (e.target.closest('.btn-delete')) return;
          window.location.href = this.getAttribute('data-link');
        });
      });
    </script>
</body>
</html>
