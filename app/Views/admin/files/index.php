<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <div class="text-muted small" id="files-breadcrumbs">
            <?php if (!empty($activeFolder)): ?>
                <span>Folder: <?= esc($activeFolder['name'] ?? '') ?></span>
            <?php else: ?>
                <span>Folder: Root</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="d-flex gap-2">
        <div class="btn-group" role="group" aria-label="View mode">
            <button class="btn btn-outline-secondary" type="button" id="view-table" title="Row view">
                <span class="small">Rows</span>
            </button>
            <button class="btn btn-outline-secondary" type="button" id="view-cards" title="Card view">
                <span class="small">Cards</span>
            </button>
        </div>

        <div class="input-group">
            <span class="input-group-text">Search</span>
            <input id="files-search" type="text" class="form-control" placeholder="filename, title, alt...">
        </div>

        <button class="btn btn-outline-primary" id="btn-new-folder" type="button">New Folder</button>

        <label class="btn btn-primary mb-0">
            Upload<input id="files-upload" type="file" name="files[]" multiple hidden>
        </label>
    </div>
</div>

<!-- Upload Progress -->
<div class="progress mb-2 d-none" id="upload-progress-wrap" style="height: 12px;">
    <div class="progress-bar progress-bar-striped progress-bar-animated" id="upload-progress" role="progressbar" style="width: 0%;">0%</div>
</div>
<div class="d-none mb-2 small" id="upload-meta">
    <span id="upload-current" class="fw-semibold"></span>
    <span class="text-muted" id="upload-count"></span>
</div>
<ul class="d-none small mb-3" id="upload-file-list" style="padding-left: 1.1rem;"></ul>

<style>
    #upload-progress { white-space: nowrap; }
    .drag-handle { cursor: grab; user-select: none; }
</style>

<div class="row g-3">
    <div class="col-12 col-lg-3">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span>Folders</span>
                <button class="btn btn-sm btn-outline-danger" id="btn-delete-folder" type="button" title="Delete selected folder">Delete</button>
            </div>
            <div class="card-body" id="folder-tree">
                <?= view('admin/files/_folder_tree', ['tree' => $tree ?? [], 'activeFolderId' => $activeFolderId ?? 0]) ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-9">
        <div class="card">
            <div class="card-header">
                <span id="files-list-title">Files</span>
            </div>
            <div class="card-body" id="files-list">
                <?= view('admin/files/_files_table', ['files' => $files ?? [], 'activeFolderId' => $activeFolderId ?? 0]) ?>
            </div>
        </div>

        <div class="card mt-3 d-none" id="search-panel">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span>Search Results</span>
                <button class="btn btn-sm btn-outline-secondary" id="btn-close-search" type="button">Close</button>
            </div>
            <div class="card-body" id="search-results"></div>
        </div>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="modal-folder" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form-folder">
                <div class="modal-header">
                    <h5 class="modal-title">Create Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="parent_id" id="folder-parent-id" value="<?= (int)($activeFolderId ?? 0) ?>">
                    <div class="mb-3">
                        <label class="form-label">Folder Name</label>
                        <input type="text" class="form-control" name="name" required>
                        <div class="form-text">Will be created under the selected folder.</div>
                    </div>
                    <div class="alert alert-danger d-none" id="folder-error"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" type="submit">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-file" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="modal-file-content">
            <!-- loaded via AJAX -->
        </div>
    </div>
</div>

<!-- SortableJS for drag & drop ordering -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

