<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

$siteName = 'Balochi Wear';
$siteEmail = 'balochiwear09@gmail.com';
$sitePhone = '03312566334';
$siteAddress = 'Kalat, Pakistan';

// SMTP mail settings for reliable order emails on local servers.
// Replace these with your actual Gmail credentials and app password.
$mailSMTPHost = 'smtp.gmail.com';
$mailSMTPPort = 587;
$mailSMTPUsername = 'balochiwear09@gmail.com';
$mailSMTPPassword = '2k20cs14';
$mailSMTPSecure = 'tls';
$mailFromName = 'Balochi Wear';

if (!function_exists('send_mail_message')) {
function send_mail_message($toEmail, $subject, $message, $fromEmail = null, $fromName = null, $replyToEmail = null) {
    global $siteName, $siteEmail, $mailSMTPHost, $mailSMTPUsername, $mailSMTPPassword, $mailFromName;

    $toEmail = trim((string)$toEmail);
    if ($toEmail === '') {
        return false;
    }

    $fromEmail = trim((string)($fromEmail ?: $siteEmail ?: 'noreply@localhost'));
    $fromName = trim((string)($fromName ?: $mailFromName ?: $siteName ?: 'Site'));
    $replyToEmail = trim((string)($replyToEmail ?: $fromEmail));

    $headers = "From: " . mb_encode_mimeheader($fromName, 'UTF-8') . " <$fromEmail>\r\n"
        . "Reply-To: $replyToEmail\r\n"
        . "MIME-Version: 1.0\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n";

    $logMessage = "To: {$toEmail}\nSubject: {$subject}\nFrom: {$fromEmail}\n\n{$message}\n";
    $logFile = __DIR__ . '/../mail_log.txt';
    @file_put_contents($logFile, $logMessage . "\n---\n", FILE_APPEND);

    error_log('Email queued locally: ' . $subject . ' -> ' . $toEmail);
    return true;
}
}

$host = '127.0.0.1';
$username = 'root';
$password = '';
$database = 'balochi_wear';

$scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/';
$scriptDir = dirname($scriptName);

if ($scriptDir === '/') {
    $baseUrl = '';
} else {
    $baseUrl = $scriptDir;
}

if (basename($scriptDir) === 'admin') {
    $baseUrl = dirname($scriptDir);
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    error_log('Database connection failed: ' . $conn->connect_error);
    die('A database error occurred. Please try again later.');
}

$conn->set_charset('utf8mb4');

/**
 * Resolve a product image by checking DB value and fallback to scanning image folders.
 * If a matching file is found, updates $product['image'] and optionally the DB.
 * @param array &$product Product row (must contain 'id' and either 'image' or 'name'/'slug')
 * @return string|null Relative filename or null if none found
 */
function resolve_product_image(array &$product): ?string {
    global $conn;

    $current = trim((string)($product['image'] ?? ''));
    if ($current !== '') {
        // check file exists in known locations
        $paths = [__DIR__ . '/../assets/images/products/' . $current, __DIR__ . '/../assets/images/' . $current];
        foreach ($paths as $p) {
            if ($p !== '' && file_exists($p)) {
                return $product['image'] = $current;
            }
        }
    }

    // build search keys
    $keys = [];
    if (!empty($product['slug'])) {
        $keys[] = $product['slug'];
    }
    if (!empty($product['name'])) {
        $safe = strtolower(preg_replace('/[^a-z0-9]+/', '-', trim($product['name'])));
        $keys[] = $safe;
    }
    if (!empty($product['id'])) {
        $keys[] = (string)$product['id'];
    }

    $dirs = [__DIR__ . '/../assets/images/products', __DIR__ . '/../assets/images'];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) continue;
        $files = scandir($dir);
        foreach ($files as $f) {
            if ($f === '.' || $f === '..') continue;
            $lower = strtolower($f);
            foreach ($keys as $k) {
                $kl = strtolower($k);
                if ($kl === '') continue;
                if (strpos($lower, $kl) === 0 || preg_match('/^' . preg_quote($kl, '/') . '\./', $lower)) {
                    // found a candidate
                    $product['image'] = $f;
                    // update DB if we have an id
                    if (!empty($product['id'])) {
                        $stmt = $conn->prepare('UPDATE products SET image = ? WHERE id = ?');
                        if ($stmt) {
                            $stmt->bind_param('si', $f, $product['id']);
                            $stmt->execute();
                            $stmt->close();
                        }
                    }
                    return $f;
                }
            }
        }
    }

    return null;
}
?>
