<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="position-absolute top-0 end-0 m-3">
    <button class="btn btn-primary" id="btn-add-category" type="button">Add Category</button>
</div>

<div class="card">
    <div class="card-body" id="categories-wrap">
        <?= view('admin/blog/_categories_table', ['rows' => $rows]) ?>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-category" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form-category">
                <div class="modal-header">
                    <h5 class="modal-title" id="category-modal-title">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="cat-id" value="">
                    <div class="mb-2">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" id="cat-title" name="title" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Slug</label>
                        <input type="text" class="form-control" id="cat-slug" name="slug" required>
                    </div>
                    <div class="alert alert-danger d-none" id="cat-error"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
    window.addEventListener('load', () => {
        const wrap = document.getElementById('categories-wrap');

        const modalEl = document.getElementById('modal-category');
        const hasBootstrap = (typeof window.bootstrap !== 'undefined' && window.bootstrap.Modal);
        const modal = hasBootstrap ? new bootstrap.Modal(modalEl) : null;

        const btnAdd = document.getElementById('btn-add-category');
        const form = document.getElementById('form-category');
        const catId = document.getElementById('cat-id');
        const title = document.getElementById('cat-title');
        const slug = document.getElementById('cat-slug');
        const err = document.getElementById('cat-error');
        const modalTitle = document.getElementById('category-modal-title');

        const slugify = (s) => (s || '')
            .toLowerCase().trim()
            .replace(/['"]/g,'')
            .replace(/[^a-z0-9]+/g,'-')
            .replace(/^-+|-+$/g,'');

        const initSortable = () => {
            const tbody = document.getElementById('categories-sortable');
            if (!tbody || typeof Sortable === 'undefined') return;

            new Sortable(tbody, {
                animation: 150,
                handle: '.drag-handle',
                draggable: 'tr[data-cat-id]',
                dataIdAttr: 'data-cat-id',
                ghostClass: 'opacity-50',
                onEnd: async () => {
                    const ids = Array.from(tbody.querySelectorAll('tr[data-cat-id]')).map(tr => tr.dataset.catId).filter(Boolean);
                    const fd = new FormData();
                    ids.forEach(id => fd.append('ids[]', id));

                    const res = await fetch('/admin/content/blog/categories/reorder', { method: 'POST', body: fd });
                    const data = await res.json().catch(() => null);
                    if (!data || !data.ok) return alert((data && data.error) || 'Failed to save ordering');

                    wrap.innerHTML = data.html;
                    initSortable();
                }
            });
        };

        initSortable();

        btnAdd.addEventListener('click', () => {
            catId.value = '';
            title.value = '';
            slug.value = '';
            err.classList.add('d-none');
            modalTitle.textContent = 'Add Category';
            modal?.show();
        });

        title.addEventListener('input', () => {
            if (!catId.value) slug.value = slugify(title.value);
        });

        wrap.addEventListener('click', async (e) => {
            const edit = e.target.closest('[data-edit-cat]');
            if (edit) {
                e.preventDefault();
                catId.value = edit.dataset.editCat;
                title.value = edit.dataset.title || '';
                slug.value = edit.dataset.slug || '';
                err.classList.add('d-none');
                modalTitle.textContent = 'Edit Category';
                modal?.show();
                return;
            }

            const del = e.target.closest('[data-delete-cat]');
            if (del) {
                e.preventDefault();
                if (!confirm('Delete this category?')) return;

                const res = await fetch(`/admin/content/blog/categories/delete/${del.dataset.deleteCat}`, { method: 'POST' });
                const data = await res.json().catch(() => null);
                if (!data || !data.ok) return alert((data && data.error) || 'Delete failed');

                wrap.innerHTML = data.html;
                initSortable();
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            err.classList.add('d-none');

            const fd = new FormData();
            fd.append('title', title.value.trim());
            fd.append('slug', slug.value.trim());

            const id = catId.value ? parseInt(catId.value, 10) : 0;

            const url = id
                ? `/admin/content/blog/categories/update/${id}`
                : `/admin/content/blog/categories/create`;

            const res = await fetch(url, { method: 'POST', body: fd });
            const data = await res.json().catch(() => null);

            if (!data || !data.ok) {
                err.textContent = (data && data.error) || 'Failed';
                err.classList.remove('d-none');
                return;
            }

            wrap.innerHTML = data.html;
            initSortable();
            modal?.hide();
        });
    });
</script>

<?= $this->endSection() ?>
