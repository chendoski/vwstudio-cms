<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Admin') ?></title>

  <!-- Bootstrap 5 (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body { background: #f6f7fb; }
    .sidebar { min-height: 100vh; }
    .sidebar .nav-link.active { font-weight: 600; }
    .content-wrap { padding-top: 1.25rem; padding-bottom: 2rem; }
    .card { border-radius: 1rem; }
    .drag-handle{
        cursor: grab !important;
        user-select: none;
        z-index: 5;
        background: rgb(165 176 188 / 75%) !important;
    }
    #upload-progress { white-space: nowrap; }
    /* Sidebar menu */
    .admin-menu { gap: .25rem; }
    .admin-menu .nav-item { margin: 0; }

    .admin-menu-link{
        display:flex;
        align-items:center;
        gap:.5rem;
        padding:.5rem .75rem;
        border-radius:.5rem;
        text-decoration:none;
        color: var(--bs-body-color);
        opacity: .88;
    }

    .admin-menu-link i{
        width: 1.25rem;
        text-align:center;
        opacity: .75;
    }

    .admin-menu-link:hover{
        background: rgba(0,0,0,.04);
        opacity: 1;
    }

    .admin-menu-link.is-active{
        background: rgba(13,110,253,.12); /* bootstrap primary tint */
        border: 1px solid rgba(13,110,253,.25);
        opacity: 1;
        font-weight: 600;
    }

    .admin-menu-link.is-active i{
        opacity: 1;
    }

    /* Accordion button spacing */
    #adminNav .accordion-button{
        padding: .75rem .75rem;
        font-weight: 600;
    }

    #adminNav .accordion-body{
        padding: 0;
    }
  </style>
</head>
<body>
<!-- Top bar (mobile-first) -->
<!--<nav class="navbar navbar-expand-lg border-bottom bg-body sticky-top">
    <div class="container-fluid">


        <button class="btn btn-outline-secondary d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#adminSidebar"
                aria-controls="adminSidebar">
            <i class="bi bi-list"></i>
        </button>

        <span class="navbar-brand ms-2 mb-0 h1 d-lg-none">Admin</span>

        <div class="ms-auto d-flex gap-2">

            <a class="btn btn-outline-secondary btn-sm" href="/" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i><span class="d-none d-sm-inline ms-1">View Site</span>
            </a>
        </div>
    </div>
</nav>-->

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="adminSidebarLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-3">
        <?= view('admin/partials/nav_2.php', ['active' => $active]) ?>
    </div>
</div>

  <div class="container-fluid">
    <div class="row">
        <!-- Desktop Sidebar -->
        <aside class="d-none d-lg-block col-lg-3 col-xl-2 border-end admin-sidebar min-vh-100">
            <div class="p-3">
                <?= view('admin/partials/nav_2.php', ['active' => $active]) ?>
            </div>
        </aside>
      <main class="col-12 col-lg-10 content-wrap">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
              <h1 class="h3 mb-0"><?= esc($heading ?? ($title ?? 'Admin')) ?></h1>
            <?php if (!empty($subheading)): ?>
              <div class="text-muted"><?= esc($subheading) ?></div>
            <?php endif; ?>
          </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('admin-assets/js/slugify.js') ?>"></script>
</body>
</html>
