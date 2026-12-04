<?php
define('DATA_FILE', __DIR__ . '/../data/urls.json');

function getUrls(): array
{
    if (!file_exists(DATA_FILE)) {
        return [];
    }
    $data = json_decode(file_get_contents(DATA_FILE), true);
    return is_array($data) ? $data : [];
}

function saveUrls(array $urls): void
{
    $dir = dirname(DATA_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $result = file_put_contents(DATA_FILE, json_encode($urls, JSON_PRETTY_PRINT), LOCK_EX);
    if ($result === false) {
        die("Error: PHP does not have permission to write to " . DATA_FILE);
    }
}



function generateUniqueCode(array $existingUrls, int $length = 6): string
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    do {
        $code = substr(str_shuffle($characters), 0, $length);
    } while (isset($existingUrls[$code]));

    return $code;
}
