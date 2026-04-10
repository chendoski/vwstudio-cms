<?php $files = $files ?? []; ?>
<?php if (empty($files)): ?>
  <div class="text-muted">No files in this folder yet.</div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-3" id="files-sortable" data-sortable="files">
    <?php foreach ($files as $f): ?>
      <?php $isImg = isset($f['mime']) && str_starts_with((string)$f['mime'], 'image/'); ?>
      <div class="col" data-file-id="<?= (int)$f['id'] ?>">
        <div class="card h-100 position-relative">
          <span class="drag-handle position-absolute top-0 end-0 m-2 text-muted" style="cursor: grab;" title="Drag to reorder" aria-label="Drag to reorder">⋮⋮⋮⋮</span>
          <div class="ratio ratio-4x3 bg-light">
            <?php if ($isImg): ?>
              <img src="/admin/content/files/thumb/<?= (int)$f['id'] ?>?s=360" alt="<?= esc($f['alt'] ?? '') ?>" style="object-fit:cover" />
            <?php else: ?>
              <div class="d-flex align-items-center justify-content-center">
                <span class="text-muted fw-semibold"><?= esc(strtoupper((string)($f['extension'] ?? 'FILE'))) ?></span>
              </div>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <div class="fw-semibold text-truncate" title="<?= esc($f['original_name'] ?? '') ?>"><?= esc($f['original_name'] ?? '') ?></div>
            <div class="text-muted small text-truncate" title="<?= esc($f['title'] ?? '') ?>"><?= esc($f['title'] ?? '') ?></div>
          </div>
          <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted"><?= number_format(((int)($f['size'] ?? 0))/1024, 1) ?> KB</small>
            <div class="btn-group btn-group-sm" role="group">
              <a class="btn btn-outline-secondary" href="/admin/content/files/raw/<?= (int)$f['id'] ?>" target="_blank" rel="noopener">View</a>
              <a class="btn btn-outline-primary" href="#" data-edit-file="<?= (int)$f['id'] ?>">Edit</a>
              <a class="btn btn-outline-danger" href="#" data-delete-file="<?= (int)$f['id'] ?>">Del</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
