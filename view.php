<!DOCTYPE html>
<html lang="en-AU">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description"
            content="URL Shortener project that allows users to shorten long URLs and track click statistics.">
        <title>URL Shortener</title>
        <style>
            body {
                font-family: sans-serif;
                max-width: 500px;
                margin: 50px auto;
            }

            input[type="url"] {
                width: 75%;
                padding: 8px;
            }

            button {
                padding: 8px 15px;
            }

            .result {
                margin-top: 20px;
                padding: 10px;
                background: #e8f5e9;
            }

            .error {
                margin-top: 20px;
                color: red;
            }
        </style>
    </head>

    <body>
        <h2>URL Shortener</h2>
        <form method="POST">
            <input type="url" name="long_url" placeholder="https://example.com"
                required>
            <button type="submit">Shorten</button>
        </form>

        <?php if (!empty($shortUrl)): ?>
            <div class="result">
                Short URL: <a href="<?= htmlspecialchars($shortUrl) ?>"
                    target="_blank"><?= htmlspecialchars($shortUrl) ?></a>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
    </body>

</html>