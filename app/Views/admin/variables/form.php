<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post" action="<?= esc($action) ?>">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label class="form-label">Name</label>
        <input class="form-control" name="name" value="<?= esc(old('name', $var['name'] ?? '')) ?>" placeholder="e.g. company_phone">
        <div class="form-text">Use a unique, code-friendly name. In templates you can reference it as <code>{{ variables:company_phone }}</code> (legacy Pyro style).</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Value</label>
        <textarea class="form-control" name="data" rows="4"><?= esc(old('data', $var['data'] ?? '')) ?></textarea>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary">Save</button>
        <a class="btn btn-outline-secondary" href="/admin/settings/variables">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
