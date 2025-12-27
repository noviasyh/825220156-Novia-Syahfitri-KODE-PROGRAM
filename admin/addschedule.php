<?php
// /skripsi/admin/addschedule.php
ini_set('display_errors', 1); error_reporting(E_ALL); // sementara untuk debug

require __DIR__ . "/../includes/config.php"; // mysqli $connection
session_start();

// kalau diakses GET, kembalikan ke form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: addschedule.html");
  exit;
}

// ====== CONFIG: nama tabel yang benar ======
$TABLE = "schedulemark"; // ganti ke "schedule" jika memang tabelmu bernama schedule

function val($k){ return trim($_POST[$k] ?? ''); }

$tanggal        = val('tanggal');        // yyyy-mm-dd
$lokasi         = val('lokasi');
$jenis_kegiatan = val('jenis_kegiatan');
$tim            = val('tim');            // opsional
$jam_mulai      = val('jam_mulai');      // HH:MM
$jam_selesai    = val('jam_selesai');    // HH:MM

// VALIDASI
$err = [];
if ($lokasi==='')          $err[]='Lokasi wajib diisi.';
if ($tanggal==='')         $err[]='Tanggal wajib diisi.';
if ($jenis_kegiatan==='')  $err[]='Jenis kegiatan wajib diisi.';
if ($jam_mulai==='')       $err[]='Jam mulai wajib diisi.';
if ($jam_selesai==='')     $err[]='Jam selesai wajib diisi.';
if ($tanggal && !preg_match('/^\d{4}-\d{2}-\d{2}$/',$tanggal)) $err[]='Format tanggal tidak valid.';
if ($jam_mulai && !preg_match('/^\d{2}:\d{2}$/',$jam_mulai))   $err[]='Format jam mulai tidak valid.';
if ($jam_selesai && !preg_match('/^\d{2}:\d{2}$/',$jam_selesai)) $err[]='Format jam selesai tidak valid.';
if (!$err && strtotime($jam_selesai) < strtotime($jam_mulai))  $err[]='Jam selesai tidak boleh sebelum jam mulai.';

if ($err){
  $_SESSION['flash_error'] = implode(' ', $err);
  header("Location: addschedule.html");
  exit;
}

// NULL-kan jika tidak ada data (tim)
$tim = ($tim === '') ? null : $tim; // Jika kosong, set null

// INSERT query
$sql = "INSERT INTO schedulemark (tanggal, lokasi, jam_mulai, jam_selesai, jenis_kegiatan, tim)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $connection->prepare($sql);
if (!$stmt) {
  $_SESSION['flash_error'] = "Prepare failed: " . $connection->error;
  header("Location: addschedule.html");
  exit;
}

$stmt->bind_param("ssssss", $tanggal, $lokasi, $jam_mulai, $jam_selesai, $jenis_kegiatan, $tim);


if (!$stmt->execute()){
  $_SESSION['flash_error'] = "Execute failed: ".$stmt->error; // sementara tampilkan error
  header("Location: addschedule.html");
  exit;
}
$stmt->close();

$_SESSION['flash_success'] = "Jadwal berhasil ditambahkan.";

header("Location: schedulemark.html?added=1");
exit;

