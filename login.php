<?php
session_start();
require_once __DIR__ . '/includes/config.php'; // pastikan path config benar

// ---------------------------
// TIDAK ADA REDIRECT OTOMATIS DI SINI
// User SELALU lihat form login dulu
// ---------------------------

// Variabel untuk menampung pesan error
$error = "";

// Jika form login disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil email & password dari form
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validasi input kosong
    if ($email === '' || $password === '') {
        $error = "Email dan password harus diisi.";
    } else {
        // Query ambil data akun berdasarkan email
        $sql  = "SELECT id, email, password, role 
                 FROM akun 
                 WHERE email = ? 
                 LIMIT 1";
        $stmt = $connection->prepare($sql);

        if (!$stmt) {
            // Debug jika query error (boleh dihapus kalau sudah stabil)
            die("Query error: " . $connection->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Cek apakah email ditemukan
        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Cek password
            $passwordBenar = false;

            // Kalau password di database disimpan pakai password_hash()
            if (password_verify($password, $user['password'])) {
                $passwordBenar = true;
            }
            // Kalau masih plain text (belum di-hash)
            elseif ($password === $user['password']) {
                $passwordBenar = true;
            }

            if ($passwordBenar) {
                // Simpan data penting di session
                $_SESSION['id']    = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role']  = $user['role']; // role dari database

                // Arahkan sesuai role di database (case-insensitive)
                $role = strtolower($user['role']);

                if ($role === 'admin') {
                    header("Location: admin/indexadmin.php");
                    exit;
                } elseif ($role === 'staff' || $role === 'user') {
                    header("Location: user/indexuser.php");
                    exit;
                } else {
                    // Jika role di database bukan Admin/Staff/User
                    $error = "Role tidak dikenali. Hubungi admin sistem.";
                }
            } else {
                // Password salah
                $error = "Email atau password salah.";
            }
        } else {
            // Email tidak ditemukan
            $error = "Email atau password salah.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <style>
        body {
            background-color: #f4f7fa;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 20px 25px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login</h2>

    <!-- Tampilkan pesan error kalau ada -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                required
                value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"
            >
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
