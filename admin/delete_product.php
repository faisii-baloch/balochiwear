<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    $_SESSION['product_message'] = 'Invalid security token.';
    header('Location: products.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare('SELECT image FROM products WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    if ($product) {
        $imageFile = '../assets/images/products/' . basename($product['image']);
        if (!empty($product['image']) && file_exists($imageFile)) {
            @unlink($imageFile);
        }

        $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
}

$_SESSION['product_message'] = 'Product deleted successfully.';
header('Location: products.php');
exit;
