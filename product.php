<?php
include 'includes/header.php';
include 'includes/navbar.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product from DB
$stmt = $conn->prepare('SELECT id, name, description, price, image FROM products WHERE id = ? AND status = "active"');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();
// ensure image resolved if file was moved manually
if ($product) { resolve_product_image($product); }
?>

<section class="section">
  <div class="container">
    <?php if (!$product): ?>
      <div class="alert alert-warning">Product not found.</div>
    <?php else: ?>
    <div class="row g-4">
      <div class="col-lg-6">
        <img src="assets/images/<?php echo htmlspecialchars($product['image'] ?? 'featured-fashion-1.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid rounded-4 shadow-sm">
      </div>
      <div class="col-lg-6">
        <a href="shop.php" class="btn btn-outline-secondary btn-sm mb-4">&larr; Back to Shop</a>
        <h2 class="section-title"><?php echo htmlspecialchars($product['name']); ?></h2>
        <p class="text-muted-custom mb-3"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        <p class="h4 mb-4">PKR <?php echo number_format($product['price'],2); ?></p>
        <?php $isLoggedIn = !empty($_SESSION['user']); ?>
        <?php if ($isLoggedIn): ?>
          <form method="post" action="cart.php" class="row g-3">
            <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
            <div class="col-auto">
              <label class="form-label">Quantity</label>
              <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:130px;">
            </div>
            <div class="col-auto align-self-end">
              <button type="submit" class="btn btn-primary-custom">Add to Cart</button>
            </div>
          </form>
        <?php else: ?>
          <a href="login.php" class="btn btn-primary-custom">Login to Add</a>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
