<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Blog') ?></title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 0; padding: 24px; background:#fafafa; color:#111; }
        .wrap { max-width: 980px; margin: 0 auto; }
        .card { background:#fff; border:1px solid #e6e6e6; border-radius: 12px; padding: 18px; margin-bottom: 14px; }
        .muted { color:#666; font-size: 14px; }
        a { color: #0b62d6; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .row { display:flex; gap:14px; flex-wrap:wrap; }
        .col { flex: 1 1 280px; }
        .chip { display:inline-block; padding:7px 10px; border:1px solid #ddd; border-radius: 999px; background:#fff; margin: 4px 6px 0 0; font-size: 14px; }
        .chip.active { border-color:#0b62d6; }
        .pager { display:flex; gap:8px; align-items:center; justify-content:space-between; margin-top: 18px; }
        .pagination { display:flex; gap:6px; list-style:none; padding:0; margin:0; }
        .pagination li a, .pagination li span { display:inline-block; padding:8px 10px; border:1px solid #ddd; border-radius: 10px; background:#fff; }
        .pagination li.active span { border-color:#0b62d6; }
        .pagination li.disabled span { color:#999; background:#f3f3f3; }
        input[type="text"] { width: 100%; padding:10px 12px; border:1px solid #ddd; border-radius: 12px; }
        button { padding:10px 12px; border:1px solid #ddd; border-radius: 12px; background:#fff; cursor:pointer; }
    </style>
</head>
<body>
<div class="wrap">
    <h1 style="margin:0 0 6px 0;"><?= esc($title ?? 'Blog') ?></h1>
    <div class="muted" style="margin-bottom:16px;">
        <?= esc((int)($total ?? 0)) ?> posts
        <?php if (($mode ?? '') === 'category' && !empty($category)): ?>
            · Category: <?= esc($category['title']) ?>
        <?php endif; ?>
        <?php if (($mode ?? '') === 'search' && ($q ?? '') !== ''): ?>
            · Query: “<?= esc($q) ?>”
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="row">
            <div class="col">
                <div class="muted" style="margin-bottom:6px;">Search</div>
                <div class="row" style="align-items:center;">
                    <div class="col">
                        <input id="search-q" type="text" value="<?= esc($q ?? '') ?>" placeholder="Search blog…">
                    </div>
                    <div style="flex:0 0 auto;">
                        <button id="search-btn" type="button">Search</button>
                    </div>
                </div>
                <div class="muted" style="margin-top:8px;">
                    Pretty URL: <code>/blog/search/your%20query</code>
                </div>
            </div>

            <div class="col">
                <div class="muted" style="margin-bottom:6px;">Categories</div>
                <?php
                $mode = (string)($mode ?? 'all');
                $activeCatSlug = ($category['slug'] ?? '');
                ?>
                <div>
                    <a class="chip <?= $mode === 'all' ? 'active' : '' ?>" href="/blog">All</a>
                    <?php foreach (($categories ?? []) as $c): ?>
                        <a
                                class="chip <?= ($mode === 'category' && $activeCatSlug === ($c['slug'] ?? '')) ? 'active' : '' ?>"
                                href="/blog/<?= esc($c['slug'] ?? '') ?>"
                        >
                            <?= esc($c['title'] ?? '') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (empty($rows)): ?>
        <div class="card">
            <div class="muted">No posts found.</div>
        </div>
    <?php endif; ?>

    <?php foreach ($rows as $r): ?>
        <?php
        $postTitle = $r['title'] ?? '(Untitled)';
        $slug = $r['slug'] ?? '';
        $when = ($r['updated'] ?? '') ?: ($r['created'] ?? '');
        $intro = trim(strip_tags((string)($r['intro'] ?? '')));
        if ($intro === '') {
            $intro = trim(strip_tags((string)($r['body'] ?? '')));
        }
        if (strlen($intro) > 240) $intro = substr($intro, 0, 240) . '…';
        ?>
        <div class="card">
            <div style="font-size:20px; font-weight:700; margin-bottom:6px;">
                <!-- NOTE: detail uses /post/{slug} to avoid collision with /blog/{category} -->
                <a href="/post/<?= esc($slug) ?>"><?= esc($postTitle) ?></a>
            </div>
            <div class="muted" style="margin-bottom:10px;">
                <?= esc($when) ?>
                <?php if (!empty($r['category_title'])): ?>
                    · <a href="/blog/<?= esc($r['category_slug'] ?? '') ?>"><?= esc($r['category_title']) ?></a>
                <?php endif; ?>
            </div>
            <?php if ($intro !== ''): ?>
                <div><?= esc($intro) ?></div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <?php
    $page = (int)($page ?? 1);
    $lastPage = (int)($lastPage ?? 1);
    $basePath = (string)($basePath ?? '/blog');

    $mkUrl = function(int $p) use ($basePath) {
        return ($p <= 1) ? $basePath : ($basePath . '/page/' . $p);
    };

    $prev = max(1, $page - 1);
    $next = min($lastPage, $page + 1);
    $start = max(1, $page - 2);
    $end = min($lastPage, $page + 2);
    ?>

    <?php if ($lastPage > 1): ?>
        <div class="pager">
            <div class="muted">Page <?= esc($page) ?> of <?= esc($lastPage) ?></div>

            <ul class="pagination" aria-label="Blog pagination">
                <li class="<?= $page <= 1 ? 'disabled' : '' ?>">
                    <?= $page <= 1
                        ? '<span>&laquo;</span>'
                        : '<a href="'.esc($mkUrl($prev)).'">&laquo;</a>' ?>
                </li>

                <?php if ($start > 1): ?>
                    <li><a href="<?= esc($mkUrl(1)) ?>">1</a></li>
                    <?php if ($start > 2): ?>
                        <li class="disabled"><span>…</span></li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                    <?php if ($p === $page): ?>
                        <li class="active"><span><?= esc($p) ?></span></li>
                    <?php else: ?>
                        <li><a href="<?= esc($mkUrl($p)) ?>"><?= esc($p) ?></a></li>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($end < $lastPage): ?>
                    <?php if ($end < $lastPage - 1): ?>
                        <li class="disabled"><span>…</span></li>
                    <?php endif; ?>
                    <li><a href="<?= esc($mkUrl($lastPage)) ?>"><?= esc($lastPage) ?></a></li>
                <?php endif; ?>

                <li class="<?= $page >= $lastPage ? 'disabled' : '' ?>">
                    <?= $page >= $lastPage
                        ? '<span>&raquo;</span>'
                        : '<a href="'.esc($mkUrl($next)).'">&raquo;</a>' ?>
                </li>
            </ul>
        </div>
    <?php endif; ?>
</div>

<script>
    (function(){
        const btn = document.getElementById('search-btn');
        const input = document.getElementById('search-q');
        if (!btn || !input) return;

        const go = () => {
            const q = (input.value || '').trim();
            if (!q) {
                window.location.href = '/blog';
                return;
            }
            window.location.href = '/blog/search/' + encodeURIComponent(q);
        };

        btn.addEventListener('click', go);
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                go();
            }
        });
    })();
</script>
</body>
</html>
