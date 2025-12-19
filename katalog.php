<?php
session_start();
require 'config.php';

// Cek login sederhana
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Ambil data kategori untuk filter kategori
$stmtKategori = $pdo->prepare("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$stmtKategori->execute();
$kategoriList = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);

// Ambil data items
// Sederhana: tanpa filter, ambil semua items yang status 'available' atau 'rented'
// Anda bisa tambah filter GET sesuai UI pilihan filter nanti
$stmtItems = $pdo->prepare("SELECT i.*, k.nama_kategori 
                           FROM items i 
                           JOIN kategori k ON i.kategori_id = k.id 
                           ORDER BY i.nama_item");
$stmtItems->execute();
$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Katalog Produk - Internet of Renting</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  
  <style>
    body {
      background: #fafafa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 40px 20px;
    }
    /* Navbar sederhana */
    nav.navbar-custom {
      margin-bottom: 30px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
    }
    nav.navbar-custom .nav-left {
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }
    nav.navbar-custom .nav-left a {
      text-decoration: none;
      color: #444;
      font-weight: 600;
      font-size: 16px;
      padding-bottom: 2px;
    }
    nav.navbar-custom .nav-left a.active,
    nav.navbar-custom .nav-left a:hover {
      color: #007bff;
      border-bottom: 2px solid #007bff;
      padding-bottom: 0;
    }
    nav.navbar-custom .icons {
      display: flex;
      align-items: center;
      gap: 25px;
      font-size: 18px;
      color: #555;
      cursor: pointer;
    }
    nav.navbar-custom .search-box {
      flex-grow: 1;
      max-width: 250px;
      position: relative;
    }
    nav.navbar-custom .search-box input {
      width: 100%;
      padding: 6px 32px 6px 12px;
      border-radius: 20px;
      border: 1px solid #ccc;
      transition: box-shadow 0.2s ease;
    }
    nav.navbar-custom .search-box input:focus {
      outline: none;
      box-shadow: 0 0 5px rgba(0,123,255,0.5);
      border-color: #007bff;
    }
    nav.navbar-custom .search-box .bi-search {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
      pointer-events: none;
    }

    /* Layout container flex */
    .content-wrapper {
      display: flex;
      gap: 40px;
      max-width: 1200px;
      margin: auto;
    }
    /* Filter sidebar */
.sidebar-filter {
  width: 230px; /* atur lebar sidebar fixed */
  background: white;
  padding: 15px 20px;
  border-radius: 10px;
  border: 1px solid #ddd;
  height: fit-content;
  font-size: 14px;  /* sedikit kecilkan font */
}

    .sidebar-filter h5 {
      font-weight: 700;
      margin-bottom: 15px;
      border-bottom: 1px solid #ccc;
      padding-bottom: 4px;
    }
    .sidebar-filter .category-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-bottom: 15px;
    }
    .sidebar-filter .category-tags span {
      background: #efefef;
      color: #444;
      font-size: 12px;
      padding: 4px 10px;
      border-radius: 12px;
      cursor: pointer;
      user-select: none;
      transition: background-color 0.3s ease;
    }
    .sidebar-filter .category-tags span:hover,
    .sidebar-filter .category-tags span.active {
      background: #007bff;
      color: white;
    }
    /* Filter radio group style */
    .filter-radio-group label {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
      font-weight: 500;
      cursor: pointer;
      font-size: 14px;
    }
    /* Red button reset filter */
    .btn-reset-filter {
      background-color: #dc3545;
      color: white;
      font-weight: 600;
      font-size: 14px;
      border-radius: 20px;
      border: none;
      padding: 6px 18px;
      cursor: pointer;
      margin-top: 12px;
      transition: background-color 0.3s ease;
    }
    .btn-reset-filter:hover {
      background-color: #b02a37;
    }

    /* Produk grid */
    .product-grid {
      flex-grow: 1;
      display: grid;
      grid-template-columns: repeat(auto-fill,minmax(220px,1fr));
      gap: 24px;
    }
    /* Kartu produk */
    .product-card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
      padding: 15px;
      display: flex;
      flex-direction: column;
      height: 100%;
      transition: box-shadow 0.2s ease;
    }
    
    
    .content-wrapper {
  display: flex;
  gap: 30px;
  max-width: 1200px;
  margin: 30px auto;
  flex-wrap: nowrap;
  align-items: flex-start;
}
.sidebar-filter {
  flex: 0 0 250px;
}


    .product-card img {
      max-width: 100%;
      height: 140px;
      object-fit: contain;
      margin-bottom: 10px;
      border-radius: 8px;
      background: #ffffffff;
    }
    .product-title {
      font-weight: 600;
      font-size: 1rem;
      margin-bottom: 2px;
      color: #222;
    }
    .product-category {
      font-size: 0.85rem;
      color: #777;
      margin-bottom: 8px;
    }
    .product-price {
      font-weight: 700;
      color: #d92027;
      font-size: 1.1rem;
      margin-top: auto;
    }

  </style>
</head>
<body>

    <!-- Navbar sederhana -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/img/1.png"  style="height:30px; margin-right:30px;">
            </a>
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <img src="assets/img/home.jpg"  style="height:30px; margin-right:1px;">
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

