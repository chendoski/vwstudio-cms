<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between mb-3">
  <div class="btn-group">
    <a class="btn btn-outline-secondary" href="/admin/users">Users</a>
    <a class="btn btn-outline-secondary" href="/admin/users/groups">Groups</a>
  </div>
  <a class="btn btn-dark" href="/admin/users/groups/new">New Group</a>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table mb-0 align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Description</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($groups as $g): ?>
          <tr>
            <td><?= esc($g['id']) ?></td>
            <td class="fw-semibold"><?= esc($g['name']) ?></td>
            <td><?= esc($g['slug']) ?></td>
            <td class="text-muted"><?= esc($g['description']) ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="/admin/users/groups/<?= esc($g['id']) ?>/edit">Edit</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($groups)): ?>
          <tr><td colspan="5" class="text-center text-muted p-4">No groups yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
