<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: services.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    $_SESSION['service_message'] = 'Invalid security token.';
    header('Location: services.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare('SELECT image FROM services WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();
    $stmt->close();

    if ($service) {
        $stmt = $conn->prepare('DELETE FROM services WHERE id = ?');
        $stmt->bind_param('i', $id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $imageFile = '../assets/images/services/' . basename($service['image']);
            if (!empty($service['image']) && file_exists($imageFile)) {
                @unlink($imageFile);
            }
            $_SESSION['service_message'] = 'Service deleted successfully.';
        } else {
            $_SESSION['service_message'] = 'Failed to delete service.';
        }
        $stmt->close();
    } else {
        $_SESSION['service_message'] = 'Service not found.';
    }
}

header('Location: services.php');
exit;
