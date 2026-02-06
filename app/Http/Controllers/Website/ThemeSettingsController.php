<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class ThemeSettingsController extends Controller
{
    /**
     * Show the form for editing theme settings (header/footer).
     */
    public function edit(Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $website->load('settings');
        
        if (!$website->settings) {
            WebsiteSetting::create([
                'website_id' => $website->id,
                'language' => 'en',
                'timezone' => 'UTC',
            ]);
            $website->refresh();
            $website->load('settings');
        }

        $themeSettingsService = new \App\Services\ThemeSettingsService();
        $themeSettings = $themeSettingsService->getThemeSettings($website);

        return view('website.theme-settings.edit', compact('website', 'themeSettings'));
    }

    /**
     * Update theme settings.
     */
    public function update(Request $request, Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $settings = $website->settings;
        if (!$settings) {
            $settings = WebsiteSetting::create([
                'website_id' => $website->id,
                'language' => 'en',
                'timezone' => 'UTC',
            ]);
        }

        $generalSettings = $settings->general_settings ?? [];

        // Update header settings
        if ($request->has('header')) {
            foreach ($request->input('header', []) as $key => $value) {
                if ($value !== null && $value !== '') {
                    $generalSettings[$key] = $value;
                }
            }
        }

        // Update footer settings
        if ($request->has('footer')) {
            foreach ($request->input('footer', []) as $key => $value) {
                if ($value !== null && $value !== '') {
                    $generalSettings[$key] = $value;
                }
            }
        }

        $settings->update(['general_settings' => $generalSettings]);

        return redirect()->back()
            ->with('success', 'Theme settings updated successfully.');
    }
}
