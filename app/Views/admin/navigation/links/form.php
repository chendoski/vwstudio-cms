<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<form method="post"
      action="<?= site_url(
          $link
              ? "admin/structure/navigation/{$groupId}/links/update/{$link['id']}"
              : "admin/structure/navigation/{$groupId}/links/store"
      ) ?>">

    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control"
               value="<?= esc($link['title'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Parent</label>
        <select name="parent" class="form-select">
            <option value="">— None —</option>
            <?php foreach ($parents as $p): ?>
                <option value="<?= $p['id'] ?>"
                    <?= isset($link) && (int)$link['parent'] === (int)$p['id'] ? 'selected' : '' ?>>
                    <?= esc($p['title']) ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Link Type</label>
        <select name="link_type" class="form-select" id="linkType">
            <?php
            $type = $link['link_type'] ?? 'uri';
            foreach (['uri','page','url','module'] as $t):
                ?>
                <option value="<?= $t ?>" <?= $type === $t ? 'selected' : '' ?>>
                    <?= ucfirst($t) ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <div class="mb-3 type type-uri">
        <label class="form-label">URI</label>
        <input type="text" name="uri" class="form-control"
               value="<?= esc($link['uri'] ?? '') ?>">
    </div>

    <div class="mb-3 type type-url">
        <label class="form-label">URL</label>
        <input type="text" name="url" class="form-control"
               value="<?= esc($link['url'] ?? '') ?>">
    </div>

    <div class="mb-3 type type-page">
        <label class="form-label">Page</label>
        <select name="page_id" class="form-select">
            <option value="">— Select Page —</option>
            <?php foreach ($pages as $p): ?>
                <option value="<?= $p['id'] ?>"
                    <?= isset($link) && (int)$link['page_id'] === (int)$p['id'] ? 'selected' : '' ?>>
                    <?= esc($p['title']) ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <div class="mb-3 type type-module">
        <label class="form-label">Module</label>
        <input type="text" name="module_name" class="form-control"
               value="<?= esc($link['module_name'] ?? '') ?>">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Save</button>
        <a class="btn btn-outline-secondary"
           href="<?= site_url("admin/structure/navigation/{$groupId}/links") ?>">
            Cancel
        </a>
    </div>
</form>

<script>
    function toggleTypes() {
        const type = document.getElementById('linkType').value;
        document.querySelectorAll('.type').forEach(el => el.style.display = 'none');
        const active = document.querySelector('.type-' + type);
        if (active) active.style.display = 'block';
    }
    document.getElementById('linkType').addEventListener('change', toggleTypes);
    toggleTypes();
</script>

<?= $this->endSection() ?>
