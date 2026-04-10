<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="text-muted">Manage your streams (collections) and their entry tables.</div>
      <a class="btn btn-primary" href="/admin/data/streams/new">New Stream</a>
    </div>

    <?php if (empty($streams)): ?>
      <div class="alert alert-info mb-0">No streams yet.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>Name</th>
              <th>Slug</th>
              <th>Description</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($streams as $s): ?>
              <tr>
                <td class="fw-semibold"><?= esc($s['name']) ?></td>
                <td><code><?= esc($s['slug']) ?></code></td>
                <td class="text-muted"><?= esc($s['description'] ?? '') ?></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-secondary" href="/admin/data/streams/<?= esc($s['slug']) ?>">View</a>
                  <a class="btn btn-sm btn-outline-secondary" href="/admin/data/streams/<?= esc($s['slug']) ?>/fields">Fields</a>
                  <a class="btn btn-sm btn-outline-primary" href="/admin/data/streams/<?= esc($s['slug']) ?>/entries">Entries</a>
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
