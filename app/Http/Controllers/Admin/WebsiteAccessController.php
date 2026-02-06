<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Website;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class WebsiteAccessController extends Controller
{
    /**
     * Show access restrictions management page.
     */
    public function edit(Website $website)
    {
        $website->load('settings');
        
        // Ensure settings exist
        if (!$website->settings) {
            WebsiteSetting::create([
                'website_id' => $website->id,
                'language' => 'en',
                'timezone' => 'UTC',
                'maintenance_mode' => false,
            ]);
            $website->refresh();
            $website->load('settings');
        }

        return view('admin.websites.access', compact('website'));
    }

    /**
     * Update access restrictions.
     */
    public function update(Request $request, Website $website)
    {
        $validated = $request->validate([
            'maintenance_mode' => 'boolean',
            'maintenance_password' => 'nullable|string|max:255',
            'ip_whitelist' => 'nullable|string',
        ]);

        $settings = $website->settings;
        if (!$settings) {
            $settings = WebsiteSetting::create([
                'website_id' => $website->id,
                'language' => 'en',
                'timezone' => 'UTC',
            ]);
        }

        // Process IP whitelist (comma or newline separated)
        $ipWhitelist = [];
        if (!empty($validated['ip_whitelist'])) {
            $ips = preg_split('/[,\n\r]+/', $validated['ip_whitelist']);
            foreach ($ips as $ip) {
                $ip = trim($ip);
                if (!empty($ip) && filter_var($ip, FILTER_VALIDATE_IP)) {
                    $ipWhitelist[] = $ip;
                }
            }
        }

        $settings->update([
            'maintenance_mode' => $validated['maintenance_mode'] ?? false,
            'maintenance_password' => $validated['maintenance_password'] ?? null,
            'ip_whitelist' => !empty($ipWhitelist) ? $ipWhitelist : null,
        ]);

        return redirect()->route('admin.websites.show', $website)
            ->with('success', 'Access restrictions updated successfully.');
    }

    /**
     * Reactivate an expired website.
     */
    public function reactivate(Request $request, Website $website)
    {
        $request->validate([
            'expiry_date' => 'nullable|date|after:today',
        ]);

        $website->update([
            'is_expired' => false,
            'is_active' => true,
            'expiry_date' => $request->expiry_date ?? null,
        ]);

        return redirect()->back()
            ->with('success', 'Website reactivated successfully.');
    }
}
