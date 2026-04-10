<?php

namespace App\Modules\Forms\Controllers\Admin;

use App\Controllers\BaseController;
use App\Modules\Forms\Models\FormFieldModel;
use App\Modules\Forms\Models\FormModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class FormsController extends BaseController
{
    protected FormModel $forms;
    protected FormFieldModel $fields;

    public function __construct()
    {
        $this->forms = new FormModel();
        $this->fields = new FormFieldModel();
    }

    public function index()
    {
        return view('admin/forms/index', [
            'forms' => $this->forms->orderBy('name', 'ASC')->findAll(),
            'title' => 'Forms',
            'heading' => 'Forms',
            'active' => 'forms',
        ]);
    }

    /**
     * Matches route: GET /admin/content/forms/new
     */
    public function new()
    {
        return view('admin/forms/form', [
            'form' => null,
            'settings' => $this->defaultSettings(),
            'title' => 'New Form',
            'heading' => 'New Form',
            'active' => 'forms',
        ]);
    }

    /**
     * Backward-compatible alias if anything still calls create() as a GET action.
     */
    public function create()
    {
        if ($this->request->getMethod() === 'post') {
            return $this->store();
        }

        return $this->new();
    }

    /**
     * Matches route: POST /admin/content/forms/create
     */
    public function store()
    {
        $data = $this->collectFormData();

        $now = date('Y-m-d H:i:s');
        $data['created_at'] = $now;
        $data['updated_at'] = $now;

        $this->forms->insert($data);

        return redirect()->to('/admin/content/forms')->with('success', 'Form created.');
    }

    public function edit(int $id)
    {
        $form = $this->forms->find($id);
        if (! $form) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/forms/form', [
            'form' => $form,
            'settings' => $this->decodeSettings($form['settings_json'] ?? null),
            'title' => 'Edit Form',
            'heading' => 'Edit Form',
            'active' => 'forms',
        ]);
    }

    public function update(int $id)
    {
        $form = $this->forms->find($id);
        if (! $form) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = $this->collectFormData();
        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->forms->update($id, $data);

        return redirect()->to('/admin/content/forms')->with('success', 'Form updated.');
    }

    public function delete(int $id)
    {
        $form = $this->forms->find($id);
        if ($form) {
            $this->fields->where('form_id', $id)->delete();
            $this->forms->delete($id);
        }

        return redirect()->to('/admin/content/forms')->with('success', 'Form deleted.');
    }

    public function fields(int $id)
    {
        $form = $this->forms->find($id);
        if (! $form) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();

        $fields = $db->table('form_fields')
            ->where('form_id', $id)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/forms/fields', [
            'form' => $form,
            'fields' => $fields,
            'title' => 'Form Fields',
            'heading' => 'Fields',
            'subheading' => $form['name'],
            'active' => 'forms',
        ]);
    }

    public function createField(int $id)
    {
        $form = $this->forms->find($id);
        if (! $form) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();

        $slug = trim((string) $this->request->getPost('slug'));
        $label = trim((string) $this->request->getPost('label'));
        $type = trim((string) $this->request->getPost('type'));
        $placeholder = trim((string) $this->request->getPost('placeholder'));
        $optionsRaw = trim((string) $this->request->getPost('options'));
        $helpText = trim((string) $this->request->getPost('help_text'));
        $defaultValue = trim((string) $this->request->getPost('default_value'));
        $sortOrder = (int) ($this->request->getPost('sort_order') ?: 0);

        if ($slug === '') {
            $slug = url_title((string) $label, '_', true);
        }

        if ($label === '' || $slug === '' || $type === '') {
            return redirect()->back()->with('error', 'Label, slug, and type are required.')->withInput();
        }

        $exists = $db->table('form_fields')
            ->where('form_id', $id)
            ->where('slug', $slug)
            ->get()
            ->getRowArray();

        if ($exists) {
            return redirect()->back()->with('error', 'A field with that slug already exists on this form.')->withInput();
        }

        $config = [
            'placeholder'   => $placeholder,
            'help_text'     => $helpText,
            'default_value' => $defaultValue,
            'options'       => $this->normalizeOptions($optionsRaw),
        ];

        $now = date('Y-m-d H:i:s');

        $db->table('form_fields')->insert([
            'form_id'      => $id,
            'label'        => $label,
            'slug'         => $slug,
            'type'         => $type,
            'is_required'  => $this->request->getPost('is_required') ? 1 : 0,
            'sort_order'   => $sortOrder,
            'config_json'  => json_encode($config, JSON_UNESCAPED_SLASHES),
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        return redirect()->to('/admin/content/forms/' . $id . '/fields')->with('success', 'Field created.');
    }

    public function updateField(int $formId, int $fieldId)
    {
        $form = $this->forms->find($formId);
        if (! $form) {
            throw PageNotFoundException::forPageNotFound();
        }

        $field = $this->fields
            ->where('id', $fieldId)
            ->where('form_id', $formId)
            ->first();

        if (! $field) {
            throw PageNotFoundException::forPageNotFound();
        }

        $slug = trim((string) $this->request->getPost('slug'));
        $label = trim((string) $this->request->getPost('label'));
        $type = trim((string) $this->request->getPost('type'));
        $placeholder = trim((string) $this->request->getPost('placeholder'));
        $optionsRaw = trim((string) $this->request->getPost('options'));
        $helpText = trim((string) $this->request->getPost('help_text'));
        $defaultValue = trim((string) $this->request->getPost('default_value'));
        $sortOrder = (int) ($this->request->getPost('sort_order') ?: 0);

        if ($slug === '') {
            $slug = url_title((string) $label, '_', true);
        }

        if ($label === '' || $slug === '' || $type === '') {
            return redirect()->back()->with('error', 'Label, slug, and type are required.')->withInput();
        }

        $exists = $this->fields
            ->where('form_id', $formId)
            ->where('slug', $slug)
            ->where('id !=', $fieldId)
            ->first();

        if ($exists) {
            return redirect()->back()->with('error', 'A field with that slug already exists on this form.')->withInput();
        }

        $config = [
            'placeholder'  => $placeholder,
            'help_text'    => $helpText,
            'default_value'=> $defaultValue,
            'options'      => $this->normalizeOptions($optionsRaw),
        ];

        $this->fields->update($fieldId, [
            'label'        => $label,
            'slug'         => $slug,
            'type'         => $type,
            'is_required'  => $this->request->getPost('is_required') ? 1 : 0,
            'sort_order'   => $sortOrder,
            'config_json'  => json_encode($config, JSON_UNESCAPED_SLASHES),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/content/forms/' . $formId . '/fields')->with('success', 'Field updated.');
    }

    public function deleteField(int $formId, int $fieldId)
    {
        $form = $this->forms->find($formId);
        if (! $form) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();

        $field = $db->table('form_fields')
            ->where('id', $fieldId)
            ->where('form_id', $formId)
            ->get()
            ->getRowArray();

        if ($field) {
            $db->table('form_fields')->where('id', $fieldId)->delete();
        }

        return redirect()->to('/admin/content/forms/' . $formId . '/fields')->with('success', 'Field deleted.');
    }

    protected function collectFormData(): array
    {
        $name = trim((string) $this->request->getPost('name'));
        $slug = trim((string) $this->request->getPost('slug'));

        if ($slug === '') {
            $slug = url_title($name, '-', true);
        }

        $settings = [
            'notification_to'      => trim((string) $this->request->getPost('notification_to')),
            'notification_subject' => trim((string) $this->request->getPost('notification_subject')),
            'from_email'           => trim((string) $this->request->getPost('from_email')),
            'from_name'            => trim((string) $this->request->getPost('from_name')),
            'autoresponse_enabled' => $this->request->getPost('autoresponse_enabled') ? 1 : 0,
            'autoresponse_subject' => trim((string) $this->request->getPost('autoresponse_subject')),
            'autoresponse_body'    => trim((string) $this->request->getPost('autoresponse_body')),
            'block_links'          => $this->request->getPost('block_links') ? 1 : 0,
            'min_submit_seconds'   => (int) ($this->request->getPost('min_submit_seconds') ?: 2),
        ];

        return [
            'name'            => $name,
            'slug'            => $slug,
            'description'     => trim((string) $this->request->getPost('description')),
            'success_message' => trim((string) $this->request->getPost('success_message')),
            'submit_label'    => trim((string) $this->request->getPost('submit_label')) ?: 'Submit',
            'theme_view'      => trim((string) $this->request->getPost('theme_view')) ?: null,
            'settings_json'   => json_encode($settings, JSON_UNESCAPED_SLASHES),
            'is_active'       => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }

    protected function decodeSettings($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }

        if (is_string($raw) && $raw !== '') {
            $json = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                return array_merge($this->defaultSettings(), $json);
            }
        }

        return $this->defaultSettings();
    }

    protected function defaultSettings(): array
    {
        return [
            'notification_to'      => '',
            'notification_subject' => '',
            'from_email'           => '',
            'from_name'            => '',
            'autoresponse_enabled' => 0,
            'autoresponse_subject' => '',
            'autoresponse_body'    => '',
            'block_links'          => 0,
            'min_submit_seconds'   => 2,
        ];
    }

    protected function normalizeOptions(string $optionsRaw): array
    {
        if ($optionsRaw === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $optionsRaw) ?: [];
        $options = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (str_contains($line, '=')) {
                [$value, $label] = array_map('trim', explode('=', $line, 2));
                $options[] = [
                    'value' => $value,
                    'label' => $label !== '' ? $label : $value,
                ];
            } else {
                $options[] = [
                    'value' => $line,
                    'label' => $line,
                ];
            }
        }

        return $options;
    }
}