<?php

namespace App\Modules\Streams\FieldTypes;

class NumberField extends BaseFieldType
{
    public function type(): string { return 'number'; }

    public function label(): string { return 'Number'; }

    public function columns(string $fieldSlug, array $config = []): array
    {
        // Use DECIMAL for safe numeric storage.
        $precision = (int)($config['precision'] ?? 10);
        $scale = (int)($config['scale'] ?? 0);
        $precision = max(1, min(65, $precision));
        $scale = max(0, min(30, $scale));
        if ($scale >= $precision) {
            $scale = max(0, $precision - 1);
        }

        return [
            $fieldSlug => [
                'type' => 'DECIMAL',
                'constraint' => $precision . ',' . $scale,
                'null' => true,
            ],
        ];
    }

    public function render(string $name, ?string $value, array $config = [], array $meta = []): string
    {
        $label = $meta['label'] ?? $name;
        $min = $config['min'] ?? null;
        $max = $config['max'] ?? null;
        $step = $config['step'] ?? null;

        $attrs = '';
        if ($min !== null) $attrs .= ' min="' . $this->esc($min) . '"';
        if ($max !== null) $attrs .= ' max="' . $this->esc($max) . '"';
        if ($step !== null) $attrs .= ' step="' . $this->esc($step) . '"';

        $control = '<input id="' . $this->esc($name) . '" class="form-control" type="number" name="' . $this->esc($name) . '" value="' . $this->esc($value ?? '') . '"' . $attrs . '>';

        return $this->wrap($name, $label, $control, $meta['help'] ?? null);
    }

    public function toStorage($value, array $config = [], array $meta = [])
    {
        $v = trim((string)$value);
        return $v === '' ? null : $v;
    }
}
