<?php
include '../includes/config.php';
include 'auth.php';

admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: subscribers.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    $_SESSION['subscriber_message'] = 'Invalid security token.';
    header('Location: subscribers.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM newsletter WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

$_SESSION['subscriber_message'] = 'Subscriber deleted successfully.';
header('Location: subscribers.php');
exit;
