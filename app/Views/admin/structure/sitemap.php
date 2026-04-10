<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-3">
  <div class="col-12 col-lg-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <p class="mb-2">This CMS generates <strong>/sitemap.xml</strong> dynamically from your <code>default_pages</code> table (status <code>live</code>).</p>
        <ul class="mb-3">
          <li>Live pages: <strong><?= (int) $liveCount ?></strong></li>
          <li>XML URL: <a href="/sitemap.xml" target="_blank">/sitemap.xml</a></li>
          <li>HTML index: <a href="/sitemap" target="_blank">/sitemap</a></li>
        </ul>

        <form method="post" action="/admin/structure/sitemap/build">
          <?= csrf_field() ?>
          <button class="btn btn-primary">Preview Sitemap XML</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="fw-semibold mb-2">Notes</div>
        <ul class="mb-0 text-muted">
          <li>If you later add a Pages UI, this endpoint will automatically reflect it.</li>
          <li>Priority is estimated by URL depth (home page highest).</li>
          <li><code>lastmod</code> is derived from <code>updated_on</code> (or <code>created_on</code>).</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>