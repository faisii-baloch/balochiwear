<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('SELECT * FROM services WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();
$stmt->close();

if (!$service) {
    header('Location: services.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Service | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card p-4 p-md-5">
      <h2 class="mb-4">Service Details</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <?php if (!empty($service['image'])): ?>
            <img src="../assets/images/services/<?php echo htmlspecialchars($service['image']); ?>" alt="service" class="img-fluid rounded shadow-sm">
          <?php else: ?>
            <div class="alert alert-secondary">No image available.</div>
          <?php endif; ?>
        </div>
        <div class="col-md-8">
          <p><strong>Service ID:</strong> <?php echo (int)$service['id']; ?></p>
          <p><strong>Title:</strong> <?php echo htmlspecialchars($service['title']); ?></p>
          <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
          <p><strong>Status:</strong> <?php echo htmlspecialchars($service['status']); ?></p>
          <p><strong>Created Date:</strong> <?php echo htmlspecialchars($service['created_at']); ?></p>
          <a href="services.php" class="btn btn-outline-secondary">Back</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