<div class="content-wrapper">
  <!-- Sidebar filter -->
  <aside class="sidebar-filter">
    <h5>Filter</h5>
    <div class="filter-radio-group mb-4">
      <label><input type="radio" name="filterStatus" value="all" checked onchange="applyFilter()"> Semua Produk</label>
      <label><input type="radio" name="filterStatus" value="available" onchange="applyFilter()"> Tersedia</label>
      <label><input type="radio" name="filterStatus" value="rented" onchange="applyFilter()"> Sedang Disewa</label>
      <label><input type="radio" name="filterStatus" value="bestseller" onchange="applyFilter()"> Paling Banyak Disewa</label>
    </div>

    <h5>Kategori</h5>
    <div class="category-tags">
      <span onclick="filterCategory('all')" class="active">Semua</span>
      <?php foreach ($kategoriList as $kat): ?>
        <span onclick="filterCategory('<?php echo htmlspecialchars($kat['nama_kategori']); ?>')"><?php echo htmlspecialchars($kat['nama_kategori']); ?></span>
      <?php endforeach; ?>
    </div>

    <h5 class="mt-4">Rating</h5>
    <div class="filter-radio-group">
      <label><input type="radio" name="filterRating" value="all" checked onchange="applyFilter()"> Semua</label>
      <label><input type="radio" name="filterRating" value="2" onchange="applyFilter()">⭐⭐</label>
      <label><input type="radio" name="filterRating" value="3" onchange="applyFilter()">⭐⭐⭐</label>
      <label><input type="radio" name="filterRating" value="4" onchange="applyFilter()">⭐⭐⭐⭐</label>
      <label><input type="radio" name="filterRating" value="5" onchange="applyFilter()">⭐⭐⭐⭐⭐</label>
    </div>

    <button class="btn-reset-filter" onclick="resetFilters()">Atur Ulang</button>
  </aside>

  <!-- Produk Katalog -->
  <section class="product-grid" id="productGrid">
  <?php foreach ($items as $item): ?>
    <a href="detail_produk.php?id=<?php echo $item['id']; ?>" class="product-card text-decoration-none text-dark"
       data-status="<?php echo htmlspecialchars($item['status']); ?>"
       data-kategori="<?php echo htmlspecialchars($item['nama_kategori']); ?>"
       data-rating="<?php echo rand(2,5); ?>">
       
      <img src="<?php echo htmlspecialchars($item['gambar'] ?: 'assets/img/default-product.png'); ?>" 
           alt="<?php echo htmlspecialchars($item['nama_item']); ?>" />
      
      <div class="product-info mt-2">
        <h5 class="product-title mb-1"><?php echo htmlspecialchars($item['nama_item']); ?></h5>
        <p class="product-category text-muted mb-2"><?php echo htmlspecialchars($item['nama_kategori']); ?></p>
        <div class="price-section d-flex align-items-center gap-2">
          <span class="product-price fw-bold text-primary"><?php echo "Rp" . number_format($item['harga_harian'],0,",","."); ?></span>
          <?php if ($item['harga_mingguan'] > $item['harga_harian']*7): ?>
            <span class="price-old text-muted text-decoration-line-through">
              <?php echo "Rp" . number_format($item['harga_mingguan'],0,",","."); ?>
            </span>
          <?php endif; ?>
        </div>
      </div>
    </a>
  <?php endforeach; ?>
</section>


</div>

<script>
  // Store currently selected category filter
  let selectedCategory = 'all';

  function filterCategory(category) {
    selectedCategory = category;
    // Update UI active style
    document.querySelectorAll('.category-tags span').forEach(el => {
      el.classList.toggle('active', el.textContent === category || (category === 'all' && el.textContent === 'Semua'));
    });
    applyFilter();
  }

  function getSelectedRadioValue(name) {
    const radios = document.getElementsByName(name);
    for (const r of radios) {
      if(r.checked) return r.value;
    }
    return 'all';
  }

  function applyFilter() {
    const statusFilter = getSelectedRadioValue('filterStatus');
    const ratingFilter = getSelectedRadioValue('filterRating');
    const searchText = document.getElementById('searchBox').value.toLowerCase();

    const products = document.querySelectorAll('.product-card');
    products.forEach(card => {
      const status = card.getAttribute('data-status');
      const kategori = card.getAttribute('data-kategori');
      const rating = parseInt(card.getAttribute('data-rating'));

      const title = card.querySelector('.product-title').textContent.toLowerCase();

      let show = true;

      // Filter status
      if (statusFilter !== 'all') {
        if(statusFilter === 'bestseller') {
          // Untuk contoh: tampilkan semua (filter khusus bisa dibuat dinamis)
          // Bisa dibuat logic khusus berdasarkan data transaksi
        } else if(status !== statusFilter) {
          show = false;
        }
      }

      // Filter kategori
      if (selectedCategory !== 'all' && kategori !== selectedCategory) {
        show = false;
      }

      // Filter rating
      if (ratingFilter !== 'all' && rating < parseInt(ratingFilter)) {
        show = false;
      }

      // Search name
      if(searchText && !title.includes(searchText)) {
        show = false;
      }

      card.style.display = show ? 'flex' : 'none';
    });
  }

  function resetFilters() {
    document.getElementById('searchBox').value = '';
    document.querySelectorAll('input[name="filterStatus"]').forEach(r => r.checked = false);
    document.querySelector('input[name="filterStatus"][value="all"]').checked = true;
    document.querySelectorAll('input[name="filterRating"]').forEach(r => r.checked = false);
    document.querySelector('input[name="filterRating"][value="all"]').checked = true;

    selectedCategory = 'all';
    document.querySelectorAll('.category-tags span').forEach(el => {
      el.classList.toggle('active', el.textContent === 'Semua');
    });

    applyFilter();
  }

  // Filter realtime saat mengetik di search bar
  document.getElementById('searchBox').addEventListener('input', applyFilter);

</script>

</body>
</html>
