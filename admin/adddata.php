<?php
// adddata.php — terima POST dari adddata.html, simpan ke DB, lalu redirect ke datasiswa.php
require_once __DIR__ . '/../includes/config.php';

// Hanya boleh diakses via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: datasiswa.php');
    exit;
}

// Ambil data dari form
$nama            = trim($_POST['sekolah'] ?? '');
$tanggalKegiatan = trim($_POST['tanggalKegiatan'] ?? ''); // tanggal kegiatan berjalan (format: YYYY-MM-DD)

// Daftar kolom fakultas
$kolom = ['feb', 'fikom', 'fti', 'ft', 'fpsi', 'fh', 'fsrd', 'fk'];

// Normalisasi nilai input fakultas ke integer >= 0
$val = [];
foreach ($kolom as $k) {
    $v = filter_var($_POST[$k] ?? 0, FILTER_VALIDATE_INT);
    if ($v === false || $v < 0) {
        $v = 0;
    }
    $val[$k] = $v;
}

// Validasi sederhana: nama sekolah dan tanggal kegiatan wajib diisi
if ($nama === '' || $tanggalKegiatan === '') {
    // Bisa ditambahkan pesan error via session kalau mau
    header('Location: adddata.html');
    exit;
}

// (Opsional) validasi format tanggal sangat sederhana (YYYY-MM-DD)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalKegiatan)) {
    // Format tanggal tidak sesuai, kembalikan ke form
    header('Location: adddata.html');
    exit;
}

// Tentukan koneksi DB ($db)
if (isset($connection) && $connection) {
    $db = $connection;
} elseif (isset($conn) && $conn) {
    $db = $conn; // beberapa project menamai koneksi sebagai $conn
} else {
    echo json_encode([
        'ok'   => false,
        'msg'  => 'Variabel koneksi ($connection / $conn) tidak tersedia dari config.php',
        'hint' => 'Di config.php pastikan: $connection = mysqli_connect("localhost","root","","skripsi");'
    ]);
    exit;
}

// Hitung total siswa
$total = array_sum($val);

// Query INSERT, sudah termasuk tanggalKegiatan
$sql = "INSERT INTO datasiswa
        (namaSekolah, feb, fikom, fti, ft, fpsi, fh, fsrd, fk, totalSiswa, tanggalKegiatan)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)";

$stmt = mysqli_prepare($db, $sql);
if (!$stmt) {
    // tampilkan info error sederhana biar cepat ketahuan saat dev
    die('Gagal prepare: ' . htmlspecialchars(mysqli_error($db)));
}

/*
 * Urutan parameter:
 * 1. namaSekolah      -> string
 * 2. feb              -> int
 * 3. fikom            -> int
 * 4. fti              -> int
 * 5. ft               -> int
 * 6. fpsi             -> int
 * 7. fh               -> int
 * 8. fsrd             -> int
 * 9. fk               -> int
 * 10. totalSiswa      -> int
 * 11. tanggalKegiatan -> string (format YYYY-MM-DD)
 *
 * Jadi tipe: 'siiiiiiiiis'  (1 string + 9 integer + 1 string)
 */
mysqli_stmt_bind_param(
    $stmt,
    'siiiiiiiiis',
    $nama,
    $val['feb'],
    $val['fikom'],
    $val['fti'],
    $val['ft'],
    $val['fpsi'],
    $val['fh'],
    $val['fsrd'],
    $val['fk'],
    $total,
    $tanggalKegiatan
);

$ok = mysqli_stmt_execute($stmt);
if (!$ok) {
    die('Gagal simpan: ' . htmlspecialchars(mysqli_stmt_error($stmt)));
}

mysqli_stmt_close($stmt);

// Berhasil → balik ke list dengan flag sukses
header('Location: datasiswa.php?ok=1');
exit;
