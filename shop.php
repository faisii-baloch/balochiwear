<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="section">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Shop</span>
      <h2 class="section-title">Our Collections</h2>
      <p class="text-muted-custom">Browse our curated selection of premium pieces.</p>
    </div>

    <?php $isLoggedIn = !empty($_SESSION['user']); ?>

    <div class="row g-4">
      <?php
      $result = $conn->query("SELECT id, name, description, price, image FROM products WHERE status='active' ORDER BY created_at DESC");
      $shopIndex = 1;
      if ($result && $result->num_rows > 0):
        while ($prod = $result->fetch_assoc()):
          resolve_product_image($prod);
          $imageFile = trim((string)($prod['image'] ?? ''));
          $imagePath = __DIR__ . '/assets/images/' . $imageFile;
          if ($imageFile === '' || !file_exists($imagePath)) {
            $imageFile = 'shop' . min(max($shopIndex, 1), 10) . '.jpeg';
          }
          $shopIndex++;
      ?>
        <div class="col-md-4">
          <div class="card product-card h-100 shadow-sm border-0 overflow-hidden">
            <img src="assets/images/<?php echo htmlspecialchars($imageFile); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($prod['name']); ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo htmlspecialchars($prod['name']); ?></h5>
              <p class="card-text text-muted-custom flex-grow-1"><?php echo htmlspecialchars(mb_strimwidth($prod['description'], 0, 100, '...')); ?></p>
              <p class="h5 mb-3">PKR <?php echo number_format($prod['price'], 2); ?></p>
              <div class="d-flex gap-2 align-items-center">
                <?php if ($isLoggedIn): ?>
                  <form method="post" action="cart.php" class="d-flex gap-2 align-items-center flex-grow-1">
                    <input type="hidden" name="product_id" value="<?php echo (int)$prod['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1" class="form-control form-control-sm" style="width:80px;">
                    <button type="submit" class="btn btn-primary-custom btn-sm">Add</button>
                  </form>
                <?php else: ?>
                  <a href="login.php" class="btn btn-primary-custom btn-sm">Login to Add</a>
                <?php endif; ?>
                <a href="product.php?id=<?php echo (int)$prod['id']; ?>" class="btn btn-outline-secondary btn-sm">Details</a>
              </div>
            </div>
          </div>
        </div>
      <?php
        endwhile;
      else:
      ?>
        <p>No products found.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
