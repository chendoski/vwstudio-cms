<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Blog Post') ?></title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 0; padding: 24px; background:#fafafa; color:#111; }
        .wrap { max-width: 920px; margin: 0 auto; }
        .card { background:#fff; border:1px solid #e6e6e6; border-radius: 12px; padding: 18px; }
        .muted { color:#666; font-size: 14px; }
        a { color: #0b62d6; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="wrap">
    <div style="margin-bottom: 14px;">
        <a href="/blog">&larr; Back to Blog</a>
    </div>

    <div class="card">
        <h1 style="margin:0 0 8px 0;"><?= esc($post['title'] ?? '(Untitled)') ?></h1>
        <div class="muted" style="margin-bottom:16px;">
            <?= esc(($post['updated'] ?? '') ?: ($post['created'] ?? '')) ?>
        </div>

        <div>
            <?php
            // Body may be HTML; render it. If you want strict escaping, swap to esc().
            echo (string)($post['body'] ?? '');
            ?>
        </div>
    </div>
</div>
</body>
</html>
