<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreThemeRequest;
use App\Http\Requests\Admin\UpdateThemeRequest;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ThemeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $themes = Theme::with('creator')
            ->latest()
            ->paginate(15);

        return view('admin.themes.index', compact('themes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.themes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreThemeRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['created_by'] = auth()->id();

        // Handle preview image upload
        if ($request->hasFile('preview_image')) {
            $data['preview_image'] = $request->file('preview_image')->store('themes/previews', 'public');
        }

        $theme = Theme::create($data);

        // Create theme directory structure
        $this->createThemeDirectory($theme);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Theme $theme)
    {
        $theme->load(['creator', 'pages', 'websites']);
        return view('admin.themes.show', compact('theme'));
    }

    /**
     * Sync theme pages from blade files.
     */
    public function syncPages(Theme $theme)
    {
        $themeService = app(\App\Services\ThemeService::class);
        $themeService->syncThemePages($theme);

        return redirect()->route('admin.themes.pages.index', $theme)
            ->with('success', 'Theme pages synced successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Theme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateThemeRequest $request, Theme $theme)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        // Handle preview image upload
        if ($request->hasFile('preview_image')) {
            // Delete old image
            if ($theme->preview_image) {
                Storage::disk('public')->delete($theme->preview_image);
            }
            $data['preview_image'] = $request->file('preview_image')->store('themes/previews', 'public');
        }

        $theme->update($data);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Theme $theme)
    {
        // Check if theme is in use
        if ($theme->websites()->count() > 0) {
            return redirect()->route('admin.themes.index')
                ->with('error', 'Cannot delete theme that is in use by websites.');
        }

        // Delete preview image
        if ($theme->preview_image) {
            Storage::disk('public')->delete($theme->preview_image);
        }

        // Delete theme directory
        $this->deleteThemeDirectory($theme);

        $theme->delete();

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme deleted successfully.');
    }

    /**
     * Toggle theme active status.
     */
    public function toggleActive(Theme $theme)
    {
        $theme->update(['is_active' => !$theme->is_active]);

        return redirect()->back()
            ->with('success', 'Theme status updated successfully.');
    }

    /**
     * Create theme directory structure.
     */
    private function createThemeDirectory(Theme $theme)
    {
        $themePath = resource_path("views/themes/{$theme->category_slug}/{$theme->slug}");
        
        if (!is_dir($themePath)) {
            mkdir($themePath, 0755, true);
        }

        // Create a default home.blade.php file
        $defaultHome = <<<'BLADE'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $themePage = $theme->pages()->where('slug', 'home')->first();
    @endphp
    @include('components.seo-meta', ['seoMetadata' => $seoMetadata ?? null, 'website' => $website ?? null, 'page' => $themePage ?? null])
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="min-h-screen bg-gray-50">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <h1 class="text-2xl font-bold text-gray-900">{{ $website->name ?? 'Website' }}</h1>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if(isset($pageContent) && $pageContent->banner_image)
                <div class="mb-8">
                    <img src="{{ asset('storage/' . $pageContent->banner_image) }}" alt="Banner" class="w-full h-64 object-cover rounded-lg">
                </div>
            @endif

            @if(isset($pageContent) && $pageContent->banner_text)
                <div class="mb-8">
                    <p class="text-lg text-gray-700">{{ $pageContent->banner_text }}</p>
                </div>
            @endif

            <div class="prose max-w-none">
                @if(isset($contentBlocks))
                    @foreach($contentBlocks as $block)
                        <div class="mb-6">
                            {!! $block['content'] ?? '' !!}
                        </div>
                    @endforeach
                @endif
            </div>
        </main>
    </div>
</body>
</html>
BLADE;

        file_put_contents("{$themePath}/home.blade.php", $defaultHome);
    }

    /**
     * Delete theme directory.
     */
    private function deleteThemeDirectory(Theme $theme)
    {
        $themePath = resource_path("views/themes/{$theme->category_slug}/{$theme->slug}");
        
        if (is_dir($themePath)) {
            $this->deleteDirectory($themePath);
        }
    }

    /**
     * Recursively delete directory.
     */
    private function deleteDirectory($dir)
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
        }

        rmdir($dir);
    }
}
