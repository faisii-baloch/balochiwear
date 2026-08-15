<?php
session_start();
require_once 'includes/config.php';

$registerError = '';
$redirectAfterLogin = $_SESSION['redirect_after_login'] ?? 'shop.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $address = trim($_POST['address'] ?? '');

  if ($name === '') {
    $registerError = 'Full name is required.';
  } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $registerError = 'Please enter a valid email address.';
  } elseif ($password === '' || strlen($password) < 6) {
    $registerError = 'Password must be at least 6 characters.';
  } else {
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
    if (!$stmt) {
      $registerError = 'Database error: ' . htmlspecialchars($conn->error);
    } else {
      $stmt->bind_param('s', $email);
      $stmt->execute();
      $result = $stmt->get_result();
      $existing = $result->fetch_assoc();
      $stmt->close();

      if ($existing) {
        $registerError = 'An account with this email already exists.';
      } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (full_name, email, phone, password, address) VALUES (?, ?, ?, ?, ?)');
        if (!$stmt) {
          $registerError = 'Database error: ' . htmlspecialchars($conn->error);
        } else {
          $stmt->bind_param('sssss', $name, $email, $phone, $passwordHash, $address);
          if ($stmt->execute()) {
            $_SESSION['user'] = [
              'id' => $stmt->insert_id,
              'name' => $name,
              'email' => $email,
            ];
            $stmt->close();
            header('Location: shop.php');
            exit;
          }
          $stmt->close();
          $registerError = 'Unable to create account. Please try again.';
        }
      }
    }
  }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h2 class="section-title">Register</h2>
        <?php if ($registerError): ?><div class="alert alert-danger"><?php echo htmlspecialchars($registerError); ?></div><?php endif; ?>
        <form method="post" class="needs-validation" novalidate>
          <input type="hidden" name="redirect_after_login" value="<?php echo htmlspecialchars($redirectAfterLogin); ?>">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($address ?? ''); ?>" class="form-control">
          </div>
          <button class="btn btn-primary-custom" type="submit">Register</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
