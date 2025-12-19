<?php
session_start();
require 'config.php';

// Pastikan admin sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Ambil id barang dari parameter URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Barang tidak ditemukan.");
}

$id = intval($_GET['id']);

// Query barang dan kategori dari DB
$stmt = $pdo->prepare("SELECT i.*, k.nama_kategori 
                       FROM items i 
                       JOIN kategori k ON i.kategori_id = k.id 
                       WHERE i.id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Barang tidak ditemukan.");
}

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Detail Barang Admin - <?php echo htmlspecialchars($item['nama_item']); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f5fe;
      padding: 40px 50px;
    }
    .container {
      max-width: 900px;
      margin: auto;
      background: #fff;
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    img.product-image {
      width: 100%;
      max-height: 400px;
      object-fit: contain;
      border-radius: 12px;
      background: #f9f9f9;
      margin-bottom: 30px;
    }
    h2 {
      font-weight: 700;
      margin-bottom: 0.3rem;
    }
    .category-text {
      color: #666;
      font-size: 1.15rem;
      margin-bottom: 1.8rem;
    }
    .price-section {
      font-size: 1.6rem;
      font-weight: 700;
      color: #0d6efd;
      margin-bottom: 2rem;
      line-height: 1.5;
    }
    .description {
      font-size: 1rem;
      line-height: 1.5;
      color: #333;
      white-space: pre-wrap;
      margin-bottom: 3rem;
    }
    a.btn-back {
      display: inline-block;
      background-color: #6c757d;
      color: white;
      font-weight: 600;
      padding: 12px 32px;
      border-radius: 8px;
      text-decoration: none;
      transition: background-color 0.3s;
    }
    a.btn-back:hover {
      background-color: #495057;
      color: white;
      text-decoration: none;
    }
    a.btn-back i {
      margin-right: 0.5rem;
    }
  </style>
</head>
<body>

<div class="container">
  <h2><?php echo htmlspecialchars($item['nama_item']); ?></h2>
  <div class="category-text"><?php echo htmlspecialchars($item['nama_kategori']); ?></div>

  <img src="<?php echo htmlspecialchars($item['gambar'] ?: 'assets/img/default-product.png'); ?>" 
       alt="<?php echo htmlspecialchars($item['nama_item']); ?>" class="product-image" />

  <div class="price-section">
    Harga Harian: <?php echo formatRupiah($item['harga_harian']); ?> <br />
    Harga Mingguan: <?php echo formatRupiah($item['harga_mingguan']); ?>
  </div>

  <div class="description"><?php echo nl2br(htmlspecialchars($item['deskripsi'])); ?></div>

  <a href="data_barang.php" class="btn-back">
    <i class="bi bi-arrow-left"></i> Kembali ke Data Barang
  </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
