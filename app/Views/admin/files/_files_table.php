<?php $files = $files ?? []; ?>
<?php if (empty($files)): ?>
  <div class="text-muted">No files in this folder yet.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th style="width: 28px;"></th>
          <th style="width: 72px;"></th>
          <th>File</th>
          <th class="text-nowrap">Size</th>
          <th class="text-nowrap">Updated</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="files-sortable" data-sortable="files">
      <?php foreach ($files as $f): ?>
        <tr data-file-id="<?= (int)$f['id'] ?>">
          <td class="text-muted" style="cursor: grab;">
            <span class="drag-handle" title="Drag to reorder" aria-label="Drag to reorder">⋮⋮⋮⋮</span>
          </td>
          <td>
            <?php if (isset($f['mime']) && str_starts_with((string)$f['mime'], 'image/')): ?>
              <img class="rounded border" style="width:64px;height:64px;object-fit:cover" src="/admin/content/files/thumb/<?= (int)$f['id'] ?>?s=128" alt="<?= esc($f['alt'] ?? '') ?>">
            <?php else: ?>
              <div class="rounded border bg-light d-flex align-items-center justify-content-center" style="width:64px;height:64px;">
                <span class="text-muted small"><?= esc(strtoupper((string)($f['extension'] ?? 'FILE'))) ?></span>
              </div>
            <?php endif; ?>
          </td>
          <td>
            <div class="fw-semibold"><?= esc($f['original_name'] ?? '') ?></div>
            <div class="text-muted small"><?= esc($f['title'] ?? '') ?></div>
          </td>
          <td class="text-nowrap"><?= number_format(((int)($f['size'] ?? 0))/1024, 1) ?> KB</td>
          <td class="text-nowrap text-muted small"><?= esc($f['updated_at'] ?? $f['created_at'] ?? '') ?></td>
          <td class="text-end text-nowrap">
            <a href="/admin/content/files/raw/<?= (int)$f['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener">View</a>
            <a href="#" class="btn btn-sm btn-outline-primary" data-edit-file="<?= (int)$f['id'] ?>">Edit</a>
            <a href="#" class="btn btn-sm btn-outline-danger" data-delete-file="<?= (int)$f['id'] ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
