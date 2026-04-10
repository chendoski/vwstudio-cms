<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Migrations extends BaseConfig
{
    /**
     * Enable/disable migrations.
     */
    public bool $enabled = true;

    /**
     * The name of the table that tracks migrations.
     * Note: DBPrefix will be applied automatically.
     */
    public string $table = 'migrations';

    /**
     * Timestamp format used in migration filenames.
     * Must match your migration file naming.
     */
    public string $timestampFormat = 'Y-m-d-His_';

    /**
     * Migration namespaces/paths to scan.
     */
    public array $paths = [
        APPPATH . 'Database/Migrations',
    ];

    /**
     * The default migration group.
     */
    public string $defaultGroup = 'default';

    /**
     * Whether to allow migrations from other namespaces.
     */
    public bool $allowNamespaces = true;
}
