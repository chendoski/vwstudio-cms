<?php
$activeFolderId = (int)($activeFolderId ?? 0);

$render = function(array $nodes, int $depth = 0) use (&$render, $activeFolderId) {
    if (empty($nodes)) return;
    echo '<ul class="list-unstyled mb-0" style="padding-left:' . ($depth ? '1rem' : '0') . '">';
    foreach ($nodes as $n) {
        $id = (int)$n['id'];
        $isActive = $id === $activeFolderId;
        echo '<li class="mb-1">';
        echo '<a href="#" data-folder="' . $id . '" class="text-decoration-none ' . ($isActive ? 'fw-bold' : '') . '">';
        echo '📁 ' . esc($n['name']);
        echo '</a>';
        if (!empty($n['children'])) $render($n['children'], $depth + 1);
        echo '</li>';
    }
    echo '</ul>';
};

$render($tree ?? []);
