<?php $files = $files ?? []; ?>
<?php if (empty($files)): ?>
  <div class="text-muted">No files in this folder yet.</div>
<?php else: ?>
  <style>
    .files-cols { column-gap: 1rem; }
    @media (min-width: 576px) { .files-cols { column-count: 2; } }
    @media (min-width: 992px) { .files-cols { column-count: 3; } }
    @media (min-width: 1400px) { .files-cols { column-count: 4; } }
    .files-col-item { break-inside: avoid; margin-bottom: 1rem; }
  </style>

  <div class="files-cols" id="files-sortable" data-sortable="files">
    <?php foreach ($files as $f): ?>
      <?php $isImg = isset($f['mime']) && str_starts_with((string)$f['mime'], 'image/'); ?>
      <div class="files-col-item" data-file-id="<?= (int)$f['id'] ?>">
        <div class="card position-relative">
          <span class="drag-handle position-absolute top-0 end-0 m-2 text-muted" style="cursor: grab;" title="Drag to reorder" aria-label="Drag to reorder">⋮⋮</span>
          <?php if ($isImg): ?>
            <img class="card-img-top" src="/admin/content/files/thumb/<?= (int)$f['id'] ?>?s=420" alt="<?= esc($f['alt'] ?? '') ?>" style="object-fit:cover; max-height: 220px;">
          <?php endif; ?>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div class="min-width-0" style="min-width:0;">
                <div class="fw-semibold text-truncate" title="<?= esc($f['original_name'] ?? '') ?>"><?= esc($f['original_name'] ?? '') ?></div>
                <div class="text-muted small text-truncate" title="<?= esc($f['title'] ?? '') ?>"><?= esc($f['title'] ?? '') ?></div>
              </div>
              <span class="badge text-bg-light"><?= esc(strtoupper((string)($f['extension'] ?? 'FILE'))) ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <small class="text-muted"><?= number_format(((int)($f['size'] ?? 0))/1024, 1) ?> KB</small>
              <div class="btn-group btn-group-sm" role="group">
                <a class="btn btn-outline-secondary" href="/admin/content/files/raw/<?= (int)$f['id'] ?>" target="_blank" rel="noopener">View</a>
                <a class="btn btn-outline-primary" href="#" data-edit-file="<?= (int)$f['id'] ?>">Edit</a>
                <a class="btn btn-outline-danger" href="#" data-delete-file="<?= (int)$f['id'] ?>">Delete</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
