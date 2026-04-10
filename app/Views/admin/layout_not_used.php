<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Admin') ?> — CMS</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <style>
    body { background: #f6f7fb; }
    .admin-shell { min-height: 100vh; }
    .admin-sidebar { width: 280px; }
    .admin-sidebar .nav-link { border-radius: .5rem; }
    .admin-sidebar .nav-link.active { background: rgba(13,110,253,.12); color: #0d6efd; }
    .admin-topbar { background: #111827; }
    .admin-topbar .navbar-brand, .admin-topbar .nav-link { color: rgba(255,255,255,.9) !important; }
    .admin-topbar .nav-link:hover { color: #fff !important; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg admin-topbar">
    <div class="container-fluid">
      <a class="navbar-brand fw-semibold" href="<?= site_url('admin') ?>">Control Panel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminTopNav" aria-controls="adminTopNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminTopNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>" target="_blank">View Site</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/profile') ?>">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/logout') ?>">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="admin-shell d-flex">
    <aside class="admin-sidebar border-end bg-white">
      <?= $this->include('admin/partials/sidebar') ?>
    </aside>

    <main class="flex-grow-1">
      <div class="container-fluid py-4">
        <?= $this->renderSection('content') ?>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
