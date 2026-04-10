<?= $this->extend('admin/layouts/auth') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
  <div class="card-body p-4">
    <h1 class="h4 mb-1">Reset password</h1>
    <div class="text-muted mb-4">Enter your email or username and we'll send a reset link.</div>

    <form method="post" action="/admin/forgot">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Email or Username</label>
        <input type="text" name="identity" class="form-control" value="<?= esc(old('identity')) ?>" required>
      </div>
      <button class="btn btn-dark w-100" type="submit">Send reset link</button>
    </form>

    <div class="text-center mt-3">
      <a href="/admin/login" class="link-secondary">Back to login</a>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
