<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../includes/config.php';

$response = ["status" => false, "msg" => "Unknown error"];

/* ===============================
   CEK KONEKSI DATABASE
================================ */
if ($connection->connect_error) {
    echo json_encode(["status" => false, "msg" => "Koneksi database gagal"]);
    exit;
}

/* ===============================
   HANYA IZINKAN POST
================================ */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => false, "msg" => "Request tidak valid"]);
    exit;
}

/* ===============================
   AMBIL DATA FORM
================================ */
$name       = trim($_POST["name"] ?? "");
$email      = trim($_POST["email"] ?? "");
$password   = trim($_POST["password"] ?? "");
$role       = trim($_POST["role"] ?? "");
$gender     = trim($_POST["gender"] ?? "");
$phone      = trim($_POST["phone"] ?? "");
$alamat     = trim($_POST["alamat"] ?? "");

$faculty        = trim($_POST["faculty"] ?? "");
$program_studi  = trim($_POST["program_studi"] ?? "");

/* ===============================
   VALIDASI FIELD WAJIB
================================ */
if (!$name || !$email || !$password || !$role || !$gender || !$phone || !$alamat) {
    echo json_encode(["status" => false, "msg" => "Harap lengkapi semua field yang wajib"]);
    exit;
}

/* ===============================
   CEK EMAIL SUDAH ADA
================================ */
$cek = $connection->query("SELECT id FROM akun WHERE email='$email' LIMIT 1");
if ($cek && $cek->num_rows > 0) {
    echo json_encode(["status" => false, "msg" => "Email sudah digunakan!"]);
    exit;
}

/* ===============================
   HASH PASSWORD
================================ */
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

/* ===============================
   UPLOAD FOTO PROFIL (OPSIONAL)
================================ */
$photoName = null;

if (!empty($_FILES["photo"]["name"])) {

    $uploadDir = "../uploads/akun/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
    $photoName = "akun_" . time() . "_" . rand(1000, 9999) . "." . strtolower($ext);

    $target = $uploadDir . $photoName;
    move_uploaded_file($_FILES["photo"]["tmp_name"], $target);
}

/* ===============================
   SIMPAN DATA KE DATABASE
================================ */
$stmt = $connection->prepare("
    INSERT INTO akun 
    (name, email, password, role, gender, phone, alamat, faculty, program_studi, photo)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssssssssss",
    $name,
    $email,
    $hashedPassword,
    $role,
    $gender,
    $phone,
    $alamat,
    $faculty,
    $program_studi,
    $photoName
);

if ($stmt->execute()) {
    echo json_encode(["status" => true, "msg" => "Akun berhasil ditambahkan!"]);
} else {
    echo json_encode(["status" => false, "msg" => "Gagal menambah akun"]);
}

$stmt->close();
$connection->close();
?>
