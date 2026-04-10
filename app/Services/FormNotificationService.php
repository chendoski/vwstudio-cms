<?php

namespace App\Services;

use App\Models\SettingModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Config;
use CodeIgniter\Email\Email;

class FormNotificationService
{
    protected BaseConnection $db;
    protected SettingModel $settingsModel;

    public function __construct()
    {
        $this->db = Config::connect();
        $this->settingsModel = new SettingModel();
    }

    public function send(array $form, array $submission): void
    {
        $settings = $this->extractSettings($form);

        $rawNotifyTo = trim((string) ($settings['notification_to'] ?? ''));
        $formName = (string) ($form['name'] ?? $form['title'] ?? $form['slug'] ?? 'Form');
        $subject = trim((string) ($settings['notification_subject'] ?? ('New submission: ' . $formName)));

        if ($rawNotifyTo === '') {
            $this->logSend([], 'Notification skipped - no recipient configured', $submission, 'No notification_to address configured.');
            log_message('error', 'Form notification skipped: no notification_to configured.');
            return;
        }

        $notifyTo = $this->parseEmails($rawNotifyTo);
        if ($notifyTo === []) {
            $this->logSend([], 'Notification skipped - invalid recipient', $submission, 'Invalid notification_to: ' . $rawNotifyTo);
            log_message('error', 'Form notification skipped: invalid notification_to "{email}"', ['email' => $rawNotifyTo]);
            return;
        }

        $email = $this->buildEmailService();
        if (! $email) {
            $this->logSend($notifyTo, 'Notification skipped - email transport not configured', $submission, 'Email transport is not configured.');
            log_message('error', 'Form notification skipped: email transport is not configured.');
            return;
        }

        $message = $this->buildAdminMessage($form, $submission);

        try {
            $email->clear(true);
            $email->setTo($notifyTo);

            $fromEmail = trim((string) ($settings['from_email'] ?? ''));
            $fromName  = trim((string) ($settings['from_name'] ?? ''));

            if ($fromEmail !== '') {
                $email->setFrom($fromEmail, $fromName !== '' ? $fromName : null);
            }

            $replyTo = trim((string) ($submission['email'] ?? ''));
            if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                $email->setReplyTo($replyTo, (string) ($submission['name'] ?? ''));
            }

            $email->setSubject($subject);
            $email->setMessage($message);

            if (! $email->send()) {
                $debug = $email->printDebugger(['headers', 'subject', 'body']);
                $this->logSend($notifyTo, $subject, $submission, $debug);
                log_message('error', 'Form notification send failed: {debug}', ['debug' => $debug]);
            } else {
                $this->logSend($notifyTo, $subject, $submission, null);
            }
        } catch (\Throwable $e) {
            $this->logSend($notifyTo, $subject, $submission, $e->getMessage());
            log_message('error', 'Form notification exception: {message}', ['message' => $e->getMessage()]);
        }

        $autoEnabled = filter_var(($settings['autoresponse_enabled'] ?? false), FILTER_VALIDATE_BOOLEAN);
        $submitterEmail = trim((string) ($submission['email'] ?? ''));

        if (! $autoEnabled) {
            return;
        }

        if (! filter_var($submitterEmail, FILTER_VALIDATE_EMAIL)) {
            $this->logSend([], 'Autoresponse skipped - invalid submitter email', $submission, 'Invalid submitter email.');
            log_message('error', 'Autoresponse skipped: invalid submitter email.');
            return;
        }

        $autoSubject = trim((string) ($settings['autoresponse_subject'] ?? 'We received your message'));
        $autoBody = trim((string) ($settings['autoresponse_body'] ?? ''));

        if ($autoBody === '') {
            $autoBody = "Thanks for contacting us.\n\nWe received your submission and will get back to you soon.";
        }

