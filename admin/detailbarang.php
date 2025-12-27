<?php
session_start();
require __DIR__ . "/../includes/config.php"; // mysqli $connection

/* ===========================
   SETUP & HELPER
   =========================== */

// Folder upload (fisik) & placeholder
define('FS_UPLOAD_DIR', __DIR__ . "/uploads/");
define('WEB_PLACEHOLDER', "../assets/img/placeholder.svg");

// Escape HTML
function h($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Normalisasi path gambar untuk <img src="">
 * Struktur folder: /skripsi/admin/uploads/...
 */
function img_path($s) {
    $s = trim((string)($s ?? ''));

    // kosong -> placeholder
    if ($s === '') return WEB_PLACEHOLDER;

    // kalau sudah URL lengkap (http/https)
    if (preg_match('#^https?://#i', $s)) return $s;

    // normalisasi slash
    $s = str_replace('\\', '/', $s);
    $s = preg_replace('#^(\./)+#', '', $s);

    // hilangkan prefix "admin/" jika ada
    if (strpos($s, 'admin/') === 0) {
        $s = substr($s, 6);
    }

    // kalau belum diawali "uploads/", tambahkan
    if ($s[0] !== '/' && strpos($s, 'uploads/') !== 0) {
        $s = 'uploads/' . $s;
    }

    // tidak cek file_exists supaya tidak selalu jatuh ke placeholder
    return $s;
}

/* ===========================
   CSRF
   =========================== */

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];

function must_csrf() {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(400);
        die("Invalid CSRF");
    }
}

/* ===========================
   AMBIL ID & DATA BARANG
   =========================== */

$ID = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($ID === null || $ID === false) {
    header("Location: stokbarang.php?err=noid");
    exit;
}

$sql  = "SELECT * FROM stokbarang WHERE idBarang = ? LIMIT 1";
$stmt = mysqli_prepare($connection, $sql);
mysqli_stmt_bind_param($stmt, "i", $ID);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$row) {
    http_response_code(404);
    die("Data barang tidak ditemukan.");
}

$success = $error = null;

/* ===========================
   ACTION: UPDATE
   =========================== */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    (($_POST['aksi'] ?? '') === 'update')
) {
    must_csrf();

    $nama = trim($_POST['namaBarang'] ?? '');
    $desk = trim($_POST['deskripsiBarang'] ?? '');
    $stok = max(0, (int)($_POST['stok'] ?? 0));

    if ($nama === '') {
        $error = "Nama barang wajib diisi.";
    }

    // default: gunakan gambar lama
    $newFile = $row['gambarBarang'] ?? null;

    // kalau upload gambar baru
    if (!$error && !empty($_FILES['gambarBarang']['name'])) {
        $allow = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        $mime  = $_FILES['gambarBarang']['type'] ?? '';

        if (!in_array($mime, $allow)) {
            $error = "Format gambar harus JPG/PNG/WEBP.";
        } else {
            if (!is_dir(FS_UPLOAD_DIR)) {
                @mkdir(FS_UPLOAD_DIR, 0777, true);
            }

            $ext     = strtolower(pathinfo($_FILES['gambarBarang']['name'], PATHINFO_EXTENSION));
            $newFile = "barang_{$ID}_" . time() . "." . $ext;
            $target  = FS_UPLOAD_DIR . $newFile;

            if (!move_uploaded_file($_FILES['gambarBarang']['tmp_name'], $target)) {
                $error = "Gagal mengunggah gambar.";
            } else {
                // hapus file lama jika berbeda
                if (!empty($row['gambarBarang']) && $row['gambarBarang'] !== $newFile) {
                    $oldPath = FS_UPLOAD_DIR . $row['gambarBarang'];
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
            }
        }
    }

    if (!$error) {
        $sqlU  = "UPDATE stokbarang
                  SET namaBarang = ?, deskripsiBarang = ?, stok = ?, gambarBarang = ?
                  WHERE idBarang = ?";
        $stmtU = mysqli_prepare($connection, $sqlU);
        mysqli_stmt_bind_param($stmtU, "ssisi", $nama, $desk, $stok, $newFile, $ID);

        if (mysqli_stmt_execute($stmtU)) {
            mysqli_stmt_close($stmtU);
            // redirect supaya tidak resubmit form dan kembali ke view mode
            header("Location: detailbarang.php?id={$ID}&msg=updated");
            exit;
        } else {
            $error = "Gagal menyimpan ke database.";
            mysqli_stmt_close($stmtU);
        }
    }
}

/* ===========================
   ACTION: DELETE
   =========================== */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    (($_POST['aksi'] ?? '') === 'delete')
) {
    must_csrf();

    $stmtD = mysqli_prepare($connection, "DELETE FROM stokbarang WHERE idBarang = ? LIMIT 1");
    mysqli_stmt_bind_param($stmtD, "i", $ID);
    $ok = mysqli_stmt_execute($stmtD);
    mysqli_stmt_close($stmtD);

    if ($ok) {
        if (!empty($row['gambarBarang'])) {
            $oldPath = FS_UPLOAD_DIR . $row['gambarBarang'];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }
        header("Location: stokbarang.php?msg=deleted");
        exit;
    } else {
        $error = "Gagal menghapus data.";
    }
}

