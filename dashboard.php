<?php
session_start();
// Contoh pengecekan login sederhana
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - Internet of Renting</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    /* Navbar */
    .navbar {
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 0.5rem 1.5rem;
      background-color: #fff;
    }
    .navbar-brand img {
      height: 36px;
      margin-right: 8px;
    }
    /* Hero Section */
    .hero-section {
      background-color: #aac7e2;
      padding: 60px 20px 80px;
      text-align: center;
    }
    .hero-section h1 {
      font-weight: 800;
      font-size: 2.4rem;
      text-decoration: underline #3b6ec2 3px;
      text-underline-offset: 6px;
      margin-bottom: 15px;
      color: #000;
    }
    .hero-section p {
      font-size: 1.1rem;
      margin-bottom: 30px;
      color: #333;
    }
    .hero-section .btn-custom-green {
      background-color: #81c784;
      color: #fff;
      font-weight: 600;
      margin-right: 15px;
      padding: 10px 26px;
      border-radius: 5px;
      border: none;
      transition: background-color 0.2s ease-in-out;
    }
    .hero-section .btn-custom-green:hover {
      background-color: #6bb56b;
      color: white;
    }
    .hero-section .btn-custom-orange {
      background-color: #ff9800;
      color: white;
      font-weight: 600;
      padding: 10px 26px;
      border-radius: 5px;
      border: none;
      transition: background-color 0.2s ease-in-out;
    }
    .hero-section .btn-custom-orange:hover {
      background-color: #cc7a00;
      color: white;
    }
    /* Statistik */
    .statistics {
      max-width: 900px;
      margin: -60px auto 80px;
      display: flex;
      justify-content: space-around;
      gap: 20px;
      flex-wrap: wrap;
    }
    .stat-card {
      flex: 1 1 180px;
      max-width: 180px;
      border-radius: 15px;
      border: 2px solid;
      box-shadow: 0 2px 8px rgb(0 0 0 / 0.07);
      text-align: center;
      padding: 25px 15px 15px;
      background: white;
      transition: box-shadow 0.2s ease;
    }
    .stat-card:hover {
      box-shadow: 0 6px 18px rgb(0 0 0 / 0.15);
    }
    .stat-icon-circle {
      width: 52px;
      height: 52px;
      margin: 0 auto 15px;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #f0f0f0;
      font-size: 1.7rem;
      color: inherit;
    }
    .stat-number {
      font-size: 2.2rem;
      font-weight: 800;
      margin-bottom: 5px;
    }
    .stat-label {
      font-weight: 600;
      font-size: 1rem;
    }
    /* Warna spesifik */
    .purple-border {
      border-color: #6a42ce;
      color: #6a42ce;
    }
    .green-border {
      border-color: #20763e;
      color: #20763e;
    }
    .yellow-border {
      border-color: #f8b812;
      color: #f8b812;
    }
    .red-border {
      border-color: #ca1515;
      color: #ca1515;
    }
    /* Navbar Search & icons */
    .navbar .form-control {
      max-width: 400px;
    }
    .navbar .btn-search {
      margin-left: 5px;
    }
    .navbar-icons {
      display: flex;
      gap: 25px;
      align-items: center;
      font-size: 1.3rem;
      color: #444;
      cursor: pointer;
    }
    .navbar-icons .icon {
      position: relative;
    }
  </style>

</head>
<body>

    <!-- Navbar sederhana -->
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
                <a href="keranjang.php" class="bi bi-cart2" role="button"></a>
                <a href="users.php" class="bi bi-person-circle" role="button"></a>
            </div>
</nav>


<section class="hero-section">
  <h1>Sewa Gadget dan Elektronik Untuk Kebutuhanmu</h1>
  <p>Pilih barang yang kamu butuhkan, tentukan tanggal, dan ajukan penyewaan</p>
    <a href="katalog.php" class="btn btn-custom-green" role="button">Lihat Katalog Barang</a>
  <a href="status_barang.php" class="btn btn-custom-orange" role="button">Lihat Status Peminjaman</a>
  <h5 class="mt-5" style="font-weight:600; color:#222;">Statistik Penjualan Kami</h5>
</section>

<section class="statistics container">
  <div class="stat-card purple-border">
    <div class="stat-icon-circle" style="background-color:#ede8fc; color:#6a42ce;">
      <i class="bi bi-bar-chart-fill"></i>
    </div>
    <div class="stat-number">12</div>
    <div class="stat-label text-primary">Keunggulan Layanan</div>
  </div>

  <div class="stat-card green-border">
    <div class="stat-icon-circle" style="background-color:#dbf0dc; color:#20763e;">
      <i class="bi bi-check-lg"></i>
    </div>
    <div class="stat-number">53</div>
    <div class="stat-label text-success">Kepuasan Pelanggan</div>
  </div>

  <div class="stat-card yellow-border">
    <div class="stat-icon-circle" style="background-color:#fff7d3; color:#f8b812;">
      <i class="bi bi-lightning-charge-fill"></i>
    </div>
    <div class="stat-number">61</div>
    <div class="stat-label text-warning">Jumlah Transaksi</div>
  </div>

  <div class="stat-card red-border">
    <div class="stat-icon-circle" style="background-color:#fde8e8; color:#ca1515;">
      <i class="bi bi-star-fill"></i>
    </div>
    <div class="stat-number">53</div>
    <div class="stat-label text-danger">Testimoni Pelanggan</div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
