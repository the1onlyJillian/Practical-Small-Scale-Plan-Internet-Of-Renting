<?php
session_start();
require 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user dari database
$stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Ambil data customer (identitas penyewa)
$stmtCustomer = $pdo->prepare("SELECT nama_lengkap FROM data_customer WHERE user_id = ?");
$stmtCustomer->execute([$user_id]);
$customer = $stmtCustomer->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Informasi Umum</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #fff;
      padding: 40px 0;
      color: #262626;
    }
    .container-info {
      max-width: 1024px;
      margin: auto;
      padding: 0 20px;
    }
    h3.title {
      text-align: center;
      font-weight: 400;
      font-size: 2rem;
      margin-bottom: 32px;
    }
    .card-group {
      display: flex;
      gap: 24px;
      flex-wrap: wrap;
      justify-content: center;
    }
    .card {
      box-shadow: 0 2px 20px rgb(0 0 0 / 0.05);
      border-radius: 20px;
      padding: 24px 28px;
      background: white;
      flex: 1 1 320px;
      max-width: 460px;
    }
    .card h6 {
      font-weight: 600;
      font-size: 1rem;
      color: #363636;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .card h6 i {
      color: #66aaff;
      font-size: 1.3rem;
    }
    .info-row {
      display: flex;
      justify-content: space-between;
      padding: 9px 0;
      border-bottom: 1px solid #e6ecf6;
    }
    .info-label {
      color: #8a8a8a;
      font-weight: 600;
    }
    .info-value, .info-password {
      font-weight: 600;
      color: #262626;
      max-width: 60%;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .info-password {
      letter-spacing: 3px;
    }
    .card .ubah-link {
      color: #66aaff;
      font-weight: 600;
      font-size: 0.9rem;
      cursor: pointer;
    }
    .riwayat-content {
      text-align: center;
      color: #9a9a9a;
      font-weight: 600;
    }
    .riwayat-content i {
      font-size: 6rem;
      margin-bottom: 16px;
      color: #c9c9c9;
    }
    .btn-katalog {
      background: #262626;
      color: white;
      border-radius: 36px;
      padding: 10px 36px;
      font-weight: 600;
      font-size: 1rem;
      border: none;
      cursor: pointer;
      margin-top: 28px;
    }
    .btn-katalog:hover {
      background: #111;
    }
    .card-identitas {
      margin-top: 28px;
      padding-top: 20px;
      border-top: 1.5px solid #eff3f9;
    }
    .identitas-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 600;
      font-size: 1rem;
    }
    .identitas-header i {
      margin-right: 8px;
    }
    .identitas-status {
      color: #21a221;
      font-weight: 600;
      font-style: italic;
    }
    .btn-lihat-detail {
      border: 1.5px solid #21a221;
      color: #21a221;
      padding: 4px 14px;
      border-radius: 12px;
      cursor: pointer;
      font-weight: 600;
      font-size: 0.9rem;
      background: transparent;
    }
    .btn-lihat-detail:hover {
      color: white;
      background: #21a221;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <!-- Navbar (masukkan navbar Anda di sini jika ada) -->

  <div class="container-info">
    <a href="katalog.php" class="btn btn-sm btn-light me-4"><i class="bi bi-arrow-left-circle-fill"></i> Kembali</a>
    <h3 class="title">Informasi Umum</h3>

    <div class="card-group">
      <!-- Informasi Akun -->
      <div class="card">
        <h6><i class="bi bi-person"></i>Informasi Akun <span class="ubah-link" onclick="alert('Hanya admin yang dapat mengubah data anda. Hubungi Admin!')">Ubah</span></h6>
        <div class="info-row"><div class="info-label">Username</div><div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div></div>
        <div class="info-row"><div class="info-label">Email</div><div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div></div>
        <div class="info-row"><div class="info-label">No Telepon</div><div class="info-value">081234567890</div></div>
        <div class="info-row"><div class="info-label">Password</div><div class="info-password">************</div></div>
      </div>

      <!-- Riwayat Transaksi -->
      <div class="card d-flex flex-column justify-content-center align-items-center">
        <h6><i class="bi bi-layout-list"></i>Riwayat Transaksi</h6>
        <div class="riwayat-content">
          <i class="bi bi-bag"></i>
          <p>Belum ada transaksi <br />Temukan barang elektronik yang kamu butuhkan dan mulai transaksi pertamamu.</p>
          <button class="btn-katalog" onclick="window.location.href='katalog.php'">Lihat Katalog</button>
        </div>
      </div>
    </div>

    <!-- Identitas Penyewa -->
    <div class="card card-identitas mt-3 p-3">
      <div class="identitas-header">
        <div><i class="bi bi-person-badge"></i> Identitas Penyewa</div>
        <?php if ($customer && !empty($customer['nama_lengkap'])): ?>
            <div class="identitas-status"><?php echo htmlspecialchars($customer['nama_lengkap']); ?></div>
        <?php else: ?>
            <div class="identitas-status">Belum Lengkap</div>
        <?php endif; ?>
        <a href="detail_users.php" class="btn-lihat-detail"></i><center> Lihat Detail </center></a>
      </div>
    </div>

  </div>

  <div class="text-center mt-3">
    <n><center> <a href="index.php" class="btn btn-sm btn-dark me-4"><i class="bi bi-box-arrow-right"></i> LOGOUT</a></center></n>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
