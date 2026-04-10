<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$p = $post ?? null;
$isEdit = $p && !empty($p['id']);
$id = (int)($p['id'] ?? 0);

$title = (string)($p['title'] ?? '');
$slug  = (string)($p['slug'] ?? '');
$status = (string)($p['status'] ?? 'draft');
$intro = (string)($p['intro'] ?? '');
$body  = (string)($p['body'] ?? '');
$categoryId = (int)($p['category_id'] ?? 0);
$tags = (string)($p['keywords'] ?? '');

$publishedAt = '';
if (!empty($p['created_on'])) {
    $publishedAt = date('Y-m-d\TH:i', (int)$p['created_on']);
}
?>

<div class="position-absolute top-0 end-0 m-3">
    <a class="btn btn-outline-secondary" href="/admin/content/blog/posts">Back to Posts</a>
</div>

<form method="post" action="<?= $isEdit ? '/admin/content/blog/edit/'.$id : '/admin/content/blog/create' ?>">
    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-content" type="button">Content</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-fields" type="button">Custom Fields</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-options" type="button">Options</button></li>
    </ul>

    <div class="tab-content border border-top-0 rounded-bottom p-3">
        <!-- CONTENT -->
        <div class="tab-pane fade show active" id="tab-content">
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <label class="form-label">Title</label>
                    <input class="form-control" id="post-title" name="title" value="<?= esc($title) ?>" required>
                </div>
                <div class="col-12 col-lg-6">
                    <label class="form-label">Slug</label>
                    <input class="form-control" id="post-slug" name="slug" value="<?= esc($slug) ?>" required>
                </div>
                <div class="col-12 col-lg-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="draft" <?= ($status==='draft')?'selected':'' ?>>Draft</option>
                        <option value="live" <?= ($status==='live')?'selected':'' ?>>Live</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Intro</label>
                    <textarea class="form-control" name="intro" rows="3"><?= esc($intro) ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Content</label>
                    <textarea class="form-control" id="post-body" name="body" rows="14"><?= esc($body) ?></textarea>
                </div>
            </div>
        </div>

        <!-- CUSTOM FIELDS -->
        <div class="tab-pane fade" id="tab-fields">
            <?php if (empty($assignedFields)): ?>
                <div class="text-muted">No custom fields assigned. Add fields under Blog → Custom Fields.</div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($assignedFields as $f): ?>
                        <div class="col-12 col-lg-6">
                            <label class="form-label"><?= esc($f['name']) ?></label>

                            <?php
                            $key = $f['slug'];
                            $val = $meta[$key] ?? '';
                            $type = $f['type'];
                            ?>

                            <?php if ($type === 'textarea'): ?>
                                <textarea class="form-control" name="cf[<?= esc($key) ?>]" rows="4"><?= esc((string)$val) ?></textarea>
                            <?php elseif ($type === 'boolean'): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="cf[<?= esc($key) ?>]" <?= ((string)$val==='1')?'checked':'' ?>>
                                    <label class="form-check-label">Enabled</label>
                                </div>
                            <?php elseif ($type === 'number'): ?>
                                <input class="form-control" type="number" name="cf[<?= esc($key) ?>]" value="<?= esc((string)$val) ?>">
                            <?php elseif ($type === 'datetime'): ?>
                                <input class="form-control" type="datetime-local" name="cf[<?= esc($key) ?>]" value="<?= esc((string)$val) ?>">
                            <?php else: ?>
                                <input class="form-control" type="text" name="cf[<?= esc($key) ?>]" value="<?= esc((string)$val) ?>">
                            <?php endif; ?>

                            <div class="form-text text-muted">Slug: <?= esc($key) ?> (<?= esc($type) ?>)</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- OPTIONS -->
        <div class="tab-pane fade" id="tab-options">
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <label class="form-label">Publish Date</label>
                    <input class="form-control" type="datetime-local" name="published_at" value="<?= esc($publishedAt) ?>">
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category_id" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= ((int)$categoryId === (int)$c['id'])?'selected':'' ?>>
                                <?= esc($c['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Tags</label>

                    <div class="border rounded p-2" id="tags-wrap">
                        <div class="d-flex flex-wrap gap-1" id="tags-chips"></div>
                        <input class="form-control border-0 p-0 mt-2" id="tags-input" type="text" placeholder="Type tag and press Enter">
                    </div>

                    <input type="hidden" name="tags" id="tags-hidden" value="<?= esc($tags) ?>">
                    <div class="form-text">Comma-separated storage in <code>default_blog.keywords</code>.</div>
                </div>
                <div class="col-12">



                    <div class="form-group">
                        <label for="meta_title">Meta Title</label>
                        <input
                                type="text"
                                name="meta_title"
                                id="meta_title"
                                class="form-control"
                                value="<?= esc($meta['meta_title'] ?? '') ?>"
                                maxlength="255"
                        >
                    </div>

                    <div class="form-group">
                        <label for="meta_description">Meta Description</label>
                        <textarea
                                name="meta_description"
                                id="meta_description"
                                class="form-control"
                                rows="3"
                        ><?= esc($meta['meta_description'] ?? '') ?></textarea>
                    </div>
                </fieldset>


            </div>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-end gap-2">
        <a class="btn btn-outline-secondary" href="/admin/content/blog/posts">Cancel</a>
        <button class="btn btn-primary" type="submit">Save</button>
    </div>
</form>

<!-- CKEditor 4 -->
<script src="/admin-assets/ckeditor/ckeditor.js"></script>
<script>
    window.addEventListener('load', () => {
        // Auto-slug from title (only if user hasn't manually edited slug)
        const title = document.getElementById('post-title');
        const slug  = document.getElementById('post-slug');
        let slugTouched = false;

        const slugify = (s) => (s || '')
            .toLowerCase().trim()
            .replace(/['"]/g,'')
            .replace(/[^a-z0-9]+/g,'-')
            .replace(/^-+|-+$/g,'');

        slug.addEventListener('input', () => { slugTouched = true; });
        title.addEventListener('input', () => {
            if (!slugTouched) slug.value = slugify(title.value);
        });

        // CKEditor init
        if (window.CKEDITOR) {
            CKEDITOR.replace('post-body', {
                height: 420
            });
        }

        // Tags chips (Pyro-ish)
        const hidden = document.getElementById('tags-hidden');
        const input = document.getElementById('tags-input');
        const chips = document.getElementById('tags-chips');

        const normalize = (t) => (t || '').trim().replace(/^,+|,+$/g,'');
        const getTags = () => normalize(hidden.value)
            .split(',')
            .map(s => normalize(s))
            .filter(Boolean);

        const setTags = (arr) => {
            const uniq = Array.from(new Set(arr.map(normalize).filter(Boolean)));
            hidden.value = uniq.join(',');
            render();
        };

        const addTag = (t) => {
            t = normalize(t);
            if (!t) return;
            const arr = getTags();
            if (!arr.includes(t)) arr.push(t);
            setTags(arr);
        };

        const removeTag = (t) => {
            const arr = getTags().filter(x => x !== t);
            setTags(arr);
        };

        const render = () => {
            chips.innerHTML = '';
            for (const t of getTags()) {
                const el = document.createElement('span');
                el.className = 'badge bg-secondary d-inline-flex align-items-center gap-2';
                el.innerHTML = `<span>${t}</span><button type="button" class="btn btn-sm btn-link text-white p-0" data-tag-remove="${t}" style="text-decoration:none;">×</button>`;
                chips.appendChild(el);
            }
        };

        chips.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-tag-remove]');
            if (!btn) return;
            removeTag(btn.dataset.tagRemove);
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTag(input.value);
                input.value = '';
            }
            if (e.key === 'Backspace' && input.value === '') {
                const arr = getTags();
                if (arr.length) removeTag(arr[arr.length - 1]);
            }
        });

        render();
    });
</script>

<?= $this->endSection() ?>
