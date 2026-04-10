<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h3 mb-0"><?= $mode === 'create' ? 'Create Template' : 'Edit Template' ?></h1>
  <a href="<?= site_url('admin/structure/templates') ?>" class="btn btn-outline-secondary">Back</a>
</div>

<?php if (! empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $field => $error): ?>
        <li><strong><?= esc($field) ?>:</strong> <?= esc($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="">
  <?= csrf_field() ?>

  <?php $isDefault = $isDefault ?? false; ?>

  <div class="card">
    <div class="card-body">

      <?php if (! $isDefault): ?>
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Slug</label>
            <input class="form-control" name="slug" value="<?= esc($template['slug'] ?? '') ?>" required>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Language</label>
            <input class="form-control" name="lang" value="<?= esc($template['lang'] ?? '') ?>" maxlength="2">
            <div class="form-text">Use 2-letter code, e.g. <code>en</code>.</div>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Module</label>
            <input class="form-control" name="module" value="<?= esc($template['module'] ?? '') ?>" maxlength="50">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Name</label>
            <input class="form-control" name="name" value="<?= esc($template['name'] ?? '') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Description</label>
            <input class="form-control" name="description" value="<?= esc($template['description'] ?? '') ?>" required>
          </div>
        </div>
      <?php else: ?>
        <div class="alert alert-info mb-3">
          This is a <strong>default</strong> template. For parity with PyroCMS, only <strong>Subject</strong> and <strong>Body</strong> are editable.
        </div>
        <dl class="row mb-3">
          <dt class="col-sm-2">Slug</dt><dd class="col-sm-10"><code><?= esc($template['slug']) ?></code></dd>
          <dt class="col-sm-2">Name</dt><dd class="col-sm-10"><?= esc($template['name']) ?></dd>
          <dt class="col-sm-2">Language</dt><dd class="col-sm-10"><?= esc($template['lang'] ?? '') ?></dd>
          <dt class="col-sm-2">Module</dt><dd class="col-sm-10"><?= esc($template['module'] ?? '') ?></dd>
        </dl>
      <?php endif; ?>

      <div class="mb-3">
        <label class="form-label">Subject</label>
        <input class="form-control" name="subject" value="<?= esc($template['subject'] ?? '') ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Body</label>
        <textarea class="form-control" name="body" rows="14" required><?= esc($template['body'] ?? '') ?></textarea>
        <div class="form-text">
          Supports Pyro-style tags like <code>{{ name }}</code>, <code>{{ settings:site_name }}</code>, <code>{{ url:site }}</code>, <code>{{ user:first_name }}</code>.
        </div>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/structure/templates') ?>">Cancel</a>
        <?php if ($mode === 'edit'): ?>
          <a class="btn btn-outline-secondary ms-auto" target="_blank" href="<?= site_url('admin/structure/templates/preview/' . $template['id']) ?>">Preview</a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</form>

<?= $this->endSection() ?>
