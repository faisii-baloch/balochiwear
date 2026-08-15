<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

$message = '';
if (isset($_SESSION['subscriber_message'])) {
    $message = $_SESSION['subscriber_message'];
    unset($_SESSION['subscriber_message']);
}

$search = trim($_GET['search'] ?? '');
$tableExists = false;
$check = $conn->query("SHOW TABLES LIKE 'newsletter'");
if ($check && $check->num_rows > 0) {
    $tableExists = true;
}

$result = false;
if ($tableExists) {
    $sql = 'SELECT * FROM newsletter';
    if ($search !== '') {
        $sql .= ' WHERE email LIKE ?';
    }
    $sql .= ' ORDER BY created_at DESC';

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        if ($search !== '') {
            $like = '%' . $search . '%';
            $stmt->bind_param('s', $like);
        }
        if ($stmt->execute()) {
            $result = $stmt->get_result();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Newsletter Subscribers | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold mb-1">Newsletter Subscribers</h2>
        <p class="text-muted mb-0">Manage subscribed emails</p>
      </div>
      <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <?php if ($message !== ''): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card p-4">
      <form method="get" class="row g-2 mb-3">
        <div class="col-md-10">
          <input type="text" name="search" class="form-control" placeholder="Search subscriber email" value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100">Search</button>
        </div>
      </form>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Email</th>
              <th>Status</th>
              <th>Created Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?php echo (int)$row['id']; ?></td>
                  <td><?php echo htmlspecialchars($row['email']); ?></td>
                  <td><?php echo htmlspecialchars($row['status']); ?></td>
                  <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                  <td>
                    <form method="post" action="delete_subscriber.php" class="d-inline" onsubmit="return confirm('Delete this subscriber?')">
                      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                      <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center text-muted">No subscribers found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
