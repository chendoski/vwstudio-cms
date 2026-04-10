<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-0">Fields</h1>
            <div class="text-muted"><?= esc($form['name']) ?></div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/admin/content/forms/<?= (int) $form['id'] ?>/edit">Edit Form</a>
            <a class="btn btn-outline-secondary" href="/admin/content/forms">Back to Forms</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <strong>Add Field</strong>
        </div>
        <div class="card-body">
            <form method="post" action="/admin/content/forms/<?= (int) $form['id'] ?>/fields/create">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Label</label>
                        <input class="form-control" name="label" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Slug</label>
                        <input class="form-control" name="slug" placeholder="name">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type" required>
                            <option value="text">Text</option>
                            <option value="email">Email</option>
                            <option value="textarea">Textarea</option>
                            <option value="select">Select</option>
                            <option value="checkbox">Checkbox</option>
                            <option value="tel">Telephone</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort Order</label>
                        <input class="form-control" type="number" name="sort_order" value="0">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Placeholder</label>
                        <input class="form-control" name="placeholder">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Default Value</label>
                        <input class="form-control" name="default_value">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Help Text</label>
                        <input class="form-control" name="help_text">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Options</label>
                        <textarea class="form-control" name="options" rows="4" placeholder="For select/checkbox fields, one per line.&#10;Example:&#10;general=General Inquiry&#10;support=Support"></textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_required" value="1" id="isRequired">
                            <label class="form-check-label" for="isRequired">Required</label>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary mt-3" type="submit">Add Field</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <strong>Existing Fields</strong>
        </div>
        <div class="card-body">
            <?php if (empty($fields)): ?>
                <div class="alert alert-info mb-0">No fields added yet.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Label</th>
                            <th>Slug</th>
                            <th>Type</th>
                            <th>Required</th>
                            <th>Order</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($fields as $field): ?>
                            <tr>
                                <td><?= (int) ($field['id'] ?? 0) ?></td>
                                <td><?= esc($field['label'] ?? '') ?></td>
                                <td><code><?= esc($field['slug'] ?? '') ?></code></td>
                                <td><?= esc($field['type'] ?? '') ?></td>
                                <td><?= !empty($field['is_required']) ? 'Yes' : 'No' ?></td>
                                <td><?= (int) ($field['sort_order'] ?? 0) ?></td>
                                <td class="text-end">
                                    <form method="post" action="/admin/content/forms/<?= (int) $form['id'] ?>/fields/<?= (int) ($field['id'] ?? 0) ?>/delete" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Delete this field?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?= $this->endSection() ?>