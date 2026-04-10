<?php

namespace App\Modules\Forms\Services;

use App\Modules\Forms\Models\FormFieldModel;
use App\Modules\Forms\Models\FormModel;
use App\Services\FormNotificationService;
use App\Services\FormSubmissionService;
use CodeIgniter\HTTP\IncomingRequest;

class FormsService
{
    public function __construct(
        private ?FormModel $forms = null,
        private ?FormFieldModel $fields = null,
        private ?FormSubmissionService $submissions = null,
        private ?FormNotificationService $notifications = null,
    ) {
        $this->forms = $forms ?? new FormModel();
        $this->fields = $fields ?? new FormFieldModel();
        $this->submissions = $submissions ?? new FormSubmissionService();
        $this->notifications = $notifications ?? new FormNotificationService();
    }

    public function findBySlug(string $slug): ?array
    {
        $form = $this->forms->findBySlug($slug);
        if (! $form || (int) ($form['is_active'] ?? 0) !== 1) {
            return null;
        }

        $form['fields'] = $this->decorateFields($this->fields->forForm((int) $form['id']));
        $form['settings'] = $this->decodeJson($form['settings_json'] ?? null);

        return $form;
    }

    public function adminForm(int $id): ?array
    {
        $form = $this->forms->find($id);
        if (! $form) {
            return null;
        }
        $form['fields'] = $this->decorateFields($this->fields->allForForm($id));
        $form['settings'] = $this->decodeJson($form['settings_json'] ?? null);
        return $form;
    }

    public function render(string $slug, array $old = [], array $errors = []): string
    {
        $form = $this->findBySlug($slug);
        if (! $form) {
            return '<div class="alert alert-warning">Form not found.</div>';
        }

        $view = trim((string) ($form['theme_view'] ?? ''));
        if ($view !== '' && is_file(APPPATH . 'Views/' . $view . '.php')) {
            return view($view, ['form' => $form, 'old' => $old, 'errors' => $errors]);
        }

        return view('forms/render', ['form' => $form, 'old' => $old, 'errors' => $errors]);
    }

    public function submit(string $slug, IncomingRequest $request): array
    {
        $form = $this->findBySlug($slug);
        if (! $form) {
            return ['ok' => false, 'error' => 'Form not found.', 'status' => 404];
        }

        $spamCheck = $this->spamCheck($form, $request);
        if ($spamCheck !== null) {
            return $spamCheck;
        }

        $rules = [];
        foreach ($form['fields'] as $field) {
            $rule = trim((string) ($field['validation_rules'] ?? ''));
            if (($field['is_required'] ?? false) && ! str_contains($rule, 'required')) {
                $rule = trim('required|' . $rule, '|');
            }
            if ($rule !== '') {
                $rules[$field['slug']] = $rule;
            }
        }

        if ($rules !== [] && ! service('validation')->setRules($rules)->withRequest($request)->run()) {
            return [
                'ok' => false,
                'error' => 'Please correct the highlighted fields.',
                'status' => 422,
                'errors' => service('validation')->getErrors(),
                'old' => $request->getPost(),
                'form' => $form,
            ];
        }

        $payload = [];
        foreach ($form['fields'] as $field) {
            $payload[$field['slug']] = $request->getPost($field['slug']);
        }
        $payload['_page_url'] = (string) $request->getPost('_page_url');
        $payload['_ip_address'] = method_exists($request, 'getIPAddress') ? (string) $request->getIPAddress() : '';
        $payload['_user_agent'] = method_exists($request, 'getUserAgent') ? (string) $request->getUserAgent() : '';

        $submissionId = $this->submissions->submit($form['slug'], $form['name'], $payload, $request);
        $this->notifications->send($form, $payload, $form['settings'] ?? []);

        return [
            'ok' => true,
            'submission_id' => $submissionId,
            'form' => $form,
            'success_message' => (string) ($form['success_message'] ?: 'Thanks, your submission has been received.'),
        ];
    }

    private function spamCheck(array $form, IncomingRequest $request): ?array
    {
        $settings = $form['settings'] ?? [];
        $honeypotEnabled = ! array_key_exists('honeypot_enabled', $settings) || ! empty($settings['honeypot_enabled']);
        if ($honeypotEnabled && trim((string) $request->getPost('_form_hp')) !== '') {
            return ['ok' => false, 'error' => 'Spam protection blocked this submission.', 'status' => 422];
        }

        $minSeconds = max(1, (int) ($settings['minimum_submit_seconds'] ?? 3));
        $timestamp = (int) $request->getPost('_form_ts');
        if ($timestamp > 0 && (time() - $timestamp) < $minSeconds) {
            return ['ok' => false, 'error' => 'Please wait a moment and try again.', 'status' => 422];
        }

        $message = trim((string) $request->getPost('message'));
        if (! empty($settings['block_links']) && $message !== '' && preg_match('/https?:\/\//i', $message)) {
            return ['ok' => false, 'error' => 'Links are not allowed in this form.', 'status' => 422];
        }

        return null;
    }

    private function decorateFields(array $fields): array
    {
        return array_map(function (array $field): array {
            $field['options'] = $this->decodeJson($field['options_json'] ?? null);
            $field['is_required'] = (int) ($field['is_required'] ?? 0) === 1;
            $field['is_enabled'] = (int) ($field['is_enabled'] ?? 0) === 1;
            return $field;
        }, $fields);
    }

    private function decodeJson(mixed $value): array
    {
        if (! is_string($value) || trim($value) === '') {
            return [];
        }

        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    }
}
