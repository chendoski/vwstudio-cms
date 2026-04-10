<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$groupTitle = $group['title'] ?? 'Navigation';
$groupId    = (int)($group['id'] ?? ($groupId ?? 0));

$byParent = [];
foreach (($links ?? []) as $l) {
    $pid = (int)($l['parent'] ?? 0);
    $byParent[$pid][] = $l;
}

$render = function (int $parentId) use (&$render, &$byParent) {
    echo '<ul class="nav-sortable list-group" data-parent="'.(int)$parentId.'">';
    foreach ($byParent[$parentId] ?? [] as $l) {
        $id = (int)$l['id'];

        echo '<li class="list-group-item nav-item-row p-2" data-id="'.$id.'">';

        echo '  <div class="nav-row d-flex align-items-center gap-2">';
        echo '    <span class="drag-handle" title="Drag to reorder" aria-label="Drag handle">';
        echo '      <i class="bi bi-grip-vertical" aria-hidden="true"></i>';
        echo '      <span class="drag-fallback" aria-hidden="true">⋮⋮</span>';
        echo '    </span>';

        echo '    <div class="flex-grow-1">';
        echo '      <div class="fw-semibold">'.esc($l['title'] ?? '').'</div>';
        echo '      <div class="small text-muted">'.esc($l['link_type'] ?? 'uri').' • pos '.(int)($l['position'] ?? 0).'</div>';
        echo '    </div>';

        echo '    <div class="text-nowrap d-flex gap-1">';
        echo '      <button class="btn btn-sm btn-outline-primary js-edit" type="button"
                    data-id="'.$id.'"
                    data-title="'.esc($l["title"] ?? "", "attr").'"
                    data-target="'.esc($l["target"] ?? "", "attr").'"
                    data-class="'.esc($l["class"] ?? "", "attr").'"
                    data-restricted="'.esc($l["restricted_to"] ?? "", "attr").'">Edit</button>';
        echo '      <button class="btn btn-sm btn-outline-danger js-delete" type="button"
                    data-id="'.$id.'"
                    data-title="'.esc($l["title"] ?? "", "attr").'">Delete</button>';
        echo '    </div>';
        echo '  </div>';

        // Always show a child dropzone UL (even if empty)
        echo '  <div class="nav-children mt-2">';
        echo '    <div class="drop-hint small text-muted">Drop here to make a child</div>';
        $render($id);
        echo '  </div>';

        echo '</li>';
    }
    echo '</ul>';
};
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="h5 mb-0"><?= esc($groupTitle) ?></div>
        <div class="text-muted small">Drag to reorder. Drag into “Drop here to make a child” to nest. Click Save Order to persist.</div>
    </div>

    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin/structure/navigation') ?>">Back</a>

        <a class="btn btn-success btn-sm"
           href="<?= site_url("admin/structure/navigation/{$groupId}/links/create") ?>">
            Add Link
        </a>

        <button id="saveOrder" class="btn btn-primary btn-sm" type="button">Save Order</button>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="nav-root">
    <?php $render(0); ?>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editLinkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Link</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="m_id">

                <div class="mb-2">
                    <label class="form-label" for="m_title">Title</label>
                    <input class="form-control" id="m_title" type="text">
                </div>

                <div class="mb-2">
                    <label class="form-label" for="m_target">Target</label>
                    <select class="form-select" id="m_target">
                        <option value="">Default</option>
                        <option value="_blank">New tab (_blank)</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label" for="m_class">CSS Class</label>
                    <input class="form-control" id="m_class" type="text" placeholder="e.g. nav-special">
                </div>

                <div class="mb-2">
                    <label class="form-label" for="m_restricted">Restricted To</label>
                    <input class="form-control" id="m_restricted" type="text" placeholder="Optional">
                </div>

                <div class="small text-muted">
                    Quick edit updates only the most common fields. Use the full edit screen for link type changes.
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" id="m_save" type="button">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteLinkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Link</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">Are you sure you want to delete:</div>
                <div class="fw-semibold" id="d_title"></div>
                <input type="hidden" id="d_id">
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="d_confirm" type="button">Delete</button>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-root > ul.nav-sortable { margin: 0; padding: 0; }
    .nav-sortable { list-style: none; padding-left: 0; }
    .nav-item-row { border-radius: .5rem; margin-bottom: .5rem; }

    .drag-handle{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        width: 32px;
        height: 32px;
        border-radius: .5rem;
        cursor: grab;
        user-select: none;
        border: 1px solid rgba(0,0,0,.10);
        background: rgba(0,0,0,.03);
        color: rgba(0,0,0,.55);
        flex: 0 0 auto;
    }
    .drag-handle:active{ cursor: grabbing; }
    .drag-fallback{ font-weight: 700; line-height: 1; display:none; }
    .drag-handle .bi{ font-size: 1.1rem; line-height: 1; }

    /* If icons haven't painted yet, show fallback */
    .drag-handle .bi:empty + .drag-fallback { display:inline; }

    .nav-children{
        margin-left: 1.25rem;
        border-left: 2px dashed rgba(0,0,0,.12);
        padding-left: 1rem;
    }

    .nav-children > .drop-hint{
        display:block;
        padding: .25rem .5rem;
        border-radius: .375rem;
        background: rgba(13,110,253,.05);
        border: 1px dashed rgba(13,110,253,.25);
        margin-bottom: .5rem;
    }

    /* Ensure empty child UL is droppable */
    .nav-children > ul.nav-sortable { min-height: 18px; padding-bottom: .25rem; }

    /* Hover polish */
    .nav-row:hover { background: rgba(0,0,0,.02); border-radius: .5rem; }

    /* Sortable ghost */
    .sortable-ghost { opacity: .4; }
