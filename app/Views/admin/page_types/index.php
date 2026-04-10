<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content'); ?>
<h1>Page Types</h1>

<a href="/admin/content/page-types/create" class="btn btn-primary mb-3">
    New Page Type
</a>

<table class="table table-striped">
    <thead>
    <tr>
        <th>Title</th>
        <th>Slug</th>
        <th>Stream</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($types as $type): ?>
        <tr>
            <td><?= esc($type['title']) ?></td>
            <td><?= esc($type['slug']) ?></td>
            <td><?= esc($type['stream_slug']) ?></td>
            <td>
                <a href="/admin/content/page-types/edit/<?= $type['id'] ?>">Edit</a>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?= $this->endSection() ?>