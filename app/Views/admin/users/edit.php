<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<form method="post" action="/admin/users/<?= esc($user['id']) ?>/update">
  <?= csrf_field() ?>
  <div class="card shadow-sm">
    <div class="card-body">
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $user['email'] ?? '')) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Display Name</label>
    <input type="text" name="display_name" class="form-control" value="<?= esc(old('display_name', $user['display_name'] ?? '')) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Username</label>
    <input type="text" name="username" class="form-control" value="<?= esc(old('username', $user['username'] ?? '')) ?>" required>
  </div>
  <div class="col-md-6">
    <div class="form-check mt-4">
      <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= (old('is_active', $user['is_active'] ?? 1) ? 'checked' : '') ?>>
      <label class="form-check-label">Active</label>
    </div>
  </div>

  <div class="col-12">
    <label class="form-label">Groups</label>
    <div class="row g-2">
      <?php foreach ($groups as $g): ?>
        <div class="col-md-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="groups[]" value="<?= esc($g['id']) ?>"
              <?= in_array($g['id'], old('groups', $assigned ?? []), true) ? 'checked' : '' ?>>
            <label class="form-check-label"><?= esc($g['name']) ?></label>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($groups)): ?>
        <div class="text-muted">No groups yet.</div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label"><?= isset($user) ? 'New Password (optional)' : 'Password' ?></label>
    <input type="password" name="password" class="form-control" <?= isset($user) ? '' : 'required' ?>>
    <div class="form-text">Minimum 8 characters.</div>
  </div>
</div>

    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a class="btn btn-outline-secondary" href="/admin/users">Cancel</a>
      <button class="btn btn-dark" type="submit">Save Changes</button>
    </div>
  </div>
</form>

<?= $this->endSection() ?>
