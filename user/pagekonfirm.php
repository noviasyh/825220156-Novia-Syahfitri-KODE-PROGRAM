<?php
session_start();

/* ============================
   HANDLE POST DARI JAVASCRIPT
   ============================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(['ok' => false, 'msg' => 'Data kosong']);
        exit;
    }

    // Pastikan session array
    if (!isset($_SESSION['kegiatan']) || !is_array($_SESSION['kegiatan'])) {
        $_SESSION['kegiatan'] = [];
    }
    if (!isset($_SESSION['barang']) || !is_array($_SESSION['barang'])) {
        $_SESSION['barang'] = [];
    }

    // Simpan kegiatan
    if (isset($data['kegiatan']) && is_array($data['kegiatan'])) {
        $_SESSION['kegiatan'][] = $data['kegiatan'];
    }

    // Simpan barang
    if (isset($data['barang']) && is_array($data['barang'])) {
        $_SESSION['barang'] = array_merge($_SESSION['barang'], $data['barang']);
    }

    echo json_encode(['ok' => true, 'msg' => 'Data tersimpan']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Konfirmasi Kegiatan & Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

  <!-- TAMPILAN HTML KAMU TETAP DI SINI -->
  <button id="btnSave" class="btn btn-primary">Save</button>

  <script>
    const kegiatanDipilih = JSON.parse(localStorage.getItem("konfirmData") || "{}");
    const barangDipilih = JSON.parse(localStorage.getItem("stok_dipilih_user") || "[]");

    async function saveData() {

      // ============================================
      // FIX PALING PENTING:
      // Tambahkan idschedule pada setiap barang!!! 
      // ============================================
      barangDipilih.forEach(b => {
        b.idschedule = kegiatanDipilih.idschedule;
      });

      const payload = {
        kegiatan: kegiatanDipilih,
        barang: barangDipilih
      };

      const response = await fetch("pagekonfirm.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload)
      });

      const result = await response.json();
      if (result.ok) {
        alert("Data berhasil disimpan!");
        window.location.href = "statuskegiatan.php";
      } else {
        alert(result.msg);
      }
    }

    document.getElementById("btnSave").addEventListener("click", (e) => {
      e.preventDefault();
      saveData();
    });
  </script>

</body>
</html>
