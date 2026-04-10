<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<?php /** @var array $links */ /** @var array $pages */ ?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Navigation Links</h1>
    <a class="btn btn-secondary" href="<?= site_url('admin/structure/navigation') ?>">Back to Groups</a>
  </div>

  <div class="alert alert-info">
    This is a starter screen. Next step is adding create/edit/delete + ordering (drag & drop).
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead>
          <tr>
            <th>Title</th>
            <th>URL</th>
            <th>Page ID</th>
            <th>Parent ID</th>
            <th>Order</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($links)): ?>
          <tr><td colspan="5" class="text-muted">No links in this group yet.</td></tr>
        <?php else: ?>
          <?php foreach ($links as $l): ?>
            <tr>
              <td><?= esc($l['title'] ?? '') ?></td>
              <td><?= esc($l['url'] ?? '') ?></td>
              <td><?= esc($l['page_id'] ?? '') ?></td>
              <td><?= esc($l['parent_id'] ?? 0) ?></td>
              <td><?= esc($l['order'] ?? 0) ?></td>
            </tr>
          <?php endforeach ?>
        <?php endif ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>