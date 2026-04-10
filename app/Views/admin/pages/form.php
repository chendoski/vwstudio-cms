<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$isEdit = !empty($page);
$action = $isEdit ? site_url('admin/content/pages/update/' . (int)$page['id']) : site_url('admin/content/pages/create');

$selectedTypeId   = (int) old('type_id', $page['type_id'] ?? ($type['id'] ?? 0));
$selectedParentId = (int) old('parent_id', $parent_id ?? ($page['parent_id'] ?? 0));

function parentLabel(array $p): string {
  $uri = $p['uri'] ?: ($p['slug'] ?? '');
  return trim(($p['title'] ?? '') . '  (/' . $uri . ')');
}
?>

<?php if (session('error')): ?>
  <div class="alert alert-danger"><?= esc(session('error')) ?></div>
<?php endif; ?>

<form method="post" action="<?= $action ?>">
  <?= csrf_field() ?>

  <div class="d-flex align-items-center justify-content-between mb-3">
    <!--<div>
      <h2 class="h4 mb-0"><?php /*= esc($heading ?? ($isEdit ? 'Edit Page' : 'New Page')) */?></h2>
      <div class="text-muted small">
        The page form follows PyroCMS' tab layout: Details, Content, Meta, CSS, Script, Options. citeturn1view0
      </div>
    </div>-->
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= site_url('admin/content/pages') ?>">Back</a>
      <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Save Changes' : 'Create Page' ?></button>
    </div>
  </div>

  <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-details" type="button" role="tab">
        Page Details
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-content" type="button" role="tab">
        Page Content
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-meta" type="button" role="tab">
        Meta data
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-css" type="button" role="tab">
        CSS
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-script" type="button" role="tab">
        Script
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-options" type="button" role="tab">
        Options
      </button>
    </li>
  </ul>

  <div class="tab-content border border-top-0 rounded-bottom p-3 bg-white">
    <!-- Details -->
    <div class="tab-pane fade show active" id="tab-details" role="tabpanel">
      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label">Title</label>
          <input class="form-control" id="pageTitle" name="title" value="<?= esc(old('title', $page['title'] ?? '')) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Status</label>
          <?php $st = old('status', $page['status'] ?? 'draft'); ?>
          <select class="form-select" name="status">
            <option value="draft" <?= ($st === 'draft') ? 'selected' : '' ?>>Draft</option>
            <option value="live" <?= ($st === 'live') ? 'selected' : '' ?>>Live</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Slug</label>
          <input class="form-control" id="pageSlug" name="slug" value="<?= esc(old('slug', $page['slug'] ?? '')) ?>" placeholder="about">
          <div class="form-text">Used in the URI if URI is blank.</div>
        </div>

        <div class="col-md-8">
          <label class="form-label">URI</label>
          <input class="form-control" id="pageUri" name="uri" value="<?= esc(old('uri', $page['uri'] ?? '')) ?>" placeholder="about/team">
          <div class="form-text">
            Stored without leading slash. Preview: <code id="uriPreview">/</code>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Parent</label>
          <select class="form-select" name="parent_id">
            <option value="0">(root)</option>
            <?php foreach (($parents ?? []) as $p): ?>
              <?php if ($isEdit && (int)$p['id'] === (int)$page['id']) continue; ?>
              <option value="<?= (int)$p['id'] ?>" <?= ((int)$p['id'] === $selectedParentId) ? 'selected' : '' ?>>
                <?= esc(parentLabel($p)) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Page Type</label>
          <select class="form-select" name="type_id">
            <?php foreach (($types ?? []) as $t): ?>
              <option value="<?= (int)$t['id'] ?>" <?= ((int)$t['id'] === $selectedTypeId) ? 'selected' : '' ?>>
                <?= esc($t['title'] ?? '') ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-text">Changing type affects which stream fields are available.</div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="tab-pane fade" id="tab-content" role="tabpanel">
      <?php if (empty($entryForm)): ?>
        <div class="alert alert-info mb-0">No custom fields are assigned to this page type.</div>
      <?php else: ?>
        <?= $entryForm ?>
      <?php endif; ?>
    </div>

    <!-- Meta -->
    <div class="tab-pane fade" id="tab-meta" role="tabpanel">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Meta title</label>
          <input class="form-control" name="meta_title" value="<?= esc(old('meta_title', $page['meta_title'] ?? '')) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Meta keywords</label>
          <input class="form-control" name="meta_keywords" value="<?= esc(old('meta_keywords', $page['meta_keywords'] ?? '')) ?>">
        </div>
        <div class="col-12">
          <label class="form-label">Meta description</label>
          <textarea class="form-control" name="meta_description" rows="3"><?= esc(old('meta_description', $page['meta_description'] ?? '')) ?></textarea>
          <div class="form-text">Aim for ~160 characters. citeturn1view0</div>
        </div>
        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="meta_robots_no_index" value="1" id="noIndex"
              <?= old('meta_robots_no_index', (int)($page['meta_robots_no_index'] ?? 0)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="noIndex">Robots: noindex</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="meta_robots_no_follow" value="1" id="noFollow"
              <?= old('meta_robots_no_follow', (int)($page['meta_robots_no_follow'] ?? 0)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="noFollow">Robots: nofollow</label>
          </div>
        </div>
      </div>
    </div>

    <!-- CSS -->
    <div class="tab-pane fade" id="tab-css" role="tabpanel">
      <label class="form-label">Inline CSS</label>
      <textarea class="form-control font-monospace" name="css" rows="10" placeholder="/* page-specific styles */"><?= esc(old('css', $page['css'] ?? '')) ?></textarea>
      <div class="form-text">Output inside <code>&lt;style&gt;</code> for this page.</div>
    </div>

    <!-- Script -->
    <div class="tab-pane fade" id="tab-script" role="tabpanel">
      <label class="form-label">Head script</label>
      <textarea class="form-control font-monospace" name="js" rows="10" placeholder="// page-specific script"><?= esc(old('js', $page['js'] ?? '')) ?></textarea>
      <div class="form-text">Output inside <code>&lt;script&gt;</code> in the page <code>&lt;head&gt;</code>.</div>
    </div>

    <!-- Options -->
    <div class="tab-pane fade" id="tab-options" role="tabpanel">
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Access (restricted_to)</label>
          <input class="form-control" name="restricted_to" value="<?= esc(old('restricted_to', $page['restricted_to'] ?? '')) ?>" placeholder="Ex: 1|2|3">
          <div class="form-text">Pipe-separated group IDs (legacy Pyro behavior). citeturn1view0</div>
        </div>

        <div class="col-md-4">
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="comments_enabled" value="1" id="commentsEnabled"
              <?= old('comments_enabled', (int)($page['comments_enabled'] ?? 0)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="commentsEnabled">Comments enabled</label>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="rss_enabled" value="1" id="rssEnabled"
              <?= old('rss_enabled', (int)($page['rss_enabled'] ?? 0)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="rssEnabled">RSS enabled</label>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="is_home" value="1" id="isHome"
              <?= old('is_home', (int)($page['is_home'] ?? 0)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="isHome">Is default (home) page?</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="strict_uri" value="1" id="strictUri"
              <?= old('strict_uri', (int)($page['strict_uri'] ?? 1)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="strictUri">Require an exact uri match</label>
          </div>
          <div class="form-text">
            When unchecked, extra URL segments become parameters (legacy Pyro behavior). citeturn1view0
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
(function(){
  const title = document.getElementById('pageTitle');
  const slug  = document.getElementById('pageSlug');
  const uri   = document.getElementById('pageUri');
  const prev  = document.getElementById('uriPreview');

  function slugify(s){
    return (s || '')
      .toLowerCase()
      .trim()
      .replace(/['"]/g,'')
      .replace(/[^a-z0-9]+/g,'-')
      .replace(/^-+|-+$/g,'');
  }

  function updatePreview(){
    const val = (uri.value || slug.value || '').replace(/^\//,'');
    prev.textContent = '/' + val;
  }

  if (title && slug){
    title.addEventListener('blur', function(){
      if (!slug.value.trim()){
        slug.value = slugify(title.value);
        updatePreview();
      }
    });
  }

  [slug, uri].forEach(el => el && el.addEventListener('input', updatePreview));
  updatePreview();
})();
</script>

<?= $this->endSection() ?>
