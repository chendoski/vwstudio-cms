<table class="table table-hover align-middle mb-0">
    <thead>
    <tr>
        <th style="width: 90px;">ID</th>
        <th>Title</th>
        <th style="width: 140px;">Status</th>
        <th style="width: 200px;">Category</th>
        <th style="width: 220px;">Updated</th>
        <th style="width: 170px;" class="text-end">Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($rows)): ?>
        <tr>
            <td colspan="6" class="text-muted py-4 text-center">No posts found.</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($rows as $r): ?>
        <tr>
            <td class="text-muted"><?= esc($r['id']) ?></td>
            <td>
                <div class="fw-semibold"><?= esc($r['title']) ?></div>
                <div class="text-muted small">/<?= esc($r['slug']) ?></div>
            </td>
            <td>
                <?php if (($r['status'] ?? '') === 'live'): ?>
                    <span class="badge bg-success">Live</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Draft</span>
                <?php endif; ?>
            </td>
            <td><?= esc($r['category_title'] ?? '—') ?></td>
            <td class="text-muted small">
                <?= esc(($r['updated'] ?? '') ?: ($r['created'] ?? '')) ?>
            </td>
            <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="/admin/content/blog/edit/<?= esc($r['id']) ?>">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <button type="button" class="btn btn-sm btn-outline-danger" data-delete-post="<?= esc($r['id']) ?>">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php
$page = (int)($page ?? 1);
$lastPage = (int)($lastPage ?? 1);
$total = (int)($total ?? 0);
$status = (string)($status ?? '');
$category = (int)($category ?? 0);
$q = (string)($q ?? '');

// Build query string helper
$qsBase = http_build_query([
    'status' => $status,
    'category' => $category,
    'q' => $q,
]);
?>

<?php if ($lastPage > 1): ?>
    <div class="d-flex align-items-center justify-content-between border-top p-3">
        <div class="text-muted small">
            Showing page <?= esc($page) ?> of <?= esc($lastPage) ?><?= $total ? ' · ' . esc($total) . ' total' : '' ?>
        </div>

        <nav aria-label="Blog posts pagination">
            <ul class="pagination mb-0">
                <?php
                $mkUrl = function(int $p) use ($qsBase) {
                    $q = $qsBase ? ($qsBase . '&') : '';
                    return '/admin/content/blog/posts?'.$q.'page='.$p;
                };

                $prev = max(1, $page - 1);
                $next = min($lastPage, $page + 1);

                // Windowed pager
                $start = max(1, $page - 2);
                $end = min($lastPage, $page + 2);
                ?>

                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= esc($mkUrl($prev)) ?>" data-page="<?= esc($prev) ?>" aria-label="Previous">&laquo;</a>
                </li>

                <?php if ($start > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= esc($mkUrl(1)) ?>" data-page="1">1</a>
                    </li>
                    <?php if ($start > 2): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= esc($mkUrl($p)) ?>" data-page="<?= esc($p) ?>"><?= esc($p) ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($end < $lastPage): ?>
                    <?php if ($end < $lastPage - 1): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= esc($mkUrl($lastPage)) ?>" data-page="<?= esc($lastPage) ?>"><?= esc($lastPage) ?></a>
                    </li>
                <?php endif; ?>

                <li class="page-item <?= $page >= $lastPage ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= esc($mkUrl($next)) ?>" data-page="<?= esc($next) ?>" aria-label="Next">&raquo;</a>
                </li>
            </ul>
        </nav>
    </div>
<?php endif; ?>
