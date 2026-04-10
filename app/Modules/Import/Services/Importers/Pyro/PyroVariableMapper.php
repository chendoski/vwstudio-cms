<?php

declare(strict_types=1);

namespace App\Modules\Import\Services\Importers\Pyro;

/**
 * Maps PyroCMS variables into normalized VWStudio settings.
 *
 * The mapper stays intentionally lightweight:
 * - preserve the original legacy variable row
 * - normalize known keys into VWStudio settings
 * - keep unknown values available as pass-through custom settings
 */
class PyroVariableMapper
{
    /**
     * Map raw Pyro variable rows into VWStudio setting payloads.
     *
     * @param list<array<string, mixed>> $variables
     * @return array<string, mixed>
     */
    public function map(array $variables): array
    {
        $legacy = $this->normalizeLegacyVariables($variables);

        $settings = [
            'company_name' => 'Gallatin Timberwrights',
            'social_instagram' => 'https://www.instagram.com/gallatin_timberwrights/',
        ];

        $mapping = [
            'phone' => 'company_phone',
            'email' => 'company_email',
            'address' => 'company_address',
            'fax' => 'company_fax',
            'company_phone' => 'company_phone',
            'company_email' => 'company_email',
            'company_address' => 'company_address',
            'company_fax' => 'company_fax',
            'instagram' => 'social_instagram',
            'instagram_url' => 'social_instagram',
            'site_name' => 'company_name',
            'company_name' => 'company_name',
        ];

        $custom = [];
        $legacyMap = [];
        $warnings = [];

        foreach ($legacy as $legacyKey => $legacyValue) {
            $legacyMap[$legacyKey] = $legacyValue;

            if (isset($mapping[$legacyKey])) {
                $targetKey = $mapping[$legacyKey];
                if ($this->hasMeaningfulValue($legacyValue)) {
                    $settings[$targetKey] = $legacyValue;
                }
                continue;
            }

            $normalizedCustomKey = $this->normalizeCustomSettingKey($legacyKey);
            if ($normalizedCustomKey === '') {
                $warnings[] = sprintf('Skipped legacy variable with unusable key: %s', $legacyKey);
                continue;
            }

            $custom[$normalizedCustomKey] = $legacyValue;
        }

        $settings = $this->applyDerivedDefaults($settings);

        return [
            'settings' => $this->formatSettingsForImport($settings),
            'custom_settings' => $this->formatSettingsForImport($custom),
            'legacy_map' => $legacyMap,
            'warnings' => $warnings,
        ];
    }

    /**
     * @param list<array<string, mixed>> $variables
     * @return array<string, string>
     */
    private function normalizeLegacyVariables(array $variables): array
    {
        $normalized = [];

        foreach ($variables as $row) {
            $key = $this->extractLegacyKey($row);
            if ($key === null) {
                continue;
            }

            $value = $this->extractLegacyValue($row);
            $normalized[$key] = $value;
        }

        return $normalized;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function extractLegacyKey(array $row): ?string
    {
        foreach (['name', 'slug', 'title'] as $candidate) {
            if (! array_key_exists($candidate, $row)) {
                continue;
            }

            $value = trim((string) $row[$candidate]);
            if ($value !== '') {
                return strtolower($value);
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function extractLegacyValue(array $row): string
    {
        foreach (['data', 'value', 'body', 'content'] as $candidate) {
            if (! array_key_exists($candidate, $row)) {
                continue;
            }

            return trim((string) ($row[$candidate] ?? ''));
        }

        return '';
    }

    /**
     * @param array<string, mixed> $settings
     * @return array<string, mixed>
     */
    private function applyDerivedDefaults(array $settings): array
    {
        if (
            (! isset($settings['company_name']) || trim((string) $settings['company_name']) === '')
            && isset($settings['site_name'])
            && trim((string) $settings['site_name']) !== ''
        ) {
            $settings['company_name'] = (string) $settings['site_name'];
        }

        if (! isset($settings['site_tagline'])) {
            $settings['site_tagline'] = 'Artisans specializing in structural log and timber framing';
        }

        if (! isset($settings['contact_form_recipient']) && isset($settings['company_email'])) {
            $settings['contact_form_recipient'] = (string) $settings['company_email'];
        }

        return $settings;
    }

    private function normalizeCustomSettingKey(string $legacyKey): string
    {
        $normalized = strtolower(trim($legacyKey));
        $normalized = preg_replace('/[^a-z0-9_]+/', '_', $normalized) ?? '';
        $normalized = trim($normalized, '_');

        if ($normalized === '') {
            return '';
        }

        if (! str_starts_with($normalized, 'legacy_')) {
            $normalized = 'legacy_' . $normalized;
        }

        return $normalized;
    }

    private function hasMeaningfulValue(mixed $value): bool
    {
        return trim((string) $value) !== '';
    }

    /**
     * @param array<string, mixed> $settings
     * @return list<array<string, mixed>>
     */
    private function formatSettingsForImport(array $settings): array
    {
        $payload = [];

        foreach ($settings as $key => $value) {
            if (! $this->hasMeaningfulValue($value)) {
                continue;
            }

            $payload[] = [
                'key' => $key,
                'value' => (string) $value,
            ];
        }

        usort($payload, static fn (array $a, array $b): int => strcmp((string) $a['key'], (string) $b['key']));

        return $payload;
    }
}
