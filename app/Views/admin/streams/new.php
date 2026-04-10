<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row">
  <div class="col-12 col-xl-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post" action="/admin/data/streams/create">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label">Name</label>
            <input class="form-control" name="name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Slug</label>
            <input class="form-control" name="slug" required placeholder="e.g. blog_posts">
            <div class="form-text">Lowercase, letters/numbers/underscores. Used for the entry table name: <code>streams_{slug}</code>.</div>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="3"></textarea>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Create Stream</button>
            <a class="btn btn-outline-secondary" href="/admin/data/streams">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