/* ===========================
   MODE TAMPIL & PATH GAMBAR
   =========================== */

$editMode = (($_GET['mode'] ?? '') === 'edit');
$imgSrc   = img_path($row['gambarBarang'] ?? '');

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Detail Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Navbar & Halaman -->
    <link rel="stylesheet" href="../skripsi/navbar.css">
    <link rel="stylesheet" href="detailbarang.css">
</head>
<body>

<header class="app-header py-3 shadow-sm">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="brand">LOGO</div>
        <ul class="nav d-none d-md-flex gap-3">
            <li class="nav-item"><a class="nav-link" href="#">Status Kegiatan</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Data Siswa</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Kegiatan Marketing</a></li>
            <li class="nav-item"><a class="nav-link active fw-bold" href="stokbarang.php">Stok Barang</a></li>
        </ul>
        <button class="btn btn-login">Log In</button>
    </div>
</header>

<main class="detail-container">
    <div class="detail-header">
        <a href="stokbarang.php" class="btn btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h3 class="mb-0">Detail Barang</h3>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
        <div class="alert alert-success">Perubahan berhasil disimpan.</div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= h($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>

    <div class="detail-card">
        <?php if ($editMode): ?>
            <!-- ========== EDIT MODE (FORM) ========== -->
            <form method="post" enctype="multipart/form-data" class="edit-form">
                <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
                <input type="hidden" name="aksi" value="update">

                <div class="row g-4">
                    <div class="col-md-5 detail-img-box">
                        <img class="edit-img-preview" id="previewImg"
                             src="<?= h($imgSrc) ?>" alt="Preview">
                        <input type="file" name="gambarBarang" class="form-control mt-2"
                               accept="image/*"
                               onchange="previewFile(this, 'previewImg')">
                    </div>

                    <div class="col-md-7">
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="namaBarang" class="form-control"
                                   value="<?= h($row['namaBarang']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsiBarang" class="form-control"
                                      rows="5"><?= h($row['deskripsiBarang']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" min="0" name="stok" class="form-control"
                                   value="<?= (int)$row['stok'] ?>" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check2"></i> Save
                            </button>
                            <a href="detailbarang.php?id=<?= (int)$ID ?>" class="btn btn-cancel">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </form>

        <?php else: ?>
            <!-- ========== VIEW MODE ========== -->
            <div class="row g-4">
                <div class="col-md-5 detail-img-box">
                    <img class="detail-img"
                         src="<?= h($imgSrc) ?>"
                         alt="<?= h($row['namaBarang']) ?>">
                </div>

                <div class="col-md-7">
                    <div class="detail-name mb-2"><?= h($row['namaBarang']) ?></div>
                    <div class="detail-desc"><?= nl2br(h($row['deskripsiBarang'])) ?></div>
                    <div class="detail-stock-badge">
                        Stok: <?= (int)$row['stok'] ?>
                    </div>

                    <div class="divider"></div>

                    <div class="d-flex gap-2 mt-3">
                        <!-- Tombol Edit: ubah ke mode=edit -->
                        <a href="detailbarang.php?id=<?= (int)$ID ?>&mode=edit"
                           class="btn btn-edit">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <!-- Tombol Delete: POST dengan konfirmasi -->
                        <form method="post"
                              onsubmit="return confirm('Yakin ingin menghapus barang ini? Tindakan tidak dapat dibatalkan.');">
                            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
                            <input type="hidden" name="aksi" value="delete">
                            <button type="submit" class="btn btn-delete">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function previewFile(input, imgId) {
    const f = input.files && input.files[0];
    if (!f) return;
    const rd = new FileReader();
    rd.onload = e => document.getElementById(imgId).src = e.target.result;
    rd.readAsDataURL(f);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
