<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';
$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = null;
$orderItems = [];

if ($orderId > 0) {
  $stmt = $conn->prepare('SELECT order_number, total_amount, status, created_at FROM orders WHERE id = ?');
  $stmt->bind_param('i', $orderId);
  $stmt->execute();
  $result = $stmt->get_result();
  $order = $result->fetch_assoc();
  $stmt->close();

  if ($order) {
    $stmt = $conn->prepare(
      'SELECT oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?'
    );
    $stmt->bind_param('i', $orderId);
    $stmt->execute();
    $orderItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
  }
}
?>

<section class="section">
  <div class="container text-center">
    <h2 class="section-title">Order Success</h2>
    <?php if ($order): ?>
      <p class="lead">Thank you! Your order <strong>#<?php echo htmlspecialchars($order['order_number']); ?></strong> has been placed successfully.</p>
      <p class="text-muted-custom mb-4">Status: <?php echo htmlspecialchars(ucfirst($order['status'])); ?> | Total: PKR <?php echo number_format($order['total_amount'], 2); ?></p>
      <?php if (!empty($orderItems)): ?>
        <div class="table-responsive mb-4">
          <table class="table table-bordered align-middle">
            <thead>
              <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($orderItems as $item): ?>
                <tr>
                  <td><?php echo htmlspecialchars($item['name']); ?></td>
                  <td><?php echo (int)$item['quantity']; ?></td>
                  <td>PKR <?php echo number_format($item['price'], 2); ?></td>
                  <td>PKR <?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
      <a href="my_orders.php" class="btn btn-primary-custom">View My Orders</a>
    <?php else: ?>
      <p class="text-muted-custom">No recent order was found.</p>
      <a href="shop.php" class="btn btn-primary-custom">Continue Shopping</a>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
