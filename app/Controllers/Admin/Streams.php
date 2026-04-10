<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use App\Modules\Streams\Models\StreamModel;
use App\Modules\Streams\Services\SchemaManager;

class Streams extends Controller
{
    public function index()
    {
        $model = new StreamModel();

        $streams = $model
            ->select('id, stream_name AS name, stream_slug AS slug, about AS description')
            ->orderBy('stream_name', 'ASC')
            ->findAll();

        return view('admin/streams/index', [
            'streams' => $streams,
            'title' => 'Streams',
            'heading' => 'Streams',
            'active' => 'data',
        ]);
    }

    public function new()
    {
        return view('admin/streams/new', [
            'title' => 'New Stream',
            'heading' => 'New Stream',
            'active' => 'data',
        ]);
    }

    public function create()
    {
        $name = trim((string) $this->request->getPost('name'));
        $slug = trim((string) $this->request->getPost('slug'));
        $description = trim((string) $this->request->getPost('description'));

        if ($name === '' || $slug === '') {
            return redirect()->back()->with('error', 'Name and slug are required.');
        }

        $model = new StreamModel();

        $model->insert([
            'stream_name' => $name,
            'stream_slug' => $slug,
            'stream_namespace' => null,
            'stream_prefix' => null,
            'about' => ($description !== '' ? $description : null),
            'view_options' => '',
            'title_column' => null,
            'sorting' => 'title',
            'permissions' => null,
            'is_hidden' => 'no',
            'menu_path' => null,
        ]);

        $schema = new SchemaManager();
        $schema->createStreamTable($slug);

        return redirect()->to('/admin/data/streams/' . $slug)->with('success', 'Stream created.');
    }

    public function show(string $slug)
    {
        $model = new StreamModel();
        $stream = $model
            ->select('id, stream_name AS name, stream_slug AS slug, about AS description')
            ->where('stream_slug', $slug)
            ->first();

        if (! $stream) {
            return $this->response->setStatusCode(404)->setBody('Stream not found');
        }

        return view('admin/streams/show', [
            'stream' => $stream,
            'title' => 'Stream',
            'heading' => $stream['name'],
            'active' => 'data',
        ]);
    }

    public function fields(string $slug)
    {
        $model = new StreamModel();
        $stream = $model
            ->select('id, stream_name AS name, stream_slug AS slug, about AS description')
            ->where('stream_slug', $slug)
            ->first();

        if (! $stream) {
            return $this->response->setStatusCode(404)->setBody('Stream not found');
        }

        $registry = new \App\Modules\Streams\Services\FieldTypeRegistry();
        $db = \Config\Database::connect();

        $assignTable = $db->prefixTable('data_field_assignments') . ' a';
        $fieldsTable = $db->prefixTable('data_fields') . ' f';

        $assigned = $db->table($assignTable)
            ->select([
                'a.id AS assignment_id',
                'a.sort_order',
                'a.stream_id',
                'a.field_id',
                'a.is_required',
                'a.is_unique',
                'a.instructions',
                'a.field_name AS assignment_label',
                'f.field_name',
                'f.field_slug',
                'f.field_type',
            ])
            ->join($fieldsTable, 'f.id = a.field_id', 'left')
            ->where('a.stream_id', $stream['id'])
            ->orderBy('a.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $fields = $db->table($db->prefixTable('data_fields'))
            ->select('id, field_name AS name, field_slug AS slug, field_type AS type')
            ->orderBy('field_name', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/streams/fields', [
            'stream' => $stream,
            'assigned' => $assigned,
            'fields' => $fields,
            'types' => array_values(array_map(
                static fn($t) => ['type' => $t->type(), 'label' => $t->label()],
                $registry->all()
            )),
            'reservedFieldSlugs' => $this->reservedFieldSlugsForStream($stream),
            'title' => 'Fields',
            'heading' => 'Fields',
            'subheading' => $stream['name'],
            'active' => 'data',
        ]);
    }

