<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';
$errors = [];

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    }

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = trim($_POST['status'] ?? 'active');

    if ($title === '' || strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or less.';
    }
    if ($description === '' || strlen($description) > 1000) {
        $errors[] = 'Description is required and must be 1000 characters or less.';
    }
    if (!in_array($status, ['active', 'inactive'], true)) {
        $errors[] = 'Invalid status.';
    }

    $imageName = $service['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $maxSize = 2 * 1024 * 1024;
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'Only JPG, JPEG, PNG, and WEBP images are allowed.';
        } elseif ($_FILES['image']['size'] > $maxSize) {
            $errors[] = 'Image size must be 2MB or less.';
        } else {
            $dir = '../assets/images/services';
            if (!is_dir($dir)) {
                if (!mkdir($dir, 0777, true) && !is_dir($dir)) {
                    $errors[] = 'Unable to create image directory.';
                }
            }

            if (empty($errors)) {
                $baseName = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
                $safeBase = preg_replace('/[^A-Za-z0-9._-]/', '_', $baseName);
                $safeBase = trim($safeBase, '._-');
                if ($safeBase === '') {
                    $safeBase = 'image';
                }

                $imageName = time() . '_' . strtolower($safeBase) . '.' . $ext;
                $target = $dir . '/' . $imageName;
                $counter = 1;
                while (file_exists($target)) {
                    $imageName = time() . '_' . strtolower($safeBase) . '_' . $counter . '.' . $ext;
                    $target = $dir . '/' . $imageName;
                    $counter++;
                }

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $errors[] = 'Image upload failed.';
                }
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE services SET title = ?, description = ?, image = ?, status = ? WHERE id = ?');
        $stmt->bind_param('ssssi', $title, $description, $imageName, $status, $id);
        if ($stmt->execute()) {
            $_SESSION['service_message'] = 'Service updated successfully.';
            header('Location: services.php');
            exit;
        } else {
            $errors[] = 'Failed to update service.';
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
  <title>Edit Service | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card p-4 p-md-5">
      <h2 class="mb-4">Edit Service</h2>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
              <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($service['title']); ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($service['description']); ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Image</label>
          <input type="file" name="image" class="form-control" accept="image/*">
          <?php if (!empty($service['image'])): ?>
            <img src="../assets/images/services/<?php echo htmlspecialchars($service['image']); ?>" alt="current" class="img-thumbnail mt-2" style="max-width:140px;">
          <?php endif; ?>
        </div>
        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="active" <?php echo $service['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $service['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Service</button>
        <a href="services.php" class="btn btn-outline-secondary ms-2">Cancel</a>
      </form>
    </div>
  </div>
</body>
</html>
