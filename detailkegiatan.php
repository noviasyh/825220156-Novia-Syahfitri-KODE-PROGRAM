<?php
require_once __DIR__ . '/includes/config.php'; // Memastikan file config.php dimuat dengan benar


// Ambil parameter dari URL
$kegiatan_id = $_GET['kegiatan_id'] ?? null;
$tim_id = $_GET['tim_id'] ?? null;
$barang_json = $_GET['barang'] ?? "[]";
$barang_list = json_decode($barang_json, true);

if (!$kegiatan_id || !$tim_id) {
    die("Parameter tidak lengkap.");
}

// Ambil data kegiatan dari DATABASE
$qKegiatan = $connection->prepare("SELECT * FROM kegiatan WHERE id = ?");
$qKegiatan->bind_param("i", $kegiatan_id);
$qKegiatan->execute();
$data_kegiatan = $qKegiatan->get_result()->fetch_assoc();

if (!$data_kegiatan) {
    die("Kegiatan tidak ditemukan.");
}

// Ambil data tim dari DATABASE
$qTim = $connection->prepare("SELECT * FROM tim WHERE id = ?");
$qTim->bind_param("i", $tim_id);
$qTim->execute();
$data_tim = $qTim->get_result()->fetch_assoc();

if (!$data_tim) {
    die("Tim tidak ditemukan.");
}

// Ambil data kegiatan_progress (termasuk dokumen)
$cek = $connection->prepare("SELECT * FROM kegiatan_progress WHERE kegiatan_id=? AND tim_id=? LIMIT 1");
$cek->bind_param("ii", $kegiatan_id, $tim_id);
$cek->execute();
$progress = $cek->get_result()->fetch_assoc();

if (!$progress) {
    die("Data progress kegiatan tidak ditemukan.");
}

// Fungsi untuk menampilkan gambar jika ada
function display_image($filename) {
    return $filename ? UPLOAD_URL . $filename : '';
}

// Proses Simpan Data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simpan data yang diubah
    $senior = $_POST['senior_hadir'];

    // Fungsi untuk meng-upload file
    function upload_file($input_name, $folder, $existing_file) {
        if (isset($_FILES[$input_name]) && $_FILES[$input_name]['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES[$input_name]['tmp_name'];
            $file_name = basename($_FILES[$input_name]['name']);
            $upload_path = UPLOAD_DIR . $folder . '/' . $file_name;

            // Jika file ada, hapus file lama
            if ($existing_file && file_exists(UPLOAD_DIR . $folder . '/' . $existing_file)) {
                unlink(UPLOAD_DIR . $folder . '/' . $existing_file);
            }

            // Pindahkan file ke folder upload
            if (move_uploaded_file($file_tmp, $upload_path)) {
                return $file_name;
            }
        }

        return $existing_file; // Jika tidak ada file baru, tetap gunakan file lama
    }

    // Proses upload untuk setiap foto
    $foto_peminjaman = upload_file("foto_peminjaman", "peminjaman", $progress['foto_peminjaman']);
    $foto_barang = upload_file("foto_barang", "barang_pinjam", $progress['foto_barang']);
    $foto_sekolah = upload_file("foto_sekolah", "sekolahtujuan", $progress['foto_sekolah']);
    $foto_dokumentasi = upload_file("foto_dokumentasi", "dokumentasi", $progress['foto_dokumentasi']);
    $foto_pengembalian = upload_file("foto_pengembalian", "pengembalian", $progress['foto_pengembalian']);
    $lpj_file = upload_file("lpj_file", "lpj", $progress['lpj_file']);

    // Update data progress
    $upd = $connection->prepare("UPDATE kegiatan_progress SET
            foto_peminjaman=?,
            foto_barang=?,
            senior_hadir=?,
            foto_sekolah=?,
            foto_dokumentasi=?,
            foto_pengembalian=?,
            lpj_file=?
            WHERE id=?");
    $upd->bind_param(
        "sssssssi",
        $foto_peminjaman,
        $foto_barang,
        $senior,
        $foto_sekolah,
        $foto_dokumentasi,
        $foto_pengembalian,
        $lpj_file,
        $progress['id']
    );
    $upd->execute();

    // Redirect ke detail kegiatan lagi setelah simpan
    header("Location: detailkegiatan.php?kegiatan_id=$kegiatan_id&tim_id=$tim_id&barang=$barang_json");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include __DIR__ . '/navbar1.php'; ?>

<div class="container mt-4">
    <h2>Detail Kegiatan</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="senior_hadir" class="form-label">Senior Hadir:</label>
            <input type="text" class="form-control" id="senior_hadir" name="senior_hadir" value="<?= htmlspecialchars($progress['senior_hadir'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="foto_peminjaman" class="form-label">Foto Peminjaman:</label>
            <input type="file" class="form-control" id="foto_peminjaman" name="foto_peminjaman">
            <?php if ($progress['foto_peminjaman']) { ?>
                <img src="<?= display_image($progress['foto_peminjaman']) ?>" alt="Foto Peminjaman" class="img-thumbnail mt-2" width="200">
            <?php } ?>
        </div>

        <div class="mb-3">
            <label for="foto_barang" class="form-label">Foto Barang:</label>
            <input type="file" class="form-control" id="foto_barang" name="foto_barang">
            <?php if ($progress['foto_barang']) { ?>
                <img src="<?= display_image($progress['foto_barang']) ?>" alt="Foto Barang" class="img-thumbnail mt-2" width="200">
            <?php } ?>
        </div>

        <div class="mb-3">
            <label for="foto_sekolah" class="form-label">Foto Sekolah Tujuan:</label>
            <input type="file" class="form-control" id="foto_sekolah" name="foto_sekolah">
            <?php if ($progress['foto_sekolah']) { ?>
                <img src="<?= display_image($progress['foto_sekolah']) ?>" alt="Foto Sekolah" class="img-thumbnail mt-2" width="200">
            <?php } ?>
        </div>

        <div class="mb-3">
            <label for="foto_dokumentasi" class="form-label">Foto Dokumentasi:</label>
            <input type="file" class="form-control" id="foto_dokumentasi" name="foto_dokumentasi">
            <?php if ($progress['foto_dokumentasi']) { ?>
                <img src="<?= display_image($progress['foto_dokumentasi']) ?>" alt="Foto Dokumentasi" class="img-thumbnail mt-2" width="200">
            <?php } ?>
        </div>

        <div class="mb-3">
            <label for="foto_pengembalian" class="form-label">Foto Pengembalian:</label>
            <input type="file" class="form-control" id="foto_pengembalian" name="foto_pengembalian">
            <?php if ($progress['foto_pengembalian']) { ?>
                <img src="<?= display_image($progress['foto_pengembalian']) ?>" alt="Foto Pengembalian" class="img-thumbnail mt-2" width="200">
            <?php } ?>
        </div>

        <div class="mb-3">
            <label for="lpj_file" class="form-label">File LPJ:</label>
            <input type="file" class="form-control" id="lpj_file" name="lpj_file">
            <?php if ($progress['lpj_file']) { ?>
                <a href="<?= display_image($progress['lpj_file']) ?>" target="_blank">Lihat File LPJ</a>
            <?php } ?>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="statuskegiatan.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>
