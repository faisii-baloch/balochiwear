<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';

if (empty($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}

$userId = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;
$orders = [];
if ($userId > 0) {
  $stmt = $conn->prepare('SELECT id, order_number, total_amount, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC');
  if ($stmt) {
    $stmt->bind_param('i', $userId);
    if ($stmt->execute()) {
      $result = $stmt->get_result();
      if ($result) {
        $orders = $result->fetch_all(MYSQLI_ASSOC);
      }
    }
    $stmt->close();
  }
}
?>

<section class="section">
  <div class="container">
    <h2 class="section-title">My Orders</h2>
    <?php if (empty($orders)): ?>
      <div class="alert alert-info">You have not placed any orders yet.</div>
      <a href="shop.php" class="btn btn-primary-custom">Start Shopping</a>
    <?php else: ?>
      <div class="accordion" id="ordersAccordion">
        <?php foreach ($orders as $index => $order): ?>
          <?php
            $itemStmt = $conn->prepare(
              'SELECT oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?'
            );
            $itemStmt->bind_param('i', $order['id']);
            $itemStmt->execute();
            $items = $itemStmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $itemStmt->close();
          ?>
          <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="orderHeading<?php echo $order['id']; ?>">
              <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#orderCollapse<?php echo $order['id']; ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="orderCollapse<?php echo $order['id']; ?>">
                Order <?php echo htmlspecialchars($order['order_number']); ?> — PKR <?php echo number_format($order['total_amount'], 2); ?> — <?php echo htmlspecialchars(ucfirst($order['status'])); ?>
              </button>
            </h2>
            <div id="orderCollapse<?php echo $order['id']; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" aria-labelledby="orderHeading<?php echo $order['id']; ?>" data-bs-parent="#ordersAccordion">
              <div class="accordion-body">
                <p class="mb-2"><strong>Date:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
                <?php if (!empty($items)): ?>
                  <div class="table-responsive">
                    <table class="table table-sm">
                      <thead>
                        <tr>
                          <th>Product</th>
                          <th>Qty</th>
                          <th>Price</th>
                          <th>Subtotal</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($items as $item): ?>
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
                <?php else: ?>
                  <p class="text-muted-custom">No items found for this order.</p>
                <?php endif; ?>
                <a href="order_success.php?order_id=<?php echo (int)$order['id']; ?>" class="btn btn-sm btn-outline-secondary">View Receipt</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
