<?php

namespace App\Modules\Streams\FieldTypes;

abstract class BaseFieldType implements FieldTypeInterface
{
    public function forgeColumn(array $config = []): array
    {
        // Derive a single column definition from columns().
        $cols = $this->columns('_tmp', $config);
        $first = reset($cols);
        return is_array($first) ? $first : ['type' => 'TEXT', 'null' => true];
    }

    public function rules(array $config = [], array $meta = []): array
    {
        return [];
    }

    public function toStorage($value, array $config = [], array $meta = [])
    {
        return $value;
    }

    protected function esc($value): string
    {
        return esc((string)$value);
    }

    protected function wrap(string $name, string $label, string $control, ?string $help = null): string
    {
        $helpHtml = $help ? '<div class="form-text">' . $this->esc($help) . '</div>' : '';
        return '<div class="mb-3">'
            . '<label for="' . $this->esc($name) . '" class="form-label">' . $this->esc($label) . '</label>'
            . $control
            . $helpHtml
            . '</div>';
    }
}
