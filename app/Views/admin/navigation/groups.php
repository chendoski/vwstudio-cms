<?php /** @var array $groups */ ?>
<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Navigation</h1>
    <a class="btn btn-primary" href="<?= site_url('admin/structure/navigation/create') ?>">New Group</a>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
  <?php endif ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif ?>

  <div class="card">
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead>
          <tr>
            <th>Title</th>
            <th>Slug</th>
            <th class="text-end" style="width: 220px;">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($groups)): ?>
          <tr><td colspan="3" class="text-muted">No navigation groups yet.</td></tr>
        <?php else: ?>
          <?php foreach ($groups as $g): ?>
            <tr>
              <td><?= esc($g['title'] ?? '') ?></td>
              <td><code><?= esc($g['slug'] ?? '') ?></code></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary"
                   href="<?= site_url('admin/structure/navigation/'.$g['id'].'/links') ?>">Manage Links</a>
              </td>
            </tr>
          <?php endforeach ?>
        <?php endif ?>
        </tbody>
      </table>
    </div>
  </div>

  <p class="text-muted mt-3 mb-0">
    Tip: Use the group slug (e.g. <code>header</code>) in your theme to render a menu.
  </p>
</div>
<?= $this->endSection() ?>