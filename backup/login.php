<?php
session_start();
require_once __DIR__ . '/includes/config.php';

// Jika user sudah login, langsung redirect
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'Admin') {
        header("Location: admin/indexadmin.php");
        exit;
    } else {
        header("Location: user/indexuser.php");
        exit;
    }
}

// Handle form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!$email || !$password) {
        $error = "Email dan password harus diisi.";
    } else {
        // Query database untuk cek user
        $stmt = $connection->prepare("SELECT id, email, password, role FROM akun WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verifikasi password
            // Jika password di DB sudah hash
            if (password_verify($password, $user['password'])) {
                $login_success = true;
            } 
            // Jika password di DB plain text
            elseif ($password === $user['password']) {
                $login_success = true;
            } 
            else {
                $login_success = false;
            }

            if ($login_success) {
                // Login sukses, simpan session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['login_time'] = time(); // Menyimpan waktu login

                // Redirect sesuai role
                if ($user['role'] === 'Admin') {
                    header("Location: admin/indexadmin.php");
                    exit;
                } else {
                    header("Location: user/indexuser.php");
                    exit;
                }
            } else {
                $error = "Email atau password salah.";
            }

        } else {
            $error = "Email tidak ditemukan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <div class="form-box active">
            <div class="card-soft h-100 shadow-drop">
                <form method="POST">
                    <h2>Login</h2>
                    <?php if ($error) : ?>
                        <p class="error" style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
                    <?php endif; ?>
                    <input type="email" name="email" placeholder="Email" required />
                    <input type="password" name="password" placeholder="Password" required />
                    <button type="submit">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
