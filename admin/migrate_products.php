<?php
require_once __DIR__ . '/../includes/config.php';
$sqlFile = __DIR__ . '/../database/seed_products.sql';
if (!file_exists($sqlFile)) {
    echo "SQL file not found: $sqlFile";
    exit;
}
$sql = file_get_contents($sqlFile);
if ($conn->multi_query($sql)) {
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    echo "Migration completed successfully.";
} else {
    echo "Migration failed: " . $conn->error;
}
?>
