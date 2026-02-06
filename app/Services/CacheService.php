<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CacheService
{
    /**
     * Cache duration in seconds.
     */
    protected int $defaultCacheDuration = 3600; // 1 hour

    /**
     * Get cached website page content.
     *
     * @param int $websiteId
     * @param int $themePageId
     * @return mixed
     */
    public function getPageContent(int $websiteId, int $themePageId)
    {
        $key = "website:{$websiteId}:page:{$themePageId}:content";
        
        return Cache::remember($key, $this->defaultCacheDuration, function () use ($websiteId, $themePageId) {
            return DB::table('page_content')
                ->where('website_id', $websiteId)
                ->where('theme_page_id', $themePageId)
                ->first();
        });
    }

    /**
     * Get cached website settings.
     *
     * @param int $websiteId
     * @return mixed
     */
    public function getWebsiteSettings(int $websiteId)
    {
        $key = "website:{$websiteId}:settings";
        
        return Cache::remember($key, $this->defaultCacheDuration, function () use ($websiteId) {
            return DB::table('website_settings')
                ->where('website_id', $websiteId)
                ->first();
        });
    }

    /**
     * Get cached theme data.
     *
     * @param int $themeId
     * @return mixed
     */
    public function getTheme(int $themeId)
    {
        $key = "theme:{$themeId}";
        
        return Cache::remember($key, $this->defaultCacheDuration * 24, function () use ($themeId) {
            return DB::table('themes')
                ->where('id', $themeId)
                ->first();
        });
    }

    /**
     * Get cached theme pages.
     *
     * @param int $themeId
     * @return mixed
     */
    public function getThemePages(int $themeId)
    {
        $key = "theme:{$themeId}:pages";
        
        return Cache::remember($key, $this->defaultCacheDuration * 24, function () use ($themeId) {
            return DB::table('theme_pages')
                ->where('theme_id', $themeId)
                ->orderBy('default_order')
                ->get();
        });
    }

    /**
     * Clear cache for a website.
     *
     * @param int $websiteId
     */
    public function clearWebsiteCache(int $websiteId): void
    {
        $patterns = [
            "website:{$websiteId}:*",
        ];

        // Clear specific keys
        Cache::forget("website:{$websiteId}:settings");
        
        // Clear page content cache (we'll need to get all pages)
        $pages = DB::table('page_content')
            ->where('website_id', $websiteId)
            ->pluck('theme_page_id');
            
        foreach ($pages as $themePageId) {
            Cache::forget("website:{$websiteId}:page:{$themePageId}:content");
        }
    }

    /**
     * Clear cache for a theme.
     *
     * @param int $themeId
     */
    public function clearThemeCache(int $themeId): void
    {
        Cache::forget("theme:{$themeId}");
        Cache::forget("theme:{$themeId}:pages");
    }

    /**
     * Clear all cache.
     */
    public function clearAll(): void
    {
        Cache::flush();
    }
}
