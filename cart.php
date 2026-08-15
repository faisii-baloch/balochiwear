<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';

// Simple session-based cart for placeholder functionality
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
  if (empty($_SESSION['user'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['HTTP_REFERER'] ?? 'shop.php';
    header('Location: login.php');
    exit;
  }

  $pid = (int)$_POST['product_id'];
  $qty = max(1, (int)($_POST['quantity'] ?? 1));
  if (isset($_SESSION['cart'][$pid])) {
    $_SESSION['cart'][$pid] += $qty;
  } else {
    $_SESSION['cart'][$pid] = $qty;
  }
  header('Location: cart.php');
  exit;
}

// Remove item
if (isset($_GET['remove'])) {
  $r = (int)$_GET['remove'];
  unset($_SESSION['cart'][$r]);
  header('Location: cart.php');
  exit;
}
?>

<section class="section">
  <div class="container">
    <h2 class="section-title">Your Cart</h2>
    <?php if (empty($_SESSION['cart'])): ?>
      <p>Your cart is empty. <a href="shop.php">Continue shopping</a></p>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php
            $total = 0.0;
            foreach ($_SESSION['cart'] as $pid => $qty):
              $stmt = $conn->prepare('SELECT id, name, price FROM products WHERE id = ?');
              $stmt->bind_param('i', $pid);
              $stmt->execute();
              $r = $stmt->get_result();
              $p = $r->fetch_assoc();
              $stmt->close();
              if (!$p) continue;
              $subtotal = $p['price'] * $qty;
              $total += $subtotal;
          ?>
            <tr>
              <td><?php echo htmlspecialchars($p['name']); ?></td>
              <td><?php echo $qty; ?></td>
              <td>PKR <?php echo number_format($p['price'],2); ?></td>
              <td>PKR <?php echo number_format($subtotal,2); ?></td>
              <td><a href="cart.php?remove=<?php echo $pid; ?>" class="btn btn-sm btn-outline-danger">Remove</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="d-flex justify-content-end mb-3">
        <h5>Total: PKR <?php echo number_format($total,2); ?></h5>
      </div>
      <a href="checkout.php" class="btn btn-primary-custom">Proceed to Checkout</a>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
