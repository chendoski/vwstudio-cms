<?php

helper(['form']);
?>
<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="container py-4">
  <h1 class="h3 mb-3">New Navigation Group</h1>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif ?>

  <form method="post" action="<?= site_url('admin/structure/navigation/store') ?>" class="card p-3">
    <?= csrf_field() ?>

    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" required value="<?= esc(old('title') ?? '') ?>" data-slug-source="#slug">
    </div>

    <div class="mb-3">
      <label class="form-label">Slug</label>
      <input type="text" id="slug" name="slug" class="form-control" required value="<?= esc(old('slug') ?? '') ?>">
      <div class="form-text">Example: <code>header</code>, <code>footer</code></div>
    </div>

    <div class="d-flex justify-content-between">
      <a class="btn btn-secondary" href="<?= site_url('admin/structure/navigation') ?>">Cancel</a>
      <button class="btn btn-primary" type="submit">Save</button>
    </div>
  </form>
</div>
<?= $this->endSection() ?>