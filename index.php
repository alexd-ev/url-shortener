<?php
require_once __DIR__ . '/src/storage.php';
require_once __DIR__ . '/src/redirect.php';

$urls = getUrls();

// 1. If a short code is in the URL, redirect immediately
if (isset($_GET['code'])) {
    handleRedirect($_GET['code'], $urls);
}

$baseUrl = rtrim("http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']), '/');
$shortUrl = '';
$error = '';
$message = '';

// 2. Handle Delete Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['delete_code'])) {
    $deleteCode = $_POST['delete_code'];
    if (isset($urls[$deleteCode])) {
        unset($urls[$deleteCode]);
        saveUrls($urls);
        $message = "Short URL ($deleteCode) deleted.";
    }
}

// 3. Handle Create Short URL Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['long_url'])) {
    $longUrl = filter_var($_POST['long_url'], FILTER_SANITIZE_URL);

    if (filter_var($longUrl, FILTER_VALIDATE_URL)) {
        $shortCode = generateUniqueCode($urls);

        $urls[$shortCode] = [
            'long_url' => $longUrl,
            'clicks' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        saveUrls($urls);

        $shortUrl = $baseUrl . '/' . $shortCode;
    } else {
        $error = "Please enter a valid URL (including http:// or https://).";
    }
}

// Reverse array so newest links show first in the table
$savedUrls = array_reverse($urls, true);

// 4. Display the HTML page
require_once __DIR__ . '/src/view.php';
