<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\ThemePage;
use App\Models\Website;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    /**
     * Show navigation management page.
     */
    public function index(Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $theme = $website->theme;
        $pages = $theme->pages()
            ->where('menu_visible', true)
            ->orderBy('default_order')
            ->get();

        $settings = $website->settings;

        return view('website.navigation.index', compact('website', 'pages', 'settings'));
    }

    /**
     * Update navigation order and visibility.
     */
    public function updateOrder(Request $request, Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'pages' => ['required', 'array'],
            'pages.*.id' => ['required', 'exists:theme_pages,id'],
            'pages.*.order' => ['required', 'integer'],
            'pages.*.menu_visible' => ['sometimes', 'boolean'],
        ]);

        foreach ($request->pages as $pageData) {
            ThemePage::where('id', $pageData['id'])
                ->where('theme_id', $website->theme_id)
                ->update([
                    'default_order' => $pageData['order'],
                    'menu_visible' => isset($pageData['menu_visible']) ? (bool)$pageData['menu_visible'] : true,
                ]);
        }

        return redirect()->back()
            ->with('success', 'Navigation updated successfully.');
    }

    /**
     * Set homepage.
     */
    public function setHomepage(Request $request, Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'homepage_slug' => ['required', 'string', 'exists:theme_pages,slug'],
        ]);

        $settings = $website->settings ?? WebsiteSetting::create(['website_id' => $website->id]);
        $settings->update(['homepage_slug' => $request->homepage_slug]);

        return redirect()->back()
            ->with('success', 'Homepage updated successfully.');
    }
}
