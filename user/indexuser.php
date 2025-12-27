<?php
session_start();
require_once __DIR__ . '/../includes/config.php'; // pastikan path config benar

// ----------------------
// (Opsional) proteksi role user
// ----------------------
// if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'staff') {
//     header("Location: ../login.php");
//     exit;
// }

// Ambil data siswa untuk chart: nama sekolah dan jumlah total siswa
$studentData = [];
$result = $connection->query("SELECT * FROM datasiswa");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $totalSiswa = 0;
        foreach (['feb','fikom','fti','ft','fpsi','fh','fsrd','fk'] as $f) {
            if (isset($row[$f])) {
                $totalSiswa += (int)$row[$f];
            }
        }
        $studentData[] = [
            'namaSekolah' => $row['namaSekolah'],
            'totalSiswa'  => $totalSiswa
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/font-awesome/css/font-awesome.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css" rel="stylesheet"/>

<style>
header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px 32px;
    background:#d8e0ea;
    box-shadow:0 2px 6px rgba(0,0,0,0.05);
    margin-bottom:24px;
}
.brand {
    font-size:28px;
    font-weight:700;
    letter-spacing:0.04em;
    color:#194868;
}
header .nav-link {
    color:#18354a;
    font-weight:600;
    opacity:0.9;
    margin:0 8px;
    font-size:14px;
}
header .nav-link.active,
header .nav-link:hover {
    color:#0f2f49;
    text-decoration:none;
}
.btn-login {
    background:#2d5070;
    color:#fff;
    border:none;
    border-radius:10px;
    padding:0.4rem 0.9rem;
}
.btn-login:hover {
    background:#1e3d58;
}
body {
    background:#f7fafc;
    font-family:Arial,sans-serif;
}
.chart-container {
    display:flex;
    gap:20px;
    justify-content:space-between;
    flex-wrap:wrap;
}
.chart-container .chart-box,
.chart-container .calendar-box {
    width:100%;
}
@media (min-width: 992px) {
    .chart-container .chart-box,
    .chart-container .calendar-box {
        width:48%;
    }
}
.card {
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
#calendar {
    width:100%;
    min-height:500px;
    background:#fff;
    border-radius:10px;
    padding:10px;
}
</style>
</head>
<body>

<header class="app-header py-3 shadow-sm">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="brand">LOGO</div>
    <ul class="nav d-none d-md-flex gap-3">
      <li class="nav-item">
        <a class="nav-link active" href="../admin/statuskegiatan.php">Status Kegiatan</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="../admin/datasiswa.php">Data Siswa</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="schedulemarkuser.html">Kegiatan Marketing</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="stokbaranguser.php">Stok Barang</a>
      </li>
    </ul>
    <button class="btn btn-login" onclick="location.href='../logout.php'">
      Logout
    </button>
  </div>
</header>

<main class="container my-5">
  <div class="chart-container">
    <div class="chart-box card p-3">
      <h5>Daftar Siswa per Sekolah</h5>
      <canvas id="studentChart"></canvas>
    </div>

    <div class="calendar-box card p-3">
      <h5>Marketing Schedule</h5>
      <div id="calendar"></div>
    </div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>

<script>
// ======================
// CHART SISWA
// ======================
const studentCtx = document.getElementById('studentChart').getContext('2d');
const studentChart = new Chart(studentCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($studentData, 'namaSekolah')); ?>,
        datasets: [{
            label: 'Jumlah Siswa',
            data: <?php echo json_encode(array_column($studentData, 'totalSiswa')); ?>,
            backgroundColor: [
                '#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF',
                '#FF9F40','#C9CBCF','#8AC926','#FFA07A','#20B2AA'
            ]
        }]
    },
    options: {
        responsive:true,
        plugins:{ legend:{ position:'bottom' } }
    }
});

// ======================
// KALENDER – DATA DARI schedulemarkuser
// ======================

// GANTI API_URL INI SESUAI BACKEND YANG DIPAKAI OLEH schedulemarkuser
// - Jika schedulemarkuser.html pakai: const API_URL = "schedulemark.php";
//   maka di sini pakai "../admin/schedulemark.php" (atau path yang sama persis).
// - Jika kamu punya schedulemarkuser.php di folder user, isi saja "schedulemarkuser.php".
const API_URL = "../admin/schedulemark.php"; // SESUAIKAN DENGAN PUNYAMU

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: async function(fetchInfo, successCallback, failureCallback) {
            try {
                const res = await fetch(API_URL);
                const DATA = await res.json();

                // DATA diharapkan punya struktur:
                // { idschedule, location, date, type, team, startTime, endTime }
                const events = DATA.map(ev => {
                    const hasTime = ev.startTime && ev.startTime !== "";
                    return {
                        id: ev.idschedule,
                        title: `${ev.location}${ev.type ? ' • ' + ev.type : ''}`,
                        start: hasTime ? `${ev.date}T${ev.startTime}` : ev.date,
                        end: ev.endTime && ev.endTime !== "" ? `${ev.date}T${ev.endTime}` : undefined,
                        allDay: !hasTime,
                        extendedProps: {
                            team: ev.team || "",
                            rawDate: ev.date,
                            startTime: ev.startTime || "",
                            endTime: ev.endTime || ""
                        }
                    };
                });

                successCallback(events);
            } catch (err) {
                console.error("Gagal memuat jadwal:", err);
                failureCallback(err);
            }
        },
        eventClick: function(info) {
            const ev = info.event;
            alert(
              "Lokasi: " + ev.title +
              "\nTanggal: " + (ev.extendedProps.rawDate || ev.startStr.substring(0,10)) +
              "\nJam: " + (ev.extendedProps.startTime || "-") +
              (ev.extendedProps.endTime ? " - " + ev.extendedProps.endTime : "") +
              "\nTim: " + (ev.extendedProps.team || "-")
            );
        },
        dayMaxEvents: true
    });

    calendar.render();
});
</script>

</body>
</html>
