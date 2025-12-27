<?php
// Load config dengan path yang selalu benar
$configPath = __DIR__ . '/../includes/config.php';
if (!file_exists($configPath)) {
    die("Config file tidak ditemukan: $configPath");
}
require_once $configPath;

// Pastikan variabel koneksi benar ($conn)
if (!isset($conn)) {
    if (isset($connection)) {
        $conn = $connection; // fallback jika config pakai $connection
    } else {
        die("Koneksi database tidak ditemukan. Pastikan config.php memiliki variabel \$conn.");
    }
}

// Ambil semua data akun dari database
$users = [];
$query = $conn->query("SELECT * FROM akun ORDER BY id DESC");
if ($query) {
    while ($row = $query->fetch_assoc()) {
        $users[] = $row;
    }
} else {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manajemen Akun - Admin</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>

    <!-- CSS -->
    <link rel="stylesheet" href="akun.css" />
  </head>

  <body>
    <!-- NAVBAR -->
  <header class="app-header py-3 shadow-sm">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="brand">LOGO</div>
      <ul class="nav d-none d-md-flex gap-3">
        <li class="nav-item"><a class="nav-link active" href="statuskegiatan.php">Status Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link" href="datasiswa.php">Data Siswa</a></li>
        <li class="nav-item"><a class="nav-link" href="schedulemark.html">Kegiatan Marketing</a></li>
        <li class="nav-item"><a class="nav-link" href="stokbarang.php">Stok Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="akun.php">Managemen Akun</a></li>
      </ul>
      <button class="btn btn-login" onclick="location.href='indexadmin.php'">Dashboard</button>
    </div>
  </header>

    <!-- MAIN -->
    <main class="user-manager-wrapper container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title">Manajemen Akun</h2>

        <!-- BUTTON ADD ACCOUNT -->
        <button class="add-account-btn">
          Add Account <i class="bi bi-plus-lg"></i>
        </button>
      </div>

      <!-- USER LIST -->
      <?php if (empty($users)): ?>
        <p class="text-center text-muted">Belum ada akun...</p>
      <?php else: ?>
        <?php foreach ($users as $user): ?>
        <div class="user-card" data-id="<?= $user['id'] ?>">
          <div class="d-flex justify-content-between align-items-start">
            
            <div class="user-main d-flex">
              <div class="avatar-wrapper">
                <i class="bi bi-person-fill"></i>
              </div>

              <div class="user-info">
                <p class="user-name mb-1">
                  <?= htmlspecialchars($user['name']) ?>
                  <span class="user-role">(<?= $user['role'] ?>)</span>
                </p>

                <p class="user-email mb-0"><?= htmlspecialchars($user['email']) ?></p>

                <p class="user-faculty mb-0">
                  <?= $user['faculty'] ? htmlspecialchars($user['faculty']) : "-" ?>
                  <?= $user['program_studi'] ? " (" . htmlspecialchars($user['program_studi']) . ")" : "" ?>
                </p>

                <p class="user-gender mb-0"><?= htmlspecialchars($user['gender']) ?></p>
              </div>
            </div>

            <div class="user-actions">
              <button class="icon-btn btn-delete" title="Hapus Akun">
                <i class="bi bi-trash"></i>
              </button>

              <button class="icon-btn btn-edit" title="Edit Akun">
                <i class="bi bi-pencil"></i>
              </button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </main>

    <!-- MODAL EDIT -->
    <div class="modal fade" id="editUserModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Edit Akun</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <form id="editUserForm">
              <input type="hidden" id="editUserId" />

              <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" id="editUserName" class="form-control" required />
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" id="editUserEmail" class="form-control" required />
              </div>

              <div class="mb-3">
                <label class="form-label">Fakultas</label>
                <input type="text" id="editUserFaculty" class="form-control" />
              </div>

              <div class="mb-3">
                <label class="form-label">Gender</label>
                <select class="form-select" id="editUserGender">
                  <option value="Laki-laki">Laki-laki</option>
                  <option value="Wanita">Wanita</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Role</label>
                <select class="form-select" id="editUserRole">
                  <option value="Admin">Admin</option>
                  <option value="Staff">Staff</option>
                </select>
              </div>
            </form>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button class="btn btn-primary" id="saveEditUserBtn">Simpan Perubahan</button>
          </div>

        </div>
      </div>
    </div>

    <!-- MODAL DELETE -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1">
      <div class="modal-dialog modal-sm">
        <div class="modal-content text-center p-3">
          <p>Yakin ingin menghapus akun ini?</p>
          <button class="btn btn-secondary w-100 mb-2" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-danger w-100" id="confirmDeleteUser">Hapus</button>
        </div>
      </div>
    </div>

    <!-- SCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      const API_URL = "../api/akun.php"; 
      let selectedUserId = null;

      // ADD ACCOUNT BUTTON
      document.querySelector(".add-account-btn").addEventListener("click", () => {
          window.location.href = "addakun.html";
      });

      // EDIT USER
      document.querySelectorAll(".btn-edit").forEach((btn) => {
        btn.addEventListener("click", () => {
          const card = btn.closest(".user-card");
          selectedUserId = card.dataset.id;

          document.getElementById("editUserId").value = selectedUserId;
          document.getElementById("editUserName").value = card.querySelector(".user-name").childNodes[0].nodeValue.trim();
          document.getElementById("editUserEmail").value = card.querySelector(".user-email").innerText.trim();
          document.getElementById("editUserFaculty").value = card.querySelector(".user-faculty").innerText.trim();
          document.getElementById("editUserGender").value = card.querySelector(".user-gender").innerText.trim();
          document.getElementById("editUserRole").value = card.querySelector(".user-role").innerText.replace("(", "").replace(")", "");

          new bootstrap.Modal("#editUserModal").show();
        });
      });

      // SAVE EDIT
      document.getElementById("saveEditUserBtn").addEventListener("click", async () => {
        const data = {
          action: "update",
          id: document.getElementById("editUserId").value,
          name: document.getElementById("editUserName").value,
          email: document.getElementById("editUserEmail").value,
          faculty: document.getElementById("editUserFaculty").value,
          gender: document.getElementById("editUserGender").value,
          role: document.getElementById("editUserRole").value
        };

        const res = await fetch(API_URL, {
          method: "POST",
          headers: {"Content-Type": "application/json"},
          body: JSON.stringify(data)
        });

        const result = await res.json();
        alert(result.msg);
        location.reload();
      });

      // DELETE USER
      document.querySelectorAll(".btn-delete").forEach((btn) => {
        btn.addEventListener("click", () => {
          selectedUserId = btn.closest(".user-card").dataset.id;
          new bootstrap.Modal("#deleteUserModal").show();
        });
      });

      // CONFIRM DELETE
      document.getElementById("confirmDeleteUser").addEventListener("click", async () => {
        const res = await fetch(API_URL, {
          method: "POST",
          headers: {"Content-Type": "application/json"},
          body: JSON.stringify({ action: "delete", id: selectedUserId })
        });

        const result = await res.json();
        alert(result.msg);
        location.reload();
      });
    </script>

  </body>
</html>
