<?php
include '../includes/config.php';
include 'auth.php';

if (admin_is_authenticated()) {
    header('Location: dashboard.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        $message = 'Invalid security token. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false || $password === '') {
            $message = 'Please enter both email and password.';
        } else {
            $stmt = $conn->prepare('SELECT id, full_name, email, password, role, status FROM admins WHERE email = ? LIMIT 1');
            $admin = null;

            if ($stmt) {
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $stmt->bind_result($adminId, $adminName, $adminEmail, $adminPassword, $adminRole, $adminStatus);

                if ($stmt->fetch()) {
                    $admin = [
                        'id' => $adminId,
                        'full_name' => $adminName,
                        'email' => $adminEmail,
                        'password' => $adminPassword,
                        'role' => $adminRole,
                        'status' => $adminStatus,
                    ];
                }

                $stmt->close();
            }

            if ($admin && $admin['status'] === 'active' && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['admin_fingerprint'] = admin_get_session_fingerprint();
                header('Location: dashboard.php');
                exit;
            } else {
                $message = 'Invalid email or password.';
            }
        }
    }
}

$csrfToken = $_SESSION['csrf_token'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    body { background: linear-gradient(135deg, #f8efe7 0%, #fffaf2 100%); min-height: 100vh; }
    .card { border: none; border-radius: 1.25rem; box-shadow: 0 18px 40px rgba(0,0,0,0.08); }
    .btn-primary-custom { background: linear-gradient(135deg, #7a1f2d 0%, #4f111b 100%); border: none; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card p-4 p-md-5">
          <h2 class="mb-3 text-center">Admin Login</h2>
          <p class="text-muted text-center">Access the Balochi Wear dashboard</p>
          <?php if ($message !== ''): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
          <?php endif; ?>
          <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required maxlength="100" autocomplete="email">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100">Login</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
