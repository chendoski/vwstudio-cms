<?php

namespace App\Controllers\Admin;

use App\Models\SettingModel;
use App\Services\SettingsService;
use App\Services\ThemeService;
use CodeIgniter\Controller;

class Settings extends Controller
{
    public function index()
    {
        $settings = new SettingModel();
        $svc = new SettingsService($settings, new ThemeService());

        $all = $settings
            ->where('is_gui', 1)
            ->orderBy('module', 'ASC')
            ->orderBy('`order`', 'DESC')
            ->findAll();

        // Group by module (empty module becomes 'general')
        $groups = [];
        foreach ($all as $row) {
            $key = trim((string) $row['module']) !== '' ? $row['module'] : 'general';
            $groups[$key][] = $row;
        }
        ksort($groups);

        return view('admin/settings/index', [
            'title' => 'Settings',
            'heading' => 'Settings',
            'active' => 'settings',
            'groups' => $groups,
            'svc' => $svc,
        ]);
    }

    public function update()
    {
        $posted = (array) $this->request->getPost('settings');
        if (!$posted) {
            return redirect()->to('/admin/settings')->with('error', 'No settings were submitted.');
        }

        // Load all setting types so we can normalize correctly.
        $settings = new SettingModel();
        $svc = new SettingsService($settings, new ThemeService());

        $rows = $settings
            ->whereIn('slug', array_keys($posted))
            ->findAll();

        $bySlug = [];
        foreach ($rows as $r) {
            $bySlug[$r['slug']] = $r;
        }

        foreach ($posted as $slug => $value) {
            if (!isset($bySlug[$slug])) {
                continue;
            }

            $type = (string) ($bySlug[$slug]['type'] ?? 'text');
            $normalized = $svc->normalizePostedValue($type, $value);

            $settings->update($slug, ['value' => $normalized]);
        }

        return redirect()->to('/admin/settings')->with('success', 'Settings updated.');
    }
}
