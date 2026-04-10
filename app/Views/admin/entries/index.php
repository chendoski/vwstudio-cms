<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="text-muted">Entries for <code><?= esc($streamSlug) ?></code></div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="/admin/data/streams/<?= esc($streamSlug) ?>">Stream</a>
        <a class="btn btn-primary" href="/admin/data/streams/<?= esc($streamSlug) ?>/entries/new">New Entry</a>
      </div>
    </div>

    <?php if (empty($entries)): ?>
      <div class="alert alert-info mb-0">No entries yet.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <?php foreach (array_keys($entries[0]) as $col): ?>
                <th><?= esc($col) ?></th>
              <?php endforeach; ?>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($entries as $row): ?>
              <tr>
                <?php foreach ($row as $v): ?>
                  <td><?= esc(is_scalar($v) ? (string)$v : json_encode($v)) ?></td>
                <?php endforeach; ?>
                <td class="text-end">
                  <?php $id = (int)($row['id'] ?? 0); ?>
                  <div class="btn-group btn-group-sm" role="group">
                    <a class="btn btn-outline-secondary" href="/admin/data/streams/<?= esc($streamSlug) ?>/entries/<?= esc((string)$id) ?>/edit">Edit</a>
                    <form method="post" action="/admin/data/streams/<?= esc($streamSlug) ?>/entries/<?= esc((string)$id) ?>/delete" onsubmit="return confirm('Delete this entry?');">
                      <?= csrf_field() ?>
                      <button class="btn btn-outline-danger" type="submit">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?= $pager ? $pager->links() : '' ?>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
