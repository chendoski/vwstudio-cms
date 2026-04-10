<?php

namespace App\Commands;

use App\Modules\Streams\Models\StreamModel;
use App\Modules\Streams\Services\SchemaManager;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class StreamsCreate extends BaseCommand
{
    protected $group       = 'Streams';
    protected $name        = 'streams:create';
    protected $description = 'Create a legacy-compatible stream and its entry table.';

    public function run(array $params)
    {
        $name = trim((string) ($params[0] ?? ''));
        $slug = trim((string) ($params[1] ?? ''));
        $namespace = trim((string) ($params[2] ?? 'default'));

        if ($name === '' || $slug === '') {
            CLI::write('Usage: php spark streams:create "Contact Submissions" contact_submissions [namespace]', 'yellow');
            return;
        }

        if (! preg_match('/^[a-z0-9_]+$/', $slug)) {
            CLI::error('Stream slug must contain only lowercase letters, numbers, and underscores.');
            return;
        }

        $model = new StreamModel();
        $existing = $model
            ->where('stream_slug', $slug)
            ->where('stream_namespace', $namespace)
            ->first();

        if ($existing) {
            CLI::write('Stream already exists: ' . $namespace . '.' . $slug, 'yellow');
            (new SchemaManager())->createStreamTable($slug);
            return;
        }

        $model->insert([
            'stream_name'      => $name,
            'stream_slug'      => $slug,
            'stream_namespace' => $namespace,
            'stream_prefix'    => null,
            'about'            => null,
            'view_options'     => null,
            'title_column'     => 'id',
            'sorting'          => 'title',
            'permissions'      => null,
            'is_hidden'        => 'no',
            'menu_path'        => null,
        ]);

        (new SchemaManager())->createStreamTable($slug);

        CLI::write('Created stream: ' . $namespace . '.' . $slug, 'green');
    }
}
