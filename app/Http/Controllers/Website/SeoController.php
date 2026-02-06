<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\SeoMetadata;
use App\Models\ThemePage;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SeoController extends Controller
{
    /**
     * Display SEO settings for a specific page.
     */
    public function edit(Website $website, ThemePage $page)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure page belongs to website's theme
        if ($page->theme_id !== $website->theme_id) {
            abort(404);
        }

        $seoMetadata = SeoMetadata::firstOrNew([
            'website_id' => $website->id,
            'theme_page_id' => $page->id,
        ]);

        return view('website.seo.edit', compact('website', 'page', 'seoMetadata'));
    }

    /**
     * Update SEO settings for a specific page.
     */
    public function update(Request $request, Website $website, ThemePage $page)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure page belongs to website's theme
        if ($page->theme_id !== $website->theme_id) {
            abort(404);
        }

        $validated = $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'keywords' => 'nullable|string|max:500',
            'canonical_url' => 'nullable|url|max:500',
            'og_image' => 'nullable|image|max:2048',
            'indexable' => 'boolean',
        ]);

        // Handle OG image upload
        if ($request->hasFile('og_image')) {
            $path = $request->file('og_image')->store('seo/og-images/' . $website->id, 'public');
            $validated['og_image'] = $path;

            // Delete old image if exists
            $existing = SeoMetadata::where('website_id', $website->id)
                ->where('theme_page_id', $page->id)
                ->first();
            if ($existing && $existing->og_image) {
                Storage::disk('public')->delete($existing->og_image);
            }
        }

        SeoMetadata::updateOrCreate(
            [
                'website_id' => $website->id,
                'theme_page_id' => $page->id,
            ],
            $validated
        );

        return redirect()->route('website.pages.index', $website)
            ->with('success', 'SEO settings updated successfully.');
    }

    /**
     * Generate sitemap for a website.
     */
    public function sitemap(Website $website)
    {
        if (!$website->theme) {
            abort(404);
        }

        $pages = $website->theme->pages()
            ->where('menu_visible', true)
            ->orderBy('default_order')
            ->get();

        $urls = [];
        $baseUrl = 'https://' . $website->subdomain . '.yourdomain.com';

        foreach ($pages as $page) {
            $seoMetadata = SeoMetadata::where('website_id', $website->id)
                ->where('theme_page_id', $page->id)
                ->first();

            // Skip if page is set to noindex
            if ($seoMetadata && !$seoMetadata->indexable) {
                continue;
            }

            // Get page content to check if published
            $pageContent = $website->pageContent()
                ->where('theme_page_id', $page->id)
                ->first();

            // Skip if page content exists but is not published
            if ($pageContent && !$pageContent->is_published) {
                continue;
            }

            $slug = $page->slug === 'home' ? '' : $page->slug;
            $url = $baseUrl . ($slug ? '/' . $slug : '');
            $urls[] = [
                'loc' => $url,
                'lastmod' => $seoMetadata ? $seoMetadata->updated_at->toAtomString() : ($pageContent ? $pageContent->updated_at->toAtomString() : $page->updated_at->toAtomString()),
                'changefreq' => 'weekly',
                'priority' => $page->slug === 'home' ? '1.0' : '0.8',
            ];
        }

        $xml = view('website.seo.sitemap', ['urls' => $urls])->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Generate robots.txt for a website.
     */
    public function robots(Website $website)
    {
        $settings = $website->settings;
        $disallowPaths = [];

        // Add maintenance mode check
        if ($settings && $settings->maintenance_mode) {
            $robots = "User-agent: *\nDisallow: /\n";
        } else {
            // Get pages that should not be indexed
            $noindexPages = SeoMetadata::where('website_id', $website->id)
                ->where('indexable', false)
                ->with('themePage')
                ->get();

            foreach ($noindexPages as $seo) {
                if ($seo->themePage) {
                    $slug = $seo->themePage->slug === 'home' ? '' : $seo->themePage->slug;
                    $disallowPaths[] = $slug ? '/' . $slug : '/';
                }
            }

            $robots = "User-agent: *\n";
            
            if (!empty($disallowPaths)) {
                foreach ($disallowPaths as $path) {
                    $robots .= "Disallow: {$path}\n";
                }
            }

            $robots .= "\nSitemap: https://{$website->subdomain}.yourdomain.com/sitemap.xml\n";
        }

        return response($robots, 200)
            ->header('Content-Type', 'text/plain');
    }
}
