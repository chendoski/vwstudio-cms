<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Installer</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 2rem; }
    .card { border: 1px solid #ddd; border-radius: 12px; padding: 1rem 1.25rem; max-width: 780px; }
    button { padding: .6rem 1rem; border-radius: 10px; border: 1px solid #ccc; background: #111; color: #fff; cursor: pointer; }
  </style>
</head>
<body>
  <h1>Install</h1>
  <div class="card">
    <p>PHP: <strong><?= esc($phpVersion) ?></strong></p>
    <p>This installer will:</p>
    <ol>
      <li>Test DB connection (from .env)</li>
      <li>Run migrations</li>
      <li>Seed roles/permissions + Streams core tables</li>
    </ol>
    <form method="post" action="/install/run">
      <?= csrf_field() ?>
      <button type="submit">Run Install</button>
    </form>
  </div>
</body>
</html>
