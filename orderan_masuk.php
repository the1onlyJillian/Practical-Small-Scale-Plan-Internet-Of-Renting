<?php
session_start();
require 'config.php';

// Cek hak akses admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle update status pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $detail_transaksi_id = intval($_POST['detail_transaksi_id']);
    $new_status = $_POST['new_status'];

    // Update status transaksi di tabel transaksi
    // Dapatkan id transaksi dari detail_transaksi_id
    $stmtGetTransaksi = $pdo->prepare("SELECT transaksi_id FROM detail_transaksi WHERE id = ?");
    $stmtGetTransaksi->execute([$detail_transaksi_id]);
    $transaksi_id = $stmtGetTransaksi->fetchColumn();

    if ($transaksi_id) {
        $stmtUpdate = $pdo->prepare("UPDATE transaksi SET status = ? WHERE id = ?");
        $stmtUpdate->execute([$new_status, $transaksi_id]);
    }

    header("Location: orderan_masuk.php");
    exit;
}

// Query gabungan semua order dengan detail dan user
$sql = "SELECT dt.id AS detail_id, dt.total_harga, dt.durasi_hari, dt.approved_at, 
               t.status AS transaksi_status, t.tanggal_mulai, t.tanggal_selesai,
               u.username, u.id as user_id,
               dc.nama_lengkap IS NOT NULL AS identitas_lengkap,
               i.nama_item 
        FROM detail_transaksi dt
        JOIN transaksi t ON dt.transaksi_id = t.id
        JOIN users u ON t.user_id = u.id
        LEFT JOIN data_customer dc ON dc.user_id = u.id
        JOIN items i ON t.item_id = i.id
        ORDER BY dt.approved_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Fungsi format rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}

