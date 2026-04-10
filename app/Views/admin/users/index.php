<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between mb-3">
  <div class="btn-group">
    <a class="btn btn-outline-secondary" href="/admin/users">Users</a>
    <a class="btn btn-outline-secondary" href="/admin/users/groups">Groups</a>
  </div>
  <a class="btn btn-dark" href="/admin/users/new">New User</a>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table mb-0 align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Display Name</th>
          <th>Email</th>
          <th>Username</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= esc($u['id']) ?></td>
            <td class="fw-semibold"><?= esc($u['display_name']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><?= esc($u['username']) ?></td>
            <td>
              <?php if (!empty($u['is_active'])): ?>
                <span class="badge text-bg-success">Active</span>
              <?php else: ?>
                <span class="badge text-bg-secondary">Disabled</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="/admin/users/<?= esc($u['id']) ?>/edit">Edit</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
          <tr><td colspan="6" class="text-center text-muted p-4">No users yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
