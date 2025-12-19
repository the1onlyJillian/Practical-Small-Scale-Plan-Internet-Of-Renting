<?php
session_start();
require 'config.php';

// Pastikan hanya admin yang dapat akses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Contoh data keuangan (Anda bisa ambil dari DB & kalkulasi sesungguhnya)
$jumlahPendapatan = 9264000;
$totalPengeluaran = 1264000;
$kasTersedia = 1472000;
$marginLabaBersih = 2864000;

// Contoh data chart (bisa diganti dengan data dinamis)
$chartLabels = ['01 Jan', '03 Jan', '05 Jan', '07 Jan', '09 Jan', '11 Jan'];
$chartData = [420, 480, 370, 630, 710, 290];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Admin - Internet of Renting</title>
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

<!-- Library CSS Bootstrap dan Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />


<!-- Bootstrap CSS & Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />



<!-- Statistik -->
<div class="stats-container container">
  <div class="stat-card bg-teal">
    <div class="stat-label">Jumlah Pendapatan</div>
    <div class="amount">Rp <?php echo number_format($jumlahPendapatan, 0, ",", "."); ?></div>
    <div class="desc">Hemat 28%</div>
  </div>
  <div class="stat-card bg-purple">
    <div class="stat-label">Total Pengeluaran</div>
    <div class="amount">Rp <?php echo number_format($totalPengeluaran, 0, ",", "."); ?></div>
    <div class="desc">Hemat 28%</div>
  </div>
  <div class="stat-card bg-lightblue">
    <div class="stat-label">Kas Tersedia</div>
    <div class="amount">Rp <?php echo number_format($kasTersedia, 0, ",", "."); ?></div>
    <div class="desc">Hemat 25%</div>
  </div>
  <div class="stat-card bg-indigo">
    <div class="stat-label">Margin Laba Bersih</div>
    <div class="amount">Rp <?php echo number_format($marginLabaBersih, 0, ",", "."); ?></div>
    <div class="desc">Hemat 65%</div>
  </div>
</div>

<!-- Chart -->
<div class="chart-section container">
  <div class="chart-header">
    <div>
      Saldo AP dan AR | Rata-rata Rp 5.309.000
    </div>
    <div class="chart-filters">
      <label for="month-select">Bulan</label>
      <select id="month-select">
        <option>Januari</option>
        <option>Februari</option>
        <option>Maret</option>
        <option>April</option>
        <option>Mei</option>
        <option>Juni</option>
        <option>Juli</option>
        <option>Agustus</option>
        <option>September</option>
        <option>Oktober</option>
        <option>November</option>
        <option>Desember</option>
      </select>

      <label for="year-select">Tahun</label>
      <select id="year-select">
        <option>2025</option>
        <option>2024</option>
        <option>2023</option>
      </select>
    </div>
  </div>
  <canvas id="chartBar" height="100"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('chartBar').getContext('2d');
  const chartBar = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?php echo json_encode($chartLabels); ?>,
      datasets: [{
        label: 'Saldo AP dan AR',
        data: <?php echo json_encode($chartData); ?>,
        backgroundColor: 'rgba(109, 76, 221, 0.8)',
        borderRadius: 6
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 100
          }
        }
      },
      plugins: {
        legend: {
          display: false
        }
      }
    }
  });
</script>

</body>
</html>
