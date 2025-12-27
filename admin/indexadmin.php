<?php
// Kalau mau pakai session & proteksi admin, bisa aktifkan ini:
// session_start();
// require_once __DIR__ . '/includes/config.php';
// if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
//     header("Location: login.php");
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/font-awesome/css/font-awesome.min.css"
      rel="stylesheet"
    />

    <!-- FullCalendar CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css"
      rel="stylesheet"
    />

    <style>
      header * {
        font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto,
          Arial, sans-serif;
      }
      body {
        background: #f7fafc;
        font-family: Arial, sans-serif;
      }

      .app-header {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: #d8e0ea;
      }
      .app-header .nav-link {
        color: #18354a;
        font-weight: 600;
        opacity: 0.9;
      }
      .brand {
        font-size: 28px;
        font-weight: 700;
        color: #194868;
      }

      .chart-container {
        display: flex;
        gap: 20px;
        justify-content: space-between;
        flex-wrap: wrap;
      }
      .chart-container .chart-box,
      .chart-container .calendar-box {
        width: 100%;
      }
      @media (min-width: 992px) {
        .chart-container .chart-box,
        .chart-container .calendar-box {
          width: 48%;
        }
      }
      #calendar {
        width: 100%;
        min-height: 400px;
        background: #fff;
        border-radius: 10px;
        padding: 10px;
      }
    </style>
  </head>

  <body>
    <!-- Header -->
    <header class="app-header py-3 shadow-sm">
      <div class="container d-flex align-items-center justify-content-between">
        <div class="brand">LOGO</div>
        <ul class="nav d-none d-md-flex gap-3">
          <li class="nav-item">
            <a class="nav-link active" href="statuskegiatan.php"
              >Status Kegiatan</a
            >
          </li>
          <li class="nav-item">
            <a class="nav-link" href="datasiswa.php">Data Siswa</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="schedulemark.html">Kegiatan Marketing</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="stokbarang.php">Stok Barang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="akun.php">Managemen Akun</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="akun.php">Laporan Kegiatan</a>
          </li>
        </ul>
        <!-- Nanti ini bisa diganti jadi tombol Profile / Logout -->
        <button class="btn btn-login" onclick="location.href='login.php'">
          Login
        </button>
      </div>
    </header>

    <!-- Main -->
    <main class="container my-5">
      <div class="chart-container">
        <!-- Chart Box -->
        <div class="chart-box card p-3">
          <h5>Daftar Siswa</h5>
          <canvas id="studentChart"></canvas>
        </div>

        <!-- Calendar Box -->
        <div class="calendar-box card p-3">
          <h5>Marketing Schedule</h5>
          <div id="calendar"></div>
        </div>
      </div>
    </main>

    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>

    <script>
      // ------------------------------
      // Chart.js (contoh statis)
      // ------------------------------
      const ctx = document.getElementById("studentChart").getContext("2d");
      const studentChart = new Chart(ctx, {
        type: "pie",
        data: {
          labels: ["Siswa A", "Siswa B", "Siswa C", "Siswa D", "Siswa E"],
          datasets: [
            {
              label: "Daftar Siswa",
              data: [120, 150, 180, 130, 110],
              backgroundColor: [
                "#FF6384",
                "#36A2EB",
                "#FFCE56",
                "#4BC0C0",
                "#9966FF",
              ],
            },
          ],
        },
      });

      // ------------------------------
      // FullCalendar ambil data dari schedulemark.php
      // ------------------------------
      document.addEventListener("DOMContentLoaded", function () {
        var calendarEl = document.getElementById("calendar");

        var calendar = new FullCalendar.Calendar(calendarEl, {
          initialView: "dayGridMonth",
          headerToolbar: {
            left: "prev,next today",
            center: "title",
            right: "dayGridMonth,timeGridWeek,timeGridDay",
          },

          // ambil data yang sama dengan schedulemark.html
          events: function (fetchInfo, successCallback, failureCallback) {
            // Kalau backend kamu belum pakai filter bulan,
            // cukup panggil schedulemark.php tanpa parameter.
            fetch("schedulemark.php")
              .then((res) => res.json())
              .then((data) => {
                console.log("Data dari schedulemark.php:", data);

                const events = data.map((e) => {
                  // e.idschedule, e.location, e.date, e.type, e.team, e.startTime, e.endTime
                  const hasTime = e.startTime && e.startTime !== "";
                  return {
                    id: e.idschedule,
                    title:
                      (e.type ? e.type : "Kegiatan") +
                      (e.team ? " - " + e.team : ""),
                    start: hasTime ? `${e.date}T${e.startTime}` : e.date,
                    end:
                      e.endTime && e.endTime !== ""
                        ? `${e.date}T${e.endTime}`
                        : undefined,
                    allDay: !hasTime,
                    extendedProps: {
                      location: e.location,
                      team: e.team,
                      rawDate: e.date,
                    },
                  };
                });

                successCallback(events);
              })
              .catch((err) => {
                console.error("Fetch error:", err);
                failureCallback(err);
              });
          },

          eventClick: function (info) {
            const ev = info.event;
            alert(
              "Kegiatan: " +
                ev.title +
                "\nTanggal: " +
                (ev.extendedProps.rawDate || ev.startStr.substring(0, 10)) +
                "\nLokasi: " +
                (ev.extendedProps.location || "-") +
                "\nTim: " +
                (ev.extendedProps.team || "-")
            );
          },

          navLinks: true,
          editable: false,
          dayMaxEvents: true,
        });

        calendar.render();
      });
    </script>
  </body>
</html>
