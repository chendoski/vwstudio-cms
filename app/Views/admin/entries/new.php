<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row">
  <div class="col-12 col-xl-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post" action="/admin/data/streams/<?= esc($streamSlug) ?>/entries/create">
          <?= csrf_field() ?>

          <div class="mb-3">
            <div class="text-muted">New entry for</div>
            <div class="fw-semibold"><code><?= esc($streamSlug) ?></code></div>
          </div>

          <!-- Stream-built fields -->
          <div class="mb-3">
            <?= $form ?>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Create Entry</button>
            <a class="btn btn-outline-secondary" href="/admin/data/streams/<?= esc($streamSlug) ?>/entries">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
