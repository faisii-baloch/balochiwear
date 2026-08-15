<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

$tableExists = [];
foreach (['services', 'contacts', 'newsletter', 'orders'] as $table) {
    $check = $conn->query("SHOW TABLES LIKE '$table'");
    $tableExists[$table] = $check && $check->num_rows > 0;
}

$serviceCount = $tableExists['services'] ? (int) ($conn->query('SELECT COUNT(*) AS total FROM services')->fetch_assoc()['total'] ?? 0) : 0;
$messageCount = $tableExists['contacts'] ? (int) ($conn->query('SELECT COUNT(*) AS total FROM contacts')->fetch_assoc()['total'] ?? 0) : 0;
$subscriberCount = $tableExists['newsletter'] ? (int) ($conn->query('SELECT COUNT(*) AS total FROM newsletter')->fetch_assoc()['total'] ?? 0) : 0;
$orderCount = $tableExists['orders'] ? (int) ($conn->query('SELECT COUNT(*) AS total FROM orders')->fetch_assoc()['total'] ?? 0) : 0;

$latestMessages = $tableExists['contacts'] ? $conn->query('SELECT full_name, email, subject, created_at FROM contacts ORDER BY created_at DESC LIMIT 5') : false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    body { background: #f8f4ee; min-height: 100vh; }
    .sidebar { min-height: 100vh; background: linear-gradient(135deg, #7a1f2d 0%, #4f111b 100%); }
    .nav-link { color: #fff; border-radius: 0.75rem; }
    .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.16); }
    .card { border: none; border-radius: 1rem; box-shadow: 0 12px 30px rgba(0,0,0,0.06); transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .card:hover { transform: translateY(-4px); box-shadow: 0 16px 34px rgba(0,0,0,0.12); }
    .stat-icon { width: 48px; height: 48px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: rgba(122,31,45,0.1); color: #7a1f2d; }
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
            <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="services.php"><i class="fa-solid fa-list me-2"></i>Services</a></li>
            <li class="nav-item"><a class="nav-link" href="products.php"><i class="fa-solid fa-box-open me-2"></i>Products</a></li>
            <li class="nav-item"><a class="nav-link" href="messages.php"><i class="fa-solid fa-envelope me-2"></i>Messages</a></li>
            <li class="nav-item"><a class="nav-link" href="users.php"><i class="fa-solid fa-users me-2"></i>Users</a></li>
            <li class="nav-item"><a class="nav-link" href="subscribers.php"><i class="fa-solid fa-envelope-open-text me-2"></i>Newsletter</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
          </ul>
        </div>
      </aside>

      <main class="col-md-9 col-lg-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h2 class="fw-bold mb-1">Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
          </div>
          <a href="logout.php" class="btn btn-outline-danger">Logout</a>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card p-3">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="text-muted mb-1">Total Services</p>
                  <h3 class="fw-bold mb-0"><?php echo $serviceCount; ?></h3>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-list"></i></div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card p-3">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="text-muted mb-1">Total Messages</p>
                  <h3 class="fw-bold mb-0"><?php echo $messageCount; ?></h3>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-envelope"></i></div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card p-3">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="text-muted mb-1">Total Subscribers</p>
                  <h3 class="fw-bold mb-0"><?php echo $subscriberCount; ?></h3>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card p-3">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <p class="text-muted mb-1">Total Orders</p>
                  <h3 class="fw-bold mb-0"><?php echo $orderCount; ?></h3>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-cart-shopping"></i></div>
              </div>
            </div>
          </div>
        </div>

        <div class="card p-4">
          <h4 class="mb-3">Latest Contact Messages</h4>
          <?php if ($latestMessages && $latestMessages->num_rows > 0): ?>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = $latestMessages->fetch_assoc()): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                      <td><?php echo htmlspecialchars($row['email']); ?></td>
                      <td><?php echo htmlspecialchars($row['subject']); ?></td>
                      <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted mb-0">No contact messages yet.</p>
          <?php endif; ?>
        </div>
      </main>
    </div>
  </div>
</body>
</html>
