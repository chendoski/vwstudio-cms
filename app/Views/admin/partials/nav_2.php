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

$openContent   = in_array($active, ['content','files','pages','page-types','forms','blog-posts','blog-categories','blog-fields'], true);
$openStructure = in_array($active, ['structure','navigation','templates'], true);
$openData      = in_array($active, ['data'], true);
$openUsers     = in_array($active, ['users','profile','groups'], true);
$openSettings  = in_array($active, ['settings','variables'], true);
$openAddons    = in_array($active, ['addons','themes'], true);

?>
<div class="mb-3">
    <div class="fw-semibold"><?= esc($siteName) ?>&nbsp;<a href="<?= site_url();?>" target="_blank"><i class="bi bi-link"></i></a></div>
    <div class="small text-muted"><?= esc($displayUser) ?></div>
</div>

<div class="mb-3">
    <a class="admin-menu-link <?= $active==='dashboard' ? 'is-active' : '' ?>" href="/admin">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
</div>
<div class="accordion accordion-flush" id="adminNav">
    <!-- Content -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="navHeadingContent">
            <button class="accordion-button <?= $openContent ? '' : 'collapsed' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navCollapseContent"
                    aria-expanded="<?= $openContent ? 'true' : 'false' ?>" aria-controls="navCollapseContent">
                Content
            </button>
        </h2>
        <div id="navCollapseContent" class="accordion-collapse collapse <?= $openContent ? 'show' : '' ?>"
             aria-labelledby="navHeadingContent" data-bs-parent="#adminNav">
            <div class="accordion-body p-0">
                <ul class="nav flex-column admin-menu p-2">
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='pages' ? 'is-active' : '' ?>" href="/admin/content/pages">
                            <i class="bi bi-file-earmark-text"></i><span>Pages</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='page-types' ? 'is-active' : '' ?>" href="/admin/content/page-types">
                            <i class="bi bi-layout-text-sidebar"></i><span>Page Types</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='files' ? 'is-active' : '' ?>" href="/admin/content/files">
                            <i class="bi bi-folder2-open"></i><span>Files</span>
                        </a>
                    </li>
                    <li class="nav-item mt-2">
                        <div class="small text-muted px-2">Forms</div>
                    </li>
                    <li class="nav-item">
                        <a class="admin-menu-link <?= url_is('/admin/content/forms*') ? 'is-active' : '' ?>" href="/admin/content/forms">
                            <i class="bi bi-ui-checks-grid me-2"></i>
                            <span>Forms</span>
                        </a>
                    </li>

                    <li class="nav-item mt-2">
                        <div class="small text-muted px-2">Blog</div>
                    </li>

                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='blog-posts' ? 'is-active' : '' ?>" href="/admin/content/blog/posts">
                            <i class="bi bi-journal-text"></i><span>Posts</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='blog-categories' ? 'is-active' : '' ?>" href="/admin/content/blog/categories">
                            <i class="bi bi-tags"></i><span>Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='blog-fields' ? 'is-active' : '' ?>" href="/admin/content/blog/custom-fields">
                            <i class="bi bi-ui-checks"></i><span>Custom Fields</span>
                        </a>
                    </li>
                </ul>

            </div>
        </div>
    </div>

    <!-- Structure -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="navHeadingStructure">
            <button class="accordion-button <?= $openStructure ? '' : 'collapsed' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navCollapseStructure"
                    aria-expanded="<?= $openStructure ? 'true' : 'false' ?>" aria-controls="navCollapseStructure">
                Structure
            </button>
        </h2>
        <div id="navCollapseStructure" class="accordion-collapse collapse <?= $openStructure ? 'show' : '' ?>"
             aria-labelledby="navHeadingStructure" data-bs-parent="#adminNav">
            <div class="accordion-body p-0">
                <ul class="nav flex-column admin-menu p-2">
                    <!--<li class="nav-item">
                        <a class="admin-menu-link <?php /*= $active==='structure' ? 'is-active' : '' */?>" href="/admin/structure">
                            <i class="bi bi-diagram-3"></i><span>Overview</span>
                        </a>
                    </li>-->
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='sitemap' ? 'is-active' : '' ?>" href="/admin/structure/sitemap">
                            <i class="bi bi-diagram-3"></i><span>Sitemap</span>
                        </a>
                    </li>
                    <!-- Navigation belongs under Structure -->
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='navigation' ? 'is-active' : '' ?>" href="/admin/structure/navigation">
                            <i class="bi bi-list-nested"></i><span>Navigation</span>
                        </a>
                    </li>
                    <!-- Email Templates belongs under Structure -->
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='templates' ? 'is-active' : '' ?>" href="/admin/structure/templates">
                            <i class="bi bi-envelope"></i><span>Email Templates</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Data -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="navHeadingData">
            <button class="accordion-button <?= $openData ? '' : 'collapsed' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navCollapseData"
                    aria-expanded="<?= $openData ? 'true' : 'false' ?>" aria-controls="navCollapseData">
                Data
            </button>
        </h2>
        <div id="navCollapseData" class="accordion-collapse collapse <?= $openData ? 'show' : '' ?>"
             aria-labelledby="navHeadingData" data-bs-parent="#adminNav">
            <div class="accordion-body p-0">
                <ul class="nav flex-column admin-menu p-2">
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='data' ? 'is-active' : '' ?>" href="/admin/data/streams">
                            <i class="bi bi-database"></i><span>Streams</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Users -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="navHeadingUsers">
            <button class="accordion-button <?= $openUsers ? '' : 'collapsed' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navCollapseUsers"
                    aria-expanded="<?= $openUsers ? 'true' : 'false' ?>" aria-controls="navCollapseUsers">
                Users
            </button>
        </h2>
        <div id="navCollapseUsers" class="accordion-collapse collapse <?= $openUsers ? 'show' : '' ?>"
             aria-labelledby="navHeadingUsers" data-bs-parent="#adminNav">
            <div class="accordion-body p-0">
                <ul class="nav flex-column admin-menu p-2">
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='users' ? 'is-active' : '' ?>" href="/admin/users">
                            <i class="bi bi-people"></i><span>Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='groups' ? 'is-active' : '' ?>" href="/admin/groups">
                            <i class="bi bi-person-badge"></i><span>Groups</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='profile' ? 'is-active' : '' ?>" href="/admin/profile">
                            <i class="bi bi-person-circle"></i><span>Profile</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Settings -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="navHeadingSettings">
            <button class="accordion-button <?= $openSettings ? '' : 'collapsed' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navCollapseSettings"
                    aria-expanded="<?= $openSettings ? 'true' : 'false' ?>" aria-controls="navCollapseSettings">
                Settings
            </button>
        </h2>
        <div id="navCollapseSettings" class="accordion-collapse collapse <?= $openSettings ? 'show' : '' ?>"
             aria-labelledby="navHeadingSettings" data-bs-parent="#adminNav">
            <div class="accordion-body p-0">
                <ul class="nav flex-column admin-menu p-2">
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='settings' ? 'is-active' : '' ?>" href="/admin/settings">
                            <i class="bi bi-gear"></i><span>Settings</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='settings' ? 'is-active' : '' ?>" href="/admin/settings/variables">
                            <i class="bi bi-gear"></i><span>Variables</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Addons -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="navHeadingAddons">
            <button class="accordion-button <?= $openAddons ? '' : 'collapsed' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navCollapseAddons"
                    aria-expanded="<?= $openAddons ? 'true' : 'false' ?>" aria-controls="navCollapseAddons">
                Addons
            </button>
        </h2>
        <div id="navCollapseAddons" class="accordion-collapse collapse <?= $openAddons ? 'show' : '' ?>"
             aria-labelledby="navHeadingAddons" data-bs-parent="#adminNav">
            <div class="accordion-body p-0">
                <ul class="nav flex-column admin-menu p-2">
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='addons' ? 'is-active' : '' ?>" href="/admin/addons">
                            <i class="bi bi-puzzle"></i><span>Addons</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-menu-link <?= $active==='addons' ? 'is-active' : '' ?>" href="/admin/addons/themes">
                            <i class="bi bi-puzzle"></i><span>Themes</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>

<hr>

<div class="mt-2">
    <a class="admin-menu-link text-danger" href="/admin/logout">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
</div>
