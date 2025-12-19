<?php
session_start();
require 'config.php';

// Cek login sederhana
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Ambil data barang yang akan disewa (bisa dari session atau GET param)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Barang tidak ditemukan.");
}
$item_id = intval($_GET['id']);

// Query data barang dan kategori
$stmt = $pdo->prepare("SELECT i.*, k.nama_kategori FROM items i JOIN kategori k ON i.kategori_id = k.id WHERE i.id = ?");
$stmt->execute([$item_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$item) {
    die("Barang tidak ditemukan.");
}

// Default durasi sewa
$durasi = 1;

// Default deposit dan biaya layanan
$deposit = 200000;
$biaya_layanan = 10000;

// Simulasi tanggal sewa hari ini dan jatuh tempo
$tanggal_sewa = new DateTime();
$tanggal_tempo = (clone $tanggal_sewa)->add(new DateInterval('P'.($durasi).'D'));

// Hitung subtotal dan total harga sewa
$subtotal = $item['harga_harian'] * $durasi;
$total = $subtotal + $deposit + $biaya_layanan;

// Hitung uang muka (deposit + 25% subtotal)
$uang_muka = $deposit + ($subtotal * 0.25);

// Proses update durasi via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['durasi'])) {
    $d = intval($_POST['durasi']);
    if ($d > 0) {
        $durasi = $d;
        $tanggal_tempo = (clone $tanggal_sewa)->add(new DateInterval('P'.($durasi).'D'));
        $subtotal = $item['harga_harian'] * $durasi;
        $total = $subtotal + $deposit + $biaya_layanan;
        $uang_muka = $deposit + ($subtotal * 0.25);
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
<title>Form Pemesanan - Internet of Renting</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<style>
  body {
    background: #f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 40px 20px;
  }
  .container {
    max-width: 1000px;
    margin: auto;
    background: white;
    border-radius: 15px;
    padding: 30px 40px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
  }
  .aside-box {
    background: #fff;
    border-radius: 16px;
    padding: 20px 30px;
    flex: 1 1 320px;
    box-sizing: border-box;
  }
  .header-title {
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 25px;
  }
  .penyewa {
    border: 2px solid #d43a3a;
    border-radius: 15px;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    color: #bec5ca;
  }
  .penyewa i {
    font-size: 2rem;
    color: #d43a3a;
  }
  .penyewa .text {
    flex-grow: 1;
  }
  .penyewa .text strong {
    color: #000;
  }
  .penyewa .btn-detail {
    border: 1.5px solid #0d6efd;
    background: white;
    color: #0d6efd;
    border-radius: 8px;
    font-weight: 700;
    padding: 4px 12px;
    cursor: pointer;
  }
  .penyewa .btn-detail:hover {
    background: #0d6efd;
    color: white;
  }
  .barang {
    border: 1.5px solid #d8dbd8;
    border-radius: 16px;
    padding: 15px 25px;
    display: flex;
    align-items: center;
    gap: 20px;
  }
  .barang img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    border-radius: 16px;
    background: #f4f7f8;
  }
  .barang-info {
    flex-grow: 1;
  }
  .barang-info h5 {
    font-weight: 700;
    margin-bottom: 4px;
  }
  .duration-control {
    font-weight: 600;
    font-size: 0.95rem;
    margin: 10px 0 12px 0;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .duration-control button {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1.5px solid #d8dbd8;
    background: #f8f9fa;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  .duration-control button:hover {
    background: #e3e6f0;
  }
  .duration-display {
    min-width: 40px;
    text-align: center;
    border: 1.5px solid #d8dbd8;
    padding: 5px 15px;
    border-radius: 8px;
    background: white;
  }
  .harga-sewa {
    font-weight: 600;
    font-size: 1.3rem;
    color: #d43a3a;
  }
  .transaksi-summary div {
    display: flex;
    justify-content: space-between;
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 12px;
  }
  .transaksi-summary div.total {
    font-size: 1.5rem;
    font-weight: 700;
  }
  .bayar-uang-muka {
    margin-top: 30px;
    padding-top: 18px;
    border-top: 1.5px solid #d8dbd8;
  }
  .bayar-uang-muka div {
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 10px;
  }

</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.js"></script>
</head>
<body>

<div class="container">
  
  <section class="aside-box">
     <a href="katalog.php" class="btn btn-sm btn-light me-4"><i class="bi bi-arrow-left-circle-fill"></i> Kembali</a>
    <div class="header-title">Form Pemesanan</div>
    <div class="penyewa">
      <i class="bi bi-person-circle"></i>
      <div class="text">
        <div>Penyewa</div>
        <strong><?php echo htmlspecialchars($username); ?></strong>
      </div>
      <a href="users.php" class="btn-detail">Detail</a>
    </div>
    <p>Maksimal 1 barang dalam satu kali transaksi</p>

    <div class="barang">
      <img src="<?php echo htmlspecialchars($item['gambar'] ?: 'assets/img/default-product.png'); ?>" alt="Barang" />
      <div class="barang-info">
        <h5><?php echo htmlspecialchars($item['nama_item']); ?></h5>
        <div class="duration-control">
          <button type="button" onclick="ubahDurasi(-1)">−</button>
          <div id="durasiDisplay" class="duration-display"><?php echo $durasi; ?></div>
          <button type="button" onclick="ubahDurasi(1)">+</button>
          Hari
        </div>
        <div class="harga-sewa" id="hargaSewa"><?php echo formatRupiah($item['harga_harian']*$durasi); ?></div>
      </div>
    </div>
  </section>

  <section class="aside-box transaksi-summary">
    <div>
      <div>Subtotal</div>
      <div id="subtotalHarga"><?php echo formatRupiah($item['harga_harian']*$durasi); ?></div>
    </div>
    <div>
      <div>Tanggal Sewa</div>
      <div id="tanggalSewa"><?php echo $tanggal_sewa->format('d F Y pukul H.i'); ?></div>
    </div>
    <div>
      <div>Jatuh Tempo</div>
      <div id="tanggalTempo"><?php echo $tanggal_tempo->format('d F Y pukul H.i'); ?></div>
    </div>
    <div>
      <div>Deposit <i class="bi bi-question-circle" onclick="alert('Penyewa wajib membayar biaya deposit sebagai jaminan. Deposit akan dikembalikan setelah barang dikembalikan dalam kondisi baik. Jika terdapat keterlambatan pengembalian, kerusakan, atau kehilangan barang, maka akan dipotong dari deposit dan dikenakan biaya tambahan sesuai ketentuan yang berlaku.')"></i></div>
      <div id="deposit"><?php echo formatRupiah($deposit); ?></div>
    </div>
    <div>
      <div>Biaya Layanan <i class="bi bi-question-circle" onclick="alert('Biaya Layanan adalah biaya yang dikenakan kepada Penyewa untuk setiap transaksi penyewaan yang berhasil. Besaran biaya ini dihitung berdasarkan total nilai transaksi. Biaya layanan yang dikenakan untuk setiap barang yang disewa, yaitu Rp5.000 per barang untuk total sewa hingga Rp500.000 dan Rp10.000 per barang untuk total sewa di atas Rp1.000.000.\nBiaya ini mendukung peningkatan kualitas layanan, keamanan transaksi, serta pemeliharaan sistem aplikasi penyewaan kami.\n')"></i></div>
      <div id="biayaLayanan"><?php echo formatRupiah($biaya_layanan); ?></div>
    </div>
    <div class="total">
      <div>Total</div>
      <div id="totalBayar"><?php echo formatRupiah($total); ?></div>
    </div>
    <button class="btn btn-dark btn-lg w-100" onclick="handleFullPayment()" style="border-radius: 12px; font-weight: 700;">
      Full Payment
    </button>

    <section class="bayar-uang-muka">
      <div>Bayar Uang Muka</div>
      <div id="uangMuka"><?php echo formatRupiah($uang_muka); ?></div>
        <div style="font-weight: 400; font-size: 0.85rem; color: #999; margin-bottom: 15px;"> Deposito &amp; 25% dari total transaksi
      </div>
      <button class="btn btn-outline-dark btn-lg w-100" onclick="handleBayarSekarang()" style="border-radius: 12px; font-weight: 700;"> Bayar Sekarang
      </button>
    </section>
  </section>

</div>

<script>
  let durasi = <?php echo $durasi; ?>;
  const hargaPerHari = <?php echo $item['harga_harian']; ?>;
  const deposit = <?php echo $deposit; ?>;
  const biayaLayanan = <?php echo $biaya_layanan; ?>;
  const durasiDisplay = document.getElementById('durasiDisplay');
  const hargaSewa = document.getElementById('hargaSewa');
  const subtotalHarga = document.getElementById('subtotalHarga');
  const totalBayar = document.getElementById('totalBayar');
  const uangMuka = document.getElementById('uangMuka');
  const tanggalSewa = document.getElementById('tanggalSewa');
  const tanggalTempo = document.getElementById('tanggalTempo');

  function ubahDurasi(delta) {
    durasi += delta;
    if (durasi < 1) durasi = 1;
    updateHitung();
  }

  function updateHitung() {
    durasiDisplay.textContent = durasi;

    const subtotal = hargaPerHari * durasi;
    hargaSewa.textContent = formatRupiah(subtotal);
    subtotalHarga.textContent = formatRupiah(subtotal);

    const total = subtotal + deposit + biayaLayanan;
    totalBayar.textContent = formatRupiah(total);

    const uangmuka = deposit + subtotal * 0.25;
    uangMuka.textContent = formatRupiah(uangmuka);

    // Update tanggal jatuh tempo (hari ini + durasi -1)
    const tglSewa = new Date();
    const tglTempo = new Date();
    tglTempo.setDate(tglSewa.getDate() + durasi -1);

    tanggalSewa.textContent = formatTanggal(tglSewa) + ' pukul ' + formatJam(tglSewa);
    tanggalTempo.textContent = formatTanggal(tglTempo) + ' pukul ' + formatJam(tglTempo);
  }

  function formatRupiah(angka) {
    return 'Rp ' + angka.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }
  function formatTanggal(date) {
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
  }
  function formatJam(date) {
    return date.getHours().toString().padStart(2,'0') + '.' + date.getMinutes().toString().padStart(2,'0');
  }

  updateHitung();
</script>

</body>
</html>
