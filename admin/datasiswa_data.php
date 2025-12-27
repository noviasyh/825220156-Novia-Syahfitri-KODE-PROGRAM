<?php
require_once __DIR__ . '/../includes/config.php';

// koneksi
if (isset($connection) && $connection) {
    $db = $connection;
} elseif (isset($conn) && $conn) {
    $db = $conn;
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Koneksi database tidak tersedia']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

// ambil filter (opsional)
$tanggalawal = isset($_GET['tanggalawal']) ? (int) $_GET['tanggalawal'] : 0;
$tanggalakhir = isset($_GET['tanggalakhir']) ? (int) $_GET['tanggalakhir'] : 0;
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : 0;
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : 0;

if ($tanggalawal >= 1 && $tanggalawal <= 31 && $tanggalakhir >= 1 && $tanggalakhir <= 31 && $bulan >= 1 && $bulan <= 12 && $tahun >= 2000) {
    // filter per bulan & tahun berdasarkan tanggalKegiatan
    $sql = "SELECT 
                idsekolah AS id,
                namaSekolah,
                totalSiswa,
                tanggalKegiatan
            FROM datasiswa
            WHERE STARTDATE(tanggalKegiatan) BETWEEN ? ENDDATE(tanggalKegiatan) ? 
            AND MONTH(tanggalKegiatan) = ? 
              AND YEAR(tanggalKegiatan) = ?
            ORDER BY tanggalKegiatan DESC, namaSekolah ASC";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $tanggalawal, $tanggalakhir, $bulan, $tahun);
} else {
    // tanpa filter: semua data
    $sql = "SELECT 
                idsekolah AS id,
                namaSekolah,
                totalSiswa,
                tanggalKegiatan
            FROM datasiswa
            ORDER BY tanggalKegiatan DESC, namaSekolah ASC";
    $stmt = mysqli_prepare($db, $sql);
}

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => mysqli_error($db)]);
    exit;
}

mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = [
        'id'              => (int) $row['id'],
        'namaSekolah'     => $row['namaSekolah'],
        'totalSiswa'      => (int) $row['totalSiswa'],
        'tanggalKegiatan' => $row['tanggalKegiatan'],
    ];
}

mysqli_stmt_close($stmt);

echo json_encode($data);
