<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Email Template Preview</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 20px; }
    .meta { color: #444; margin-bottom: 16px; }
    code { background: #f3f3f3; padding: 2px 6px; border-radius: 4px; }
    .box { border: 1px solid #ddd; border-radius: 8px; padding: 16px; }
  </style>
</head>
<body>
  <h1>Email Template Preview</h1>
  <div class="meta">
    <div><strong>Slug:</strong> <code><?= esc($template['slug']) ?></code></div>
    <div><strong>Name:</strong> <?= esc($template['name']) ?></div>
    <div><strong>Language:</strong> <?= esc($template['lang'] ?? '') ?></div>
  </div>

  <h2>Subject</h2>
  <div class="box"><?= esc($subject) ?></div>

  <h2 style="margin-top: 20px;">Body (Rendered)</h2>
  <div class="box"><?= $body ?></div>

  <h2 style="margin-top: 20px;">Body (Raw)</h2>
  <div class="box"><pre style="white-space: pre-wrap; margin:0"><?= esc($template['body']) ?></pre></div>
</body>
</html>
