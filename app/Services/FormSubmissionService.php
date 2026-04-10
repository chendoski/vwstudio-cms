<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Config;
use CodeIgniter\HTTP\IncomingRequest;

class FormSubmissionService
{
    protected BaseConnection $db;
    protected string $table = 'streams_form_submissions';

    public function __construct()
    {
        $this->db = Config::connect();
    }

    public function submitForm(array $form, IncomingRequest $request): array
    {
        try {
            $post = $request->getPost() ?? [];

            if (! is_array($post)) {
                $post = [];
            }

            if ($this->isSpam($form, $request, $post)) {
                return [
                    'success' => false,
                    'error'   => 'Spam protection blocked the submission.',
                    'errors'  => [],
                ];
            }

            $tableName = $this->db->prefixTable($this->table);
            $allowedColumns = array_flip($this->db->getFieldNames($tableName));

            $submission = array_merge($post, [
                'form_key'     => (string) ($form['slug'] ?? ''),
                'form_name'    => (string) ($form['name'] ?? $form['title'] ?? $form['slug'] ?? 'Form'),
                'page_url'     => trim((string) $request->getPost('_page_url')),
                'referer_url'  => (string) ($request->getServer('HTTP_REFERER') ?? ''),
                'ip_address'   => $request->getIPAddress(),
                'user_agent'   => (string) $request->getUserAgent(),
                'submitted_at' => date('Y-m-d H:i:s'),
                'status'       => 'new',
                'is_read'      => 0,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);

            unset(
                $submission['_page_url'],
                $submission['_referer_url'],
                $submission['_ip_address'],
                $submission['_user_agent'],
                $submission['_submitted_at'],
                $submission['_form_started_at'],
                $submission['_honeypot'],
                $submission['csrf_test_name']
            );

            $submission = array_intersect_key($submission, $allowedColumns);

            $this->db->table($this->table)->insert($submission);

            $submission['id'] = (int) $this->db->insertID();

            return [
                'success'         => true,
                'submission'      => $submission,
                'success_message' => (string) ($form['success_message'] ?? 'Thanks, your submission has been received.'),
            ];
        } catch (\Throwable $e) {
            log_message('error', 'Form submission service exception: {message}', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error'   => 'Unable to submit the form.',
                'errors'  => [],
            ];
        }
    }

    protected function isSpam(array $form, IncomingRequest $request, array $post): bool
    {
        $honeypot = trim((string) ($post['_honeypot'] ?? ''));
        if ($honeypot !== '') {
            return true;
        }

        $started = (int) ($post['_form_started_at'] ?? 0);
        $minSeconds = 2;

        if ($started > 0 && (time() - $started) < $minSeconds) {
            return true;
        }

        $blockLinks = (bool) ($this->extractSettings($form)['block_links'] ?? false);
        if ($blockLinks) {
            foreach ($post as $value) {
                if (is_string($value) && preg_match('/https?:\/\//i', $value)) {
                    return true;
                }
            }
        }

        return false;
    }

    protected function extractSettings(array $form): array
    {
        $raw = $form['settings'] ?? $form['options'] ?? null;

        if (is_array($raw)) {
            return $raw;
        }

        if (is_string($raw) && $raw !== '') {
            $json = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                return $json;
            }

            try {
                $unserialized = @unserialize($raw, ['allowed_classes' => false]);
                if (is_array($unserialized)) {
                    return $unserialized;
                }
            } catch (\Throwable $e) {
            }
        }

        return [];
    }
}