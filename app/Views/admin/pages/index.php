<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div class="text-muted">A hierarchical overview of your site pages (legacy PyroCMS page tree).</div>

  <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalChooseType">
    Add Page
  </button>
</div>

<?php if (session('success')): ?>
  <div class="alert alert-success"><?= esc(session('success')) ?></div>
<?php endif; ?>
<?php if (session('error')): ?>
  <div class="alert alert-danger"><?= esc(session('error')) ?></div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card shadow-sm">
      <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <strong>Page Tree</strong>
        <small class="text-muted">Click a page to manage it</small>
      </div>
      <div class="card-body">
        <?php if (empty($tree)): ?>
          <div class="text-muted">No pages found.</div>
        <?php else: ?>

          <?php
          $renderNode = function($node, $depth = 0) use (&$renderNode) {
              $pad = $depth * 18;
              $title = $node['title'] ?? '';
              $uri   = $node['uri'] ?: ($node['slug'] ?? '');
              $status= $node['status'] ?? 'draft';
              $isHome = ((int)($node['is_home'] ?? 0) === 1);

              $badge = $status === 'live'
                  ? '<span class="badge bg-success ms-2">Live</span>'
                  : '<span class="badge bg-secondary ms-2">Draft</span>';

              $homeBadge = $isHome ? '<span class="badge bg-info text-dark ms-2">Home</span>' : '';

              echo '<div class="d-flex align-items-center py-2 border-bottom" style="padding-left:' . (int)$pad . 'px">';
              echo '  <a href="#" class="page-pick text-decoration-none flex-grow-1"'
                  . ' data-id="' . (int)$node['id'] . '"'
                  . ' data-title="' . esc($title) . '"'
                  . ' data-uri="' . esc($uri) . '"'
                  . ' data-status="' . esc($status) . '"'
                  . ' data-ishome="' . (int)$isHome . '"'
                  . ' data-parent="' . (int)($node['parent_id'] ?? 0) . '"'
                  . ' data-type="' . esc($node['type_id'] ?? '') . '"'
                  . '>'
                  . esc($title)
                  . '</a>';
              echo $badge . $homeBadge;
              echo '</div>';

              if (!empty($node['_children'])) {
                  foreach ($node['_children'] as $child) {
                      $renderNode($child, $depth + 1);
                  }
              }
          };
          ?>

          <?php foreach ($tree as $node): ?>
            <?php $renderNode($node, 0); ?>
          <?php endforeach; ?>

        <?php endif; ?>
      </div>
    </div>

    <div class="form-text mt-2">
      Tip: PyroCMS supports drag-and-drop reordering in the page tree. We'll add that next (requires an AJAX endpoint to update <code>order</code> / parent).
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card shadow-sm" id="pageSummary">
      <div class="card-header bg-white">
        <strong>Page Options</strong>
      </div>
      <div class="card-body">
        <div class="text-muted" id="summaryEmpty">
          Select a page in the tree to see options.
        </div>

        <div id="summaryBody" class="d-none">
          <div class="mb-2">
            <div class="h5 mb-1" id="sumTitle"></div>
            <div><code id="sumUri"></code></div>
          </div>

          <div class="mb-3">
            <span class="badge bg-secondary" id="sumStatus"></span>
            <span class="badge bg-info text-dark d-none" id="sumHome">Home</span>
          </div>

          <div class="d-grid gap-2">
            <a class="btn btn-outline-primary" id="btnEdit" href="#">Edit</a>
            <a class="btn btn-outline-secondary" id="btnAddChild" href="#">Add Child</a>
            <a class="btn btn-outline-secondary" id="btnDuplicate" href="#">Duplicate</a>

            <form id="deleteForm" method="post" action="#" onsubmit="return confirm('Delete this page (and all child pages)?');">
              <?= csrf_field() ?>
              <button class="btn btn-outline-danger w-100" type="submit">Delete</button>
            </form>
          </div>

          <hr class="my-3">

          <div class="small text-muted">
            Per PyroCMS UI flow, options appear after selecting a page in the tree. citeturn1view0
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Choose Page Type Modal (PyroCMS uses a pop-up when multiple page types exist) -->
<div class="modal fade" id="modalChooseType" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Choose a Page Type</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php if (empty($types)): ?>
          <div class="alert alert-warning mb-0">No page types found. Create a Page Type first. <a href="/admin/content/page-types" class="btn btn-outline-secondary btn-sm">
                  Manage Page Types
              </a></div>
        <?php elseif (count($types) === 1): ?>
          <div class="d-grid">
            <a class="btn btn-primary" href="<?= site_url('admin/content/pages/new?type_id=' . (int)$types[0]['id']) ?>">
              <?= esc($types[0]['title'] ?? 'Page') ?>
            </a>
          </div>
        <?php else: ?>
          <div class="list-group">
            <?php foreach ($types as $t): ?>
              <a class="list-group-item list-group-item-action"
                 href="<?= site_url('admin/content/pages/new?type_id=' . (int)$t['id']) ?>">
                <div class="fw-semibold"><?= esc($t['title'] ?? '') ?></div>
                <?php if (!empty($t['description'])): ?>
                  <div class="small text-muted"><?= esc($t['description']) ?></div>
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  const picks = document.querySelectorAll('.page-pick');
  const summaryEmpty = document.getElementById('summaryEmpty');
  const summaryBody  = document.getElementById('summaryBody');

  const sumTitle = document.getElementById('sumTitle');
  const sumUri   = document.getElementById('sumUri');
  const sumStatus= document.getElementById('sumStatus');
  const sumHome  = document.getElementById('sumHome');

  const btnEdit = document.getElementById('btnEdit');
  const btnAddChild = document.getElementById('btnAddChild');
  const btnDuplicate= document.getElementById('btnDuplicate');
  const deleteForm  = document.getElementById('deleteForm');

  function select(el){
    picks.forEach(p => p.classList.remove('fw-bold'));
    el.classList.add('fw-bold');

    const id = el.dataset.id;
    const title = el.dataset.title;
    const uri = el.dataset.uri;
    const status = el.dataset.status;
    const isHome = el.dataset.ishome === '1';

    sumTitle.textContent = title || '(Untitled)';
    sumUri.textContent   = '/' + (uri || '');
    sumStatus.textContent = (status === 'live') ? 'Live' : 'Draft';
    sumStatus.className = 'badge ' + ((status === 'live') ? 'bg-success' : 'bg-secondary');

    if (isHome) sumHome.classList.remove('d-none');
    else sumHome.classList.add('d-none');

    btnEdit.href = '<?= site_url('admin/content/pages/edit') ?>/' + id;
    btnDuplicate.href = '<?= site_url('admin/content/pages/duplicate') ?>/' + id;

    // Add child: choose type modal again, but preserve parent_id via query string.
    btnAddChild.href = '#';
    btnAddChild.onclick = function(e){
      e.preventDefault();
      const modalEl = document.getElementById('modalChooseType');
      // rewrite modal links to include parent_id
      modalEl.querySelectorAll('a[href*="admin/content/pages/new"]').forEach(a=>{
        const url = new URL(a.href);
        url.searchParams.set('parent_id', id);
        a.href = url.toString();
      });
      const m = bootstrap.Modal.getOrCreateInstance(modalEl);
      m.show();
    };

    deleteForm.action = '<?= site_url('admin/content/pages/delete') ?>/' + id;

    summaryEmpty.classList.add('d-none');
    summaryBody.classList.remove('d-none');
  }

  picks.forEach(el => el.addEventListener('click', function(e){
    e.preventDefault();
    select(el);
  }));

  // Auto-select first page for convenience
  if (picks.length) select(picks[0]);
})();
</script>

<?= $this->endSection() ?>
