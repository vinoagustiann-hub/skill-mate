<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SettingsController extends Controller
{
    private function settingsPath()
    {
        return storage_path('app/skillmate-settings.json');
    }

    private function getSettings()
    {
        $defaults = [
            'platform_name' => 'SkillMate',
            'description' => 'Platform berbagi keterampilan dan belajar bersama antar siswa.',
            'platform_email' => 'admin@skillmate.com',
            'default_quota' => 15,
            'qr_expiry' => 10,
        ];

        $path = $this->settingsPath();

        if (!File::exists($path)) {
            return $defaults;
        }

        $saved = json_decode(File::get($path), true);

        return array_merge($defaults, is_array($saved) ? $saved : []);
    }

    private function saveSettings(array $settings)
    {
        File::ensureDirectoryExists(storage_path('app'));

        File::put(
            $this->settingsPath(),
            json_encode($settings, JSON_PRETTY_PRINT)
        );
    }

    public function index()
    {
        $settings = $this->getSettings();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'platform_name' => 'required|string|max:100',
            'description' => 'required|string|max:500',
            'platform_email' => 'required|email|max:100',
            'default_quota' => 'required|integer|min:1',
            'qr_expiry' => 'required|in:5,10,15,30',
        ]);

        $this->saveSettings($validated);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
