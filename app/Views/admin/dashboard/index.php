<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Recent Form Submissions</h2>
                <a href="/admin/data/streams/form_submissions/entries" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Form</th><th>Contact</th><th>Submitted</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (empty($recentSubmissions)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No form submissions yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($recentSubmissions as $submission): ?>
                            <tr>
                                <td><?= esc($submission['form_name'] ?: 'Form') ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($submission['name'] ?: 'Unknown') ?></div>
                                    <div class="small text-muted"><?= esc($submission['email'] ?: '') ?></div>
                                </td>
                                <td><?= esc((string) $submission['submitted_at']) ?></td>
                                <td><span class="badge text-bg-<?= ($submission['status'] ?? 'new') === 'new' ? 'primary' : 'secondary' ?>"><?= esc((string) ($submission['status'] ?? 'new')) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h2 class="h5 mb-0">Traffic Overview</h2></div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-6"><div class="border rounded p-3"><div class="text-muted small">Today</div><div class="fs-4 fw-semibold"><?= number_format($traffic['today']) ?></div></div></div>
                    <div class="col-6"><div class="border rounded p-3"><div class="text-muted small">This Week</div><div class="fs-4 fw-semibold"><?= number_format($traffic['week']) ?></div></div></div>
                    <div class="col-6"><div class="border rounded p-3"><div class="text-muted small">This Month</div><div class="fs-4 fw-semibold"><?= number_format($traffic['month']) ?></div></div></div>
                    <div class="col-6"><div class="border rounded p-3"><div class="text-muted small">Total Views</div><div class="fs-4 fw-semibold"><?= number_format($traffic['total']) ?></div></div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h2 class="h5 mb-0">Top 10 Pages</h2></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Page</th><th class="text-end">Views</th></tr></thead>
                        <tbody>
                        <?php if (empty($topPages)): ?>
                            <tr><td colspan="2" class="text-center text-muted py-4">No page views tracked yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($topPages as $page): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= esc($page['title'] ?: $page['uri']) ?></div>
                                    <div class="small text-muted"><code><?= esc($page['uri']) ?></code></div>
                                </td>
                                <td class="text-end"><?= number_format((int) $page['views']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h2 class="h5 mb-0">Recent Content Changes</h2></div>
            <div class="list-group list-group-flush">
                <?php if (empty($recentContent)): ?>
                    <div class="list-group-item text-muted">No recent content changes.</div>
                <?php endif; ?>
                <?php foreach ($recentContent as $item): ?>
                    <a href="<?= esc($item['url']) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold"><?= esc($item['title']) ?></div>
                            <div class="small text-muted"><?= esc($item['type']) ?></div>
                        </div>
                        <small class="text-muted"><?= date('Y-m-d H:i', $item['updated_on']) ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h2 class="h5 mb-0">Latest Users</h2></div>
            <div class="list-group list-group-flush">
                <?php if (empty($latestUsers)): ?>
                    <div class="list-group-item text-muted">No users found.</div>
                <?php endif; ?>
                <?php foreach ($latestUsers as $user): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold"><?= esc($user['display_name'] ?: $user['username']) ?></div>
                            <div class="small text-muted"><?= esc($user['email']) ?></div>
                        </div>
                        <small class="text-muted"><?= esc((string) ($user['created_at'] ?? '')) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm h-100"><div class="card-header"><h2 class="h5 mb-0">Draft Content</h2></div><div class="card-body">
            <div class="d-flex justify-content-between"><span>Draft Pages</span><strong><?= number_format($stats['pages_draft']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Published Pages</span><strong><?= number_format($stats['pages_live']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Blog Posts</span><strong><?= number_format($stats['blog_total']) ?></strong></div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100"><div class="card-header"><h2 class="h5 mb-0">Sitemap Overview</h2></div><div class="card-body">
            <div class="d-flex justify-content-between"><span>Total Pages</span><strong><?= number_format($stats['pages_total']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Forms</span><strong><?= number_format($stats['forms_total']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Users</span><strong><?= number_format($stats['users_total']) ?></strong></div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100"><div class="card-header"><h2 class="h5 mb-0">System Status</h2></div><div class="card-body">
            <div class="d-flex justify-content-between"><span>PHP</span><strong><?= esc($system['php']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>CodeIgniter</span><strong><?= esc($system['ci']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Disk Free</span><strong><?= esc((string) $system['disk_free_gb']) ?> GB</strong></div>
            <div class="d-flex justify-content-between"><span>Cache Writable</span><strong><?= $system['cache_writable'] ? 'Yes' : 'No' ?></strong></div>
        </div></div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100"><div class="card-header"><h2 class="h5 mb-0">Site Activity Log</h2></div><div class="card-body text-muted">This widget is ready for a dedicated activity log table once you add it.</div></div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100"><div class="card-header"><h2 class="h5 mb-0">Quick Actions</h2></div><div class="card-body d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="/admin/content/pages/new">Create Page</a>
            <a class="btn btn-outline-primary" href="/admin/content/blog/new">Add Blog Post</a>
            <a class="btn btn-outline-primary" href="/admin/content/files">Upload Media</a>
            <a class="btn btn-outline-primary" href="/admin/structure/navigation">Manage Navigation</a>
        </div></div>
    </div>
</div>

<?= $this->endSection() ?>
