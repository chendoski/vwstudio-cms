<?= $this->extend('admin/layouts/admin') ?>
<?= $this->section('content') ?>

    <form method="post" action="<?= $form ? '/admin/content/forms/update/' . $form['id'] : '/admin/content/forms/store' ?>">
        <?= csrf_field() ?>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input class="form-control" name="name" value="<?= esc(old('name', $form['name'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input class="form-control" name="slug" value="<?= esc(old('slug', $form['slug'] ?? '')) ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?= esc(old('description', $form['description'] ?? '')) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Submit Label</label>
                        <input class="form-control" name="submit_label" value="<?= esc(old('submit_label', $form['submit_label'] ?? 'Submit')) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Theme View</label>
                        <input class="form-control" name="theme_view" value="<?= esc(old('theme_view', $form['theme_view'] ?? '')) ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Success Message</label>
                        <textarea class="form-control" name="success_message" rows="3"><?= esc(old('success_message', $form['success_message'] ?? '')) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                                <?= old('is_active', $form['is_active'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="isActive">Active</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <strong>Notification Settings</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Notification To</label>
                        <input class="form-control" name="notification_to" value="<?= esc(old('notification_to', $settings['notification_to'] ?? '')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Notification Subject</label>
                        <input class="form-control" name="notification_subject" value="<?= esc(old('notification_subject', $settings['notification_subject'] ?? '')) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">From Email</label>
                        <input class="form-control" name="from_email" value="<?= esc(old('from_email', $settings['from_email'] ?? '')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">From Name</label>
                        <input class="form-control" name="from_name" value="<?= esc(old('from_name', $settings['from_name'] ?? '')) ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <strong>Autoresponse</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="autoresponse_enabled" value="1" id="autoresponseEnabled"
                                <?= old('autoresponse_enabled', $settings['autoresponse_enabled'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="autoresponseEnabled">Enable autoresponse</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Autoresponse Subject</label>
                        <input class="form-control" name="autoresponse_subject" value="<?= esc(old('autoresponse_subject', $settings['autoresponse_subject'] ?? '')) ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Autoresponse Body</label>
                        <textarea class="form-control" name="autoresponse_body" rows="6"><?= esc(old('autoresponse_body', $settings['autoresponse_body'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <strong>Spam Protection</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Minimum Submit Seconds</label>
                        <input class="form-control" type="number" min="0" name="min_submit_seconds" value="<?= esc(old('min_submit_seconds', $settings['min_submit_seconds'] ?? 2)) ?>">
                    </div>

                    <div class="col-md-4">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="block_links" value="1" id="blockLinks"
                                <?= old('block_links', $settings['block_links'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="blockLinks">Block links in submission</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="btn btn-primary" type="submit">Save Form</button>
    </form>

<?= $this->endSection() ?>