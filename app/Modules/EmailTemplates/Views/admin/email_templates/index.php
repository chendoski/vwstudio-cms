<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div class="text-muted">&nbsp;</div>
  <a href="<?= site_url('admin/structure/templates/create') ?>" class="btn btn-primary">New Template</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-header"><strong>Default Templates</strong></div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Slug</th><th>Name</th><th>Language</th><th>Module</th><th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($defaults)): ?>
          <tr><td colspan="5" class="text-muted">No default templates found.</td></tr>
        <?php endif; ?>
        <?php foreach ($defaults as $t): ?>
          <tr>
            <td><code><?= esc($t['slug']) ?></code></td>
            <td><?= esc($t['name']) ?></td>
            <td><?= esc($t['lang'] ?? '') ?></td>
            <td><?= esc($t['module']) ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/structure/templates/preview/' . $t['id']) ?>" target="_blank">Preview</a>
              <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/structure/templates/edit/' . $t['id']) ?>">Edit</a>
              <a class="btn btn-sm btn-outline-success" href="<?= site_url('admin/structure/templates/copy/' . $t['id']) ?>">Copy</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <div class="card-header"><strong>User Defined Templates</strong></div>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Slug</th><th>Name</th><th>Language</th><th>Module</th><th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($custom)): ?>
          <tr><td colspan="5" class="text-muted">No user templates found.</td></tr>
        <?php endif; ?>
        <?php foreach ($custom as $t): ?>
          <tr>
            <td><code><?= esc($t['slug']) ?></code></td>
            <td><?= esc($t['name']) ?></td>
            <td><?= esc($t['lang'] ?? '') ?></td>
            <td><?= esc($t['module']) ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/structure/templates/preview/' . $t['id']) ?>" target="_blank">Preview</a>
              <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/structure/templates/edit/' . $t['id']) ?>">Edit</a>
              <a class="btn btn-sm btn-outline-success" href="<?= site_url('admin/structure/templates/copy/' . $t['id']) ?>">Copy</a>
              <form class="d-inline" method="post" action="<?= site_url('admin/structure/templates/delete/' . $t['id']) ?>" onsubmit="return confirm('Delete this template?');">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
