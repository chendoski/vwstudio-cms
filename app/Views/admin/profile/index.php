<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<form method="post" action="/admin/profile/update">
  <?= csrf_field() ?>
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= esc(old('email', $user['email'])) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Display Name</label>
          <input type="text" name="display_name" class="form-control" value="<?= esc(old('display_name', $user['display_name'])) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">New Password (optional)</label>
          <input type="password" name="password" class="form-control">
          <div class="form-text">Minimum 8 characters.</div>
        </div>
      </div>
    </div>
    <div class="card-footer d-flex justify-content-end">
      <button class="btn btn-dark" type="submit">Save Profile</button>
    </div>
  </div>
</form>

<?= $this->endSection() ?>
