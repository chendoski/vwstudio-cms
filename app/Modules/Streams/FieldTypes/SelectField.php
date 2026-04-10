<?php

namespace App\Modules\Streams\FieldTypes;

class SelectField extends BaseFieldType
{
    public function type(): string { return 'select'; }

    public function label(): string { return 'Select'; }

    public function columns(string $fieldSlug, array $config = []): array
    {
        return [
            $fieldSlug => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ];
    }

    public function render(string $name, ?string $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        $options = $config['options'] ?? [];
        $html = '<select id="' . $this->esc($name) . '" class="form-select" name="' . $this->esc($name) . '">';
        $html .= '<option value="">--</option>';
        foreach ($options as $k => $v) {
            $sel = ((string)$k === (string)($value ?? '')) ? 'selected' : '';
            $html .= '<option value="' . $this->esc($k) . '" ' . $sel . '>' . $this->esc($v) . '</option>';
        }
        $html .= '</select>';
        return $this->wrap($name, $label, $html, $meta['help'] ?? null);
    }

    public function toStorage($value, array $config = [], array $meta = [])
    {
        $v = (string)$value;
        return $v === '' ? null : $v;
    }
}
