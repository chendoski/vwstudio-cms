<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 mb-0"><?= esc($heading ?? 'Blog') ?></h1>
    <div class="text-muted small">Manage blog posts</div>
  </div>
  <a class="btn btn-primary" href="/admin/content/blog/new">New Post</a>
</div>

<?php if (session('success')): ?>
  <div class="alert alert-success"><?= esc(session('success')) ?></div>
<?php endif; ?>
<?php if (session('error')): ?>
  <div class="alert alert-danger"><?= esc(session('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th style="width:80px;">ID</th>
          <th>Title</th>
          <th style="width:140px;">Status</th>
          <th style="width:200px;">Updated</th>
          <th style="width:120px;"></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($entries)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">No posts yet.</td></tr>
        <?php else: ?>
          <?php foreach ($entries as $row): ?>
            <tr>
              <td><?= (int)$row['id'] ?></td>
              <td>
                <div class="fw-semibold"><?= esc($row['title'] ?? '') ?></div>
                <div class="text-muted small">/<?= esc($row['slug'] ?? '') ?></div>
              </td>
              <td>
                <?php $st = $row['status'] ?? 'draft'; ?>
                <span class="badge <?= $st === 'live' ? 'bg-success' : 'bg-secondary' ?>"><?= esc(ucfirst($st)) ?></span>
              </td>
              <td class="text-muted small"><?= esc($row['updated_at'] ?? '') ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="/admin/content/blog/edit/<?= (int)$row['id'] ?>">Edit</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
