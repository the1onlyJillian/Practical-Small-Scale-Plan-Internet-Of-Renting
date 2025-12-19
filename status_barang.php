<?php
session_start();
require 'config.php';

// Cek login user/customer
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Query ambil transaksi user dengan join items
$sql = "SELECT t.id, t.tanggal_mulai, t.tanggal_selesai, t.status AS transaksi_status,
               i.nama_item, i.gambar, i.harga_harian,
               (DATEDIFF(t.tanggal_selesai, t.tanggal_mulai) + 1) AS durasi_hari
        FROM transaksi t
        JOIN items i ON t.item_id = i.id
        WHERE t.user_id = ?
        ORDER BY t.tanggal_mulai DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$transaksiList = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fungsi format Rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}

// Format tanggal lengkap ke format seperti "14 Desember 2025 pukul 19.07"
function formatTanggalJam($dateString) {
    $dt = new DateTime($dateString);
    return $dt->format('d F Y \p\u\k\u\l H.i');
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Status Pesanan Customer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f7faff;
    padding: 30px 15px;
    color: #222;
  }
  .container {
    max-width: 960px;
    margin: auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 7px 20px rgb(0 0 0 / 0.1);
    padding: 30px 40px;
  }
  h2 {
    font-weight: 700;
    margin-bottom: 35px;
  }
  .btn-back {
    margin-bottom: 25px;
    font-weight: 600;
  }
  .pesanan-card {
    border: 1.5px solid #d8dbd8;
    border-radius: 18px;
    padding: 20px 30px;
    margin-bottom: 30px;
    display: flex;
    gap: 30px;
  }
  .gambar-produk {
    width: 140px;
    height: 140px;
    object-fit: contain;
    border-radius: 15px;
    background-color: #f0f4f9;
  }
  .info-produk {
    flex: 1;
  }
  .info-produk h4 {
    font-weight: 700;
    margin-bottom: 6px;
  }
  .durasi {
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 14px;
  }
  .biaya {
    color: #d43a3a;
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 20px;
  }
  .detail-informasi {
    border-left: 1.5px solid #d8dbd8;
    padding-left: 25px;
    font-weight: 600;
    font-size: 0.95rem;
    color: #666;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-width: 290px;
  }
  .detail-informasi div {
    margin-bottom: 10px;
  }
  .status {
    font-weight: 800;
    font-size: 1rem;
  }
  .status.pending {
    color: #e8891f;
  }
  .status.approved {
    color: #219653;
  }
  .status.rejected {
    color: #bf1e2e;
  }
</style>
</head>
<body>
<div class="container">
  <button class="btn btn-outline-secondary btn-back" onclick="window.history.back()">&larr; Kembali</button>

  <center><h2>Status Peminjaman</h2></center>

  <?php if (!$transaksiList): ?>
    <p class="text-center text-muted">Anda belum memiliki pesanan.</p>
  <?php else: ?>
    <?php foreach ($transaksiList as $trx): 
      $total_harga = $trx['harga_harian'] * $trx['durasi_hari'];
      $statusClass = strtolower($trx['transaksi_status']);
    ?>
    <div class="pesanan-card">
      <img src="<?php echo htmlspecialchars($trx['gambar'] ?: 'assets/img/default-product.png'); ?>" alt="Gambar Produk" class="gambar-produk" />
      <div class="info-produk">
        <h4><?php echo htmlspecialchars($trx['nama_item']); ?></h4>
        <div class="durasi"><?php echo intval($trx['durasi_hari']); ?> Hari</div>
        <div class="biaya">Harga total: <?php echo formatRupiah($total_harga); ?></div>
      </div>
      <div class="detail-informasi">
        <div><strong>Subtotal:</strong> <?php echo formatRupiah($total_harga); ?></div>
        <div><strong>Tanggal Sewa:</strong> <?php echo formatTanggalJam($trx['tanggal_mulai']); ?></div>
        <div><strong>Jatuh Tempo:</strong> <?php echo formatTanggalJam($trx['tanggal_selesai']); ?></div>
        <div><strong>Deposit:</strong> Rp 200.000</div>
        <div><strong>Biaya Layanan:</strong> Rp 10.000</div>
        <div class="status <?php echo $statusClass; ?>">Status: <?php echo ucfirst($trx['transaksi_status']); ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
