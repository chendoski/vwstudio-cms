<?= $this->extend('admin/layouts/auth') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
  <div class="card-body p-4">
    <h1 class="h4 mb-1">Set a new password</h1>
    <div class="text-muted mb-4">Choose a strong password (8+ characters).</div>

    <form method="post" action="/admin/reset/<?= esc($token) ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">New password</label>
        <input type="password" name="password" class="form-control" required minlength="8">
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirm" class="form-control" required minlength="8">
      </div>
      <button class="btn btn-dark w-100" type="submit">Update password</button>
    </form>

    <div class="text-center mt-3">
      <a href="/admin/login" class="link-secondary">Back to login</a>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
