<?php
$titleVal = $post['title'] ?? '';
$slugVal = $post['slug'] ?? '';
$statusVal = $post['status'] ?? 'draft';
$contentVal = $post['content'] ?? '';
?>

<div class="mb-3">
  <label class="form-label">Title</label>
  <input type="text" class="form-control" name="title" id="blog-title" value="<?= esc($titleVal) ?>" required>
</div>

<div class="row">
  <div class="col-md-8 mb-3">
    <label class="form-label">Slug</label>
    <input type="text" class="form-control" name="slug" id="blog-slug" value="<?= esc($slugVal) ?>">
    <div class="form-text">Auto-generated from Title if blank.</div>
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label">Status</label>
    <select class="form-select" name="status">
      <option value="draft" <?= $statusVal === 'draft' ? 'selected' : '' ?>>Draft</option>
      <option value="live" <?= $statusVal === 'live' ? 'selected' : '' ?>>Live</option>
    </select>
  </div>
</div>

<div class="mb-3">
  <label class="form-label">Content</label>
  <textarea class="form-control" name="content" id="blog-content" rows="16"><?= esc($contentVal) ?></textarea>
</div>

<div class="alert alert-info small mb-3">
  Custom Fields (Streams) UI is next. This build sets up the Blog stream + core fields and a WYSIWYG with Files image picker.
</div>

<script>
(function() {
  const title = document.getElementById('blog-title');
  const slug  = document.getElementById('blog-slug');
  let slugTouched = false;
  slug.addEventListener('input', () => slugTouched = true);
  title.addEventListener('input', () => {
    if (slugTouched) return;
    const v = title.value.trim().toLowerCase()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-')
      .replace(/^-|-$/g, '');
    slug.value = v;
  });

  function openFilePicker(onPick) {
    let modalEl = document.getElementById('cmsFilePickerModal');
    if (!modalEl) {
      modalEl = document.createElement('div');
      modalEl.className = 'modal fade';
      modalEl.id = 'cmsFilePickerModal';
      modalEl.tabIndex = -1;
      modalEl.innerHTML = `
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Select Image</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
              <iframe id="cmsFilePickerFrame" src="/admin/content/files/picker" style="width:100%;height:70vh;border:0;"></iframe>
            </div>
          </div>
        </div>`;
      document.body.appendChild(modalEl);
    }
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    const handler = (ev) => {
      if (!ev.data || ev.data.type !== 'cms-file-picked') return;
      window.removeEventListener('message', handler);
      modal.hide();
      onPick(ev.data.url);
    };
    window.addEventListener('message', handler);
  }

  const initTiny = () => {
    if (!window.tinymce) return;
    tinymce.init({
      selector: '#blog-content',
      height: 520,
      menubar: false,
      plugins: 'fullscreen code link lists image table',
      toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link | image | table | fullscreen | code',
      branding: false,
      relative_urls: false,
      remove_script_host: false,
      convert_urls: true,
      file_picker_types: 'image',
      file_picker_callback: (cb) => {
        openFilePicker((url) => cb(url, { alt: '' }));
      },
    });
  };

  if (!window.tinymce) {
    const s = document.createElement('script');
    s.src = 'https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js';
    s.referrerPolicy = 'origin';
    s.onload = initTiny;
    document.head.appendChild(s);
  } else {
    initTiny();
  }
})();
</script>
