<?php

namespace App\Modules\Forms\Controllers;

use App\Controllers\BaseController;
use App\Modules\Forms\Models\FormModel;
use App\Modules\Forms\Services\FormsService;
use App\Services\FormNotificationService;
use App\Services\FormSubmissionService;

class PublicFormsController extends BaseController
{
    protected FormsService $forms;
    protected FormModel $formModel;
    protected FormSubmissionService $submissionService;
    protected FormNotificationService $notificationService;

    public function __construct()
    {
        $this->forms = new FormsService();
        $this->formModel = new FormModel();
        $this->submissionService = new FormSubmissionService();
        $this->notificationService = new FormNotificationService();
    }

    public function show(string $slug)
    {
        $form = $this->formModel->findBySlug($slug, true);

        if (! $form) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->response->setBody($this->forms->render($slug));
    }

    public function submit(string $slug)
    {
        $pageUrl = trim((string) $this->request->getPost('_page_url'));
        $fallbackUrl = '/forms/' . $slug;
        $returnUrl = $pageUrl !== '' ? $pageUrl : $fallbackUrl;

        try {
            $form = $this->formModel->findBySlug($slug, true);

            if (! $form) {
                return redirect()->to($returnUrl)
                    ->with('error', 'Form not found.')
                    ->withInput();
            }

            $result = $this->submissionService->submitForm($form, $this->request);

            if (! ($result['success'] ?? false)) {
                log_message('error', 'Form submission failed for slug {slug}: {error}', [
                    'slug'  => $slug,
                    'error' => (string) ($result['error'] ?? 'Unknown error'),
                ]);

                return redirect()->to($returnUrl)
                    ->with('error', (string) ($result['error'] ?? 'Unable to submit the form.'))
                    ->with('_forms_errors', $result['errors'] ?? [])
                    ->withInput();
            }

            try {
                $this->notificationService->send($form, $result['submission'] ?? []);
            } catch (\Throwable $e) {
                log_message('error', 'Form notification failure for slug {slug}: {message}', [
                    'slug'    => $slug,
                    'message' => $e->getMessage(),
                ]);
            }

            return redirect()->to($returnUrl)
                ->with('success', (string) ($result['success_message'] ?? 'Thanks, your submission has been received.'));
        } catch (\Throwable $e) {
            log_message('error', 'Unhandled form submit exception for slug {slug}: {message}', [
                'slug'    => $slug,
                'message' => $e->getMessage(),
            ]);

            return redirect()->to($returnUrl)
                ->with('error', 'Unable to submit the form.')
                ->withInput();
        }
    }
}