<table class="table table-hover align-middle mb-0">
    <thead>
    <tr>
        <th style="width:40px;"></th>
        <th>Category</th>
        <th>Slug</th>
        <th style="width:160px;" class="text-end">Actions</th>
    </tr>
    </thead>
    <tbody id="categories-sortable">
    <?php if (empty($rows)): ?>
        <tr><td colspan="4" class="text-muted">No categories yet.</td></tr>
    <?php endif; ?>

    <?php foreach ($rows as $c): ?>
        <tr data-cat-id="<?= (int)$c['id'] ?>">
            <td class="text-muted">
                <span class="drag-handle" title="Drag to reorder" style="cursor:grab;">☰</span>
            </td>
            <td><?= esc($c['title']) ?></td>
            <td class="text-muted"><?= esc($c['slug']) ?></td>
            <td class="text-end">
                <a href="#" class="btn btn-sm btn-outline-secondary"
                   data-edit-cat="<?= (int)$c['id'] ?>"
                   data-title="<?= esc($c['title']) ?>"
                   data-slug="<?= esc($c['slug']) ?>">Edit</a>
                <a href="#" class="btn btn-sm btn-outline-danger" data-delete-cat="<?= (int)$c['id'] ?>">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