<script>
    // IMPORTANT: bootstrap.bundle is loaded at the bottom of the layout.
    // So we wait until window 'load' to ensure bootstrap is available before using bootstrap.Modal.
    window.addEventListener('load', async () => {
        const folderTree = document.getElementById('folder-tree');
        const filesList = document.getElementById('files-list');
        const crumbsEl = document.getElementById('files-breadcrumbs');
        const uploadInput = document.getElementById('files-upload');
        const searchInput = document.getElementById('files-search');
        const searchPanel = document.getElementById('search-panel');
        const searchResults = document.getElementById('search-results');

        if (!folderTree || !filesList || !crumbsEl || !uploadInput || !searchInput) {
            console.error('Files UI: missing expected DOM elements');
            return;
        }

        const escapeHtml = (s) => (s ?? '').toString()
            .replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;')
            .replaceAll('"','&quot;').replaceAll("'","&#039;");

        let activeFolderId = <?= (int)($activeFolderId ?? 0) ?>;
        let viewMode = localStorage.getItem('cms.files.view') || 'table';
        if (viewMode === 'columns') viewMode = 'cards';

        let sortable = null;

        // -----------------------------
        // Hash routing
        // -----------------------------
        const normalizePath = (p) => (p || '')
            .toString()
            .replace(/^#/, '')
            .replace(/^\/+|\/+$/g, '');

        const resolveFolderPath = async (path) => {
            const clean = normalizePath(path);
            if (!clean) return 0;

            const res = await fetch(`/admin/content/files/resolve?path=${encodeURIComponent(clean)}`, {
                headers: { 'Accept': 'application/json' }
            });

            const data = await res.json().catch(() => null);
            if (!data || !data.ok) return null;

            const id = parseInt(data.id, 10);
            return Number.isFinite(id) ? id : null;
        };

        const loadFromHash = async () => {
            const clean = normalizePath(location.hash);
            const id = await resolveFolderPath(clean);
            if (id === null) {
                // If invalid hash, fall back to root WITHOUT wiping the hash
                return loadFolder(0, { syncHash: false });
            }
            return loadFolder(id, { syncHash: false }); // don't bounce hash while navigating by hash
        };

        // -----------------------------
        // Sortable
        // -----------------------------
        const initSortable = () => {
            const root = document.getElementById('files-sortable');
            if (!root || typeof Sortable === 'undefined') return;

            if (sortable) {
                try { sortable.destroy(); } catch (e) {}
                sortable = null;
            }

            let container = root;
            let draggable = '[data-file-id]';

            // TABLE: <tbody id="files-sortable">
            if (container.tagName === 'TBODY') {
                draggable = 'tr[data-file-id]';
            }
            // CARDS: <div class="row ... " id="files-sortable"> and children are .col
            else if (container.classList.contains('row')) {
                draggable = '.col[data-file-id]';
            }
            // COLUMNS: <div class="files-cols" id="files-sortable"> and children are .files-col-item
            else if (container.classList.contains('files-cols')) {
                draggable = '.files-col-item[data-file-id]';
            }

            sortable = new Sortable(container, {
                animation: 150,
                handle: '.drag-handle',
                draggable,
                dataIdAttr: 'data-file-id',
                ghostClass: 'opacity-50',
                forceFallback: true,
                fallbackOnBody: true,
                filter: 'a,button,input,textarea,select,label',
                preventOnFilter: false,

                onEnd: async () => {
                    const ids = sortable.toArray().filter(Boolean);
                    if (!ids.length) return;

                    const fd = new FormData();
                    fd.append('folder_id', activeFolderId);
                    fd.append('view', viewMode);
                    ids.forEach(id => fd.append('ids[]', id));

                    const res = await fetch(
                        '/admin/content/files/reorder?view=' + encodeURIComponent(viewMode),
                        { method: 'POST', body: fd }
                    );

                    const data = await res.json().catch(() => null);
                    if (!data || !data.ok) {
                        alert((data && data.error) ? data.error : 'Failed to save ordering');
                        return;
                    }

                    filesList.innerHTML = data.html;
                    initSortable();
                }
            });
        };

        // -----------------------------
        // View mode buttons
        // -----------------------------
        const setViewButtons = () => {
            for (const v of ['table','cards']) {
                const btn = document.getElementById('view-' + v);
                if (!btn) continue;
                btn.classList.toggle('btn-secondary', viewMode === v);
                btn.classList.toggle('btn-outline-secondary', viewMode !== v);
            }
        };

        setViewButtons();

        document.getElementById('view-table')?.addEventListener('click', () => {
            viewMode = 'table';
            localStorage.setItem('cms.files.view', viewMode);
            setViewButtons();
            loadFolder(activeFolderId);
        });

        document.getElementById('view-cards')?.addEventListener('click', () => {
            viewMode = 'cards';
            localStorage.setItem('cms.files.view', viewMode);
            setViewButtons();
            loadFolder(activeFolderId);
        });

        // -----------------------------
        // Modals
        // -----------------------------
        const modalFolderEl = document.getElementById('modal-folder');
        const modalFileEl = document.getElementById('modal-file');

        const hasBootstrap = (typeof window.bootstrap !== 'undefined' && window.bootstrap.Modal);
        const modalFolder = hasBootstrap ? new bootstrap.Modal(modalFolderEl) : null;
        const modalFile = hasBootstrap ? new bootstrap.Modal(modalFileEl) : null;

        // -----------------------------
        // Resize controls inside modal (image)
        // -----------------------------
        const setupResizeControls = () => {
            const modal = document.getElementById('modal-file-content');
            if (!modal) return;

            const img = modal.querySelector('#img-preview');
            const wInput = modal.querySelector('#img-width');
            const hInput = modal.querySelector('#img-height');
            const lock = modal.querySelector('#img-lock-ratio');
            const dims = modal.querySelector('#img-current-dims');

            if (!img || !wInput || !hInput || !lock || !dims) return;

            const init = () => {
                const natW = img.naturalWidth || 0;
                const natH = img.naturalHeight || 0;
                if (!natW || !natH) return;

                const ratio = natW / natH;
                dims.textContent = `${natW} × ${natH}px`;

                wInput.value = natW;
                hInput.value = natH;

                const clamp = (v) => {
                    const n = parseInt(v, 10);
                    return Number.isFinite(n) && n > 0 ? n : null;
                };

                let lastChanged = 'w';

                wInput.addEventListener('input', () => {
                    lastChanged = 'w';
                    if (!lock.checked) return;
                    const w = clamp(wInput.value);
                    if (!w) return;
                    hInput.value = Math.max(1, Math.round(w / ratio));
                });

                hInput.addEventListener('input', () => {
                    lastChanged = 'h';
                    if (!lock.checked) return;
                    const h = clamp(hInput.value);
                    if (!h) return;
                    wInput.value = Math.max(1, Math.round(h * ratio));
                });

                lock.addEventListener('change', () => {
                    if (!lock.checked) return;
                    if (lastChanged === 'w') {
                        const w = clamp(wInput.value);
                        if (w) hInput.value = Math.max(1, Math.round(w / ratio));
                    } else {
                        const h = clamp(hInput.value);
                        if (h) wInput.value = Math.max(1, Math.round(h * ratio));
                    }
                });
            };

            if (img.complete) init();
            else img.addEventListener('load', init, { once: true });
        };

        // -----------------------------
        // Breadcrumbs
        // -----------------------------
        const setBreadcrumbs = (crumbs) => {
            if (!Array.isArray(crumbs) || crumbs.length === 0) return;
            const parts = crumbs.map(c => `<a href="#" class="crumb" data-id="${c.id}">${escapeHtml(c.name)}</a>`);
            crumbsEl.innerHTML = parts.join(' <span class="text-muted">/</span> ');
            crumbsEl.querySelectorAll('a.crumb').forEach(a => {
                a.addEventListener('click', (e) => {
                    e.preventDefault();
                    loadFolder(parseInt(a.dataset.id, 10));
                });
            });
        };

        // -----------------------------
        // Folder loading
        // -----------------------------
        const loadFolder = async (id, opts = {}) => {
            const { syncHash = true } = opts;

            const res = await fetch(`/admin/content/files/folder/${id}?view=${encodeURIComponent(viewMode)}`, {
                headers: { 'Accept': 'application/json' }
            });

            const data = await res.json().catch(() => null);
            if (!data || !data.ok) { alert((data && data.error) || 'Failed to load folder'); return; }

            activeFolderId = id;
            filesList.innerHTML = data.html;
            initSortable();
            setBreadcrumbs(data.breadcrumbs);

            // Only update the URL hash when we explicitly want to (normal navigation)
            // and only if we have a non-empty path so root doesn't wipe hashes.
            if (syncHash && data.path != null) {
                const clean = normalizePath(data.path);
                if (clean) {
                    const newHash = '#' + clean;
                    if (location.hash !== newHash) history.replaceState(null, '', newHash);
                }
            }

            // highlight folder
            folderTree.querySelectorAll('[data-folder]').forEach(el => el.classList.remove('fw-bold'));
            const active = folderTree.querySelector(`[data-folder="${id}"]`);
            if (active) active.classList.add('fw-bold');
        };

        // React to hash changes like #test/subdir
        window.addEventListener('hashchange', () => {
            loadFromHash();
        });

        // -----------------------------
        // Initial load: prefer hash if present
        // -----------------------------
        if (location.hash && location.hash.length > 1) {
            await loadFromHash();
        } else {
            await loadFolder(activeFolderId);
        }

        // -----------------------------
        // Folder tree click
        // -----------------------------

        folderTree.addEventListener('click', (e) => {

            if (searchInput.value.trim().length >= 2) {
                searchInput.value = '';
            }

            const a = e.target.closest('[data-folder]');
            if (!a) return;
            e.preventDefault();
            loadFolder(parseInt(a.dataset.folder, 10));
        });

        // -----------------------------
        // New folder modal
        // -----------------------------
        document.getElementById('btn-new-folder')?.addEventListener('click', () => {
            document.getElementById('folder-parent-id').value = activeFolderId;
            document.getElementById('folder-error').classList.add('d-none');
            document.querySelector('#form-folder input[name="name"]').value = '';
            if (modalFolder) modalFolder.show();
            else modalFolderEl.classList.add('show');
        });

        document.getElementById('form-folder')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(e.target);
            const res = await fetch('/admin/content/files/folder', { method: 'POST', body: fd });
            const data = await res.json().catch(() => null);
            if (!data || !data.ok) {
                const err = document.getElementById('folder-error');
                err.textContent = (data && data.error) || 'Failed';
                err.classList.remove('d-none');
                return;
            }
            folderTree.innerHTML = data.treeHtml;
            if (modalFolder) modalFolder.hide();
            loadFolder(parseInt(data.id, 10));
        });

        document.getElementById('btn-delete-folder')?.addEventListener('click', async () => {
            if (!activeFolderId) return;
            if (!confirm('Delete this folder? (must be empty)')) return;
            const res = await fetch(`/admin/content/files/folder/delete/${activeFolderId}`, { method: 'POST' });
            const data = await res.json().catch(() => null);
            if (!data || !data.ok) { alert((data && data.error) || 'Cannot delete'); return; }
            folderTree.innerHTML = data.treeHtml;
            const rootLink = folderTree.querySelector('[data-folder]');
            if (rootLink) loadFolder(parseInt(rootLink.dataset.folder, 10));
        });

        // -----------------------------
        // Upload: per-file progress + smooth % + filename list
        // -----------------------------
        uploadInput.addEventListener('change', async () => {
            if (!uploadInput.files || uploadInput.files.length === 0) return;

            const files = Array.from(uploadInput.files);
            uploadInput.disabled = true;

            const wrap = document.getElementById('upload-progress-wrap');
            const bar = document.getElementById('upload-progress');
            const meta = document.getElementById('upload-meta');
            const currentEl = document.getElementById('upload-current');
            const countEl = document.getElementById('upload-count');
            const listEl = document.getElementById('upload-file-list');

            let raf = null;
            let shownPct = 0;

            const showProgress = () => {
                wrap?.classList.remove('d-none');
                meta?.classList.remove('d-none');
                listEl?.classList.remove('d-none');
                shownPct = 0;
                if (bar) { bar.style.width = '0%'; bar.textContent = '0%'; }
                if (currentEl) currentEl.textContent = '';
                if (countEl) countEl.textContent = '';
                if (listEl) listEl.innerHTML = '';
            };

            const hideProgress = () => {
                wrap?.classList.add('d-none');
                meta?.classList.add('d-none');
                listEl?.classList.add('d-none');
                if (bar) { bar.style.width = '0%'; bar.textContent = '0%'; }
            };

            const setBarImmediate = (pct, label = null) => {
                shownPct = pct;
                if (!bar) return;
                bar.style.width = `${pct}%`;
                bar.textContent = label ?? `${pct}%`;
            };

            const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

            const animateTo = (targetPct, durationMs = 160, labelAtEnd = null) => {
                targetPct = Math.max(0, Math.min(100, Math.round(targetPct)));
                if (raf) cancelAnimationFrame(raf);

                const startPct = shownPct;
                const delta = targetPct - startPct;
                const start = performance.now();

                const step = (now) => {
                    const t = Math.min(1, (now - start) / durationMs);
                    const eased = easeOutCubic(t);
                    const next = Math.round(startPct + delta * eased);

                    if (t >= 1) {
                        setBarImmediate(targetPct, labelAtEnd ?? `${targetPct}%`);
                        return;
                    } else {
                        setBarImmediate(next, `${next}%`);
                    }

                    raf = requestAnimationFrame(step);
                };

                raf = requestAnimationFrame(step);
            };

            const addFileRow = (file) => {
                if (!listEl) return null;
                const li = document.createElement('li');
                li.textContent = `${file.name} — queued`;
                listEl.appendChild(li);
                return li;
            };

            const uploadOneFile = (file, idx, total, rowEl) => {
                return new Promise((resolve, reject) => {
                    if (currentEl) currentEl.textContent = `Uploading: ${file.name}`;
                    if (countEl) countEl.textContent = ` (${idx}/${total})`;
                    if (rowEl) rowEl.textContent = `${file.name} — 0%`;

                    const fd = new FormData();
                    fd.append('folder_id', activeFolderId);
                    fd.append('view', viewMode);
                    fd.append('files[]', file, file.name);

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', '/admin/content/files/upload');

                    xhr.upload.addEventListener('progress', (ev) => {
                        if (!ev.lengthComputable) return;
                        const pct = Math.max(0, Math.min(100, Math.round((ev.loaded / ev.total) * 100)));
                        animateTo(pct);
                        if (rowEl) rowEl.textContent = `${file.name} — ${pct}%`;
                    });

                    xhr.onreadystatechange = () => {
                        if (xhr.readyState !== 4) return;

                        let data = null;
                        try { data = JSON.parse(xhr.responseText || '{}'); } catch (e) {}

                        if (!xhr.status || xhr.status >= 400 || !data || !data.ok) {
                            const msg = (data && data.error) ? data.error : `Upload failed (HTTP ${xhr.status || 0})`;
                            if (rowEl) rowEl.textContent = `${file.name} — ❌ failed`;
                            reject(new Error(msg));
                            return;
                        }

                        // Update list HTML
                        filesList.innerHTML = data.html;
                        initSortable();

                        if (rowEl) rowEl.textContent = `${file.name} — ✅ complete`;

                        // reset bar for next file
                        setTimeout(() => animateTo(0, 140), 120);

                        resolve();
                    };

                    xhr.send(fd);
                });
            };

            showProgress();

            const rows = files.map(addFileRow);

            try {
                for (let i = 0; i < files.length; i++) {
                    await uploadOneFile(files[i], i + 1, files.length, rows[i]);
                }

                if (currentEl) currentEl.textContent = 'Upload complete';
                if (countEl) countEl.textContent = '';
                setBarImmediate(100, '100%');

                setTimeout(() => hideProgress(), 900);
            } catch (err) {
                alert(err?.message || 'Upload failed');
                setTimeout(() => hideProgress(), 1500);
            } finally {
                uploadInput.value = '';
                uploadInput.disabled = false;
            }
        });

        // -----------------------------
        // File list click handlers (edit/delete)
        // -----------------------------
        filesList.addEventListener('click', async (e) => {
            const btn = e.target.closest('[data-edit-file]');
            if (btn) {
                e.preventDefault();
                const id = btn.dataset.editFile;
                const res = await fetch(`/admin/content/files/edit/${id}`, { headers: { 'Accept': 'application/json' } });
                const data = await res.json().catch(() => null);
                if (!data || !data.ok) { alert((data && data.error) || 'Failed to load'); return; }
                document.getElementById('modal-file-content').innerHTML = data.html;
                setupResizeControls();
                if (modalFile) modalFile.show();
                return;
            }

            const del = e.target.closest('[data-delete-file]');
            if (del) {
                e.preventDefault();
                if (!confirm('Delete this file?')) return;
                const res = await fetch(`/admin/content/files/delete/${del.dataset.deleteFile}?view=${encodeURIComponent(viewMode)}`, { method: 'POST' });
                const data = await res.json().catch(() => null);
                if (!data || !data.ok) { alert((data && data.error) || 'Delete failed'); return; }
                filesList.innerHTML = data.html;
                initSortable();
            }
        });

        // -----------------------------
        // Modal file save
        // -----------------------------
        modalFileEl.addEventListener('submit', async (e) => {
            const form = e.target.closest('form[data-file-edit-form]');
            if (!form) return;
            e.preventDefault();
            const id = form.dataset.fileEditForm;
            const fd = new FormData(form);
            fd.append('view', viewMode);
            const res = await fetch(`/admin/content/files/edit/${id}?view=${encodeURIComponent(viewMode)}`, { method: 'POST', body: fd });
            const data = await res.json().catch(() => null);
            if (!data || !data.ok) { alert((data && data.error) || 'Save failed'); return; }
            filesList.innerHTML = data.html;
            initSortable();
            if (modalFile) modalFile.hide();
        });

        // -----------------------------
        // AJAX search (debounced)
        // -----------------------------
        // AJAX search (debounced) - render into main files area
        let t = null;
        let isSearching = false;

        searchInput.addEventListener('input', () => {
            clearTimeout(t);
            const q = searchInput.value.trim();

            // Hide the bottom panel always (we're not using it)
            searchPanel?.classList.add('d-none');
            if (searchResults) searchResults.innerHTML = '';

            // If cleared, go back to current folder
            if (q.length < 2) {
                if (isSearching) {
                    isSearching = false;
                    loadFolder(activeFolderId);
                }
                return;
            }

            isSearching = true;

            t = setTimeout(async () => {
                const res = await fetch(
                    `/admin/content/files/search?q=${encodeURIComponent(q)}&view=${encodeURIComponent(viewMode)}`,
                    { headers: { 'Accept': 'application/json' } }
                );

                const data = await res.json().catch(() => null);
                if (!data || !data.ok) return;

                // ✅ Put results in the main area
                filesList.innerHTML = data.html;

                // Usually we don't allow reordering search results
                if (sortable) { try { sortable.destroy(); } catch(e) {} sortable = null; }
            }, 300);
        });

// Optional: "Close" just clears and restores folder
        document.getElementById('btn-close-search')?.addEventListener('click', () => {
            searchInput.value = '';
            isSearching = false;
            searchPanel?.classList.add('d-none');
            if (searchResults) searchResults.innerHTML = '';
            loadFolder(activeFolderId);
        });


        document.getElementById('btn-close-search')?.addEventListener('click', () => {
            searchPanel.classList.add('d-none');
            searchInput.value = '';
        });

        // Safe init (folder load already calls it, but harmless)
        initSortable();
    });
</script>


<?= $this->endSection() ?>
