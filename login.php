<?php
session_start();
require_once 'includes/config.php';

$loginError = '';
$redirectAfterLogin = $_SESSION['redirect_after_login'] ?? 'shop.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $redirectAfterLogin = trim($_POST['redirect_after_login'] ?? $redirectAfterLogin);

  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $loginError = 'Please enter a valid email address.';
  } elseif ($password === '') {
    $loginError = 'Please enter your password.';
  } else {
    $stmt = $conn->prepare('SELECT id, full_name, email, password FROM users WHERE email = ? AND status = "active"');
    if (!$stmt) {
      $loginError = 'Database error: ' . htmlspecialchars($conn->error);
    } else {
      $stmt->bind_param('s', $email);
      $stmt->execute();
      $result = $stmt->get_result();
      $user = $result->fetch_assoc();
      $stmt->close();

      if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
          'id' => (int)$user['id'],
          'name' => $user['full_name'],
          'email' => $user['email'],
        ];

        $target = 'shop.php';
        if (!empty($redirectAfterLogin) && strpos($redirectAfterLogin, 'http') !== 0 && strpos($redirectAfterLogin, '//') !== 0) {
          $target = $redirectAfterLogin;
        }
        unset($_SESSION['redirect_after_login']);
        header('Location: ' . $target);
        exit;
      }

      $loginError = 'Invalid email or password.';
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
        <h2 class="section-title">Customer Login</h2>
        <p class="text-muted">Use this page to sign in to your shopper account.</p>
        <p class="text-muted small">Are you an admin? <a href="admin/login.php">Sign in here</a>.</p>
        <?php if ($loginError): ?><div class="alert alert-danger"><?php echo htmlspecialchars($loginError); ?></div><?php endif; ?>
        <form method="post" class="needs-validation" novalidate>
          <input type="hidden" name="redirect_after_login" value="<?php echo htmlspecialchars($redirectAfterLogin); ?>">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary-custom" type="submit">Login</button>
          <a href="register.php" class="btn btn-outline-secondary ms-2">Register</a>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
