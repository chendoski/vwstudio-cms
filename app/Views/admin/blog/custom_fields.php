<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="mb-0">Custom Fields</h4>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">Add Field</div>
            <div class="card-body">
                <form id="form-new-field">
                    <div class="mb-2">
                        <label class="form-label">Field Name</label>
                        <input class="form-control" name="name" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Field Slug</label>
                        <input class="form-control" name="slug" required>
                        <div class="form-text">Used as the key (letters/numbers/dashes).</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Field Type</label>
                        <select class="form-select" name="type" required>
                            <option value="text">Text</option>
                            <option value="textarea">Textarea</option>
                            <option value="number">Number</option>
                            <option value="boolean">Boolean</option>
                            <option value="email">Email</option>
                            <option value="url">URL</option>
                            <option value="datetime">Datetime</option>
                            <option value="select">Select</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" type="submit">Create + Assign</button>
                </form>
                <div class="alert alert-danger d-none mt-2" id="field-err"></div>
                <div class="alert alert-success d-none mt-2" id="field-ok">Field created.</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">Assign Existing Field</div>
            <div class="card-body">
                <form id="form-assign-field">
                    <div class="mb-2">
                        <label class="form-label">Field</label>
                        <select class="form-select" name="field_id" required>
                            <?php foreach ($allFields as $f): ?>
                                <option value="<?= (int)$f['id'] ?>">
                                    <?= esc($f['namespace'] . ' :: ' . $f['name'] . ' (' . $f['slug'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="btn btn-outline-primary" type="submit">Assign to Blog</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">Assigned Fields</div>
    <div class="card-body">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Field</th>
                <th>Slug</th>
                <th>Type</th>
                <th class="text-end" style="width:140px;">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($assigned)): ?>
                <tr><td colspan="4" class="text-muted">No custom fields assigned yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($assigned as $a): ?>
                <tr>
                    <td><?= esc($a['name']) ?></td>
                    <td class="text-muted"><?= esc($a['slug']) ?></td>
                    <td class="text-muted"><?= esc($a['type']) ?></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-danger"
                                data-unassign="<?= (int)$a['assignment_id'] ?>">Unassign</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    window.addEventListener('load', () => {
        const newForm = document.getElementById('form-new-field');
        const assignForm = document.getElementById('form-assign-field');
        const err = document.getElementById('field-err');
        const ok = document.getElementById('field-ok');

        const showErr = (m) => { err.textContent = m; err.classList.remove('d-none'); ok.classList.add('d-none'); };
        const showOk = () => { ok.classList.remove('d-none'); err.classList.add('d-none'); };

        newForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            err.classList.add('d-none');

            const fd = new FormData(newForm);
            const res = await fetch('/admin/content/blog/custom-fields/create', { method: 'POST', body: fd });
            const data = await res.json().catch(() => null);

            if (!data || !data.ok) return showErr((data && data.error) || 'Failed');
            showOk();
            location.reload();
        });

        assignForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(assignForm);
            const res = await fetch('/admin/content/blog/custom-fields/assign', { method: 'POST', body: fd });
            const data = await res.json().catch(() => null);
            if (!data || !data.ok) alert((data && data.error) || 'Failed');
            else location.reload();
        });

        document.body.addEventListener('click', async (e) => {
            const btn = e.target.closest('[data-unassign]');
            if (!btn) return;
            if (!confirm('Unassign this field from blog?')) return;

            const res = await fetch('/admin/content/blog/custom-fields/unassign/' + btn.dataset.unassign, { method: 'POST' });
            const data = await res.json().catch(() => null);
            if (!data || !data.ok) alert((data && data.error) || 'Failed');
            else location.reload();
        });
    });
</script>

<?= $this->endSection() ?>
