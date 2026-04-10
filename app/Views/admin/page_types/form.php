<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>
<ul class="nav nav-tabs">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#details">Details</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#layout">Layout</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#meta">Meta</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#assets">CSS / JS</a></li>
</ul>
<div class="tab-content mt-3">
    <form method="post"
          action="<?= $type
              ? '/admin/content/page-types/update/' . $type['id']
              : '/admin/content/page-types/store' ?>">
        <?= csrf_field() ?>
        <?php if (isset($type)): ?>
            <input type="hidden" name="stream_id" value="<?= $type['stream_id'] ?>">
        <?php endif ?>
    <div class="tab-pane fade show active" id="details">
        <label>Title</label>
        <input name="title" value="<?= $type['title'] ?? '' ?>" class="form-control">

        <label>Slug</label>
        <input name="slug" value="<?= $type['slug'] ?? '' ?>" class="form-control">

        <label>Stream</label>
        <select name="stream_id" class="form-control" <?= isset($type) ? 'disabled' : '' ?>>
            <?php foreach ($streams as $stream): ?>
                <option value="<?= $stream['id'] ?>"
                    <?= isset($type) && $type['stream_id'] == $stream['id'] ? 'selected' : '' ?>>
                    <?= esc($stream['stream_name']) ?>
                </option>
            <?php endforeach ?>
        </select>
        <label for="theme_layout">
            Theme Layout <span>*</span>
        </label>
        <div class="input">
            <select name="theme_layout" class="form-control">
                <?php foreach ($layouts as $layout): ?>
                    <option value="<?= esc($layout) ?>"
                        <?= (!empty($type['theme_layout']) && $type['theme_layout'] === $layout) ? 'selected' : '' ?>>
                        <?= esc($layout) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="mt-4">
            <a href="/admin/content/page-types" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Save Page Type
            </button>
        </div>
    </div>
    <div class="tab-pane fade" id="layout">
        <label>Layout Body</label>
        <textarea name="body" class="form-control" rows="10"><?= $type['body'] ?? '' ?></textarea>
        <div class="mt-4">
            <a href="/admin/content/page-types" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Save Page Type
            </button>
        </div>
    </div>
    <div class="tab-pane fade" id="assets">
        <label>CSS</label>
        <textarea name="css" class="form-control"><?= $type['css'] ?? '' ?></textarea>

        <label>JS</label>
        <textarea name="js" class="form-control"><?= $type['js'] ?? '' ?></textarea>
        <div class="mt-4">
            <a href="/admin/content/page-types" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Save Page Type
            </button>
        </div>
    </div>

    </form>
</div>


<?= $this->endSection() ?>