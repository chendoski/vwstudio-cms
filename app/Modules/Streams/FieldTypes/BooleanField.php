<?php

namespace App\Modules\Streams\FieldTypes;

class BooleanField extends BaseFieldType
{
    public function type(): string { return 'boolean'; }

    public function label(): string { return 'Boolean'; }

    public function columns(string $fieldSlug, array $config = []): array
    {
        return [
            $fieldSlug => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
        ];
    }

    public function render(string $name, ?string $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        $checked = ((string)$value === '1') ? 'checked' : '';

        $control = '<div class="form-check">'
            . '<input class="form-check-input" type="checkbox" id="' . $this->esc($name) . '" name="' . $this->esc($name) . '" value="1" ' . $checked . '>'
            . '<label class="form-check-label" for="' . $this->esc($name) . '">' . $this->esc($label) . '</label>'
            . '</div>';

        // wrap() already prints a label; for a checkbox we don't want a duplicate.
        $helpHtml = !empty($meta['help']) ? '<div class="form-text">' . $this->esc($meta['help']) . '</div>' : '';
        return '<div class="mb-3">' . $control . $helpHtml . '</div>';
    }

    public function toStorage($value, array $config = [], array $meta = [])
    {
        return $value ? 1 : 0;
    }
}
