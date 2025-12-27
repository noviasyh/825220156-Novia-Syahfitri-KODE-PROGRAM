<?php
// schedule-feed.php
require __DIR__ . "/../includes/config.php"; // mysqli $connection
header('Content-Type: application/json; charset=utf-8');

// Ambil semua event (bisa ditambah filter range jika perlu)
$sql = "SELECT idschedule, tanggal, lokasi, jam_mulai, jam_selesai, jenis_kegiatan
        FROM schedule
        ORDER BY tanggal DESC, jam_mulai ASC";

$res = $connection->query($sql);
$events = [];

while ($row = $res->fetch_assoc()) {
  // gabungkan tanggal + jam -> ISO 8601
  $start = $row['tanggal'] . 'T' . ($row['jam_mulai']   ?: '00:00') . ':00';
  $end   = $row['tanggal'] . 'T' . ($row['jam_selesai'] ?: '00:00') . ':00';

  $events[] = [
    'id'    => $row['idschedule'],
    'title' => $row['jenis_kegiatan'] . ' • ' . $row['lokasi'],
    'start' => $start,
    'end'   => $end,
  ];
}

echo json_encode($events);
