<?php
function handleRedirect(string $code, array &$urls): void
{
    if (isset($urls[$code])) {
        $urls[$code]['clicks']++;
        saveUrls($urls);

        header("Location: " . $urls[$code]['long_url']);
        exit;
    }

    http_response_code(404);
    die("Short URL not found.");
}
