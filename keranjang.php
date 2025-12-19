<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Keranjang Penyewa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9fafb;
    padding: 40px 20px;
  }
  .container {
    max-width: 900px;
    margin: auto;
    background: white;
    border-radius: 15px;
    padding: 30px 40px;
    box-shadow: 0 5px 20px rgb(0 0 0 / 0.1);
  }
  h1 {
    font-weight: 700;
    margin-bottom: 30px;
  }
  .cart-item {
    display: flex;
    gap: 20px;
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 18px;
    margin-bottom: 18px;
    align-items: center;
  }
  .cart-item img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    border-radius: 8px;
    background: #f5f5f5;
  }
  .cart-item-details {
    flex-grow: 1;
  }
  .cart-item-name {
    font-weight: 700;
    font-size: 1.1rem;
  }
  .cart-item-desc {
    font-size: 0.85rem;
    color: #6c757d;
    margin-top: 4px;
  }
  .cart-price-qty-total {
    text-align: right;
    min-width: 200px;
  }
  .cart-price {
    font-size: 0.95rem;
    color: #666;
  }
  .cart-subprice {
    font-weight: 700;
    font-size: 1.15rem;
    margin: 6px 0;
  }
  .qty-btn {
    width: 30px;
    height: 30px;
    border: 1px solid #ddd;
    background: none;
    cursor: pointer;
    font-weight: 600;
    font-size: 1.2rem;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    border-radius: 5px;
  }
  .qty-input {
    width: 50px;
    text-align: center;
    padding: 6px 0;
    font-weight: 600;
    font-size: 1rem;
    border-radius: 5px;
    border: 1px solid #ddd;
    margin: 0 6px;
  }
  .btn-remove {
    background: none;
    border: none;
    font-weight: 700;
    font-size: 1.5rem;
    color: #dc3545;
    cursor: pointer;
    padding-left: 12px;
    margin-left: 12px;
  }
  .shipping-mode {
    background: #f7f8fa;
    border-radius: 12px;
    padding: 20px;
    margin-top: 30px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    font-size: 0.95rem;
  }
  .shipping-option {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .order-summary {
    margin-top: 40px;
    padding-top: 25px;
    border-top: 1px solid #ddd;
    text-align: right;
  }
  .order-summary div {
    margin-bottom: 10px;
    font-weight: 600;
  }
  .order-total {
    font-size: 1.5rem;
    color: #d92027;
  }
  .checkout-btn {
    margin-top: 20px;
    width: 100%;
    padding: 14px 0;
    background-color: #d92027;
    color: white;
    font-weight: 700;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 1.15rem;
  }
  .checkout-btn:hover {
    background-color: #b2181e;
  }
  .continue-shopping {
    margin-top: 15px;
    text-align: right;
    font-weight: 600;
    color: #555;
    cursor: pointer;
    text-decoration: underline;
  }
</style>
</head>
<body>

<div class="container">
  <h1>My Cart</h1>

  <form method="POST" action="cart.php">
  <?php if (count($cartItems) > 0): ?>
    <?php foreach ($cartItems as $item): 
      $totalItem = $item['harga_harian'] * $item['quantity'];
    ?>
    <div class="cart-item">
      <img src="<?php echo htmlspecialchars($item['gambar'] ?: 'assets/img/default-product.png'); ?>" alt="Product Image" />
      <div class="cart-item-details">
        <div class="cart-item-name"><?php echo htmlspecialchars($item['nama_item']); ?></div>
        <div class="cart-item-desc"><?php echo "#".$item['item_id']; ?> / Extra: Sport Tire + Battery High</div>
      </div>
      <div class="cart-price-qty-total">
        <div class="cart-price"><?php echo formatRupiah($item['harga_harian']); ?></div>

        <div>
          <button type="submit" name="update_quantity" value="decrease" class="qty-btn" formaction="cart.php" formmethod="post" 
            onclick="document.getElementById('qty_<?php echo $item['cart_id']; ?>').value = Math.max(1, parseInt(document.getElementById('qty_<?php echo $item['cart_id']; ?>').value) - 1)">−</button>
          <input type="number" name="quantity" id="qty_<?php echo $item['cart_id']; ?>" class="qty-input" 
            value="<?php echo $item['quantity']; ?>" min="1" form="form_<?php echo $item['cart_id']; ?>" readonly>
          <button type="submit" name="update_quantity" value="increase" class="qty-btn" formaction="cart.php" formmethod="post"
            onclick="document.getElementById('qty_<?php echo $item['cart_id']; ?>').value = parseInt(document.getElementById('qty_<?php echo $item['cart_id']; ?>').value) + 1">+</button>
        </div>

        <div class="cart-subprice"><?php echo formatRupiah($totalItem); ?></div>

        <button type="submit" name="remove_item" value="1" form="form_<?php echo $item['cart_id']; ?>" class="btn-remove" title="Hapus Item">&times;</button>
      </div>

      <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>" form="form_<?php echo $item['cart_id']; ?>" />
    </div>
    <?php endforeach; ?>
    
    <div class="shipping-mode">
      <div><strong>Choose shipping mode:</strong></div>
      <label class="shipping-option"><input type="radio" name="shipping_mode" value="store_pickup" checked /> Store pickup (in 20 min) — FREE</label>
      <label class="shipping-option"><input type="radio" name="shipping_mode" value="delivery" /> Delivery at home (Under 2-4 day) — 9.90 €</label>
    </div>

    <div class="order-summary">
      <div>Subtotal TTC: <?php echo formatRupiah($subtotal); ?></div>
      <div>Shipping: <?php echo $shipping_fee <= 0 ? "Free" : formatRupiah($shipping_fee); ?></div>
      <div class="order-total">Total: <?php echo formatRupiah($total); ?></div>
    </div>

    <button type="submit" class="checkout-btn" name="checkout">Checkout</button>

    <div class="continue-shopping" onclick="window.location.href='katalog.php'">← Continue shopping</div>

  <?php else: ?>
    <p>Keranjang Anda kosong.</p>
    <div class="continue-shopping" onclick="window.location.href='katalog.php'">← Continue shopping</div>
  <?php endif; ?>
  </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
