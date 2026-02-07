<?php

namespace App\Services;

use App\Models\Theme;
use App\Models\Website;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class ThemeService
{
    /**
     * Get the view path for a theme page.
     */
    public function getThemeViewPath(Theme $theme, string $pageSlug): string
    {
        return "themes." . strtolower($theme->category_slug) . "." . strtolower($theme->slug) . ".{$pageSlug}";
    }

    /**
     * Check if a theme view exists.
     */
    public function themeViewExists(Theme $theme, string $pageSlug): bool
    {
        $viewPath = $this->getThemeViewPath($theme, $pageSlug);
        return View::exists($viewPath);
    }

    /**
     * Render a theme page.
     */
    public function renderThemePage(Website $website, string $pageSlug, array $data = [])
    {
        $theme = $website->theme;

        if (!$theme) {
            throw new \Exception("Website does not have a theme assigned.");
        }

        $viewPath = $this->getThemeViewPath($theme, $pageSlug);

        if (!View::exists($viewPath)) {
            throw new \Exception("Theme view not found: {$viewPath}");
        }

        // Get page content
        $themePage = $theme->pages()->where('slug', $pageSlug)->first();
        $pageContent = null;
        $contentBlocks = [];

        if ($themePage) {
            $pageContent = $website->pageContent()
                ->where('theme_page_id', $themePage->id)
                ->first();

            if ($pageContent && $pageContent->content_blocks) {
                $contentBlocks = $pageContent->content_blocks;
            }
        }

        // Get SEO metadata
        $seoMetadata = null;
        if ($themePage) {
            $seoMetadata = $website->seoMetadata()
                ->where('theme_page_id', $themePage->id)
                ->first();
        }

        \Log::info('Rendering Theme Page', [
            'theme' => $theme->slug,
            'pageSlug' => $pageSlug,
            'themePageId' => $themePage ? $themePage->id : 'null',
            'pageContentId' => $pageContent ? $pageContent->id : 'null',
            'hasSections' => $pageContent ? isset($pageContent->sections) : 'no content',
            'sectionCount' => $pageContent && isset($pageContent->sections) ? count($pageContent->sections) : 0,
        ]);

        return view($viewPath, array_merge([
            'website' => $website,
            'theme' => $theme,
            'themePage' => $themePage,
            'pageContent' => $pageContent,
            'contentBlocks' => $contentBlocks,
            'seoMetadata' => $seoMetadata,
            'pageSlug' => $pageSlug,
        ], $data));
    }

    /**
     * Get available pages for a theme.
     */
    public function getThemePages(Theme $theme): array
    {
        $themePath = resource_path("views/themes/" . strtolower($theme->category_slug) . "/" . strtolower($theme->slug));
        $pages = [];

        if (is_dir($themePath)) {
            $files = glob("{$themePath}/*.blade.php");
            foreach ($files as $file) {
                $pageSlug = basename($file, '.blade.php');
                $pages[] = [
                    'slug' => $pageSlug,
                    'name' => Str::title(str_replace('-', ' ', $pageSlug)),
                    'exists' => true,
                ];
            }
        }

        return $pages;
    }

    /**
     * Sync theme pages with database.
     */
    public function syncThemePages(Theme $theme): void
    {
        $availablePages = $this->getThemePages($theme);

        foreach ($availablePages as $page) {
            $theme->pages()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['name'],
                    'menu_visible' => true,
                    'default_order' => 0,
                    'page_type' => 'page',
                ]
            );
        }
    }
}
