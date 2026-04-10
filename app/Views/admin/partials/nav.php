<?php $active = $active ?? ''; ?>
<aside class="sidebar">
  <h2 style="margin-top:0">Admin</h2>
  <a class="<?= $active === 'dashboard' ? 'active' : '' ?>" href="/admin">Dashboard</a>
  <a class="<?= $active === 'content' ? 'active' : '' ?>" href="/admin/content">Content</a>
  <div style="margin-left: 1rem; margin-bottom: .5rem;">
    <a class="<?= $active === 'files' ? 'active' : '' ?>" href="/admin/content/files">Files</a>
  </div>
  <a class="<?= $active === 'structure' ? 'active' : '' ?>" href="/admin/structure">Structure</a>
  <a class="<?= $active === 'data' ? 'active' : '' ?>" href="/admin/data/streams">Data</a>
  <a class="<?= $active === 'users' ? 'active' : '' ?>" href="/admin/users">Users</a>
  <a class="<?= $active === 'settings' ? 'active' : '' ?>" href="/admin/settings">Settings</a>
  <a class="<?= $active === 'addons' ? 'active' : '' ?>" href="/admin/addons">Addons</a>
  <a class="<?= $active === 'profile' ? 'active' : '' ?>" href="/admin/profile">Profile</a>
  <hr style="border:none;border-top:1px solid #eee;margin:1rem 0">
  <a href="/admin/data/streams" class="pill">Streams</a>
</aside>