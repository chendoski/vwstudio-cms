<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <div class="text-muted small">Create, edit, and manage blog posts.</div>
    </div>
    <div>
        <a class="btn btn-primary" href="/admin/content/blog/create">
            <i class="bi bi-plus-lg me-1"></i>
            New Post
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-12 col-md-3">
                <label class="form-label mb-1 small text-muted">Status</label>
                <select class="form-select" id="filter-status">
                    <option value="" <?= ($status === '') ? 'selected' : '' ?>>All</option>
                    <option value="live" <?= ($status === 'live') ? 'selected' : '' ?>>Live</option>
                    <option value="draft" <?= ($status === 'draft') ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label mb-1 small text-muted">Category</label>
                <select class="form-select" id="filter-category">
                    <option value="0" <?= ((int)$category === 0) ? 'selected' : '' ?>>All</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= esc($c['id']) ?>" <?= ((int)$category === (int)$c['id']) ? 'selected' : '' ?>>
                            <?= esc($c['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label mb-1 small text-muted">Search</label>
                <input type="text" class="form-control" id="filter-q" value="<?= esc($q) ?>" placeholder="Search title, slug, intro, body, tags...">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body" id="posts-list">
        <?= view('admin/blog/_posts_table', [
            'rows' => $rows,
            'status' => $status,
            'category' => $category,
            'q' => $q,
            'page' => $page ?? 1,
            'perPage' => $perPage ?? 25,
            'total' => $total ?? 0,
            'lastPage' => $lastPage ?? 1,
        ]) ?>
    </div>
</div>

<script>
    window.addEventListener('load', () => {
        const statusEl = document.getElementById('filter-status');
        const catEl = document.getElementById('filter-category');
        const qEl = document.getElementById('filter-q');
        const listEl = document.getElementById('posts-list');

        let t = null;
        let currentPage = <?= (int)($page ?? 1) ?>;
        window.__blogPostsPage = currentPage;

        const load = async (page = null) => {
            if (page !== null) currentPage = page;
            window.__blogPostsPage = currentPage;

            const status = statusEl.value;
            const category = catEl.value;
            const q = qEl.value.trim();

            const res = await fetch(`/admin/content/blog/posts/list?status=${encodeURIComponent(status)}&category=${encodeURIComponent(category)}&q=${encodeURIComponent(q)}&page=${encodeURIComponent(currentPage)}`, {
                headers: { 'Accept': 'application/json' }
            });

            const data = await res.json().catch(() => null);
            if (!data || !data.ok) return;

            listEl.innerHTML = data.html;
        };

        statusEl.addEventListener('change', () => load(1));
        catEl.addEventListener('change', () => load(1));

        qEl.addEventListener('input', () => {
            currentPage = 1;
            if (t) clearTimeout(t);
            t = setTimeout(load, 300);
        });

        // Handle pagination clicks inside the AJAX list
        listEl.addEventListener('click', (e) => {
            const a = e.target.closest('a[data-page]');
            if (!a) return;
            e.preventDefault();
            const p = parseInt(a.dataset.page || '1', 10);
            if (!isNaN(p)) load(p);
        });
    });

    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-delete-post]');
        if (!btn) return;

        const id = btn.dataset.deletePost;
        if (!id) return;

        if (!confirm('Delete this post? This cannot be undone.')) return;

        const res = await fetch(`/admin/content/blog/delete/${id}?status=${encodeURIComponent(document.getElementById('filter-status')?.value || '')}&category=${encodeURIComponent(document.getElementById('filter-category')?.value || 0)}&q=${encodeURIComponent((document.getElementById('filter-q')?.value || '').trim())}&page=${encodeURIComponent((window.__blogPostsPage || 1))}`, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const data = await res.json().catch(() => null);
        if (!data || !data.ok) {
            alert(data?.error || 'Failed to delete post');
            return;
        }

        // Reload posts list (AJAX)
        const list = document.getElementById('posts-list');
        if (list && data.html) {
            list.innerHTML = data.html;
        }
    });
</script>

<?= $this->endSection() ?>
