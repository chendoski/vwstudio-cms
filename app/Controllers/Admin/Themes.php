<?php

namespace App\Controllers\Admin;

use App\Models\ThemeOptionModel;
use App\Services\ThemeService;
use App\Services\SettingsService;
use App\Models\SettingModel;
use CodeIgniter\Controller;

class Themes extends Controller
{
    public function index()
    {
        $themes = (new ThemeService())->listThemes();
        $activeTheme = $this->activeThemeSlug();

        return view('admin/themes/index', [
            'title' => 'Themes',
            'heading' => 'Themes',
            'active' => 'themes',
            'themes' => $themes,
            'activeTheme' => $activeTheme,
        ]);
    }


    public function show(string $slug)
    {
        $themes = (new ThemeService())->listThemes();
        if (!isset($themes[$slug])) {
            return redirect()->to('/admin/addons/themes')->with('error', 'Theme not found.');
        }

        $opts = (new ThemeOptionModel())->where('theme', $slug)->orderBy('id', 'ASC')->findAll();
        $activeTheme = $this->activeThemeSlug();

        return view('admin/themes/show', [
            'title' => 'Theme Options',
            'heading' => $themes[$slug]['name'],
            'subheading' => 'Theme Options',
            'active' => 'themes',
            'theme' => $themes[$slug],
            'options' => $opts,
            'svc' => new SettingsService(new SettingModel(), new ThemeService()),
        ]);
    }

    public function update(string $slug)
    {
        $posted = (array) $this->request->getPost('options');
        if (!$posted) {
            return redirect()->back()->with('error', 'No options were submitted.');
        }

        $options = new ThemeOptionModel();
        $rows = $options->where('theme', $slug)->whereIn('slug', array_keys($posted))->findAll();
        $bySlug = [];
        foreach ($rows as $r) {
            $bySlug[$r['slug']] = $r;
        }

        foreach ($posted as $optSlug => $value) {
            if (!isset($bySlug[$optSlug])) {
                continue;
            }
            $type = (string) ($bySlug[$optSlug]['type'] ?? 'text');
            $normalized = (new SettingsService(new SettingModel(), new ThemeService()))->normalizePostedValue($type, $value);
            $options->update($bySlug[$optSlug]['id'], ['value' => $normalized]);
        }

        return redirect()->to("/admin/addons/themes/{$slug}")->with('success', 'Theme options updated.');
    }
    public function activate(string $slug)
    {
        $themes = (new ThemeService())->listThemes();
        if (!isset($themes[$slug])) {
            return redirect()->to('/admin/addons/themes')->with('error', 'Theme not found.');
        }

        $settings = new SettingModel();

        // Pyro commonly uses default_theme; some installs use site_theme.
        $candidates = ['default_theme', 'site_theme'];

        $targetSlug = null;
        foreach ($candidates as $s) {
            if ($settings->find($s)) {
                $targetSlug = $s;
                break;
            }
        }

        if ($targetSlug) {
            $settings->update($targetSlug, ['value' => $slug]);
        } else {
            // Create default_theme if it doesn't exist
            $settings->insert([
                'slug' => 'default_theme',
                'title' => 'Default Theme',
                'description' => 'The active site theme.',
                'type' => 'text',
                'default' => $slug,
                'value' => $slug,
                'options' => '',
                'is_required' => 1,
                'is_gui' => 1,
                'module' => 'system',
                'order' => 0,
            ]);
        }

        // If you later add caching, clear it here.

        return redirect()->to("/admin/addons/themes/{$slug}")
            ->with('success', 'Theme activated.');
    }

    protected function activeThemeSlug(): ?string
    {
        $settings = new SettingModel();
        foreach (['default_theme', 'site_theme'] as $s) {
            $row = $settings->find($s);
            if (!$row) {
                continue;
            }
            $val = trim((string)($row['value'] ?? ''));
            if ($val !== '') {
                return $val;
            }
            $def = trim((string)($row['default'] ?? ''));
            if ($def !== '') {
                return $def;
            }
        }
        return null;
    }

}
