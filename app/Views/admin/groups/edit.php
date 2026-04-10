<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<form method="post" action="/admin/users/groups/<?= esc($group['id']) ?>/update">
  <?= csrf_field() ?>
  <div class="card shadow-sm">
    <div class="card-body">
<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Slug</label>
    <input type="text" name="slug" class="form-control" value="<?= esc(old('slug', $group['slug'] ?? '')) ?>" required>
  </div>
  <div class="col-md-8">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $group['name'] ?? '')) ?>" required>
  </div>
  <div class="col-12">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3"><?= esc(old('description', $group['description'] ?? '')) ?></textarea>
  </div>
</div>

    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
      <a class="btn btn-outline-secondary" href="/admin/users/groups">Cancel</a>
      <button class="btn btn-dark" type="submit">Save Changes</button>
    </div>
  </div>
</form>

<?= $this->endSection() ?>
