<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-end mb-3">
  <a class="btn btn-primary" href="/admin/settings/variables/new">New Variable</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <?php if (empty($vars)): ?>
      <div class="text-muted">No variables yet.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th style="width: 30%">Name</th>
              <th>Value</th>
              <th style="width: 1%"></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($vars as $v): ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= esc($v['name']) ?></div>
                  <div class="small text-muted"><code><?= esc($v['name']) ?></code></div>
                </td>
                <td><code><?= esc($v['data']) ?></code></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-secondary" href="/admin/settings/variables/<?= (int)$v['id'] ?>/edit">Edit</a>
                  <form method="post" action="/admin/settings/variables/<?= (int)$v['id'] ?>/delete" class="d-inline" onsubmit="return confirm('Delete this variable?');">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
