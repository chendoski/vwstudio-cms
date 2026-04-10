<?php
helper('auth');

$active = $active ?? 'dashboard';

$siteName = env('app.siteName');
if (! $siteName) {
    $base = config('App')->baseURL ?? '';
    $host = $base ? (parse_url($base, PHP_URL_HOST) ?: '') : '';
    $siteName = $host ?: 'Site';
}

$user = auth_user();
$displayUser = $user['username'] ?? ($user['email'] ?? 'User');

$openContent   = in_array($active, ['content','files','blog-posts','blog-categories','blog-fields'], true);
$openStructure = in_array($active, ['structure','sitemap','navigation','templates'], true);
$openData      = in_array($active, ['data'], true);
$openUsers     = in_array($active, ['users','profile'], true);
$openSettings  = in_array($active, ['settings','variables'], true);
$openAddons    = in_array($active, ['addons','themes'], true);
?>
<div class="mb-3">
  <div class="fw-semibold"><?= esc($siteName) ?></div>
  <div class="small text-muted"><?= esc($displayUser) ?></div>
</div>

<div class="d-grid gap-2 mb-3">
  <a class="btn btn-outline-secondary btn-sm <?= $active==='dashboard'?'active':'' ?>" href="/admin">Dashboard</a>
</div>

<div class="accordion accordion-flush" id="adminNav">

  <!-- Content -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="navHeadingContent">
      <button class="accordion-button <?= $openContent ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapseContent" aria-expanded="<?= $openContent ? 'true' : 'false' ?>" aria-controls="navCollapseContent">
        Content
      </button>
    </h2>
    <div id="navCollapseContent" class="accordion-collapse collapse <?= $openContent ? 'show' : '' ?>" aria-labelledby="navHeadingContent" data-bs-parent="#adminNav">
      <div class="accordion-body p-0">
          <ul class="nav nav-pills flex-column gap-1 p-2">
              <li class="nav-item">
                  <a class="nav-link <?= $active==='files'?'active':'' ?>" href="/admin/content/files">Files</a>
              </li>

              <li class="nav-item mt-2">
                  <div class="small text-muted px-2">Blog</div>
              </li>

              <li class="nav-item">
                  <a class="nav-link <?= $active==='blog-posts'?'active':'' ?>" href="/admin/content/blog/posts">Posts</a>
              </li>
              <li class="nav-item">
                  <a class="nav-link <?= $active==='blog-categories'?'active':'' ?>" href="/admin/content/blog/categories">Categories</a>
              </li>
              <li class="nav-item">
                  <a class="nav-link <?= $active==='blog-fields'?'active':'' ?>" href="/admin/content/blog/custom-fields">Custom Fields</a>
              </li>
          </ul>

      </div>
    </div>
  </div>

  <!-- Structure -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="navHeadingStructure">
      <button class="accordion-button <?= $openStructure ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapseStructure" aria-expanded="<?= $openStructure ? 'true' : 'false' ?>" aria-controls="navCollapseStructure">
        Structure
      </button>
    </h2>
    <div id="navCollapseStructure" class="accordion-collapse collapse <?= $openStructure ? 'show' : '' ?>" aria-labelledby="navHeadingStructure" data-bs-parent="#adminNav">
      <div class="accordion-body p-0">
        <ul class="nav nav-pills flex-column gap-1 p-2">
          <li class="nav-item"><a class="nav-link <?= $active==='structure'?'active':'' ?>" href="/admin/structure">Overview</a></li>
          <li class="nav-item"><a class="nav-link <?= $active==='sitemap'?'active':'' ?>" href="/admin/structure/sitemap">Sitemap</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Data -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="navHeadingData">
      <button class="accordion-button <?= $openData ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapseData" aria-expanded="<?= $openData ? 'true' : 'false' ?>" aria-controls="navCollapseData">
        Data
      </button>
    </h2>
    <div id="navCollapseData" class="accordion-collapse collapse <?= $openData ? 'show' : '' ?>" aria-labelledby="navHeadingData" data-bs-parent="#adminNav">
      <div class="accordion-body p-0">
        <ul class="nav nav-pills flex-column gap-1 p-2">
          <li class="nav-item"><a class="nav-link <?= $active==='data'?'active':'' ?>" href="/admin/data/streams">Streams</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Users -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="navHeadingUsers">
      <button class="accordion-button <?= $openUsers ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapseUsers" aria-expanded="<?= $openUsers ? 'true' : 'false' ?>" aria-controls="navCollapseUsers">
        Users
      </button>
    </h2>
    <div id="navCollapseUsers" class="accordion-collapse collapse <?= $openUsers ? 'show' : '' ?>" aria-labelledby="navHeadingUsers" data-bs-parent="#adminNav">
      <div class="accordion-body p-0">
        <ul class="nav nav-pills flex-column gap-1 p-2">
          <li class="nav-item"><a class="nav-link <?= $active==='users'?'active':'' ?>" href="/admin/users">Users</a></li>
          <li class="nav-item"><a class="nav-link <?= $active==='users'?'active':'' ?>" href="/admin/groups">Groups</a></li>
          <li class="nav-item"><a class="nav-link <?= $active==='profile'?'active':'' ?>" href="/admin/profile">Profile</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Settings -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="navHeadingSettings">
      <button class="accordion-button <?= $openSettings ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapseSettings" aria-expanded="<?= $openSettings ? 'true' : 'false' ?>" aria-controls="navCollapseSettings">
        Settings
      </button>
    </h2>
    <div id="navCollapseSettings" class="accordion-collapse collapse <?= $openSettings ? 'show' : '' ?>" aria-labelledby="navHeadingSettings" data-bs-parent="#adminNav">
      <div class="accordion-body p-0">
        <ul class="nav nav-pills flex-column gap-1 p-2">
          <li class="nav-item"><a class="nav-link <?= $active==='settings'?'active':'' ?>" href="/admin/settings">Settings</a></li>
          <li class="nav-item"><a class="nav-link <?= $active==='variables'?'active':'' ?>" href="/admin/settings/variables">Variables</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Addons -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="navHeadingAddons">
      <button class="accordion-button <?= $openAddons ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapseAddons" aria-expanded="<?= $openAddons ? 'true' : 'false' ?>" aria-controls="navCollapseAddons">
        Addons
      </button>
    </h2>
    <div id="navCollapseAddons" class="accordion-collapse collapse <?= $openAddons ? 'show' : '' ?>" aria-labelledby="navHeadingAddons" data-bs-parent="#adminNav">
      <div class="accordion-body p-0">
        <ul class="nav nav-pills flex-column gap-1 p-2">
          <li class="nav-item"><a class="nav-link <?= $active==='addons'?'active':'' ?>" href="/admin/addons">Addons</a></li>
          <li class="nav-item"><a class="nav-link <?= $active==='themes'?'active':'' ?>" href="/admin/addons/themes">Themes</a></li>
        </ul>
      </div>
    </div>
  </div>

</div>

<hr>

<div class="d-grid gap-1 mt-2">
  <a class="btn btn-outline-danger btn-sm" href="/admin/logout">Logout</a>
</div>
