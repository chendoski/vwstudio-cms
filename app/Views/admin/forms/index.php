<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-end mb-3">
    <a href="/admin/content/forms/new" class="btn btn-primary">New Form</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Submit Button</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($forms)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No forms yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($forms as $form): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($form['name']) ?></div>
                            <?php if (!empty($form['description'])): ?>
                                <div class="small text-muted"><?= esc($form['description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><code><?= esc($form['slug']) ?></code></td>
                        <td><?= (int) $form['is_active'] === 1 ? 'Active' : 'Disabled' ?></td>
                        <td><?= esc($form['submit_label'] ?: 'Submit') ?></td>
                        <td class="text-end">
                            <a href="/admin/content/forms/<?= (int) $form['id'] ?>/fields" class="btn btn-sm btn-outline-secondary">Fields</a>
                            <a href="/admin/content/forms/<?= (int) $form['id'] ?>/edit" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="/admin/content/forms/<?= (int) $form['id'] ?>/delete" method="post" class="d-inline" onsubmit="return confirm('Delete this form?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
