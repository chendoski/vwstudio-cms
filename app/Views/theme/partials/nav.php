<?php
$render = function(array $items) use (&$render) {
  echo '<ul class="navbar-nav">';
  foreach ($items as $i) {
    echo '<li class="nav-item">
      <a class="nav-link" href="'.esc($i['_href'],'attr').'">'.esc($i['title']).'</a>
    </li>';
  }
  echo '</ul>';
};
$render($items);
