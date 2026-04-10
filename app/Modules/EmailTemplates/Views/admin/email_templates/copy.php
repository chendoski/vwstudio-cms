<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h3 mb-0">Copy Template</h1>
  <a href="<?= site_url('admin/structure/templates') ?>" class="btn btn-outline-secondary">Back</a>
</div>

<?php if (! empty($errors)): ?>
  <div class="alert alert-danger"><?= esc(implode("\n", $errors)) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <p class="mb-3">
      Copying <code><?= esc($template['slug']) ?></code> (<strong><?= esc($template['name']) ?></strong>)
    </p>

    <?php if (! empty($usedLangs)): ?>
      <div class="alert alert-info">
        Already used languages for this slug: <?= esc(implode(', ', $usedLangs)) ?>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">New Language</label>
        <input class="form-control" name="lang" maxlength="2" placeholder="en" required>
        <div class="form-text">Pick a 2-letter language code not already used for this slug.</div>
      </div>

      <button class="btn btn-success" type="submit">Create Copy</button>
      <a class="btn btn-outline-secondary" href="<?= site_url('admin/structure/templates') ?>">Cancel</a>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
