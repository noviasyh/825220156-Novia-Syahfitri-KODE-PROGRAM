<?php
require_once __DIR__ . '/../includes/config.php';

// koneksi
if (isset($connection) && $connection) {
    $db = $connection;
} elseif (isset($conn) && $conn) {
    $db = $conn;
} else {
    die('Koneksi database tidak tersedia');
}

// ambil parameter
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : 0;
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : 0;

if ($bulan < 1 || $bulan > 12 || $tahun < 2000) {
    die('Parameter bulan/tahun tidak valid');
}

// nama bulan untuk nama file
$namaBulan = [
    1  => 'Januari',
    2  => 'Februari',
    3  => 'Maret',
    4  => 'April',
    5  => 'Mei',
    6  => 'Juni',
    7  => 'Juli',
    8  => 'Agustus',
    9  => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];
$bulanLabel = $namaBulan[$bulan] ?? $bulan;

// query data bulan & tahun tersebut
$sql = "SELECT 
            namaSekolah,
            feb, fikom, fti, ft, fpsi, fh, fsrd, fk,
            totalSiswa,
            tanggalKegiatan
        FROM datasiswa
        WHERE MONTH(tanggalKegiatan) = ?
          AND YEAR(tanggalKegiatan) = ?
        ORDER BY tanggalKegiatan ASC, namaSekolah ASC";

$stmt = mysqli_prepare($db, $sql);
if (!$stmt) {
    die('Gagal prepare: ' . htmlspecialchars(mysqli_error($db)));
}
mysqli_stmt_bind_param($stmt, 'ii', $bulan, $tahun);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// header untuk Excel
$filename = "datasiswa_{$bulanLabel}_{$tahun}.xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// output tabel HTML (bisa dibuka di Excel)
echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Tanggal Kegiatan</th>
        <th>Nama Sekolah</th>
        <th>FEB</th>
        <th>FIKOM</th>
        <th>FTI</th>
        <th>FT</th>
        <th>FPSI</th>
        <th>FH</th>
        <th>FSRD</th>
        <th>FK</th>
        <th>Total Siswa</th>
      </tr>";

$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . htmlspecialchars($row['tanggalKegiatan']) . "</td>";
    echo "<td>" . htmlspecialchars($row['namaSekolah']) . "</td>";
    echo "<td>" . (int) $row['feb'] . "</td>";
    echo "<td>" . (int) $row['fikom'] . "</td>";
    echo "<td>" . (int) $row['fti'] . "</td>";
    echo "<td>" . (int) $row['ft'] . "</td>";
    echo "<td>" . (int) $row['fpsi'] . "</td>";
    echo "<td>" . (int) $row['fh'] . "</td>";
    echo "<td>" . (int) $row['fsrd'] . "</td>";
    echo "<td>" . (int) $row['fk'] . "</td>";
    echo "<td>" . (int) $row['totalSiswa'] . "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_stmt_close($stmt);
exit;
