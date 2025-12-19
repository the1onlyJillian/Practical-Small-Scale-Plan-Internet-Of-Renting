🚀 Platform penyewaan barang elektronik modern yang menghubungkan customer dengan admin untuk pengalaman sewa yang mudah dan aman

✨ Internet of Renting adalah aplikasi web inovatif untuk penyewaan barang elektronik seperti laptop, kamera, dan gadget lainnya. Dengan antarmuka yang ramah pengguna, aplikasi ini memungkinkan customer untuk menyewa barang dengan mudah, sementara admin dapat mengelola inventori dan transaksi secara efisien. Dibangun dengan PHP, MySQL, dan Bootstrap, aplikasi ini siap digunakan untuk bisnis penyewaan elektronik!

Dikembangkan oleh :
1. Nur Halimatul Sa'diah (202312015)
2. Mosyarofah (202412032)
3. Yovitha Gracia Tavares (202412044)
4. Vanesa Gladisya Mamanua (202412021)
   
🎯 Fitur Unggulan
    👤 Untuk Customer:
        🛒 Katalog Barang: Jelajahi koleksi barang elektronik dengan filter kategori.
        📋 Detail Barang: Lihat spesifikasi, harga, dan gambar barang.
        🛍️ Keranjang Belanja: Tambahkan barang ke keranjang dan kelola jumlah.
        📝 Form Pemesanan: Isi durasi sewa dan data pribadi dengan mudah.
        💳 Pembayaran: Pilih full payment atau uang muka dengan integrasi pembayaran.
        📊 Status Pesanan: Pantau status sewa dari pending hingga selesai.
        👤 Profil Lengkap: Kelola data pribadi, upload KTP, dan foto diri.
    🛠️ Untuk Admin:
        📈 Dashboard: Ringkasan transaksi, pendapatan, dan statistik real-time.
        📦 Manajemen Barang: Tambah, edit, hapus inventori barang elektronik.
        🏷️ Kategori Barang: Kelola kategori untuk organisasi yang lebih baik.
        👥 Data Customer: Lihat dan kelola data customer lengkap.
        📋 Orderan Masuk: Terima dan ubah status pesanan customer.
        💰 Riwayat Transaksi: Monitor pembayaran dan laporan keuangan.
    🏗️ Struktur Database
        users           : Data akun user (id, username, email, password, role).
        kategori        : Kategori barang (id, nama_kategori).
        items           : Data barang elektronik (id, nama_item, kategori_id, harga_harian, harga_mingguan, deskripsi, gambar, status).
        data_customer   : Data pribadi customer (nik, user_id, nama_lengkap, alamat_domisili, nomor_telepon, tanggal_lahir, jenis_kelamin, pekerjaan, dll, foto_ktp, foto_diri).
        keranjang       : Keranjang belanja customer (id, user_id, item_id, quantity).
        transaksi       : Data transaksi penyewaan (id, user_id, item_id, tanggal_mulai, tanggal_selesai, status).
        detail_transaksi: Detail transaksi (id, transaksi_id, total_harga, durasi_hari, approved_at).
        pembayaran      : Data pembayaran (id, transaksi_id, jumlah, status, tanggal_pembayaran, metode_pembayaran).

📁 Struktur Folder
TUGAS-RPL/
│
├── assets/
│   ├── css/
│   │    └── (file-file CSS)
│   ├── img/
│   │    └── (file-file gambar)
│   └── js/
│        └── (file-file JavaScript)
│
├── db/
│   └── rental_elektronik.sql
│
├── admin_dashboard.php
├── config.php
├── dashboard.php
├── data_admin.php
├── data_barang.php
├── data_users.php
├── detail_barang_admin.php
├── detail_produk.php
├── detail_users.php
├── edit_barang.php
├── index.php
├── katalog.php
├── kategori.php
├── keranjang.php
├── logout.php
├── orderan_masuk.php
├── README.md
├── status_barang.php
├── transaksi_admin.php
├── transaksi.php
└── users.php

🔐 Login Awal
    1. Admin
        email       : admin@admin.com
        password    : admin123

    2. Customer
        email      : customer1@example.com
        password    : customer123

📖 Panduan Penggunaan
    👤 Customer:
        🌐 Buka halaman katalog dan pilih barang favorit.
        📸 Lihat detail barang dan tambahkan ke keranjang.
        📝 Isi form pemesanan dengan durasi sewa.
        💳 Lakukan pembayaran (full atau DP).
        📊 Pantau status pesanan di dashboard Anda.
        
    🛠️ Admin:
        📊 Akses dashboard untuk overview bisnis.
        📦 Kelola barang dan kategori di menu inventori.
        👥 Lihat data customer dan orderan masuk.
        ✅ Ubah status pesanan dan monitor pembayaran.

🎨 Teknologi & Library
    Backend: PHP 7.4+ dengan PDO untuk database.
    Database: MySQL 8.0+.
    Frontend: HTML5, CSS3, Bootstrap 5, JavaScript.
    Icons: Bootstrap Icons.
    Security: Session-based authentication, input sanitization.
