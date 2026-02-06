<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreThemePageRequest;
use App\Models\Theme;
use App\Models\ThemePage;
use Illuminate\Http\Request;

class ThemePageController extends Controller
{
    /**
     * Display pages for a theme.
     */
    public function index(Theme $theme)
    {
        $pages = $theme->pages()->orderBy('default_order')->get();
        return view('admin.themes.pages.index', compact('theme', 'pages'));
    }

    /**
     * Show the form for creating a new page.
     */
    public function create(Theme $theme)
    {
        return view('admin.themes.pages.create', compact('theme'));
    }

    /**
     * Store a newly created page.
     */
    public function store(StoreThemePageRequest $request, Theme $theme)
    {
        $data = $request->validated();
        $data['theme_id'] = $theme->id;
        $data['menu_visible'] = $request->has('menu_visible');
        $data['default_order'] = $data['default_order'] ?? 0;

        ThemePage::create($data);

        // Create the actual blade file if it doesn't exist
        $this->createPageBladeFile($theme, $data['slug']);

        return redirect()->route('admin.themes.pages.index', $theme)
            ->with('success', 'Page created successfully.');
    }

    /**
     * Show the form for editing a page.
     */
    public function edit(Theme $theme, ThemePage $page)
    {
        return view('admin.themes.pages.edit', compact('theme', 'page'));
    }

    /**
     * Update the page.
     */
    public function update(Request $request, Theme $theme, ThemePage $page)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'menu_visible' => ['sometimes', 'boolean'],
            'default_order' => ['nullable', 'integer', 'min:0'],
            'page_type' => ['required', 'string', 'in:page,blog,landing'],
        ]);

        $page->update([
            'title' => $request->title,
            'menu_visible' => $request->has('menu_visible'),
            'default_order' => $request->default_order ?? 0,
            'page_type' => $request->page_type,
        ]);

        return redirect()->route('admin.themes.pages.index', $theme)
            ->with('success', 'Page updated successfully.');
    }

    /**
     * Remove the page.
     */
    public function destroy(Theme $theme, ThemePage $page)
    {
        $page->delete();
        return redirect()->route('admin.themes.pages.index', $theme)
            ->with('success', 'Page deleted successfully.');
    }

    /**
     * Update page order.
     */
    public function updateOrder(Request $request, Theme $theme)
    {
        $request->validate([
            'pages' => ['required', 'array'],
            'pages.*.id' => ['required', 'exists:theme_pages,id'],
            'pages.*.order' => ['required', 'integer'],
        ]);

        foreach ($request->pages as $pageData) {
            ThemePage::where('id', $pageData['id'])
                ->where('theme_id', $theme->id)
                ->update(['default_order' => $pageData['order']]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Create blade file for the page.
     */
    private function createPageBladeFile(Theme $theme, string $slug)
    {
        $themePath = resource_path("views/themes/{$theme->category_slug}/{$theme->slug}");
        $filePath = "{$themePath}/{$slug}.blade.php";

        if (!file_exists($filePath)) {
            $defaultContent = <<<'BLADE'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $website->name ?? 'Website' }} - {{ $pageContent->themePage->title ?? 'Page' }}</title>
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
                @if(isset($contentBlocks) && is_array($contentBlocks))
                    @foreach($contentBlocks as $block)
                        <div class="mb-6">
                            @if($block['type'] === 'text')
                                <p class="text-gray-700">{{ $block['content'] }}</p>
                            @elseif($block['type'] === 'html')
                                {!! $block['content'] !!}
                            @elseif($block['type'] === 'image')
                                <img src="{{ asset('storage/' . $block['content']) }}" alt="Content Image" class="rounded-lg">
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        </main>
    </div>
</body>
</html>
BLADE;

            if (!is_dir($themePath)) {
                mkdir($themePath, 0755, true);
            }

            file_put_contents($filePath, $defaultContent);
        }
    }
}
