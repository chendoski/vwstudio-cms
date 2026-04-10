<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Controllers\Admin;

use App\Modules\EmailTemplates\Models\EmailTemplateModel;
use App\Modules\EmailTemplates\Services\PyroTagRenderer;
use CodeIgniter\Controller;

class EmailTemplatesController extends Controller
{
    protected EmailTemplateModel $templates;

    public function __construct()
    {
        $this->templates = new EmailTemplateModel();
    }

    public function index()
    {
        $rows = $this->templates->orderBy('slug', 'asc')->orderBy('lang', 'asc')->findAll();

        $defaults = [];
        $custom = [];
        foreach ($rows as $row) {
            if ((int) $row['is_default'] === 1) {
                $defaults[] = $row;
            } else {
                $custom[] = $row;
            }
        }

        return view('App\\Modules\\EmailTemplates\\Views\\admin\\email_templates\\index', [
            'defaults' => $defaults,
            'custom'   => $custom,
            'active'  => 'templates',
            'heading' => 'Email Templates'
        ]);
    }

    public function create()
    {
        $data = [
            'mode' => 'create',
            'template' => [
                'slug' => '',
                'name' => '',
                'description' => '',
                'subject' => '',
                'body' => '',
                'lang' => 'en',
                'module' => '',
                'is_default' => 0,
            ],
            'errors' => [],
        ];

        if ($this->request->getMethod() === 'post') {
            $payload = [
                'slug'        => (string) $this->request->getPost('slug'),
                'name'        => (string) $this->request->getPost('name'),
                'description' => (string) $this->request->getPost('description'),
                'subject'     => (string) $this->request->getPost('subject'),
                'body'        => (string) $this->request->getPost('body'),
                'lang'        => (string) $this->request->getPost('lang'),
                'module'      => (string) $this->request->getPost('module'),
                'is_default'  => 0,
            ];

            if ($this->templates->insert($payload)) {
                return redirect()->to('/admin/templates')->with('success', 'Template created.');
            }

            $data['template'] = array_merge($data['template'], $payload);
            $data['errors'] = $this->templates->errors();
            $data['active'] = 'templates';
        }

        return view('App\\Modules\\EmailTemplates\\Views\\admin\\email_templates\\form', $data);
    }

    public function edit(int $id)
    {
        $template = $this->templates->find($id);
        if (! $template) {
            return redirect()->to('/admin/templates')->with('error', 'Template not found.');
        }

        $data = [
            'mode' => 'edit',
            'template' => $template,
            'errors' => [],
            'isDefault' => (int) $template['is_default'] === 1,
        ];

        if ($this->request->getMethod() === 'post') {
            $payload = [
                // Defaults are editable, but keep schema parity and keep slug/name/description/module/lang immutable if you want strict Pyro behavior.
                'subject' => (string) $this->request->getPost('subject'),
                'body'    => (string) $this->request->getPost('body'),
            ];

            if ((int) $template['is_default'] !== 1) {
                $payload = array_merge($payload, [
                    'slug'        => (string) $this->request->getPost('slug'),
                    'name'        => (string) $this->request->getPost('name'),
                    'description' => (string) $this->request->getPost('description'),
                    'lang'        => (string) $this->request->getPost('lang'),
                    'module'      => (string) $this->request->getPost('module'),
                ]);
            }

            if ($this->templates->update($id, $payload)) {
                return redirect()->to('/admin/templates')->with('success', 'Template saved.');
            }

            $data['template'] = array_merge($template, $payload);
            $data['errors'] = $this->templates->errors();
            $data['active'] = 'templates';

        }

        return view('App\\Modules\\EmailTemplates\\Views\\admin\\email_templates\\form', $data);
    }

    public function delete(int $id)
    {
        if (! $this->templates->deleteIfNotDefault($id)) {
            return redirect()->to('/admin/templates')->with('error', 'Default templates cannot be deleted.');
        }

        return redirect()->to('/admin/templates')->with('success', 'Template deleted.');
    }

    public function preview(int $id)
    {
        $template = $this->templates->find($id);
        if (! $template) {
            return $this->response->setStatusCode(404)->setBody('Template not found');
        }

        // Provide sample data for preview. In production you may want a UI to enter preview variables.
        $renderer = new PyroTagRenderer();
        $sample = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Hello',
            'message' => 'This is a sample message body.',
            'sender_ip' => '127.0.0.1',
            'sender_os' => 'Linux',
            'sender_agent' => 'Torched Preview',
            'redirect_url' => '/',
            'activation_code' => 'ABC123',
            'new_password' => 'p@ssw0rd',
            'base_url' => rtrim((string) site_url('/'), '/') . '/',
            'settings' => [
                'site_name' => getenv('app.name') ?: 'Torched CMS',
            ],
            'user' => [
                'first_name' => 'Jane',
                'id' => 1,
                'forgotten_password_code' => 'RESET123',
            ],
        ];

        return view('App\\Modules\\EmailTemplates\\Views\\admin\\email_templates\\preview', [
            'template' => $template,
            'subject' => $renderer->render((string) $template['subject'], $sample),
            'body' => $renderer->render((string) $template['body'], $sample),
        ]);
    }

    public function copy(int $id)
    {
        $template = $this->templates->find($id);
        if (! $template) {
            return redirect()->to('/admin/templates')->with('error', 'Template not found.');
        }

        $existing = $this->templates->getTemplatesBySlug((string) $template['slug']);
        $usedLangs = array_filter(array_keys($existing), fn($k) => $k !== null);

        $data = [
            'template' => $template,
            'usedLangs' => $usedLangs,
            'errors' => [],
        ];

        if ($this->request->getMethod() === 'post') {
            $lang = (string) $this->request->getPost('lang');
            $payload = $template;
            unset($payload['id']);
            $payload['lang'] = $lang;
            $payload['is_default'] = 0;

            if ($this->templates->insert($payload)) {
                return redirect()->to('/admin/templates')->with('success', 'Template copied.');
            }
            $data['active'] = 'templates';
            $data['errors'] = $this->templates->errors();
        }

        return view('App\\Modules\\EmailTemplates\\Views\\admin\\email_templates\\copy', $data);
    }
}
