<?php
require_once 'storage.php';
require_once 'redirect.php';

$urls = getUrls();

// 1. If a short code is in the URL, redirect immediately
if (isset($_GET['code'])) {
    handleRedirect($_GET['code'], $urls);
}

// Build the base URL once so both the form result and the table can use it
$baseUrl = rtrim("http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']), '/');

// 2. Handle form submission
$shortUrl = '';
$error = '';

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

// 3. Display the HTML page
require_once 'view.php';