</style>

<!-- Prefer local file if you have it; CDN works if allowed -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

<script>
    (function () {
        function initSortables() {
            if (typeof Sortable === 'undefined') {
                console.error('SortableJS not loaded.');
                return;
            }

            document.querySelectorAll('ul.nav-sortable').forEach(function (ul) {
                if (ul.dataset.sortableInit === '1') return;
                ul.dataset.sortableInit = '1';

                new Sortable(ul, {
                    group: 'navlinks',
                    animation: 150,
                    handle: '.drag-handle',
                    ghostClass: 'sortable-ghost',
                    fallbackOnBody: true,
                    swapThreshold: 0.65
                });
            });
        }

        function collectItems(rootUl) {
            const items = [];
            function walk(ul, parentId) {
                const lis = ul.querySelectorAll(':scope > li[data-id]');
                let pos = 1;

                lis.forEach(li => {
                    const id = parseInt(li.dataset.id, 10);
                    items.push({ id, parent: parentId || 0, position: pos++ });

                    const childUl = li.querySelector(':scope .nav-children > ul.nav-sortable');
                    if (childUl) walk(childUl, id);
                });
            }
            walk(rootUl, 0);
            return items;
        }

        async function saveOrder() {
            const root = document.querySelector('ul.nav-sortable[data-parent="0"]') || document.querySelector('ul.nav-sortable');
            const items = root ? collectItems(root) : [];

            const res = await fetch('<?= site_url("admin/structure/navigation/{$groupId}/links/reorder") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                },
                body: JSON.stringify({ items })
            });

            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json.ok) throw new Error(json.error || 'Save failed');
        }

        const editModalEl   = document.getElementById('editLinkModal');
        const deleteModalEl = document.getElementById('deleteLinkModal');
        const editModal     = (editModalEl && window.bootstrap) ? new bootstrap.Modal(editModalEl) : null;
        const deleteModal   = (deleteModalEl && window.bootstrap) ? new bootstrap.Modal(deleteModalEl) : null;

        const $ = (id) => document.getElementById(id);

        async function quickUpdate(id, payload) {
            const res = await fetch('<?= site_url("admin/structure/navigation/{$groupId}/links/quick-update") ?>/' + id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                },
                body: JSON.stringify(payload)
            });

            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json.ok) throw new Error(json.error || 'Update failed');
        }

        async function deleteLink(id) {
            const res = await fetch('<?= site_url("admin/structure/navigation/{$groupId}/links/delete-json") ?>/' + id, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                }
            });

            const json = await res.json().catch(() => ({}));
            if (!res.ok || !json.ok) throw new Error(json.error || 'Delete failed');
        }

        document.addEventListener('DOMContentLoaded', function () {
            initSortables();

            // Save order
            const saveBtn = document.getElementById('saveOrder');
            saveBtn?.addEventListener('click', async function () {
                const old = saveBtn.textContent;
                saveBtn.disabled = true;
                saveBtn.textContent = 'Saving...';
                try {
                    await saveOrder();
                    saveBtn.textContent = 'Saved';
                    setTimeout(() => saveBtn.textContent = old, 900);
                } catch (e) {
                    alert(e.message || 'Save failed');
                    saveBtn.textContent = old;
                } finally {
                    saveBtn.disabled = false;
                }
            });

            // Inline edit/delete open
            document.addEventListener('click', function (e) {
                const edit = e.target.closest('.js-edit');
                if (edit) {
                    $('m_id').value = edit.dataset.id || '';
                    $('m_title').value = edit.dataset.title || '';
                    $('m_target').value = edit.dataset.target || '';
                    $('m_class').value = edit.dataset.class || '';
                    $('m_restricted').value = edit.dataset.restricted || '';
                    editModal?.show();
                    return;
                }

                const del = e.target.closest('.js-delete');
                if (del) {
                    $('d_id').value = del.dataset.id || '';
                    $('d_title').textContent = del.dataset.title || '';
                    deleteModal?.show();
                }
            });

            // Inline edit save
            $('m_save')?.addEventListener('click', async function () {
                const id = $('m_id').value;
                if (!id) return;

                const payload = {
                    title: $('m_title').value,
                    target: $('m_target').value,
                    class: $('m_class').value,
                    restricted_to: $('m_restricted').value
                };

                const btn = this;
                const old = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Saving...';

                try {
                    await quickUpdate(id, payload);
                    editModal?.hide();
                    location.reload();
                } catch (e) {
                    alert(e.message || 'Update failed');
                } finally {
                    btn.disabled = false;
                    btn.textContent = old;
                }
            });

            // Inline delete confirm
            $('d_confirm')?.addEventListener('click', async function () {
                const id = $('d_id').value;
                if (!id) return;

                const btn = this;
                const old = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Deleting...';

                try {
                    await deleteLink(id);
                    deleteModal?.hide();
                    location.reload();
                } catch (e) {
                    alert(e.message || 'Delete failed');
                } finally {
                    btn.disabled = false;
                    btn.textContent = old;
                }
            });
        });
    })();
</script>

<?= $this->endSection() ?>
