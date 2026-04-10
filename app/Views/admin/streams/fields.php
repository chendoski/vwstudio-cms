<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

    <div class="row g-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="text-muted">Manage fields for</div>
                            <div class="fw-semibold">
                                <?= esc($stream['name']) ?>
                                <span class="text-muted">(<code><?= esc($stream['slug']) ?></code>)</span>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-secondary" href="/admin/data/streams/<?= esc($stream['slug']) ?>">Back</a>
                            <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#createFieldModal">
                                Create Field
                            </button>
                        </div>
                    </div>

                    <?php if (! empty($reservedFieldSlugs)): ?>
                        <div class="alert alert-warning">
                            Reserved field slugs for this stream:
                            <?php foreach ($reservedFieldSlugs as $i => $slug): ?>
                                <code><?= esc($slug) ?></code><?= $i < count($reservedFieldSlugs) - 1 ? ', ' : '' ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($assigned)): ?>
                        <div class="alert alert-info">No fields assigned yet.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead>
                                <tr>
                                    <th>Field</th>
                                    <th>Label</th>
                                    <th>Required</th>
                                    <th>Unique</th>
                                    <th class="text-end">Order</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($assigned as $a): ?>
                                    <?php $isReserved = in_array($a['field_slug'] ?? '', $reservedFieldSlugs ?? [], true); ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><code><?= esc($a['field_slug'] ?? '') ?></code></div>
                                            <div class="text-muted small"><?= esc($a['field_type'] ?? '') ?></div>
                                        </td>
                                        <td><?= esc($a['assignment_label'] ?: ($a['field_name'] ?? '')) ?></td>
                                        <td><?= ($a['is_required'] ?? 'no') === 'yes' ? 'Yes' : 'No' ?></td>
                                        <td><?= ($a['is_unique'] ?? 'no') === 'yes' ? 'Yes' : 'No' ?></td>
                                        <td class="text-end"><?= esc((string)($a['sort_order'] ?? 0)) ?></td>
                                        <td class="text-end">
                                            <?php if ($isReserved): ?>
                                                <span class="badge text-bg-secondary">Reserved</span>
                                            <?php else: ?>
                                                <form method="post" action="/admin/data/streams/<?= esc($stream['slug']) ?>/fields/<?= esc((string) $a['assignment_id']) ?>/remove" onsubmit="return confirm('Remove this field from the stream?');" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                    <hr>

                    <h3 class="h6 mb-2">Assign Existing Field</h3>

                    <form method="post" action="/admin/data/streams/<?= esc($stream['slug']) ?>/fields/assign" class="row g-2 align-items-end">
                        <?= csrf_field() ?>

                        <div class="col-12 col-md-5">
                            <label class="form-label">Choose Field</label>
                            <select name="field_id" class="form-select" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($fields as $f): ?>
                                    <option value="<?= esc((string)$f['id']) ?>">
                                        <?= esc($f['name']) ?> (<?= esc($f['type']) ?>) — <?= esc($f['slug']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label">Label (optional)</label>
                            <input name="field_label" class="form-control" placeholder="Overrides field name">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label">Instructions (optional)</label>
                            <input name="instructions" class="form-control" placeholder="Shown under the input">
                        </div>

                        <div class="col-6 col-md-1">
                            <label class="form-label">Req</label>
                            <select name="required" class="form-select">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <div class="col-6 col-md-1">
                            <label class="form-label">Uniq</label>
                            <select name="unique" class="form-select">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <div class="col-6 col-md-1">
                            <label class="form-label">Sort</label>
                            <input name="sort_order" class="form-control" value="0">
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Assign Field</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createFieldModal" tabindex="-1" aria-labelledby="createFieldModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <form method="post" action="/admin/data/streams/<?= esc($stream['slug']) ?>/fields/create-field">
                    <?= csrf_field() ?>

                    <div class="modal-header">
                        <h5 class="modal-title" id="createFieldModalLabel">Create New Field</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="text-muted mb-3">Fields are reusable across streams. You can optionally auto-assign it to this stream.</p>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">Name</label>
                                <input class="form-control" name="name" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Slug</label>
                                <input class="form-control" name="slug" required placeholder="e.g. headline">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Type</label>
                                <select class="form-select" name="type" required>
                                    <option value="">-- Select --</option>
                                    <?php foreach ($types as $t): ?>
                                        <option value="<?= esc($t['type']) ?>"><?= esc($t['label']) ?> (<?= esc($t['type']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Config (JSON, optional)</label>
                                <textarea class="form-control" name="config_json" rows="6" placeholder='{"options":{"a":"A","b":"B"}}'></textarea>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="assign_now" id="assignNow" checked>
                                    <label class="form-check-label" for="assignNow">Assign this field to <strong><?= esc($stream['name']) ?></strong> now</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Create Field</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>