        try {
            $email = $this->buildEmailService();
            if (! $email) {
                $this->logSend([$submitterEmail], 'Autoresponse skipped - email transport not configured', $submission, 'Email transport is not configured.');
                return;
            }

            $email->clear(true);
            $email->setTo($submitterEmail);

            $fromEmail = trim((string) ($settings['from_email'] ?? ''));
            $fromName  = trim((string) ($settings['from_name'] ?? ''));

            if ($fromEmail !== '') {
                $email->setFrom($fromEmail, $fromName !== '' ? $fromName : null);
            }

            $email->setSubject($autoSubject);
            $email->setMessage($autoBody);

            if (! $email->send()) {
                $debug = $email->printDebugger(['headers', 'subject', 'body']);
                $this->logSend([$submitterEmail], $autoSubject, $submission, $debug);
                log_message('error', 'Autoresponse send failed: {debug}', ['debug' => $debug]);
            } else {
                $this->logSend([$submitterEmail], $autoSubject, $submission, null);
            }
        } catch (\Throwable $e) {
            $this->logSend([$submitterEmail], $autoSubject, $submission, $e->getMessage());
            log_message('error', 'Autoresponse exception: {message}', ['message' => $e->getMessage()]);
        }
    }

    protected function extractSettings(array $form): array
    {
        $settings = [];

        $raw = $form['settings_json'] ?? $form['settings'] ?? $form['options'] ?? null;

        if (is_array($raw)) {
            $settings = $raw;
        } elseif (is_string($raw) && $raw !== '') {
            $json = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                $settings = $json;
            } else {
                try {
                    $unserialized = @unserialize($raw, ['allowed_classes' => false]);
                    if (is_array($unserialized)) {
                        $settings = $unserialized;
                    }
                } catch (\Throwable $e) {
                }
            }
        }

        return $settings;
    }

    protected function buildEmailService(): ?Email
    {
        $config = config('Email');

        // DB Settings override .env / base config.
        $overrideMap = [
            'smtp_protocol'  => 'protocol',
            'smtp_host'      => 'SMTPHost',
            'smtp_user'      => 'SMTPUser',
            'smtp_pass'      => 'SMTPPass',
            'smtp_port'      => 'SMTPPort',
            'smtp_crypto'    => 'SMTPCrypto',
            'email_from'     => 'fromEmail',
            'email_from_name'=> 'fromName',
            'email_mailtype' => 'mailType',
        ];

        foreach ($overrideMap as $settingKey => $configProp) {
            $row = $this->settingsModel->find($settingKey);
            if (! $row) {
                continue;
            }

            $value = trim((string) ($row['value'] ?? $row['default'] ?? ''));
            if ($value === '') {
                continue;
            }

            $config->{$configProp} = $value;
        }

        $protocol = strtolower(trim((string) ($config->protocol ?? 'mail')));
        $fromEmail = trim((string) ($config->fromEmail ?? ''));

        if ($fromEmail === '') {
            return null;
        }

        if ($protocol === 'smtp') {
            $host = trim((string) ($config->SMTPHost ?? ''));
            if ($host === '') {
                return null;
            }
        }

        return service('email', $config);
    }

    protected function buildAdminMessage(array $form, array $submission): string
    {
        $lines = [];
        $lines[] = 'A new form submission was received.';
        $lines[] = '';
        $lines[] = 'Form: ' . (string) ($form['name'] ?? $form['title'] ?? $form['slug'] ?? 'Unknown');
        $lines[] = 'Submitted: ' . (string) ($submission['submitted_at'] ?? date('Y-m-d H:i:s'));
        $lines[] = 'Page URL: ' . (string) ($submission['page_url'] ?? '');
        $lines[] = 'Referer URL: ' . (string) ($submission['referer_url'] ?? '');
        $lines[] = 'IP Address: ' . (string) ($submission['ip_address'] ?? '');
        $lines[] = '';
        $lines[] = 'Fields:';
        $lines[] = '';

        $skip = [
            'id',
            'form_key',
            'form_name',
            'page_url',
            'referer_url',
            'ip_address',
            'user_agent',
            'submitted_at',
            'status',
            'is_read',
            'notes',
            'created_at',
            'updated_at',
        ];

        foreach ($submission as $key => $value) {
            if (in_array($key, $skip, true)) {
                continue;
            }

            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            $label = ucwords(str_replace('_', ' ', (string) $key));
            $lines[] = $label . ': ' . (string) $value;
        }

        return implode("\n", $lines);
    }

    protected function parseEmails(string $emails): array
    {
        if ($emails === '') {
            return [];
        }

        $parts = preg_split('/[,;\s]+/', $emails) ?: [];
        $valid = [];

        foreach ($parts as $email) {
            $email = trim($email);
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $valid[] = $email;
            }
        }

        return array_values(array_unique($valid));
    }

    protected function logSend(array $to, string $subject, array $submission, ?string $error = null): void
    {
        try {
            $this->db->table('contact_log')->insert([
                'email'          => implode(', ', $to),
                'subject'        => $subject,
                'message'        => (string) ($submission['message'] ?? ''),
                'sender_agent'   => (string) ($submission['user_agent'] ?? ''),
                'sender_ip'      => (string) ($submission['ip_address'] ?? ''),
                'sender_os'      => '',
                'sent_at'        => date('Y-m-d H:i:s'),
                'attachments'    => $error ?? '',
                'email_template' => 'form_notification',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Unable to write contact log row: {message}', [
                'message' => $e->getMessage(),
            ]);
        }
    }
}