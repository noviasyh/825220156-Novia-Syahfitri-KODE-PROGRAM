<?php
/* untuk koneksi ke database */
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "skripsi";

$connection = mysqli_connect($servername, $username, $password, $dbname);

// Cek koneksi
if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
} 

define('BASE_URL', '/skripsi');                // sesuaikan nama folder app
define('UPLOAD_DIR', __DIR__ . '/../uploads/'); // path fisik
define('UPLOAD_URL', BASE_URL . '/uploads/');   // path URL

?>
