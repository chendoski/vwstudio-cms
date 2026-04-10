<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <a class="btn btn-outline-secondary" href="/admin/addons/themes">Back to Themes</a>
  <a class="btn btn-outline-primary" href="/admin/settings" title="Many theme defaults are wired through settings like default_theme.">Global Settings</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <?php if (empty($options)): ?>
      <div class="alert alert-warning mb-0">No theme options found for this theme in <code>default_theme_options</code>.</div>
    <?php else: ?>
      <form method="post" action="/admin/addons/themes/<?= esc($theme['slug']) ?>">
        <?= csrf_field() ?>

        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th style="width: 28%">Option</th>
                <th>Value</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($options as $o):
                $slug = $o['slug'];
                $type = $o['type'] ?: 'text';
                $value = $o['value'] !== '' ? $o['value'] : $o['default'];
                $choices = $svc->optionsFor((string) $o['options']);
              ?>
                <tr>
                  <td>
                    <div class="fw-semibold"><?= esc($o['title']) ?></div>
                    <div class="small text-muted"><?= esc($o['description']) ?></div>
                    <div class="small text-muted"><code><?= esc($slug) ?></code></div>
                  </td>
                  <td>
                    <?php if ($type === 'textarea'): ?>
                      <textarea class="form-control" name="options[<?= esc($slug) ?>]" rows="3"><?= esc($value) ?></textarea>

                    <?php elseif ($type === 'password'): ?>
                      <input class="form-control" type="password" name="options[<?= esc($slug) ?>]" value="<?= esc($value) ?>">

                    <?php elseif ($type === 'select' && !empty($choices)): ?>
                      <select class="form-select" name="options[<?= esc($slug) ?>]">
                        <?php foreach ($choices as $k => $label): ?>
                          <option value="<?= esc($k) ?>" <?= ((string)$k === (string)$value) ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                      </select>

                    <?php elseif ($type === 'select-multiple' && !empty($choices)): ?>
                      <?php $vals = array_filter(array_map('trim', explode(',', (string) $value))); ?>
                      <select class="form-select" name="options[<?= esc($slug) ?>][]" multiple size="6">
                        <?php foreach ($choices as $k => $label): ?>
                          <option value="<?= esc($k) ?>" <?= in_array((string)$k, $vals, true) ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                      </select>

                    <?php elseif ($type === 'radio' && !empty($choices)): ?>
                      <div class="d-flex flex-wrap gap-3">
                        <?php foreach ($choices as $k => $label): ?>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="options[<?= esc($slug) ?>]" id="<?= esc($slug.'-'.$k) ?>" value="<?= esc($k) ?>" <?= ((string)$k === (string)$value) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="<?= esc($slug.'-'.$k) ?>"><?= esc($label) ?></label>
                          </div>
                        <?php endforeach; ?>
                      </div>

                    <?php elseif ($type === 'checkbox' && !empty($choices)): ?>
                      <?php $vals = array_filter(array_map('trim', explode(',', (string) $value))); ?>
                      <div class="d-flex flex-wrap gap-3">
                        <?php foreach ($choices as $k => $label): ?>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="options[<?= esc($slug) ?>][]" id="<?= esc($slug.'-'.$k) ?>" value="<?= esc($k) ?>" <?= in_array((string)$k, $vals, true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="<?= esc($slug.'-'.$k) ?>"><?= esc($label) ?></label>
                          </div>
                        <?php endforeach; ?>
                      </div>

                    <?php else: ?>
                      <input class="form-control" type="text" name="options[<?= esc($slug) ?>]" value="<?= esc($value) ?>">
                    <?php endif; ?>

                    <?php if (!empty($o['is_required'])): ?>
                      <div class="small text-muted mt-1">Required</div>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-end">
          <button class="btn btn-primary">Save Theme Options</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
