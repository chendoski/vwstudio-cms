<?= $this->extend('admin/layouts/auth') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
  <div class="card-body p-4">
    <h1 class="h4 mb-1">Sign in</h1>
    <div class="text-muted mb-4">Admin access</div>

    <form method="post" action="/admin/login<?= isset($_GET['return']) ? '?return=' . esc($_GET['return']) : '' ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Email or Username</label>
        <input type="text" name="identity" class="form-control" value="<?= esc(old('identity')) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-dark w-100" type="submit">Sign in</button>
    </form>

    <div class="text-center mt-3">
      <a href="/admin/forgot" class="link-secondary">Forgot your password?</a>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
