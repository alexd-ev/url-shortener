<!DOCTYPE html>
<html lang="en-AU">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description"
            content="A simple URL shortener that allows users to shorten long URLs and track click statistics.">
        <title>URL Shortener</title>
        <style>
            body {
                font-family: sans-serif;
                max-width: 700px;
                margin: 50px auto;
                padding: 0 15px;
            }

            input[type="url"] {
                width: 70%;
                padding: 8px;
            }

            button {
                padding: 8px 15px;
                cursor: pointer;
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

            .toggle-btn {
                margin-top: 20px;
                background: #f0f0f0;
                border: 1px solid #ccc;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }

            th,
            td {
                text-align: left;
                padding: 8px;
                border-bottom: 1px solid #ddd;
                word-break: break-all;
            }

            th {
                background-color: #f8f8f8;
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

        <!-- Toggle Button -->
        <div>
            <button type="button" class="toggle-btn" onclick="toggleUrls()">
                View Shortened URLs (<?= count($savedUrls) ?>)
            </button>
        </div>

        <!-- Hidden Table of Saved URLs -->
        <div id="urls-table" style="display: none;">
            <?php if (empty($savedUrls)): ?>
                <p>No URLs have been shortened yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Short URL</th>
                            <th>Original URL</th>
                            <th>Clicks</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($savedUrls as $code => $data): ?>
                            <?php $fullShortUrl = $baseUrl . '/' . $code; ?>
                            <tr>
                                <td><a href="<?= htmlspecialchars($fullShortUrl) ?>"
                                        target="_blank"><?= htmlspecialchars($code) ?></a>
                                </td>
                                <td><?= htmlspecialchars($data['long_url']) ?></td>
                                <td><?= (int) $data['clicks'] ?></td>
                                <td><?= htmlspecialchars($data['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <script>
            function toggleUrls() {
                const table = document.getElementById('urls-table');
                const btn = document.querySelector('.toggle-btn');
                if (table.style.display === 'none') {
                    table.style.display = 'block';
                    btn.textContent = 'Hide Shortened URLs (<?= count($savedUrls) ?>)';
                } else {
                    table.style.display = 'none';
                    btn.textContent = 'View Shortened URLs (<?= count($savedUrls) ?>)';
                }
            }
        </script>
    </body>

</html>