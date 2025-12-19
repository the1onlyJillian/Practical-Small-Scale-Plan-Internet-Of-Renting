<?php
session_start();
require 'config.php';

// Cek session login customer atau user
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// Ambil data customer sesuai user_id
$stmt = $pdo->prepare("SELECT * FROM data_customer WHERE user_id = ?");
$stmt->execute([$user_id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika data belum ada, inisialisasi array kosong agar form tidak error
if (!$customer) {
    $customer = [
        'nik' => '',
        'nama_lengkap' => '',
        'alamat_domisili' => '',
        'nomor_telepon' => '',
        'tanggal_lahir' => '',
        'jenis_kelamin' => '',
        'pekerjaan' => '',
        'nama_perusahaan' => '',
        'no_telepon_perusahaan' => '',
        'alamat_perusahaan' => '',
        'nama_kerabat' => '',
        'nomor_telepon_kerabat' => '',
        'hubungan_keluarga' => '',
        'alamat_kerabat' => '',
        'foto_ktp' => '',
        'foto_diri' => ''
    ];
}

// Tangani submit form update data
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data input
    $nik = trim($_POST['nik']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $alamat_domisili = trim($_POST['alamat_domisili']);
    $nomor_telepon = trim($_POST['nomor_telepon']);
    $tanggal_lahir = trim($_POST['tanggal_lahir']);
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $pekerjaan = trim($_POST['pekerjaan']);
    $nama_perusahaan = trim($_POST['nama_perusahaan']);
    $no_telepon_perusahaan = trim($_POST['no_telepon_perusahaan']);
    $alamat_perusahaan = trim($_POST['alamat_perusahaan']);
    $nama_kerabat = trim($_POST['nama_kerabat']);
    $nomor_telepon_kerabat = trim($_POST['nomor_telepon_kerabat']);
    $hubungan_keluarga = trim($_POST['hubungan_keluarga']);
    $alamat_kerabat = trim($_POST['alamat_kerabat']);

    // Validasi sederhana
    if (empty($nik) || empty($nama_lengkap)) {
        $pesan = "NIK dan Nama Lengkap wajib diisi.";
    } else {
        // Proses upload gambar jika ada file di upload
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Foto KTP
        if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] === UPLOAD_ERR_OK) {
            $ktp_tmp = $_FILES['foto_ktp']['tmp_name'];
            $ktp_name = uniqid('ktp_') . '_' . basename($_FILES['foto_ktp']['name']);
            $ktp_path = $upload_dir . $ktp_name;
            move_uploaded_file($ktp_tmp, $ktp_path);
        } else {
            $ktp_path = $customer['foto_ktp'] ?? '';
        }

        // Foto Diri
        if (isset($_FILES['foto_diri']) && $_FILES['foto_diri']['error'] === UPLOAD_ERR_OK) {
            $diri_tmp = $_FILES['foto_diri']['tmp_name'];
            $diri_name = uniqid('diri_') . '_' . basename($_FILES['foto_diri']['name']);
            $diri_path = $upload_dir . $diri_name;
            move_uploaded_file($diri_tmp, $diri_path);
        } else {
            $diri_path = $customer['foto_diri'] ?? '';
        }

        // Cek apakah data sudah ada untuk user_id
        $stmtExist = $pdo->prepare("SELECT COUNT(*) FROM data_customer WHERE user_id = ?");
        $stmtExist->execute([$user_id]);
        $exists = $stmtExist->fetchColumn() > 0;

        if ($exists) {
            // Update data
            $stmtUpdate = $pdo->prepare("UPDATE data_customer SET 
            nik=?, nama_lengkap=?, alamat_domisili=?, nomor_telepon=?, tanggal_lahir=?, jenis_kelamin=?, pekerjaan=?,
            nama_perusahaan=?, no_telepon_perusahaan=?, alamat_perusahaan=?,
            nama_kerabat=?, nomor_telepon_kerabat=?, hubungan_keluarga=?, alamat_kerabat=?, foto_ktp=?, foto_diri=?
            WHERE user_id = ?");
            $stmtUpdate->execute([$nik, $nama_lengkap, $alamat_domisili, $nomor_telepon, $tanggal_lahir, $jenis_kelamin, $pekerjaan,
                $nama_perusahaan, $no_telepon_perusahaan, $alamat_perusahaan,
                $nama_kerabat, $nomor_telepon_kerabat, $hubungan_keluarga, $alamat_kerabat,
                $ktp_path, $diri_path, $user_id
            ]);
        } else {
            // Insert data baru
            $stmtInsert = $pdo->prepare("INSERT INTO data_customer 
            (nik, user_id, nama_lengkap, alamat_domisili, nomor_telepon, tanggal_lahir, jenis_kelamin, pekerjaan,
             nama_perusahaan, no_telepon_perusahaan, alamat_perusahaan,
             nama_kerabat, nomor_telepon_kerabat, hubungan_keluarga, alamat_kerabat, foto_ktp, foto_diri)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmtInsert->execute([$nik, $user_id, $nama_lengkap, $alamat_domisili, $nomor_telepon, $tanggal_lahir, $jenis_kelamin, $pekerjaan,
                $nama_perusahaan, $no_telepon_perusahaan, $alamat_perusahaan,
                $nama_kerabat, $nomor_telepon_kerabat, $hubungan_keluarga, $alamat_kerabat,
                $ktp_path, $diri_path
            ]);
        }

        $pesan = "Data berhasil disimpan.";
        // Refresh data customer
        $stmt->execute([$user_id]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Profil Penyewa - Internet of Renting</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f9fa;
    padding: 40px 30px;
  }
  .container {
    max-width: 900px;
    margin: auto;
    background: white;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgb(0 0 0 / 0.1);
  }
  h1 {
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
    color: #333;
  }
  label {
    font-weight: 600;
  }
  .form-control, .form-select {
    border-radius: 8px;
    border: 1.5px solid #ddd;
    padding: 8px 12px;
    font-size: 1rem;
  }
  .form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 8px #0d6efd66;
  }
  .form-group {
    margin-bottom: 1.2rem;
  }
  .row-cols-2 > * {
    margin-bottom: 15px;
  }
  .image-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-width: 220px;
  }
  .image-box {
    background: #f4f7fa;
    border: 1px dotted #ced4da;
    padding: 8px;
    border-radius: 8px;
    max-width: 220px;
    max-height: 140px;
    overflow: hidden;
    cursor: pointer;
  }
  .image-box img {
    width: 100%;
    height: auto;
    object-fit: contain;
  }
  .btn-submit {
    background: #0d6efd;
    color: white;
    font-weight: 700;
    padding: 12px 30px;
    border-radius: 15px;
    border: none;
    width: 100%;
    font-size: 1.1rem;
    cursor: pointer;
    margin-top: 30px;
  }
  .alert-msg {
    margin-bottom: 20px;
  }
</style>
</head>
<body>

<div class="container">
  <a href="users.php" class="btn btn-sm btn-dark me-4"></i> Kembali</a>
  <h1>Profil Penyewa</h1>

  <?php if ($pesan): ?>
    <div class="alert alert-info alert-msg"><?php echo htmlspecialchars($pesan); ?></div>
  <?php endif; ?>

  <form action="" method="POST" enctype="multipart/form-data">

    <h5>Identitas Pribadi</h5>
    <p class="text-muted mb-4">Isi data diri sesuai KTP</p>

    <div class="row row-cols-1 row-cols-md-2 g-4">
      <div>
        <div class="form-group">
          <label for="nama_lengkap">Nama Lengkap *</label>
          <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required value="<?php echo htmlspecialchars($customer['nama_lengkap']); ?>" />
        </div>
        <div class="form-group">
          <label for="nik">NIK *</label>
          <input type="text" name="nik" id="nik" class="form-control" required value="<?php echo htmlspecialchars($customer['nik']); ?>" />
        </div>
        <div class="form-group">
          <label for="alamat_domisili">Alamat Domisili *</label>
          <textarea name="alamat_domisili" id="alamat_domisili" class="form-control" rows="3" required><?php echo htmlspecialchars($customer['alamat_domisili']); ?></textarea>
        </div>
        <div class="form-group">
          <label for="nomor_telepon">Nomor Telepon *</label>
          <input type="text" name="nomor_telepon" id="nomor_telepon" class="form-control" required value="<?php echo htmlspecialchars($customer['nomor_telepon']); ?>" />
        </div>
        <div class="form-group">
          <label for="tanggal_lahir">Tanggal Lahir *</label>
          <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required value="<?php echo htmlspecialchars($customer['tanggal_lahir']); ?>" />
        </div>
        <div class="form-group">
          <label>Jenis Kelamin *</label><br/>
          <div class="form-check form-check-inline">
            <input type="radio" name="jenis_kelamin" id="lk" class="form-check-input" value="Laki-laki" <?php if($customer['jenis_kelamin'] === 'Laki-laki') echo "checked"; ?> />
            <label for="lk" class="form-check-label">Laki-laki</label>
          </div>
          <div class="form-check form-check-inline">
            <input type="radio" name="jenis_kelamin" id="pr" class="form-check-input" value="Perempuan" <?php if($customer['jenis_kelamin'] === 'Perempuan') echo "checked"; ?> />
            <label for="pr" class="form-check-label">Perempuan</label>
          </div>
          <div class="form-check form-check-inline">
            <input type="radio" name="jenis_kelamin" id="lainnya" class="form-check-input" value="Lainnya" <?php if($customer['jenis_kelamin'] === 'Lainnya') echo "checked"; ?> />
            <label for="lainnya" class="form-check-label">Lainnya</label>
          </div>
        </div>
        <div class="form-group">
          <label for="pekerjaan">Pekerjaan *</label>
          <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" required value="<?php echo htmlspecialchars($customer['pekerjaan']); ?>" />
        </div>
        <div class="form-group">
          <label for="nama_perusahaan">Nama Perusahaan</label>
          <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="form-control" value="<?php echo htmlspecialchars($customer['nama_perusahaan']); ?>" />
        </div>
        <div class="form-group">
          <label for="no_telepon_perusahaan">No. Telepon Perusahaan</label>
          <input type="text" name="no_telepon_perusahaan" id="no_telepon_perusahaan" class="form-control" value="<?php echo htmlspecialchars($customer['no_telepon_perusahaan']); ?>" />
        </div>
        <div class="form-group">
          <label for="alamat_perusahaan">Alamat Perusahaan</label>
          <textarea name="alamat_perusahaan" id="alamat_perusahaan" class="form-control" rows="3"><?php echo htmlspecialchars($customer['alamat_perusahaan']); ?></textarea>
        </div>
        <div class="form-group">
          <label for="nama_kerabat">Nama Kerabat</label>
          <input type="text" name="nama_kerabat" id="nama_kerabat" class="form-control" value="<?php echo htmlspecialchars($customer['nama_kerabat']); ?>" />
        </div>
        <div class="form-group">
          <label for="nomor_telepon_kerabat">Nomor Telepon Kerabat</label>
          <input type="text" name="nomor_telepon_kerabat" id="nomor_telepon_kerabat" class="form-control" value="<?php echo htmlspecialchars($customer['nomor_telepon_kerabat']); ?>" />
        </div>
        <div class="form-group">
          <label for="hubungan_keluarga">Hubungan Keluarga</label>
          <input type="text" name="hubungan_keluarga" id="hubungan_keluarga" class="form-control" value="<?php echo htmlspecialchars($customer['hubungan_keluarga']); ?>" />
        </div>
        <div class="form-group">
          <label for="alamat_kerabat">Alamat Kerabat</label>
          <textarea name="alamat_kerabat" id="alamat_kerabat" class="form-control" rows="3"><?php echo htmlspecialchars($customer['alamat_kerabat']); ?></textarea>
        </div>
      </div>

      <!-- Upload Foto Section -->
      <div class="image-container">
        <div>
          <label>Foto KTP</label>
          <?php if (!empty($customer['foto_ktp'])): ?>
            <img src="<?php echo htmlspecialchars($customer['foto_ktp']); ?>" alt="Foto KTP" style="width: 220px; height: 140px; border-radius: 12px; object-fit: cover;"/>
          <?php else: ?>
            <div style="width: 220px; height: 140px; background: #f4f7fa; border: 1px dotted #ccc; border-radius: 12px;"></div>
          <?php endif; ?>
          <input type="file" name="foto_ktp" accept=".jpg, .jpeg, .png" style="margin-top: 8px;"/>
          <small>Ukuran gambar: max 1 MB, format: JPEG, PNG</small>
        </div>

        <div>
          <label>Foto Diri</label>
          <?php if (!empty($customer['foto_diri'])): ?>
            <img src="<?php echo htmlspecialchars($customer['foto_diri']); ?>" alt="Foto Diri" style="width: 220px; height: 140px; border-radius: 12px; object-fit: cover;"/>
          <?php else: ?>
            <div style="width: 220px; height: 140px; background: #f4f7fa; border: 1px dotted #ccc; border-radius: 12px;"></div>
          <?php endif; ?>
          <input type="file" name="foto_diri" accept=".jpg, .jpeg, .png" style="margin-top: 8px;"/>
          <small>Ukuran gambar: max 1 MB, format: JPEG, PNG</small>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-lg mt-4 w-100">Simpan</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
