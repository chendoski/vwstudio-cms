<?php

namespace App\Modules\Streams\FieldTypes;

interface FieldTypeInterface
{
    /** Return a canonical type name, e.g. 'text' */
    public function type(): string;

    /** Human label for admin UI */
    public function label(): string;

    /** Return schema column(s) for this field type */
    public function columns(string $fieldSlug, array $config = []): array;

    /** Return a single CI4 Forge column definition for addColumn() (used when assigning a field). */
    public function forgeColumn(array $config = []): array;

    /** Render an admin form input */
    public function render(string $name, ?string $value, array $config = [], array $meta = []): string;

    /** Return CI4 validation rules array for this field */
    public function rules(array $config = [], array $meta = []): array;

    /** Normalize request input to storage value(s) */
    public function toStorage($value, array $config = [], array $meta = []);
}
