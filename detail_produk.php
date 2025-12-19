<?php
session_start();
require 'config.php';

// Cek login (boleh disesuaikan atau dihilangkan jika detail bisa diakses publik)
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Ambil id produk dari url
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Produk tidak ditemukan.");
}

$id = intval($_GET['id']);

// Query data produk dengan join kategori
$stmt = $pdo->prepare("SELECT i.*, k.nama_kategori 
                       FROM items i 
                       JOIN kategori k ON i.kategori_id = k.id 
                       WHERE i.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Produk tidak ditemukan.");
}

// Fungsi format harga
function formatRupiah($angka) {
    return "Rp" . number_format($angka, 0, ",", ".");
}

// Default durasi sewa 1 hari
$duration = 1;
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Detail Produk - <?php echo htmlspecialchars($product['nama_item']); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background-color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px 50px 50px;
    }
    .breadcrumb-item + .breadcrumb-item::before {
      content: ">";
      color: #6c757d;
    }
    .product-title {
      font-weight: 700;
      font-size: 2rem;
      margin-bottom: 0;
    }
    .category-text {
      color: #6c757d;
      font-size: 1.1rem;
      margin-bottom: 32px;
    }
    .price-current {
      font-size: 1.7rem;
      font-weight: 700;
      color: #0d6efd;
    }
    .price-old {
      color: #999;
      font-size: 1.2rem;
      text-decoration: line-through;
      margin-left: 15px;
    }
    .description {
      font-size: 1rem;
      margin-top: 18px;
      line-height: 1.5;
      color: #333;
    }
    .spec-title {
      font-weight: 700;
      margin-top: 20px;
      margin-bottom: 12px;
      font-size: 1.1rem;
    }
    .spec-list {
      padding-left: 18px;
      margin-bottom: 20px;
    }

    .duration-label {
      cursor: pointer;
      color: #0d6efd;
      margin-bottom: 12px;
      font-weight: 600;
      user-select: none;
    }
    .duration-label:hover {
      text-decoration: underline;
    }
    .duration-control {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 30px;
      user-select: none;
    }
    .duration-control button {
      width: 32px;
      height: 32px;
      border-radius: 6px;
      border: 1px solid #ddd;
      background-color: #f8f9fa;
      font-weight: 700;
      font-size: 20px;
      color: #555;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .duration-control button:hover {
      background-color: #e9ecef;
    }
    .duration-display {
      font-size: 1.3rem;
      min-width: 40px;
      text-align: center;
    }

    .btn-add-cart {
      background-color: #e0e7ff;
      color: #555;
      font-weight: 600;
      font-size: 1rem;
      padding: 12px 24px;
      border-radius: 8px;
      border: none;
      margin-right: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      min-width: 170px;
    }
    .btn-add-cart:hover {
      background-color: #c7d1ff;
    }

    .btn-rent {
      background-color: #0d6efd;
      color: white;
      font-weight: 700;
      font-size: 1rem;
      padding: 12px 32px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
      min-width: 220px;
    }
    .btn-rent:hover {
      background-color: #0b5ed7;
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
                <a href="profil.php" class="bi bi-person-circle" role="button"></a>
            </div>
</nav>

<nav aria-label="breadcrumb" style="margin-bottom: 25px;">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Home</a></li>
    <li class="breadcrumb-item"><a href="katalog.php" class="text-decoration-none">Katalog</a></li>
    <li class="breadcrumb-item"><a href="#" class="text-decoration-none"><?php echo htmlspecialchars($product['nama_kategori']); ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['nama_item']); ?></li>
  </ol>
</nav>

<div class="row">
  <div class="col-md-6">
    <img src="<?php echo htmlspecialchars($product['gambar'] ?: 'assets/img/default-product.png'); ?>" 
         alt="<?php echo htmlspecialchars($product['nama_item']); ?>" 
         class="img-fluid rounded-3" />
  </div>

  <div class="col-md-6">
    <h1 class="product-title"><?php echo htmlspecialchars($product['nama_item']); ?></h1>
    <div class="category-text"><?php echo htmlspecialchars($product['nama_kategori']); ?></div>

    <div>
      <span class="price-current"><?php echo formatRupiah($product['harga_harian']); ?></span>
      <?php if ($product['harga_mingguan'] > $product['harga_harian']*7): ?>
        <span class="price-old"><?php echo formatRupiah($product['harga_mingguan']); ?></span>
      <?php endif; ?>
    </div>

    <p class="description"><?php echo nl2br(htmlspecialchars($product['deskripsi'])); ?></p>

   

    <div class="duration-label" onclick="alert('Fitur durasi sewa akan segera hadir!')">Durasi Sewa</div>

    <div class="duration-control">
      <button type="button" id="btn-decrease">-</button>
      <div class="duration-display" id="duration">1</div>
      <button type="button" id="btn-increase">+</button>
      <span style="margin-left: 10px; font-weight: bold;">Hari</span>
    </div>

    <div class="d-flex">
    <button class="btn-add-cart" onclick="alert('Produk dimasukkan ke keranjang!')">Masukkan Keranjang</button>
    <a 
      href="transaksi.php?id=<?php echo $product['id']; ?>&durasi=<?php echo $duration; ?>" 
      id="rentButton" class="btn btn-primary btn-rent ms-3"> Sewa Dengan Harga <?php echo formatRupiah($product['harga_harian'] * $duration); ?>
    </a>
</div>


  </div>
</div>

<script>
  // Script durasi sewa kalkulasi harga total
  let duration = 1;
  const durationDisplay = document.getElementById('duration');
  const btnIncrease = document.getElementById('btn-increase');
  const btnDecrease = document.getElementById('btn-decrease');
  const rentButton = document.getElementById('rentButton');
  const hargaPerHari = <?php echo (float)$product['harga_harian']; ?>;

  function updateRentButton() {
    const total = duration * hargaPerHari;
    rentButton.textContent = `Sewa Dengan Harga Rp${total.toLocaleString('id-ID')}`;
  }

  btnIncrease.onclick = () => {
    duration++;
    durationDisplay.textContent = duration;
    updateRentButton();
  };

  btnDecrease.onclick = () => {
    if (duration > 1) {
      duration--;
      durationDisplay.textContent = duration;
      updateRentButton();
    }
  };

  // Initial update
  updateRentButton();
</script>

</body>
</html>
