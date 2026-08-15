<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

$message = '';
$search = trim($_GET['search'] ?? '');

$sql = 'SELECT * FROM users';
if ($search !== '') {
    $sql .= ' WHERE full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ?';
}
$sql .= ' ORDER BY created_at DESC';

$stmt = $conn->prepare($sql);
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt->bind_param('ssss', $like, $like, $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    body { background: #f8f4ee; min-height: 100vh; }
    .sidebar { min-height: 100vh; background: linear-gradient(135deg, #7a1f2d 0%, #4f111b 100%); }
    .nav-link { color: #fff; border-radius: 0.75rem; }
    .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.16); }
    .card { border: none; border-radius: 1rem; box-shadow: 0 12px 30px rgba(0,0,0,0.06); }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <aside class="col-md-3 col-lg-2 px-0 sidebar text-white">
        <div class="p-4">
          <h4 class="fw-bold"><i class="fa-solid fa-diamond me-2"></i>Balochi Wear</h4>
          <p class="small text-white-50 mt-3">Admin Panel</p>
          <ul class="nav flex-column mt-4">
            <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="services.php"><i class="fa-solid fa-list me-2"></i>Services</a></li>
            <li class="nav-item"><a class="nav-link" href="products.php"><i class="fa-solid fa-box-open me-2"></i>Products</a></li>
            <li class="nav-item"><a class="nav-link" href="messages.php"><i class="fa-solid fa-envelope me-2"></i>Messages</a></li>
            <li class="nav-item"><a class="nav-link active" href="users.php"><i class="fa-solid fa-users me-2"></i>Users</a></li>
            <li class="nav-item"><a class="nav-link" href="subscribers.php"><i class="fa-solid fa-envelope-open-text me-2"></i>Newsletter</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
          </ul>
        </div>
      </aside>

      <main class="col-md-9 col-lg-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h2 class="fw-bold mb-1">Users</h2>
            <p class="text-muted mb-0">Search and review registered users</p>
          </div>
        </div>

        <?php if ($message !== ''): ?>
          <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="card p-4">
          <form method="get" class="row g-2 mb-3">
            <div class="col-md-10">
              <input type="text" name="search" class="form-control" placeholder="Search users by name, email, phone or address" value="<?php echo htmlspecialchars($search); ?>">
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
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Address</th>
                  <th>Status</th>
                  <th>Created Date</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($result->num_rows > 0): ?>
                  <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                      <td><?php echo (int)$row['id']; ?></td>
                      <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                      <td><?php echo htmlspecialchars($row['email']); ?></td>
                      <td><?php echo htmlspecialchars($row['phone'] ?? '-'); ?></td>
                      <td><?php echo htmlspecialchars($row['address'] ?? '-'); ?></td>
                      <td>
                        <span class="badge bg-<?php echo $row['status'] === 'active' ? 'success' : 'secondary'; ?>">
                          <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                      </td>
                      <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr><td colspan="7" class="text-center text-muted">No users found.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
