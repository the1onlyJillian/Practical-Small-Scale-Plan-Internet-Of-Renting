<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID barang tidak valid.");
}

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Barang tidak ditemukan.");
}

// Ambil list kategori
$stmtCat = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$kategoriList = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_item = trim($_POST['nama_item']);
    $kategori_id = intval($_POST['kategori_id']);
    $harga_harian = floatval($_POST['harga_harian']);
    $harga_mingguan = floatval($_POST['harga_mingguan']);
    $status = $_POST['status'];

    if ($nama_item === '' || !$kategori_id || $harga_harian <= 0 || $harga_mingguan <= 0 || !in_array($status, ['available','rented'])) {
        $error = "Data tidak valid, harap isi dengan benar.";
    } else {
        $stmtUpdate = $pdo->prepare("UPDATE items SET nama_item = ?, kategori_id = ?, harga_harian = ?, harga_mingguan = ?, status = ? WHERE id = ?");
        if ($stmtUpdate->execute([$nama_item, $kategori_id, $harga_harian, $harga_mingguan, $status, $id])) {
            $success = "Data barang berhasil diperbarui.";
            // Reload data updated
            $stmt->execute([$id]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = "Gagal memperbarui data.";
        }
    }
}

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Barang - Inventory IoR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f5fe;
      padding: 40px 50px;
    }
    .container {
      max-width: 700px;
      margin: auto;
      background: white;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgb(0 0 0 / 0.1);
    }
    h2 {
      font-weight: 700;
      margin-bottom: 30px;
      color: #0d3a66;
    }
    label {
      font-weight: 600;
    }
    .form-control, .form-select {
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 1rem;
      padding: 10px 15px;
      box-shadow:none;
    }
    .btn-submit {
      background: #0d6efd;
      color: white;
      font-weight: 700;
      padding: 12px 32px;
      border-radius: 8px;
      border: none;
      transition: background-color 0.3s ease;
    }
    .btn-submit:hover {
      background: #0b5ed7;
    }
    .btn-back {
      margin-left: 20px;
      font-weight: 600;
      color: #6c757d;
      text-decoration: none;
    }
    .btn-back:hover {
      text-decoration: underline;
    }
    .alert {
      font-size: 0.95rem;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Edit Data Barang</h2>
  
  <?php if($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <?php if($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <form method="post" action="">
    <div class="mb-3">
      <label for="nama_item" class="form-label">Nama Barang</label>
      <input type="text" id="nama_item" name="nama_item" class="form-control" required value="<?php echo htmlspecialchars($item['nama_item']); ?>" />
    </div>

    <div class="mb-3">
      <label for="kategori_id" class="form-label">Kategori</label>
      <select id="kategori_id" name="kategori_id" class="form-select" required>
        <option value="">Pilih Kategori</option>
        <?php foreach($kategoriList as $kat): ?>
          <option value="<?php echo $kat['id']; ?>" <?php if($item['kategori_id'] == $kat['id']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($kat['nama_kategori']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="harga_harian" class="form-label">Harga Harian</label>
      <input type="number" id="harga_harian" name="harga_harian" class="form-control" required min="1" step="1000" value="<?php echo htmlspecialchars($item['harga_harian']); ?>" />
    </div>

    <div class="mb-3">
      <label for="harga_mingguan" class="form-label">Harga Mingguan</label>
      <input type="number" id="harga_mingguan" name="harga_mingguan" class="form-control" required min="1" step="1000" value="<?php echo htmlspecialchars($item['harga_mingguan']); ?>" />
    </div>

    <div class="mb-4">
      <label for="status" class="form-label">Status</label>
      <select id="status" name="status" class="form-select" required>
        <option value="available" <?php if($item['status'] == 'available') echo 'selected'; ?>>Available</option>
        <option value="rented" <?php if($item['status'] == 'rented') echo 'selected'; ?>>Rented</option>
      </select>
    </div>

    <button type="submit" class="btn-submit">Simpan Perubahan</button>
    <a href="data_barang.php" class="btn-back">Kembali ke Data Barang</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
