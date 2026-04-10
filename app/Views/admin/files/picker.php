<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .img-tile { cursor: pointer; }
    .img-tile:hover { outline: 2px solid rgba(13,110,253,.5); }
    .thumb { width: 100%; height: 120px; object-fit: cover; background: #f8f9fa; }
  </style>
</head>
<body class="p-3">
  <form class="mb-3" method="get">
    <div class="input-group">
      <input class="form-control" name="q" value="<?= esc($q ?? '') ?>" placeholder="Search images...">
      <button class="btn btn-outline-secondary">Search</button>
    </div>
  </form>

  <div class="row g-2">
    <?php if (empty($files)): ?>
      <div class="col-12"><div class="text-muted">No images found.</div></div>
    <?php else: ?>
      <?php foreach ($files as $f): ?>
        <div class="col-6 col-md-3 col-lg-2">
          <div class="border rounded p-1 img-tile" data-url="/admin/content/files/download/<?= (int)$f['id'] ?>">
            <img class="thumb rounded" src="/admin/content/files/thumb/<?= (int)$f['id'] ?>?s=240" alt="">
            <div class="small text-truncate mt-1"><?= esc(($f['title'] ?? '') !== '' ? $f['title'] : $f['original_name']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

<script>
document.addEventListener('click', (e) => {
  const tile = e.target.closest('.img-tile');
  if (!tile) return;
  const url = tile.getAttribute('data-url');
  window.parent.postMessage({ type: 'cms-file-picked', url }, '*');
});
</script>
</body>
</html>
