<?php
require_once __DIR__ . '/../includes/config.php';

// tentukan koneksi db
if (isset($connection) && $connection) {
    $db = $connection;
} elseif (isset($conn) && $conn) {
    $db = $conn;
} else {
    die('Koneksi database tidak ditemukan ($connection / $conn).');
}

// tahun untuk dropdown (mulai 2025 sampai tahun sekarang)
$startYear   = 2025;
$currentYear = (int) date('Y');
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Siswa</title>

    <!-- Bootstrap -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet"
    />

    <!-- File CSS -->
    <link rel="stylesheet" href="datasiswa.css" />
  </head>

  <body>
    <!-- Header -->
    <header class="app-header py-3 shadow-sm">
      <div class="container d-flex align-items-center justify-content-between">
        <div class="brand">LOGO</div>
        <ul class="nav d-none d-md-flex gap-3">
          <li class="nav-item">
            <a class="nav-link" href="statuskegiatan.php">Status Kegiatan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="datasiswa.php">Data Siswa</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="schedulemark.php">Kegiatan Marketing</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="stokbarang.php">Stok Barang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="akun.php">Manajemen Akun</a>
          </li>
        </ul>
        <button class="btn btn-login" onclick="location.href='indexadmin.php'">Dashboard</button>
      </div>
    </header>

    <!-- Main -->
    <main class="container mt-4">
      <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
        <div class="header-container d-flex align-items-center gap-2">
          <h2 class="m-0">Data Siswa</h2>
          <a href="adddata.html" class="btn-plus" title="Tambah Data">+</a>
        </div>

        <!-- FILTER BULAN & TAHUN + DOWNLOAD -->
        <form id="filterForm" class="row g-2 align-items-end">
          <div class="col-auto">
            <label for="bulan" class="form-label mb-0">Bulan</label>
            <select id="bulan" class="form-select">
              <option value="">-- Semua Bulan --</option>
              <option value="1">Januari</option>
              <option value="2">Februari</option>
              <option value="3">Maret</option>
              <option value="4">April</option>
              <option value="5">Mei</option>
              <option value="6">Juni</option>
              <option value="7">Juli</option>
              <option value="8">Agustus</option>
              <option value="9">September</option>
              <option value="10">Oktober</option>
              <option value="11">November</option>
              <option value="12">Desember</option>
            </select>
          </div>

            <label for="tanggalawal" class="form-label mb-0">Tanggal Awal</label>
            <select id="tanggalawal" class="form-select">
              <option value="">Tanggal Awal</option>
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
              <option value="9">9</option>
              <option value="10">10</option>
              <option value="11">11</option>
              <option value="12">12</option>
              <option value="13">13</option>
              <option value="14">14</option>
              <option value="15">15</option>
              <option value="16">16</option>
              <option value="17">17</option>
              <option value="18">18</option>
              <option value="19">19</option>
              <option value="20">20</option>
              <option value="21">21</option>
              <option value="22">22</option>
              <option value="23">23</option>
              <option value="24">24</option>
              <option value="25">25</option>
              <option value="26">26</option>  
              <option value="27">27</option>
              <option value="28">28</option>
              <option value="29">29</option>
              <option value="30">30</option>
              <option value="31">31</option>
            </select>
          </div>

            <label for="tanggalakhir" class="form-label mb-0">Tanggal Akhir</label>
            <select id="tanggalakhir" class="form-select">
              <option value="">Tanggal Akhir</option>
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
              <option value="9">9</option>
              <option value="10">10</option>
              <option value="11">11</option>
              <option value="12">12</option>
              <option value="13">13</option>
              <option value="14">14</option>
              <option value="15">15</option>
              <option value="16">16</option>
              <option value="17">17</option>
              <option value="18">18</option>
              <option value="19">19</option>
              <option value="20">20</option>
              <option value="21">21</option>
              <option value="22">22</option>
              <option value="23">23</option>
              <option value="24">24</option>
              <option value="25">25</option>
              <option value="26">26</option>  
              <option value="27">27</option>
              <option value="28">28</option>
              <option value="29">29</option>
              <option value="30">30</option>
              <option value="31">31</option>
            </select>
          </div>

          <div class="col-auto">
            <label for="tahun" class="form-label mb-0">Tahun</label>
            <select id="tahun" class="form-select">
              <?php for ($y = $startYear; $y <= $currentYear; $y++): ?>
                <option value="<?= $y ?>" <?= $y === $currentYear ? 'selected' : '' ?>>
                  <?= $y ?>
                </option>
              <?php endfor; ?>
            </select>
          </div>

          <div class="col-auto d-flex gap-2">
            <button type="button" id="btnFilter" class="btn btn-primary">
              Terapkan Filter
            </button>

            <!-- tombol download hanya muncul jika bulan dipilih -->
            <a id="btnDownload" href="#" class="btn btn-success d-none" target="_blank">
              Download Excel
            </a>
          </div>
        </form>
      </div>

      <div id="dataContainer">
        <!-- Card data akan dimasukkan lewat JavaScript -->
      </div>
    </main>

    <script>
      async function loadData(tanggalawal = "", tanggalakhir ="", bulan = "", tahun = "") {
        const container = document.getElementById("dataContainer");
        container.innerHTML = "<p>Memuat data...</p>";

        try {
          let url = "datasiswa_data.php";
          const params = [];
          if (tanggalawal) params.push("tanggalawal=" + encodeURIComponent(tanggalawal));
          if (tanggalakhir) params.push("tanggalakhir=" + encodeURIComponent(tanggalakhir));
          if (bulan) params.push("bulan=" + encodeURIComponent(bulan));
          if (tahun) params.push("tahun=" + encodeURIComponent(tahun));
          if (params.length) url += "?" + params.join("&");

          const res = await fetch(url);
          const data = await res.json();

          if (!data.length) {
            container.innerHTML = `<div class="alert alert-info">
              Tidak ada data untuk filter yang dipilih.
            </div>`;
            return;
          }

container.innerHTML = data
  .map(
    (row) => `
      <div class="card-item">
        <div>
          <p class="title">${row.namaSekolah}</p>
          <p class="muted">${row.totalSiswa} siswa</p>
          ${
            row.tanggalKegiatan
              ? `<p class="muted">Tanggal kegiatan: ${row.tanggalKegiatan}</p>`
              : ""
          }
        </div>
        <a class="btn-i" href="detailsiswa.php?id=${row.id}" title="Detail">
          <span>i</span>
        </a>
      </div>`
  )
  .join("");

        } catch (err) {
          container.innerHTML = `<div class="alert alert-danger">
            Gagal memuat data.
          </div>`;
          console.error(err);
        }
      }

      document.addEventListener("DOMContentLoaded", () => {
        const btnFilter = document.getElementById("btnFilter");
        const btnDownload = document.getElementById("btnDownload");

        // awal: tampilkan semua data
        loadData();

        btnFilter.addEventListener("click", () => {
          const tanggalawal = tanggalawalEl.value;
          const tanggalakhir = tanggalakhirEl.value;

          // reload data di kartu dengan filter
          loadData(tanggalawal, tanggalakhir);

          // atur tombol download:
          if (tanggalawal) {
            btnDownload.classList.remove("d-none");
            btnDownload.href =
              "download_datasiswa_excel.php?tanggal=" +
              encodeURIComponent(tanggalawal) +
              "&tahun=" +
              encodeURIComponent(tanggalakhir);
          } else {
            btnDownload.classList.add("d-none");
            btnDownload.href = "#";
          }
        });
        
      });
    </script>
  </body>
</html>
