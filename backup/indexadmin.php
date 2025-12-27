<?php
session_start();
require_once __DIR__ . '/../includes/config.php';

// Cek jika user belum login, redirect ke login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'User') {
    header("Location: ../login.php");
    exit;
}

// Ambil data user dari DB
$stmt = $connection->prepare("SELECT id, name, email, profil_img FROM akun WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Default profile image jika tidak ada
$profileImg = !empty($user['profil_img']) ? $user['profil_img'] : '../assets/img/default-profile.png';
?>
<?php
$profileImg = '../assets/img/default-profile.png'; // default

// Cek apakah kolom profil_img ada di tabel akun
$columns = $connection->query("SHOW COLUMNS FROM akun LIKE 'profil_img'");
if ($columns && $columns->num_rows > 0) {
    // Ambil profil_img user
    if (isset($_SESSION['user_id'])) {
        $stmt2 = $connection->prepare("SELECT profil_img FROM akun WHERE id = ?");
        $stmt2->bind_param("i", $_SESSION['user_id']);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        if ($res2 && $row2 = $res2->fetch_assoc()) {
            if (!empty($row2['profil_img'])) {
                $profileImg = $row2['profil_img'];
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard User</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
      body { font-family: 'Poppins', sans-serif; background:#f6f7fb; }
      .app-header { position: sticky; top:0; z-index:1000; background:#d8e0ea; }
      .app-header .nav-link { color:#18354a; font-weight:600; opacity:0.9; }
      .app-header .nav-link.active, .app-header .nav-link:hover { color:#0f2f49; }
      .brand { font-size:28px; font-weight:700; color:#194868; }
      .profile-img { width:32px; height:32px; border-radius:50%; object-fit:cover; }
      .shell { padding:40px 22px 60px; }
      .card-soft { background:#fff; border:0; border-radius:18px; box-shadow:0 24px 50px rgba(8,34,64,0.12); }
      .calendar-wrap, .chart-wrap { padding:16px; }
    </style>
  </head>
  <body>
    <?php
session_start();
if (!isset($_SESSION['is_logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Add other necessary styles and scripts -->
</head>
<body>
  <!-- Dashboard content -->
  <div class="container">
    <h1>Selamat datang di Dashboard Admin</h1>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Cek jika session login berhasil dan ubah tombol login menjadi profile
    if (<?php echo isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] == true ? 'true' : 'false'; ?>) {
        document.getElementById('login-btn').classList.add('d-none');
        document.getElementById('profile-dropdown').classList.remove('d-none');
    }
  </script>
</body>
</html>

    <!-- Header -->
    <header class="app-header py-3 shadow-sm">
      <div class="container d-flex align-items-center justify-content-between">
        <div class="brand">LOGO</div>
        <ul class="nav d-none d-md-flex gap-3">
          <li class="nav-item"><a class="nav-link active" href="schedulemarkuser.php">Status Kegiatan</a></li>
          <li class="nav-item"><a class="nav-link" href="../admin/datasiswa.php">Data Siswa</a></li>
          <li class="nav-item"><a class="nav-link" href="schedulemarkuser.php">Kegiatan Marketing</a></li>
          <li class="nav-item"><a class="nav-link" href="stokbaranguser.php">Stok Barang</a></li>
          <li class="nav-item"><a class="nav-link" href="../admin/akun.php">Akun</a></li>
        </ul>

        <!-- Profile Dropdown -->
        <div class="dropdown d-flex align-items-center">
          <a class="btn btn-outline-primary d-flex align-items-center gap-2" href="#" role="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="<?= htmlspecialchars($profileImg) ?>" alt="Profile" class="profile-img">
            <?= htmlspecialchars($user['name']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item" href="detailakun.php">Detail Akun</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Main -->
    <main class="shell">
      <div class="container">
        <h1>Selamat datang, <?= htmlspecialchars($user['name']) ?>!</h1>
        <p>Email Anda: <?= htmlspecialchars($user['email']) ?></p>

        <div class="row g-4 align-items-stretch mt-4">
          <!-- Donut Chart -->
          <div class="col-12 col-lg-6">
            <div class="card-soft">
              <div class="card-header fw-bold">Daftar Siswa</div>
              <div class="chart-wrap">
                <canvas id="donutChart" height="240"></canvas>
                <div id="chartTotal" class="display-6 fw-bold mt-2 text-center">0</div>
              </div>
            </div>
          </div>

          <!-- Calendar -->
          <div class="col-12 col-lg-6">
            <div class="card-soft">
              <div class="card-header fw-bold">Marketing Schedule</div>
              <div class="calendar-wrap">
                <div id="calendar"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
      // Chart example
      const ctx = document.getElementById("donutChart");
      const donutChart = new Chart(ctx, {
        type: 'doughnut',
        data: { labels: ["Sekolah A","Sekolah B"], datasets:[{data:[0,0], backgroundColor:["#2196f3","#ff9800"]}] }
      });

      // FullCalendar example
      const calendarEl = document.getElementById('calendar');
      const calendar = new FullCalendar.Calendar(calendarEl, { initialView: 'dayGridMonth' });
      calendar.render();
    </script>
  </body>
</html>
