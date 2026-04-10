<?= $this->extend('theme/layout') ?>

<?= $this->section('content') ?>

<?php $p = $page ?? null; ?>

<?php if (empty($p)): ?>
  <div class="alert alert-warning">Page not found.</div>
<?php else: ?>

  <?php if (!empty($is_404)): ?>
    <div class="alert alert-warning">404 - Page not found</div>
  <?php endif; ?>

  <h1 class="mb-3"><?= esc($p['title'] ?? '') ?></h1>

  <?php
    $contentHtml = null;
    if (!empty($entry) && is_array($entry)) {
      foreach (['body','content','html','page_content'] as $k) {
        if (!empty($entry[$k])) { $contentHtml = $entry[$k]; break; }
      }
    }
  ?>

  <?php if ($contentHtml !== null): ?>
    <div class="content">
      <?= $contentHtml ?>
    </div>
  <?php elseif (!empty($entry) && is_array($entry)): ?>
    <div class="card">
      <div class="card-body">
        <?php foreach ($entry as $k => $v): ?>
          <?php if (in_array($k, ['id','created','updated','created_by','ordering_count'], true)) continue; ?>
          <div class="mb-3">
            <div class="text-muted small"><?= esc($k) ?></div>
            <div><?= is_scalar($v) ? esc((string)$v) : '<pre class="mb-0">'.esc(json_encode($v, JSON_PRETTY_PRINT)).'</pre>' ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php else: ?>
    <div class="text-muted">No page content.</div>
  <?php endif; ?>

<?php endif; ?>

<?= $this->endSection() ?>