    public function addField(string $slug)
    {
        $streamModel = new StreamModel();
        $stream = $streamModel
            ->select('id, stream_name AS name, stream_slug AS slug')
            ->where('stream_slug', $slug)
            ->first();

        if (! $stream) {
            return redirect()->back()->with('error', 'Stream not found.');
        }

        $fieldId = (int) $this->request->getPost('field_id');
        $label = trim((string) $this->request->getPost('field_label'));
        $instructions = trim((string) $this->request->getPost('instructions'));
        $required = (int) $this->request->getPost('required') === 1;
        $unique = (int) $this->request->getPost('unique') === 1;
        $sort = (int) $this->request->getPost('sort_order');

        if ($fieldId <= 0) {
            return redirect()->back()->with('error', 'Please choose a field.');
        }

        $fields = new \App\Modules\Streams\Models\FieldModel();
        $field = $fields->where('id', $fieldId)->first();
        if (! $field) {
            return redirect()->back()->with('error', 'Field not found.');
        }

        $fieldSlug = (string) ($field['field_slug'] ?? '');
        if ($this->isReservedForStream($stream, $fieldSlug)) {
            return redirect()->back()->with('error', 'That field slug is reserved for this stream and cannot be assigned.');
        }

        $assign = new \App\Modules\Streams\Models\AssignmentModel();
        $exists = $assign->where('stream_id', $stream['id'])->where('field_id', $fieldId)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'That field is already assigned to this stream.');
        }

        $assign->insert([
            'stream_id' => $stream['id'],
            'field_id' => $fieldId,
            'field_name' => ($label !== '' ? $label : null),
            'instructions' => ($instructions !== '' ? $instructions : null),
            'is_required' => $required ? 'yes' : 'no',
            'is_unique' => $unique ? 'yes' : 'no',
            'sort_order' => $sort,
        ]);

        $registry = new \App\Modules\Streams\Services\FieldTypeRegistry();
        $type = $registry->get($field['field_type'] ?? '');
        if ($type) {
            $schema = new SchemaManager();
            $schema->addColumns($slug, [
                $fieldSlug => $type->forgeColumn($this->decodeFieldData($field['field_data'] ?? null)),
            ]);
        }

        return redirect()->to('/admin/data/streams/' . $slug . '/fields')->with('success', 'Field assigned.');
    }

    public function removeField(string $slug, int $assignmentId)
    {
        $streamModel = new StreamModel();
        $stream = $streamModel
            ->select('id, stream_name AS name, stream_slug AS slug')
            ->where('stream_slug', $slug)
            ->first();

        if (! $stream) {
            return redirect()->back()->with('error', 'Stream not found.');
        }

        $db = \Config\Database::connect();

        $assignment = $db->table($db->prefixTable('data_field_assignments') . ' a')
            ->select('a.id, a.stream_id, a.field_id, f.field_slug')
            ->join($db->prefixTable('data_fields') . ' f', 'f.id = a.field_id', 'left')
            ->where('a.id', $assignmentId)
            ->where('a.stream_id', $stream['id'])
            ->get()
            ->getRowArray();

        if (! $assignment) {
            return redirect()->back()->with('error', 'Assignment not found.');
        }

        $fieldSlug = (string) ($assignment['field_slug'] ?? '');
        if ($this->isReservedForStream($stream, $fieldSlug)) {
            return redirect()->back()->with('error', 'That reserved field cannot be removed here.');
        }

        $db->table('data_field_assignments')
            ->where('id', $assignmentId)
            ->delete();

        return redirect()->to('/admin/data/streams/' . $slug . '/fields')->with('success', 'Field removed from stream.');
    }

    public function createField(string $slug)
    {
        $name = trim((string) $this->request->getPost('name'));
        $fieldSlug = trim((string) $this->request->getPost('slug'));
        $type = trim((string) $this->request->getPost('type'));
        $configJson = trim((string) $this->request->getPost('config_json'));
        $config = null;

        if ($name === '' || $fieldSlug === '' || $type === '') {
            return redirect()->back()->with('error', 'Name, slug and type are required.');
        }

        $streamModel = new StreamModel();
        $stream = $streamModel
            ->select('id, stream_name AS name, stream_slug AS slug')
            ->where('stream_slug', $slug)
            ->first();

        if ($stream && $this->isReservedForStream($stream, $fieldSlug)) {
            return redirect()->back()->with('error', 'That field slug is reserved for this stream.');
        }

        if ($configJson !== '') {
            $decoded = json_decode($configJson, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return redirect()->back()->with('error', 'Config JSON is invalid: ' . json_last_error_msg());
            }
            $config = $decoded;
        }

        $fields = new \App\Modules\Streams\Models\FieldModel();
        $exists = $fields->where('field_slug', $fieldSlug)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'A field with that slug already exists.');
        }

        $fieldId = $fields->insert([
            'field_name' => $name,
            'field_slug' => $fieldSlug,
            'field_namespace' => null,
            'field_type' => $type,
            'field_data' => json_encode($config ?? []),
            'view_options' => '',
            'is_locked' => 'no',
        ], true);

        $assignNow = (int) $this->request->getPost('assign_now') === 1;
        if ($assignNow && $stream && $fieldId) {
            $assign = new \App\Modules\Streams\Models\AssignmentModel();
            $assign->insert([
                'stream_id' => $stream['id'],
                'field_id' => $fieldId,
                'field_name' => null,
                'instructions' => null,
                'is_required' => 'no',
                'is_unique' => 'no',
                'sort_order' => 0,
            ]);

            $registry = new \App\Modules\Streams\Services\FieldTypeRegistry();
            $typeObj = $registry->get($type);
            if ($typeObj) {
                $schema = new SchemaManager();
                $schema->addColumns($slug, [
                    $fieldSlug => $typeObj->forgeColumn($config ?? []),
                ]);
            }
        }

        return redirect()->to('/admin/data/streams/' . $slug . '/fields')->with('success', 'Field created.');
    }

    private function isPageStream(array $stream): bool
    {
        $slug = (string) ($stream['slug'] ?? $stream['stream_slug'] ?? '');
        return str_starts_with($slug, 'pages_');
    }

    private function reservedFieldSlugsForStream(array $stream): array
    {
        if ($this->isPageStream($stream)) {
            return ['title', 'slug', 'uri', 'status', 'layout', 'id', 'created', 'updated'];
        }

        return [];
    }

    private function isReservedForStream(array $stream, string $fieldSlug): bool
    {
        return in_array($fieldSlug, $this->reservedFieldSlugsForStream($stream), true);
    }

    private function decodeFieldData($raw): array
    {
        if ($raw === null || $raw === '') {
            return [];
        }

        if (is_string($raw)) {
            $json = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                return $json;
            }

            try {
                $val = @unserialize($raw, ['allowed_classes' => false]);
                if (is_array($val)) {
                    return $val;
                }
            } catch (\Throwable $e) {
            }
        }

        return [];
    }
}