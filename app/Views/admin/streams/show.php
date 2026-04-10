<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-3">
  <div class="col-12 col-xl-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted">Stream</div>
            <h2 class="h4 mb-1"><?= esc($stream['name']) ?></h2>
            <div class="text-muted"><code><?= esc($stream['slug']) ?></code></div>
          </div>
          <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/admin/data/streams/<?= esc($stream['slug']) ?>/fields">Fields</a>
            <a class="btn btn-primary" href="/admin/data/streams/<?= esc($stream['slug']) ?>/entries">Entries</a>
          </div>
        </div>

        <?php if (!empty($stream['description'])): ?>
          <hr>
          <p class="mb-0"><?= esc($stream['description']) ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
