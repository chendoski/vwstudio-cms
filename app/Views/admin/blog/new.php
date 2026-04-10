<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 mb-0"><?= esc($heading ?? 'New Blog Post') ?></h1>
    <div class="text-muted small">Create a new post</div>
  </div>
  <a class="btn btn-outline-secondary" href="/admin/content/blog">Back</a>
</div>

<form method="post" action="/admin/content/blog/new">
  <?= csrf_field() ?>
  <?= $this->include('admin/blog/_form') ?>
  <div class="d-flex gap-2">
    <button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-outline-secondary" href="/admin/content/blog">Cancel</a>
  </div>
</form>
<?= $this->endSection() ?>
