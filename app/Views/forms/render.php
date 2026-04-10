<?php $flashErrors = session('_forms_errors') ?? []; ?>
<?php $settings = $form['settings'] ?? []; ?>
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>
<form method="post" action="<?= site_url('forms/' . $form['slug'] . '/submit') ?>" class="vws-form" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="_page_url" value="<?= esc(current_url()) ?>">
    <input type="hidden" name="_form_ts" value="<?= time() ?>">
    <?php if (!isset($settings['honeypot_enabled']) || !empty($settings['honeypot_enabled'])): ?>
        <div style="position:absolute;left:-9999px;top:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
            <label for="form_hp_<?= esc($form['slug']) ?>">Leave this field empty</label>
            <input type="text" name="_form_hp" id="form_hp_<?= esc($form['slug']) ?>" tabindex="-1" autocomplete="off">
        </div>
    <?php endif; ?>
    <div class="row g-3">
        <?php foreach ($form['fields'] as $field): ?>
            <?php
            $name = $field['slug'];
            $value = old($name, $field['default_value'] ?? '');
            $error = $errors[$name] ?? $flashErrors[$name] ?? null;
            $options = $field['options'] ?? [];
            $width = $field['width'] ?? 'col-md-12';
            ?>
            <div class="<?= esc($width) ?>">
                <?php if (($field['type'] ?? 'text') !== 'hidden' && ($field['type'] ?? 'text') !== 'checkbox'): ?>
                    <label class="form-label" for="field_<?= esc($name) ?>"><?= esc($field['label']) ?><?= !empty($field['is_required']) ? ' *' : '' ?></label>
                <?php endif; ?>

                <?php if (($field['type'] ?? 'text') === 'textarea'): ?>
                    <textarea class="form-control<?= $error ? ' is-invalid' : '' ?>" id="field_<?= esc($name) ?>" name="<?= esc($name) ?>" placeholder="<?= esc($field['placeholder'] ?? '') ?>" <?= !empty($field['is_required']) ? 'required' : '' ?> rows="5"><?= esc((string) $value) ?></textarea>
                <?php elseif (($field['type'] ?? 'text') === 'select'): ?>
                    <select class="form-select<?= $error ? ' is-invalid' : '' ?>" id="field_<?= esc($name) ?>" name="<?= esc($name) ?>" <?= !empty($field['is_required']) ? 'required' : '' ?>>
                        <option value="">Choose...</option>
                        <?php foreach ($options as $option): ?>
                            <?php $label = is_array($option) ? ($option['label'] ?? $option['value'] ?? '') : $option; ?>
                            <?php $optionValue = is_array($option) ? ($option['value'] ?? $option['label'] ?? '') : $option; ?>
                            <option value="<?= esc((string) $optionValue) ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>><?= esc((string) $label) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif (($field['type'] ?? 'text') === 'checkbox'): ?>
                    <div class="form-check mt-2">
                        <input class="form-check-input<?= $error ? ' is-invalid' : '' ?>" type="checkbox" id="field_<?= esc($name) ?>" name="<?= esc($name) ?>" value="1" <?= !empty($value) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="field_<?= esc($name) ?>"><?= esc($field['label']) ?><?= !empty($field['is_required']) ? ' *' : '' ?></label>
                    </div>
                <?php else: ?>
                    <input type="<?= esc(($field['type'] ?? 'text') === 'hidden' ? 'hidden' : ($field['type'] ?? 'text')) ?>" class="form-control<?= $error ? ' is-invalid' : '' ?>" id="field_<?= esc($name) ?>" name="<?= esc($name) ?>" placeholder="<?= esc($field['placeholder'] ?? '') ?>" value="<?= esc((string) $value) ?>" <?= !empty($field['is_required']) ? 'required' : '' ?>>
                <?php endif; ?>

                <?php if (!empty($field['help_text'])): ?>
                    <div class="form-text"><?= esc($field['help_text']) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="invalid-feedback d-block"><?= esc((string) $error) ?></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-3 d-flex align-items-center gap-2">
        <button type="submit" class="btn btn-primary"><?= esc($form['submit_label'] ?: 'Submit') ?></button>
        <small class="text-muted">Use <code>{{ forms:render slug="<?= esc($form['slug']) ?>" }}</code> in page content.</small>
    </div>
</form>
