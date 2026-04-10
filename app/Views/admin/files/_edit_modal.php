<?php $f = $file ?? []; ?>
<form data-file-edit-form="<?= (int)($f['id'] ?? 0) ?>">
  <div class="modal-header">
    <h5 class="modal-title">Edit File</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
  </div>
  <div class="modal-body">
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label">Filename</label>
        <input type="text" class="form-control" name="original_name" value="<?= esc($f['original_name'] ?? '') ?>">
        <div class="form-text">Renaming will keep the old file but store a new internal name.</div>
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label">Title</label>
        <input type="text" class="form-control" name="title" value="<?= esc($f['title'] ?? '') ?>">
      </div>
      <div class="col-12 col-md-6">
        <label class="form-label">Alt</label>
        <input type="text" class="form-control" name="alt" value="<?= esc($f['alt'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Caption</label>
        <textarea class="form-control" name="caption" rows="3"><?= esc($f['caption'] ?? '') ?></textarea>
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_public" value="1" id="is_public" <?= ((int)($f['is_public'] ?? 1) === 1) ? 'checked' : '' ?>>
          <label class="form-check-label" for="is_public">Public (future: controls public URLs)</label>
        </div>
      </div>

        <hr>
        <div class="col-sm-6">
            <div class="mb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <label class="form-label mb-1">Resize</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="img-lock-ratio" checked>
                        <label class="form-check-label small text-muted" for="img-lock-ratio">Lock ratio</label>
                    </div>
                </div>
                <div class="row g-2 align-items-end">
                    <div class="col-6">
                        <label class="form-label small mb-1">Width (px)</label>
                        <input type="number" class="form-control" id="img-width" name="resize_width" min="1" step="1">
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-1">Height (px)</label>
                        <input type="number" class="form-control" id="img-height" name="resize_height" min="1" step="1">
                    </div>
                </div>

                <div class="form-text">
                    Current: <span id="img-current-dims">—</span>
                </div>

                <!-- optional: choose behavior -->
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="img-resize-only-down" name="resize_only_down" value="1" checked>
                    <label class="form-check-label" for="img-resize-only-down">
                        Only shrink (prevent upscaling)
                    </label>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <img id="img-preview"
                 src="<?= base_url(); ?>admin/content/files/raw/<?= esc($f['id']) ?>?v=<?= time() ?>"
                 class="img-fluid rounded border">

        </div>
        </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-primary" type="submit">Save</button>
  </div>
</form>
