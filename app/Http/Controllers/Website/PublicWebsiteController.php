<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website;
use App\Models\WebsiteAnalytics;
use App\Services\ThemeService;
use Illuminate\Http\Request;

class PublicWebsiteController extends Controller
{
    protected $themeService;

    public function __construct(ThemeService $themeService)
    {
        $this->themeService = $themeService;
    }

    /**
     * Handle homepage request for a website.
     */
    public function home(Request $request, string $subdomain)
    {
        $website = Website::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->with('settings')
            ->first();

        if (!$website) {
            abort(404, 'Website not found');
        }

        // Check access restrictions
        $accessCheck = $this->checkAccess($request, $website);
        if ($accessCheck !== true) {
            return $accessCheck;
        }

        // Get homepage slug from settings
        $settings = $website->settings;
        $homepageSlug = $settings->homepage_slug ?? 'home';

        return $this->showPage($request, $subdomain, $homepageSlug);
    }

    /**
     * Handle page requests for a website.
     */
    public function showPage(Request $request, string $subdomain, string $pageSlug = 'home')
    {
        $website = Website::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->with(['theme', 'theme.pages', 'settings'])
            ->first();

        if (!$website) {
            abort(404, 'Website not found');
        }

        // Check access restrictions
        $accessCheck = $this->checkAccess($request, $website);
        if ($accessCheck !== true) {
            return $accessCheck;
        }

        if (!$website->theme) {
            abort(404, 'Theme not found');
        }

        // Get theme page
        $themePage = $website->theme->pages()->where('slug', $pageSlug)->first();

        if (!$themePage) {
            abort(404, 'Page not found');
        }

        // Check if page is published (if content exists)
        $pageContent = $website->pageContent()
            ->where('theme_page_id', $themePage->id)
            ->first();

        // If page content exists but is not published, only allow owner/admin
        if ($pageContent && !$pageContent->is_published) {
            // Allow preview for website owner or admin
            if (!auth()->check() || (auth()->user()->id !== $website->user_id && !auth()->user()->isAdmin())) {
                abort(404, 'Page not found');
            }
        }
        
        // If no page content exists, allow access (page hasn't been edited yet)

        // Get SEO metadata
        $seoMetadata = $website->seoMetadata()
            ->where('theme_page_id', $themePage->id)
            ->first();

        // Track page view
        $this->trackPageView($request, $website, $themePage, $pageSlug);

        // Render the theme page
        try {
            return $this->themeService->renderThemePage($website, $pageSlug, [
                'themePage' => $themePage,
                'seoMetadata' => $seoMetadata,
            ]);
        } catch (\Exception $e) {
            abort(404, 'Page not found: ' . $e->getMessage());
        }
    }

    /**
     * Track a page view for analytics.
     */
    protected function trackPageView(Request $request, Website $website, $themePage, string $pageSlug)
    {
        try {
            $sessionId = $request->session()->getId();
            $ipAddress = $request->ip();
            $userAgent = $request->userAgent();
            $referrer = $request->header('referer');
            
            // Check if this is a unique visitor (first visit in last 30 minutes from this IP)
            $isUnique = !WebsiteAnalytics::where('website_id', $website->id)
                ->where('ip_address', $ipAddress)
                ->where('created_at', '>', now()->subMinutes(30))
                ->exists();

            // Get UTM parameters
            $utmSource = $request->get('utm_source');
            $utmMedium = $request->get('utm_medium');
            $utmCampaign = $request->get('utm_campaign');

            WebsiteAnalytics::create([
                'website_id' => $website->id,
                'theme_page_id' => $themePage->id ?? null,
                'page_slug' => $pageSlug,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'referrer' => $referrer,
                'utm_source' => $utmSource,
                'utm_medium' => $utmMedium,
                'utm_campaign' => $utmCampaign,
                'session_id' => $sessionId,
                'is_unique_visitor' => $isUnique,
            ]);
        } catch (\Exception $e) {
            // Silently fail analytics tracking to not break the page
            \Log::error('Analytics tracking failed: ' . $e->getMessage());
        }
    }

    /**
     * Check website access restrictions (expiry, maintenance, password, IP whitelist).
     */
    protected function checkAccess(Request $request, Website $website)
    {
        // Check if website is expired
        if ($website->isExpired() || $website->is_expired) {
            return view('website.expired', compact('website'));
        }

        $settings = $website->settings;
        if (!$settings) {
            return true; // No restrictions if no settings
        }

        // Check IP whitelist
        if ($settings->ip_whitelist && count($settings->ip_whitelist) > 0) {
            $clientIp = $request->ip();
            if (!in_array($clientIp, $settings->ip_whitelist)) {
                abort(403, 'Access denied. Your IP address is not whitelisted.');
            }
        }

        // Check maintenance mode
        if ($settings->maintenance_mode) {
            // Check if password is required
            if ($settings->maintenance_password) {
                // Check if password was submitted
                if ($request->has('maintenance_password')) {
                    if ($request->input('maintenance_password') === $settings->maintenance_password) {
                        // Store in session for this visit
                        session(["website_access_{$website->id}" => true]);
                    } else {
                        return view('website.maintenance', compact('website'))
                            ->with('error', 'Invalid password');
                    }
                } else {
                    // Check if already authenticated via session
                    if (!session("website_access_{$website->id}")) {
                        return view('website.maintenance', compact('website'));
                    }
                }
            } else {
                return view('website.maintenance', compact('website'));
            }
        }

        return true; // Access granted
    }

    /**
     * Handle password submission for maintenance mode.
     */
    public function submitPassword(Request $request, string $subdomain)
    {
        $website = Website::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->with('settings')
            ->first();

        if (!$website || !$website->settings || !$website->settings->maintenance_mode) {
            return redirect('/');
        }

        $password = $request->input('maintenance_password');
        if ($password === $website->settings->maintenance_password) {
            session(["website_access_{$website->id}" => true]);
            return redirect('/');
        }

        return back()->with('error', 'Invalid password');
    }
}
