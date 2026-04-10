<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

<?php
// $groups: module => [settings]
// $svc: SettingsService

$labels = [
  'general' => 'General',
  'email' => 'Email',
  'users' => 'Users',
  'files' => 'Files',
  'comments' => 'Comments',
  'integration' => 'Integration',
  'wysiwyg' => 'WYSIWYG',
  'api' => 'API',
];

$firstKey = array_key_first($groups) ?? 'general';
?>

<form method="post" action="/admin/settings">
  <?= csrf_field() ?>

  <div class="card shadow-sm">
    <div class="card-body">

      <ul class="nav nav-tabs" role="tablist">
        <?php foreach ($groups as $key => $rows):
          $tabId = 'tab-' . preg_replace('/[^a-z0-9\-]/i', '-', $key);
          $label = $labels[$key] ?? ucwords(str_replace(['-','_'], ' ', $key));
          $isActive = ($key === $firstKey);
        ?>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $isActive ? 'active' : '' ?>" id="<?= esc($tabId) ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= esc($tabId) ?>" type="button" role="tab" aria-controls="<?= esc($tabId) ?>" aria-selected="<?= $isActive ? 'true' : 'false' ?>">
              <?= esc($label) ?>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="tab-content pt-3">
        <?php foreach ($groups as $key => $rows):
          $tabId = 'tab-' . preg_replace('/[^a-z0-9\-]/i', '-', $key);
          $isActive = ($key === $firstKey);
        ?>
          <div class="tab-pane fade <?= $isActive ? 'show active' : '' ?>" id="<?= esc($tabId) ?>" role="tabpanel" aria-labelledby="<?= esc($tabId) ?>-tab">

            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th style="width: 28%">Setting</th>
                    <th>Value</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $s):
                  $slug = $s['slug'];
                  $type = $s['type'] ?: 'text';
                  $value = $s['value'] !== '' ? $s['value'] : $s['default'];
                  $options = $svc->optionsFor((string) $s['options']);
                ?>
                  <tr>
                    <td>
                      <div class="fw-semibold"><?= esc($s['title']) ?></div>
                      <div class="small text-muted"><?= $s['description'] ?></div>
                      <div class="small text-muted"><code><?= esc($slug) ?></code></div>
                    </td>
                    <td>

                      <?php if ($type === 'textarea'): ?>
                        <textarea class="form-control" name="settings[<?= esc($slug) ?>]" rows="4"><?= esc($value) ?></textarea>

                      <?php elseif ($type === 'password'): ?>
                        <input class="form-control" type="password" name="settings[<?= esc($slug) ?>]" value="<?= esc($value) ?>">

                      <?php elseif ($type === 'select' && !empty($options)): ?>
                        <select class="form-select" name="settings[<?= esc($slug) ?>]">
                          <?php foreach ($options as $k => $label): ?>
                            <option value="<?= esc($k) ?>" <?= ((string)$k === (string)$value) ? 'selected' : '' ?>><?= esc($label) ?></option>
                          <?php endforeach; ?>
                        </select>

                      <?php elseif ($type === 'select-multiple' && !empty($options)): ?>
                        <?php $vals = array_filter(array_map('trim', explode(',', (string) $value))); ?>
                        <select class="form-select" name="settings[<?= esc($slug) ?>][]" multiple size="6">
                          <?php foreach ($options as $k => $label): ?>
                            <option value="<?= esc($k) ?>" <?= in_array((string)$k, $vals, true) ? 'selected' : '' ?>><?= esc($label) ?></option>
                          <?php endforeach; ?>
                        </select>

                      <?php elseif ($type === 'radio' && !empty($options)): ?>
                        <div class="d-flex flex-wrap gap-3">
                          <?php foreach ($options as $k => $label): ?>
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="settings[<?= esc($slug) ?>]" id="<?= esc($slug.'-'.$k) ?>" value="<?= esc($k) ?>" <?= ((string)$k === (string)$value) ? 'checked' : '' ?>>
                              <label class="form-check-label" for="<?= esc($slug.'-'.$k) ?>"><?= esc($label) ?></label>
                            </div>
                          <?php endforeach; ?>
                        </div>

                      <?php elseif ($type === 'checkbox' && !empty($options)): ?>
                        <?php $vals = array_filter(array_map('trim', explode(',', (string) $value))); ?>
                        <div class="d-flex flex-wrap gap-3">
                          <?php foreach ($options as $k => $label): ?>
                            <div class="form-check">
                              <input class="form-check-input" type="checkbox" name="settings[<?= esc($slug) ?>][]" id="<?= esc($slug.'-'.$k) ?>" value="<?= esc($k) ?>" <?= in_array((string)$k, $vals, true) ? 'checked' : '' ?>>
                              <label class="form-check-label" for="<?= esc($slug.'-'.$k) ?>"><?= esc($label) ?></label>
                            </div>
                          <?php endforeach; ?>
                        </div>

                      <?php else: ?>
                        <input class="form-control" type="text" name="settings[<?= esc($slug) ?>]" value="<?= esc($value) ?>">
                      <?php endif; ?>

                      <?php if (!empty($s['is_required'])): ?>
                        <div class="small text-muted mt-1">Required</div>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>

          </div>
        <?php endforeach; ?>
      </div>

      <div class="d-flex justify-content-end">
        <button class="btn btn-primary">Save Settings</button>
      </div>

    </div>
  </div>
</form>

<?= $this->endSection() ?>
