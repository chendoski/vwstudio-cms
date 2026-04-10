<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($metaTitle ?? $title ?? 'Site') ?></title>

  <?php if (!empty($metaDescription)): ?>
    <meta name="description" content="<?= esc($metaDescription) ?>">
  <?php endif; ?>
  <?php if (!empty($metaKeywords)): ?>
    <meta name="keywords" content="<?= esc($metaKeywords) ?>">
  <?php endif; ?>
  <?php if (!empty($robots)): ?>
    <meta name="robots" content="<?= esc($robots) ?>">
  <?php endif; ?>

  <!-- Bootstrap 5 (CDN for now; replace with local assets when you want) -->


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <?php if (!empty($pageCss)): ?>
    <style><?= $pageCss ?></style>
  <?php endif; ?>

  <?php if (!empty($pageJsHead)): ?>
    <script><?= $pageJsHead ?></script>
  <?php endif; ?>
</head>
<body>
<?php
$items = (new \App\Modules\Navigation\Services\NavigationResolver())->treeByAbbrev('header');
echo view('theme/partials/nav', ['items' => $items]); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url('/') ?>">CMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Home</a></li>
      </ul>
      <a class="btn btn-outline-light btn-sm" href="<?= site_url('admin') ?>">Admin</a>
    </div>
  </div>
</nav>

<main class="py-4">
  <div class="container">
    <?= $this->renderSection('content') ?>
  </div>
</main>

<footer class="py-4 border-top">
  <div class="container small text-muted">
    Powered by CodeIgniter 4 • Legacy PyroCMS Pages
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
