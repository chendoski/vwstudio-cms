<?php $files = $files ?? []; $q = $q ?? ''; ?>
<?php if (trim($q) === ''): ?>
  <div class="text-muted">Type to search.</div>
<?php elseif (empty($files)): ?>
  <div class="text-muted">No results for "<?= esc($q) ?>".</div>
<?php else: ?>
  <div class="list-group">
  <?php foreach ($files as $f): ?>
    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-3" style="min-width:0;">
        <?php if (isset($f['mime']) && str_starts_with((string)$f['mime'], 'image/')): ?>
          <img class="rounded border" style="width:44px;height:44px;object-fit:cover" src="/admin/content/files/thumb/<?= (int)$f['id'] ?>?s=96" alt="">
        <?php else: ?>
          <div class="rounded border bg-light d-flex align-items-center justify-content-center" style="width:44px;height:44px;">
            <span class="text-muted small"><?= esc(strtoupper((string)($f['extension'] ?? 'FILE'))) ?></span>
          </div>
        <?php endif; ?>
        <div style="min-width:0;">
          <div class="fw-semibold text-truncate" title="<?= esc($f['original_name'] ?? '') ?>"><?= esc($f['original_name'] ?? '') ?></div>
          <div class="text-muted small text-truncate" title="<?= esc($f['title'] ?? '') ?>"><?= esc($f['title'] ?? '') ?><?= !empty($f['alt']) ? ' • alt: ' . esc($f['alt']) : '' ?></div>
        </div>
      </div>
      <div class="btn-group btn-group-sm" role="group">
        <a class="btn btn-outline-secondary" href="/admin/content/files/raw/<?= (int)$f['id'] ?>" target="_blank" rel="noopener">View</a>
        <a href="#" class="btn btn-outline-primary" data-edit-file="<?= (int)$f['id'] ?>">Edit</a>
          <a class="btn btn-outline-danger" href="#" data-delete-file="<?= (int)$f['id'] ?>">Delete</a>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
