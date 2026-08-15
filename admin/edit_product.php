<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errors = [];

$stmt = $conn->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    }

    $name = trim($_POST['name'] ?? $product['name']);
    $slug = trim($_POST['slug'] ?? $product['slug']);
    $description = trim($_POST['description'] ?? $product['description']);
    $price = trim($_POST['price'] ?? $product['price']);
    $status = trim($_POST['status'] ?? $product['status']);
    $imageName = $product['image'];

    if ($name === '' || strlen($name) > 255) {
        $errors[] = 'Name is required and must be 255 characters or less.';
    }
    if ($slug === '' || strlen($slug) > 255 || !preg_match('/^[a-z0-9-]+$/', $slug)) {
        $errors[] = 'Slug is required, must be lowercase, and can only contain letters, numbers, and hyphens.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (!is_numeric($price) || (float)$price < 0) {
        $errors[] = 'Price must be a number greater than or equal to zero.';
    }
    if (!in_array($status, ['active', 'inactive'], true)) {
        $errors[] = 'Invalid status.';
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $maxSize = 2 * 1024 * 1024;
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'Only JPG, JPEG, PNG, and WEBP images are allowed.';
        } elseif ($_FILES['image']['size'] > $maxSize) {
            $errors[] = 'Image size must be 2MB or less.';
        } else {
            $dir = '../assets/images';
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
                } else {
                  if (!empty($product['image'])) {
                    $old1 = __DIR__ . '/../assets/images/products/' . basename($product['image']);
                    $old2 = __DIR__ . '/../assets/images/' . basename($product['image']);
                    if (file_exists($old1)) { @unlink($old1); }
                    if (file_exists($old2)) { @unlink($old2); }
                  }
                }
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE products SET name = ?, slug = ?, description = ?, price = ?, image = ?, status = ? WHERE id = ?');
        $priceValue = (float)$price;
        // types: name(s), slug(s), description(s), price(d), image(s), status(s), id(i)
        $stmt->bind_param('sssdssi', $name, $slug, $description, $priceValue, $imageName, $status, $id);
        if ($stmt->execute()) {
            $_SESSION['product_message'] = 'Product updated successfully.';
            header('Location: products.php');
            exit;
        }
        $errors[] = 'Failed to update product.';
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card p-4 p-md-5">
      <h2 class="mb-4">Edit Product</h2>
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
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name ?? $product['name']); ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Slug</label>
          <input type="text" name="slug" class="form-control" value="<?php echo htmlspecialchars($slug ?? $product['slug']); ?>" required>
          <div class="form-text">Lowercase letters, numbers, and hyphens only.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($description ?? $product['description']); ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Price</label>
          <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($price ?? $product['price']); ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <?php
            if (!empty($product['image'])) {
              $imgName = $product['image'];
              $file1 = __DIR__ . '/../assets/images/products/' . $imgName;
              $file2 = __DIR__ . '/../assets/images/' . $imgName;
              if (file_exists($file1)) {
                $imgUrl = '../assets/images/products/' . rawurlencode($imgName);
              } elseif (file_exists($file2)) {
                $imgUrl = '../assets/images/' . rawurlencode($imgName);
              } else {
                $imgUrl = '';
              }

              if ($imgUrl !== '') {
                echo '<img src="' . $imgUrl . '" alt="current" class="img-thumbnail mt-2" style="max-width:140px;">';
              }
            }
            ?>
        </div>
        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="active" <?php echo ($status ?? $product['status']) === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo ($status ?? $product['status']) === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="products.php" class="btn btn-outline-secondary ms-2">Cancel</a>
      </form>
    </div>
  </div>
</body>
</html>
