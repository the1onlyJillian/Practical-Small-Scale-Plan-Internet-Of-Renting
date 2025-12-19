<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($identifier) || empty($password)) {
        $error = "ID atau Email dan password wajib diisi.";
    } else {
        if (ctype_digit($identifier)) {
            // Identifier adalah ID (angka)
            $stmt = $pdo->prepare("SELECT id, username, email, password, role FROM users WHERE id = ?");
            $stmt->execute([$identifier]);
        } else {
            // Identifier dianggap Email
            $stmt = $pdo->prepare("SELECT id, username, email, password, role FROM users WHERE email = ?");
            $stmt->execute([$identifier]);
        }

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Periksa password
            // Jika password Anda belum di-hash, gunakan => 
            // if ($password === $user['password']) { ... }
            // Namun sangat disarankan untuk menyimpan password terenkripsi:
            // if (password_verify($password, $user['password'])) { ... }

            if ($password === $user['password']) {
                // Login berhasil
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($_SESSION['role'] === 'admin') {
                header("Location: admin_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit;
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "User dengan ID atau Email tersebut tidak ditemukan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Rental Elektronik (ID atau Email)</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background: #2c3e50;
      background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-container {
      background: rgba(255,255,255,0.9);
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
      display: flex;
      overflow: hidden;
      max-width: 850px;
      width: 100%;
      min-height: 400px;
    }
    .login-image {
      width: 45%;
      background: #f5f7fa;
      padding: 30px;
      display: flex;
      justify-content: center;
      align-items: center;
      border-top-left-radius: 20px;
      border-bottom-left-radius: 20px;
    }
    .login-image img {
      max-width: 100%;
      border-radius: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .login-form {
      width: 55%;
      padding: 40px 60px;
      background: #ddd;
      border-top-right-radius: 20px;
      border-bottom-right-radius: 20px;
      position: relative;
    }
    .login-form h2 {
      font-weight: 700;
      color: #0c2461;
      margin-bottom: 30px;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #7489c0;
    }
    .btn-login {
      width: 100%;
      background-color: #7489c0;
      border: none;
      padding: 12px 0;
      font-weight: bold;
      color: white;
      border-radius: 30px;
      font-size: 16px;
      transition: background-color 0.3s ease;
    }
    .btn-login:hover {
      background-color: #5967a6;
    }
    .or-separator {
      text-align: center;
      margin: 15px 0;
      color: #444;
      font-weight: 600;
    }
    a.register-link {
      display: block;
      text-align: center;
      font-weight: 700;
      color: #000;
      text-decoration: underline;
    }
    .form-icon {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #777;
      font-size: 18px;
    }
    .position-relative { position: relative; }
    .text-danger { margin-bottom: 15px; }
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-image">
    <img src="assets/img/logo.png" alt="Security Illustration" />
  </div>

  <div class="login-form">
    <h2>Login (ID atau Email)</h2>

    <?php if($error): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3 position-relative">
        <label for="identifier" class="form-label">ID atau Email</label>
        <input type="text" name="identifier" id="identifier" class="form-control" placeholder="Masukkan ID atau Email" required />
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
        </svg>
      </div>

      <div class="mb-4 position-relative">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required />
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M8 0a4 4 0 0 1 4 4v2.05a2.5 2.5 0 0 1 2 2.45v5a2.5 2.5 0 0 1-2.5 2.5h-7A2.5 2.5 0 0 1 2 13.5v-5a2.5 2.5 0 0 1 2-2.45V4a4 4 0 0 1 4-4M4.5 7A1.5 1.5 0 0 0 3 8.5v5A1.5 1.5 0 0 0 4.5 15h7a1.5 1.5 0 0 0 1.5-1.5v-5A1.5 1.5 0 0 0 11.5 7zM8 1a3 3 0 0 0-3 3v2h6V4a3 3 0 0 0-3-3"/>
        </svg>
      </div>

      <button type="submit" class="btn btn-login">Login</button>
    </form>

    <div class="or-separator">OR</div>
    <a href="register.php" class="register-link">Register</a>
  </div>
</div>

</body>
</html>
