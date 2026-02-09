<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePageContentRequest;
use App\Models\PageContent;
use App\Models\ThemePage;
use App\Models\Website;
use App\Services\FileSecurityService;
use App\Services\ImageOptimizationService;
use App\Services\CacheService;
use App\Services\PageSectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageContentController extends Controller
{
    /**
     * Display pages for a website.
     */
    public function index(Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $theme = $website->theme;
        $pages = $theme->pages()->orderBy('default_order')->get();
        
        // Get page content for each page
        $pagesWithContent = $pages->map(function ($page) use ($website) {
            $pageContent = PageContent::where('website_id', $website->id)
                ->where('theme_page_id', $page->id)
                ->first();
            
            return [
                'page' => $page,
                'content' => $pageContent,
            ];
        });

        return view('website.pages.index', compact('website', 'pagesWithContent'));
    }

    /**
     * Show the form for editing page content.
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

        $pageContent = PageContent::where('website_id', $website->id)
            ->where('theme_page_id', $page->id)
            ->first();

        $sectionService = new PageSectionService();
        $sections = $sectionService->getPageSections($page);
        
        // Get current section values or use defaults
        $sectionValues = $pageContent ? ($pageContent->sections ?? []) : [];
        $sectionValues = $sectionService->mergeWithDefaults($page, $sectionValues);

        if (!$pageContent) {
            // Create default page content with section defaults
            $pageContent = PageContent::create([
                'website_id' => $website->id,
                'theme_page_id' => $page->id,
                'content_blocks' => [],
                'sections' => $sectionValues,
                'is_published' => true,
            ]);
        }

        // Use section-based editor if sections are defined, otherwise use legacy editor
        if (!empty($sections)) {
            return view('website.pages.edit-sections', compact('website', 'page', 'pageContent', 'sections', 'sectionValues'));
        }
        
        return view('website.pages.edit', compact('website', 'page', 'pageContent'));
    }

    /**
     * Update page content.
     */
    public function update(UpdatePageContentRequest $request, Website $website, ThemePage $page)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $pageContent = PageContent::where('website_id', $website->id)
            ->where('theme_page_id', $page->id)
            ->firstOrNew([
                'website_id' => $website->id,
                'theme_page_id' => $page->id,
            ]);

        $data = $request->validated();
        $fileSecurity = new FileSecurityService();
        $imageOptimizer = new ImageOptimizationService();
        $cacheService = new CacheService();
        $sectionService = new PageSectionService();
        
        // Process sections
        $sections = $sectionService->getPageSections($page);
        $sectionData = [];
        
        foreach ($sections as $section) {
            foreach ($section['fields'] as $field) {
                $key = $field['key'];
                
                // Handle image uploads
                if ($field['type'] === 'image') {
                    if ($request->hasFile("sections.{$key}")) {
                        $file = $request->file("sections.{$key}");
                        
                        // Security scan
                        $scanResult = $fileSecurity->scanFile($file, 'image');
                        if ($scanResult['safe']) {
                            // Delete old image if exists (only if it's a stored file, not default)
                            $oldValue = $pageContent->sections[$key] ?? null;
                            if ($oldValue && str_starts_with($oldValue, 'websites/')) {
                                Storage::disk('public')->delete($oldValue);
                            }
                            
                            // Optimize and store
                            $optimizedPath = $imageOptimizer->optimizeAndStore($file, 'websites/sections', 'public', [
                                'maxWidth' => 1920,
                                'maxHeight' => 1080,
                                'quality' => 85,
                            ]);
                            
                            if ($optimizedPath) {
                                $sectionData[$key] = $optimizedPath;
                                $imageOptimizer->createThumbnail($optimizedPath, 'public', 300, 300);
                            }
                        } else {
                            return back()->withErrors(["sections.{$key}" => $scanResult['message']])->withInput();
                        }
                    } else {
                        // Keep existing value or use default
                        $currentValue = $request->input("sections_current.{$key}");
                        if ($currentValue) {
                            $sectionData[$key] = $currentValue;
                        } else {
                            $sectionData[$key] = $pageContent->sections[$key] ?? ($field['default'] ?? null);
                        }
                    }

                } elseif ($field['type'] === 'media') {
                    if ($request->hasFile("sections.{$key}")) {
                        $file = $request->file("sections.{$key}");
                        
                        // Security scan
                        $scanResult = $fileSecurity->scanFile($file, 'media');
                        if ($scanResult['safe']) {
                            // Delete old file if exists
                            $oldValue = $pageContent->sections[$key] ?? null;
                            if ($oldValue && str_starts_with($oldValue, 'websites/')) {
                                Storage::disk('public')->delete($oldValue);
                            }
                            
                            $mimeType = $file->getMimeType();
                            if (str_starts_with($mimeType, 'video/')) {
                                // Store video directly without optimization
                                $path = $file->store('websites/sections', 'public');
                                if ($path) {
                                    $sectionData[$key] = $path;
                                }
                            } else {
                                // Optimize and store image
                                $optimizedPath = $imageOptimizer->optimizeAndStore($file, 'websites/sections', 'public', [
                                    'maxWidth' => 1920,
                                    'maxHeight' => 1080,
                                    'quality' => 85,
                                ]);
                                
                                if ($optimizedPath) {
                                    $sectionData[$key] = $optimizedPath;
                                    $imageOptimizer->createThumbnail($optimizedPath, 'public', 300, 300);
                                }
                            }
                        } else {
                            return back()->withErrors(["sections.{$key}" => $scanResult['message']])->withInput();
                        }
                    } else {
                        // Keep existing value or use default
                        $currentValue = $request->input("sections_current.{$key}");
                        if ($currentValue) {
                            $sectionData[$key] = $currentValue;
                        } else {
                            $sectionData[$key] = $pageContent->sections[$key] ?? ($field['default'] ?? null);
                        }
                    }
                } elseif ($request->has("sections.{$key}")) {
                    // Handle text, textarea, color fields
                    $value = $request->input("sections.{$key}");
                    if ($value !== null && $value !== '') {
                        $sectionData[$key] = $value;
                    } else {
                        // Use default if empty
                        $sectionData[$key] = $field['default'] ?? null;
                    }
                } else {
                    // Keep existing value or use default
                    $sectionData[$key] = $pageContent->sections[$key] ?? ($field['default'] ?? null);
                }
            }
        }
        
        $data['sections'] = $sectionData;

        // Handle banner image upload (for backward compatibility)
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            
            // Security scan
            $scanResult = $fileSecurity->scanFile($file, 'image');
            if (!$scanResult['safe']) {
                return back()->withErrors(['banner_image' => $scanResult['message']])->withInput();
            }
            
            // Delete old image
            if ($pageContent->banner_image) {
                Storage::disk('public')->delete($pageContent->banner_image);
            }
            
            // Optimize and store
            $optimizedPath = $imageOptimizer->optimizeAndStore($file, 'websites/banners', 'public', [
                'maxWidth' => 1920,
                'maxHeight' => 1080,
                'quality' => 85,
            ]);
            
            if ($optimizedPath) {
                $data['banner_image'] = $optimizedPath;
                // Create thumbnail
                $imageOptimizer->createThumbnail($optimizedPath, 'public', 300, 200);
            }
        }

        // Process content blocks
        if ($request->has('content_blocks')) {
            $blocks = [];
            foreach ($request->content_blocks as $index => $block) {
                // Handle image uploads in content blocks
                if ($block['type'] === 'image') {
                    if ($request->hasFile("content_blocks.{$index}.image_file")) {
                        $file = $request->file("content_blocks.{$index}.image_file");
                        
                        // Security scan
                        $scanResult = $fileSecurity->scanFile($file, 'image');
                        if (!$scanResult['safe']) {
                            continue; // Skip this block if file is unsafe
                        }
                        
                        // Delete old image if exists
                        if (isset($block['content']) && !empty($block['content'])) {
                            Storage::disk('public')->delete($block['content']);
                        }
                        
                        // Optimize and store
                        $optimizedPath = $imageOptimizer->optimizeAndStore($file, 'websites/content', 'public', [
                            'maxWidth' => 1920,
                            'maxHeight' => 1080,
                            'quality' => 85,
                        ]);
                        
                        if ($optimizedPath) {
                            $block['content'] = $optimizedPath;
                            // Create thumbnail
                            $imageOptimizer->createThumbnail($optimizedPath, 'public', 300, 300);
                        }
                    } elseif (!isset($block['content']) || empty($block['content'])) {
                        continue; // Skip if no image provided and no existing image
                    }
                    // If no new file but content exists, keep existing image
                }
                
                // Only add block if it has content
                if (isset($block['content']) && !empty($block['content'])) {
                    $blocks[] = [
                        'type' => $block['type'],
                        'content' => $block['content'],
                        'order' => $block['order'] ?? $index,
                    ];
                }
            }
            $data['content_blocks'] = $blocks;
        }

        $data['is_published'] = $request->has('is_published');
        $data['block_order'] = 0;

        $pageContent->fill($data);
        $pageContent->save();

        // Clear cache for this website
        $cacheService->clearWebsiteCache($website->id);

        return redirect()->route('website.pages.index', $website)
            ->with('success', 'Page content updated successfully.');
    }

    /**
     * Reorder content blocks.
     */
    public function reorderBlocks(Request $request, Website $website, ThemePage $page)
    {
        $request->validate([
            'blocks' => ['required', 'array'],
            'blocks.*.id' => ['required', 'integer'],
            'blocks.*.order' => ['required', 'integer'],
        ]);

        $pageContent = PageContent::where('website_id', $website->id)
            ->where('theme_page_id', $page->id)
            ->first();

        if ($pageContent) {
            $blocks = $pageContent->content_blocks ?? [];
            
            foreach ($request->blocks as $blockData) {
                $index = $blockData['id'];
                if (isset($blocks[$index])) {
                    $blocks[$index]['order'] = $blockData['order'];
                }
            }

            // Sort blocks by order
            usort($blocks, function ($a, $b) {
                return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
            });

            $pageContent->update(['content_blocks' => $blocks]);
        }

        return response()->json(['success' => true]);
    }
}
