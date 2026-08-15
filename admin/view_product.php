<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Product | Balochi Wear</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card p-4 p-md-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h2>Product Details</h2>
          <p class="text-muted mb-0">Review the product information below.</p>
        </div>
        <a href="products.php" class="btn btn-outline-secondary">Back</a>
      </div>

      <div class="row g-4">
        <div class="col-lg-5">
          <?php
            $imgHtml = '<div class="bg-secondary rounded-4 p-5 text-center text-white">No image available</div>';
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
                    $imgHtml = '<img src="' . $imgUrl . '" class="img-fluid rounded-4" alt="' . htmlspecialchars($product['name']) . '">';
                }
            }
            echo $imgHtml;
          ?>
        </div>
        <div class="col-lg-7">
          <h3><?php echo htmlspecialchars($product['name']); ?></h3>
          <p class="text-muted">Slug: <?php echo htmlspecialchars($product['slug']); ?></p>
          <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
          <p><strong>Price:</strong> PKR <?php echo number_format($product['price'], 2); ?></p>
          <p><strong>Status:</strong> <?php echo htmlspecialchars($product['status']); ?></p>
          <p><strong>Created:</strong> <?php echo htmlspecialchars($product['created_at']); ?></p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
