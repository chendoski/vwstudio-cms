<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-3">Content</h1>

<div class="row g-3">
  <div class="col-12 col-md-6 col-xl-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-1">Files</h5>
        <p class="text-muted small mb-3">Manage folders, upload files, and edit metadata (title/alt).</p>
        <a class="btn btn-primary" href="/admin/content/files">Open Files</a>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
