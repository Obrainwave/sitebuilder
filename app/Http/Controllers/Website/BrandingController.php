<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website;
use App\Models\WebsiteSetting;
use App\Services\FileSecurityService;
use App\Services\ImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandingController extends Controller
{
    /**
     * Show the form for editing website branding.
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

        return view('website.branding.edit', compact('website'));
    }

    /**
     * Update website branding.
     */
    public function update(Request $request, Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'logo_text' => ['nullable', 'string', 'max:255'],
            'logo_image' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'image', 'max:512'],
        ]);

        $settings = $website->settings;
        if (!$settings) {
            $settings = WebsiteSetting::create([
                'website_id' => $website->id,
                'language' => 'en',
                'timezone' => 'UTC',
            ]);
        }

        $generalSettings = $settings->general_settings ?? [];
        $fileSecurity = new FileSecurityService();
        $imageOptimizer = new ImageOptimizationService();

        // Handle logo image upload
        if ($request->hasFile('logo_image')) {
            $file = $request->file('logo_image');
            
            $scanResult = $fileSecurity->scanFile($file, 'image');
            if (!$scanResult['safe']) {
                return back()->withErrors(['logo_image' => $scanResult['message']])->withInput();
            }
            
            // Delete old logo
            if (isset($generalSettings['logo_image']) && $generalSettings['logo_image']) {
                Storage::disk('public')->delete($generalSettings['logo_image']);
            }
            
            $optimizedPath = $imageOptimizer->optimizeAndStore($file, 'websites/branding', 'public', [
                'maxWidth' => 500,
                'maxHeight' => 200,
                'quality' => 90,
            ]);
            
            if ($optimizedPath) {
                $generalSettings['logo_image'] = $optimizedPath;
            }
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            
            $scanResult = $fileSecurity->scanFile($file, 'image');
            if (!$scanResult['safe']) {
                return back()->withErrors(['favicon' => $scanResult['message']])->withInput();
            }
            
            // Delete old favicon
            if (isset($generalSettings['favicon']) && $generalSettings['favicon']) {
                Storage::disk('public')->delete($generalSettings['favicon']);
            }
            
            $optimizedPath = $imageOptimizer->optimizeAndStore($file, 'websites/branding', 'public', [
                'maxWidth' => 64,
                'maxHeight' => 64,
                'quality' => 90,
            ]);
            
            if ($optimizedPath) {
                $generalSettings['favicon'] = $optimizedPath;
            }
        }

        // Update logo text
        if ($request->has('logo_text')) {
            $generalSettings['logo_text'] = $request->input('logo_text');
        }

        $settings->update(['general_settings' => $generalSettings]);

        return redirect()->back()
            ->with('success', 'Branding updated successfully.');
    }
}
