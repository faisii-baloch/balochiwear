<?php
session_start();
require_once __DIR__ . '/includes/config.php';

if (!function_exists('send_mail_message')) {
  function send_mail_message($toEmail, $subject, $message, $fromEmail = null, $fromName = null, $replyToEmail = null) {
    $headers = 'From: ' . ($fromName ?: 'Site') . ' <' . ($fromEmail ?: 'noreply@localhost') . ">\r\n";
    return mail($toEmail, $subject, $message, $headers);
  }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';

$orderPlaced = false;
$errors = [];
$orderId = null;

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$_SESSION['cart'] = array_filter($_SESSION['cart'], function ($qty) {
  return is_numeric($qty) && (int)$qty > 0;
}, ARRAY_FILTER_USE_BOTH);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $phone = trim($_POST['phone'] ?? '');

  if ($name === '') {
    $errors[] = 'Full name is required.';
  }
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
  }
  if ($address === '') {
    $errors[] = 'Shipping address is required.';
  }
  if ($phone === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
    $errors[] = 'A valid phone number is required.';
  }
  if (empty($_SESSION['cart'])) {
    $errors[] = 'Your cart is empty.';
  }

  if (empty($errors)) {
    $productsTableExists = false;
    $checkProducts = $conn->query("SHOW TABLES LIKE 'products'");
    if ($checkProducts && $checkProducts->num_rows > 0) {
      $productsTableExists = true;
    }

    if (!$productsTableExists) {
      $errors[] = 'The product catalog is unavailable right now. Please try again later.';
    } else {
      // Collect cart items and calculate totals
      $totalAmount = 0.00;
      $cartItems = [];
      foreach ($_SESSION['cart'] as $pid => $qty) {
        $productId = (int)$pid;
        $quantity = (int)$qty;
        if ($productId <= 0 || $quantity <= 0) {
          continue;
        }

        $stmt = $conn->prepare('SELECT id, price FROM products WHERE id = ? AND status = "active"');
        if ($stmt) {
          $stmt->bind_param('i', $productId);
          if ($stmt->execute()) {
            $result = $stmt->get_result();
            $product = $result ? $result->fetch_assoc() : null;
            if ($product) {
              $price = (float)$product['price'];
              $subtotal = $price * $quantity;
              $totalAmount += $subtotal;
              $cartItems[] = [
                'product_id' => $product['id'],
                'quantity' => $quantity,
                'price' => $price
              ];
            }
          }
          $stmt->close();
        }
      }

      if (empty($cartItems)) {
        $errors[] = 'No valid products were found in your cart.';
      }
    }
  }

  if (empty($errors)) {
    $ordersTableExists = false;
    $orderItemsTableExists = false;
    $ordersCheck = $conn->query("SHOW TABLES LIKE 'orders'");
    if ($ordersCheck && $ordersCheck->num_rows > 0) {
      $ordersTableExists = true;
    }
    $orderItemsCheck = $conn->query("SHOW TABLES LIKE 'order_items'");
    if ($orderItemsCheck && $orderItemsCheck->num_rows > 0) {
      $orderItemsTableExists = true;
    }

    if (!$ordersTableExists || !$orderItemsTableExists) {
      $errors[] = 'The checkout system is unavailable right now. Please try again later.';
    } else {
      $orderNumber = 'ORD-' . strtoupper(bin2hex(random_bytes(4)));
      $conn->begin_transaction();
      try {
        $stmt = $conn->prepare('INSERT INTO orders (user_id, name, email, phone, address, order_number, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        if ($stmt) {
          $userId = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
          $status = 'pending';
          $stmt->bind_param('issssssd', $userId, $name, $email, $phone, $address, $orderNumber, $totalAmount, $status);
          $stmt->execute();
          $orderId = $stmt->insert_id;
          $stmt->close();

          $stmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
          if ($stmt) {
            foreach ($cartItems as $item) {
              $stmt->bind_param('iiid', $orderId, $item['product_id'], $item['quantity'], $item['price']);
              $stmt->execute();
            }
            $stmt->close();
          }

          $conn->commit();

          $mailFromNameValue = isset($mailFromName) ? $mailFromName : $siteName;
          $emailSubject = 'Order Confirmation - ' . $orderNumber;
          $emailBody = "Hello $name,\n\nThank you for your order.\n\nOrder Number: $orderNumber\nTotal Amount: $totalAmount\nShipping Address: $address\n\nWe will contact you soon with updates about your order.\n\nBest regards,\n$siteName";
          if (!empty($email)) {
            $customerEmailSent = send_mail_message($email, $emailSubject, $emailBody, $siteEmail, $mailFromNameValue, $siteEmail);
          }

          if (!empty($siteEmail)) {
            $adminEmailSent = send_mail_message($siteEmail, 'New Order Received - ' . $orderNumber, $emailBody, $siteEmail, $mailFromNameValue, $siteEmail);
          }

          $_SESSION['cart'] = [];
          header('Location: order_success.php?order_id=' . urlencode($orderId));
          exit;
        }
      } catch (Exception $e) {
        $conn->rollback();
        $errors[] = 'Unable to complete your order. Please try again later.';
      }
    }
  }
}
?>

<section class="section">
  <div class="container">
    <h2 class="section-title">Checkout</h2>
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if (empty($_SESSION['cart'])): ?>
      <p>Your cart is empty. <a href="shop.php">Shop now</a></p>
    <?php else: ?>
      <form method="post" class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label">Shipping Address</label>
          <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($address ?? ''); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary-custom">Place Order</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
