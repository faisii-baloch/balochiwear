<?php
// One-time helper: rename uploaded product image and set DB image for a product by name.
// Usage: visit this page while logged in as admin, then remove the file after.
include '../includes/config.php';
include 'auth.php';

admin_require_login();

// Configuration: adjust if different
$currentFilename = '7 - Copy.jpeg';
$desiredFilename = 'balochi-hand-made.jpeg';
$productName = 'Balochi Hand Made';

$dir = realpath(__DIR__ . '/../assets/images/products');
if ($dir === false) {
    // fallback to images folder
    $dir = realpath(__DIR__ . '/../assets/images');
}

$oldPath = $dir . DIRECTORY_SEPARATOR . $currentFilename;
$newPath = $dir . DIRECTORY_SEPARATOR . $desiredFilename;

header('Content-Type: text/plain; charset=utf-8');
echo "Renaming file and updating DB...\n";

if (!file_exists($oldPath)) {
    echo "ERROR: Source file not found: $oldPath\n";
    exit;
}

// Ensure unique filename
$base = pathinfo($desiredFilename, PATHINFO_FILENAME);
$ext = pathinfo($desiredFilename, PATHINFO_EXTENSION);
$counter = 0;
$candidate = $newPath;
while (file_exists($candidate)) {
    $counter++;
    $candidate = $dir . DIRECTORY_SEPARATOR . $base . '-' . $counter . '.' . $ext;
}

if (!rename($oldPath, $candidate)) {
    echo "ERROR: Failed to rename file to: $candidate\n";
    exit;
}

$finalFilename = basename($candidate);
echo "File renamed to: $finalFilename\n";

// Update DB: try matching by exact name first, then by slug fallback
$updated = 0;
$stmt = $conn->prepare('UPDATE products SET image = ? WHERE name = ?');
if ($stmt) {
    $stmt->bind_param('ss', $finalFilename, $productName);
    $stmt->execute();
    $updated = $stmt->affected_rows;
    $stmt->close();
}

if ($updated <= 0) {
    // try slug match (slugify product name)
    $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', trim($productName)));
    $stmt = $conn->prepare('UPDATE products SET image = ? WHERE slug = ?');
    if ($stmt) {
        $stmt->bind_param('ss', $finalFilename, $slug);
        $stmt->execute();
        $updated = $stmt->affected_rows;
        $stmt->close();
    }
}

if ($updated > 0) {
    echo "Database updated for product (rows affected: $updated).\n";
} else {
    echo "WARNING: No database row updated. You may need to update the product image manually:\n";
    echo "UPDATE products SET image = '" . $finalFilename . "' WHERE name = '" . addslashes($productName) . "';\n";
}

echo "Done. Remove this script after use to avoid accidental changes.\n";

?>
