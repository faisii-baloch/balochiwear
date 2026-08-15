<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('SELECT * FROM contacts WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$messageData = $result->fetch_assoc();
$stmt->close();

if (!$messageData) {
    header('Location: messages.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Contact Message | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card p-4 p-md-5">
      <h2 class="mb-4">Contact Message Details</h2>
      <p><strong>ID:</strong> <?php echo (int)$messageData['id']; ?></p>
      <p><strong>Name:</strong> <?php echo htmlspecialchars($messageData['full_name']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($messageData['email']); ?></p>
      <p><strong>Phone:</strong> <?php echo htmlspecialchars($messageData['phone'] ?? '-'); ?></p>
      <p><strong>Subject:</strong> <?php echo htmlspecialchars($messageData['subject']); ?></p>
      <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($messageData['message'])); ?></p>
      <p><strong>Created Date:</strong> <?php echo htmlspecialchars($messageData['created_at']); ?></p>
      <a href="messages.php" class="btn btn-outline-secondary">Back</a>
    </div>
  </div>
</body>
</html>