// Fungsi untuk warna status
function statusClass($status) {
    switch (strtolower($status)) {
        case 'pending': return 'text-warning';
        case 'approved': return 'text-success';
        case 'rejected': return 'text-danger';
        case 'completed': return 'text-primary';
        default: return 'text-secondary';
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Orderan Masuk - Internet of Renting</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f8f9fb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    nav.navbar-custom {
      padding: 12px 30px;
      background-color: #fff;
      display: flex;
      align-items: center;
      gap: 40px;
      box-shadow: 0 2px 5px rgb(0 0 0 / 0.05);
    }
    nav.navbar-custom .logo {
      font-weight: 700;
      font-size: 1.3rem;
      color: #0d6efd;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    nav.navbar-custom .logo img {
      height: 30px;
    }
    nav.navbar-custom .search-box {
      flex-grow: 1;
      position: relative;
    }
    .search-box input {
      width: 100%;
      padding: 6px 40px 6px 15px;
      border-radius: 20px;
      border: 1px solid #ddd;
      font-size: 0.9rem;
    }
    .search-box .bi-search {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      font-size: 1.1rem;
      color: #888;
    }
    nav.navbar-custom .nav-links {
      font-weight: 600;
      font-size: 1rem;
      display: flex;
      gap: 30px;
      color: #555;
      border-bottom: 2px solid transparent;
    }
    nav.navbar-custom .nav-links a {
      color: #555;
      padding-bottom: 8px;
      text-decoration: none;
    }
    nav.navbar-custom .nav-links a.active,
    nav.navbar-custom .nav-links a:hover {
      border-bottom: 2px solid #0a0a0aff;
      color: #0d0d0dff;
    }
    
    
    /* Pastikan link dengan ikon tetap hitam tanpa perubahan warna */
.navbar-icons a {
  color: black !important;
}

.navbar-icons a:hover,
.navbar-icons a:focus,
.navbar-icons a:active {
  color: black !important;
  text-decoration: none;
  outline: none;
}


    /* Statistik cards */
    .stats-container {
      max-width: 1100px;
      margin: 30px auto 50px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 24px;
    }
    .stat-card {
      border-radius: 12px;
      padding: 25px 30px;
      color: white;
      font-weight: 600;
      box-shadow: 0 4px 15px rgb(0 0 0 / 0.05);
    }
    .stat-card .amount {
      font-size: 1.7rem;
      font-weight: 700;
      margin-bottom: 8px;
    }
    .stat-card .desc {
      font-weight: 400;
      font-size: 0.88rem;
      opacity: 0.8;
    }
    .bg-teal { background-color: #6c929d; }
    .bg-purple { background-color: #826ba3; }
    .bg-lightblue { background-color: #7ba7d8; }
    .bg-indigo { background-color: #6f70aa; }

    /* Chart container */
    .chart-section {
      max-width: 1100px;
      margin: auto;
      padding: 0 20px 40px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgb(0 0 0 /0.08);
      padding: 30px 40px;
    }
    .chart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      font-size: 0.9rem;
      font-weight: 600;
      color: #444;
    }
    .chart-header .avg {
      font-weight: 700;
      font-size: 1rem;
      color: #222;
    }
    .chart-filters select {
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 4px 10px;
      font-size: 0.95rem;
      margin-left: 18px;
      cursor: pointer;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/img/1.png"  style="height:30px; margin-right:8px;">
            </a>
            <a class="navbar-brand d-flex align-items-center" href="admin_dashboard.php">
                <img src="assets/img/home.jpg"  style="height:30px; margin-right:1px;">
            </a>
            <form class="d-flex flex-grow-1 mx-3" role="search">
                <input class="form-control" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-primary ms-2" type="submit">Cari</button>
            </form>
            <div class="navbar-icons d-flex gap-3 fs-5">
                <a href="notification.php" class="bi bi-bell" role="button"></a>
                <a href="chat_customer.php" class="bi bi-chat" role="button"></a>
                <a href="data_admin.php" class="bi bi-clipboard-data" role="button"></a>
                <a href="profil.php" class="bi bi-person-workspace" role="button"></a>
            </div>
        </div>
  </div>
</nav>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Orderan Masuk - Internet of Renting</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    /* Reset default margin & padding */
    * {
      box-sizing: border-box;
    }
    body {
      background: #c7d9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      overflow: hidden;
      color: #2c3a6a;
    }
    .container-fluid {
      display: flex;
      height: 100vh;
      padding: 0;
    }

    /* Sidebar */
    .sidebar {
      background-color: #21536c;
      width: 280px;
      padding: 30px 24px;
      display: flex;
      flex-direction: column;
      border-radius: 15px 0 0 15px;
      color: white;
      overflow: auto;
    }
    .sidebar .profile {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 50px;
    }
    .profile img {
      border-radius: 50%;
      width: 85px;
      height: 85px;
      border: 2px solid white;
      object-fit: cover;
      margin-bottom: 15px;
    }
    .profile .name {
      font-weight: 700;
      font-size: 1.3rem;
      margin-bottom: 8px;
      text-align: center;
    }
    .profile .email {
      opacity: 0.7;
      font-size: 0.9rem;
      text-align: center;
    }
    .menu a {
      display: flex;
      align-items: center;
      gap: 14px;
      font-weight: 600;
      font-size: 1rem;
      padding: 14px 12px;
      color: white;
      text-decoration: none;
      border-radius: 7px;
      margin-bottom: 15px;
      transition: background-color 0.3s ease;
      cursor: pointer;
    }
    .menu a.active, .menu a:hover {
      background-color: #063e5e;
      box-shadow: inset 3px 0 0 0 #94c5f0;
      color: #94c5f0;
    }
    .menu a i {
      font-size: 1.2rem;
    }
    .logout {
      margin-top: auto;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 10px;
      color: #eee;
      user-select: none;
      transition: color 0.3s ease;
    }
    .logout:hover {
      color: #94c5f0;
    }

    /* Main Content */
    main.main-content {
      flex-grow: 1;
      background: #f0f5fe;
      border-radius: 0 15px 15px 0;
      padding: 30px 40px;
      overflow-y: auto;
    }

    /* Header */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .search-wrapper {
      position: relative;
      max-width: 400px;
      flex-grow: 1;
    }
    .search-wrapper input {
      width: 100%;
      padding: 8px 38px 8px 14px;
      border-radius: 12px;
      border: 1px solid #c4c4c4;
      outline: none;
      font-size: 0.95rem;
    }
    .search-wrapper svg {
      position: absolute;
      top: 50%;
      right: 12px;
      transform: translateY(-50%);
      color: #999;
      width: 20px;
      height: 20px;
    }
    .actions {
      display: flex;
      align-items: center;
      gap: 22px;
      font-size: 1.5rem;
      color: #444;
    }

    /* Tabs */
    .tabs {
      display: flex;
      gap: 30px;
      font-weight: 600;
      font-size: 1rem;
      margin-bottom: 25px;
      color: #605d64;
      border-bottom: 2px solid transparent;
      user-select: none;
      cursor: pointer;
    }
    .tabs .tab.active {
      color: #2f84f1;
      border-color: #2f84f1;
    }
    .tabs .tab:hover {
      color: #5891f7;
    }
    /* Date filter */
    .date-filter {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-left: auto;
    }
    .date-filter label {
      font-size: 0.85rem;
      color: #444;
      font-weight: 600;
    }
    .date-filter input[type="date"] {
      padding: 6px 12px;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 0.9rem;
      cursor: pointer;
    }

    /* Table */
    table.table-history {
      width: 100%;
      border-spacing: 0 7px;
      border-collapse: separate;
    }
    table.table-history thead tr {
      background-color: #e8ecf7;
      color: #5a6381;
      text-align: left;
      font-weight: 700;
      font-size: 0.9rem;
    }
    table.table-history thead th {
      padding: 15px 20px;
      user-select: none;
      cursor: pointer;
    }
    table.table-history tbody tr {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 1px 1px rgb(0 0 0 / 0.1);
      transition: background-color 0.3s;
      cursor: default;
    }
    table.table-history tbody tr:hover {
      background-color: #dae4fc;
    }
    table.table-history tbody td {
      padding: 14px 20px;
      font-size: 0.92rem;
      color: #5a6381;
      vertical-align: middle;
    }

    /* Status colors */
    .status-delivered {
      color: #2db789;
      font-weight: 700;
    }
    .status-cancelled {
      color: #e74c3c;
      font-weight: 700;
    }

    /* Pagination */
    .pagination-wrapper {
      margin-top: 30px;
      display: flex;
      justify-content: center;
      gap: 6px;
      user-select: none;
      font-weight: 600;
      font-size: 1rem;
      color: #386aea;
      cursor: pointer;
    }
    .pagination-wrapper span {
      display: inline-block;
      min-width: 32px;
      padding: 6px 12px;
      border-radius: 7px;
      transition: background-color 0.25s;
    }
    .pagination-wrapper span.active,
    .pagination-wrapper span:hover {
      background-color: #a0bdfc;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="profile">
      <img src="assets/img/admin.jpg" alt="Admin Profile Picture" />
    </div>
    <nav class="menu">
      <a href="data_barang.php"><i class="bi bi-box-seam"></i> Data Barang</a>
      <a href="orderan_masuk.php"><i class="bi bi-stack"></i> Orderan Masuk</a>
      <a href="transaksi_admin.php"><i class="bi bi-currency-dollar"></i> Transaksi</a>
      <a href="#"><i class="bi bi-file-bar-graph"></i> Laporan</a>
      <a href="kategori.php"><i class="bi bi-diagram-3-fill"></i> Kategori</a>
      <a href="data_users.php"><i class="bi bi-person-lines-fill"></i> Data Pelanggan</a>
    </nav>
    <div class="logout" onclick="if(confirm('Logout sekarang?')) window.location='logout.php';">
      <i class="bi bi-power"></i> Logout
    </div>
  </aside>


<!-- Main content -->
  <main class="main-content">
<h3><center><b>Orderan Masuk IoR</b></center></h3>
    <div class="text mb-3">
  </div>

<div class="container">
  <table>
    <table class="table-history">
    <thead>
      <tr>
        <th>ID</th>
        <th>Penyewa</th>
        <th>Nama Barang</th>
        <th>Durasi (Hari)</th>
        <th>Total Harga</th>
        <th>Status Pesanan</th>
        <th>Tgl Mulai</th>
        <th>Tgl Selesai</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($orders as $order): ?>
      <tr>
        <td><?php echo htmlspecialchars($order['detail_id']); ?></td>
        <td>
          <span class="identitas"><?php echo htmlspecialchars($order['username']); ?></span>
          <?php if ($order['identitas_lengkap']): ?>
            <span class="badge bg-success ms-2">Lengkap</span>
          <?php else: ?>
            <span class="badge bg-warning ms-2">Belum Lengkap</span>
          <?php endif; ?>
          <a href="detail_transaksi.php?user_id=<?php echo $order['user_id']; ?>" class="btn btn-sm btn-outline-success ms-3">Lihat Detail</a>
        </td>
        <td><?php echo htmlspecialchars($order['nama_item']); ?></td>
        <td><?php echo intval($order['durasi_hari']); ?></td>
        <td><?php echo formatRupiah($order['total_harga']); ?></td>
        <td class="status-label <?php echo statusClass($order['transaksi_status']); ?>">
          <?php echo ucfirst($order['transaksi_status']); ?>
        </td>
        <td><?php echo date('d-m-Y', strtotime($order['tanggal_mulai'])); ?></td>
        <td><?php echo date('d-m-Y', strtotime($order['tanggal_selesai'])); ?></td>
        <td>
          <form method="POST" style="display:inline-block">
            <input type="hidden" name="detail_transaksi_id" value="<?php echo htmlspecialchars($order['detail_id']); ?>" />
            <select name="new_status" class="form-select form-select-sm mb-2" onchange="this.form.submit()">
              <option value="pending" <?php if($order['transaksi_status'] == 'pending') echo 'selected'; ?>>Pending</option>
              <option value="approved" <?php if($order['transaksi_status'] == 'approved') echo 'selected'; ?>>Approved</option>
              <option value="rejected" <?php if($order['transaksi_status'] == 'rejected') echo 'selected'; ?>>Rejected</option>
              <option value="completed" <?php if($order['transaksi_status'] == 'completed') echo 'selected'; ?>>Completed</option>
            </select>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if(empty($orders)): ?>
      <tr>
        <td colspan="9" class="text-center">Belum ada orderan masuk.</td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
