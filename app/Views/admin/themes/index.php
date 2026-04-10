<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
  <div class="card-body">
    <?php if (empty($themes)): ?>
      <div class="alert alert-warning mb-0">
        No themes found. Create a theme folder under <code>app/Themes</code> or <code>public/themes</code>.
        Optional: add a <code>theme.json</code> file for metadata.
      </div>
    <?php else: ?>
      <div class="row g-3">
          <p><strong>Active Theme:</strong> <?= esc($activeTheme ?? 'None') ?></p>
        <?php foreach ($themes as $t): ?>
          <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <div class="fw-semibold fs-5"><?= esc($t['name']) ?></div>
                    <div class="text-muted small"><code><?= esc($t['slug']) ?></code></div>
                  </div>
                  <span class="badge text-bg-light"><?= $t['is_public_assets'] ? 'public' : 'app' ?></span>
                </div>
                <?php if (!empty($t['description'])): ?>
                  <p class="mt-2 mb-0 text-muted"><?= esc($t['description']) ?></p>
                <?php endif; ?>
              </div>
              <div class="card-footer bg-white d-flex justify-content-between">
                <a class="btn btn-sm btn-outline-secondary" href="/admin/addons/themes/<?= esc($t['slug']) ?>">Options</a>
                <span class="small text-muted text-truncate" style="max-width: 60%">
                  <?php /*= esc($t['path']) */?>
                </span>
                  <?php if($activeTheme != $t['slug']){ ?>
                  <form method="post"
                        action="<?= site_url('admin/addons/themes/' . $t['slug'] . '/activate') ?>"
                        style="display:inline;">
                      <?= csrf_field() ?>
                      <button class="btn btn-sm btn-primary">
                          Activate
                      </button>
                  </form><?php } ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
