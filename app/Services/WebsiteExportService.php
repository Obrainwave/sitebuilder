<?php

namespace App\Services;

use App\Models\Backup;
use App\Models\Website;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ZipArchive;

class WebsiteExportService
{
    protected string $backupPath;

    public function __construct()
    {
        $this->backupPath = storage_path('app/backups');
        
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    /**
     * Export a website (data + media).
     *
     * @param Website $website
     * @return Backup|null
     */
    public function exportWebsite(Website $website): ?Backup
    {
        $backup = Backup::create([
            'type' => 'website',
            'name' => 'Website Export: ' . $website->name,
            'website_id' => $website->id,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        try {
            $filename = 'website_' . $website->id . '_' . Str::slug($website->name) . '_' . now()->format('Y-m-d_His') . '.zip';
            $filepath = $this->backupPath . '/' . $filename;

            $zip = new ZipArchive();
            if ($zip->open($filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception("Failed to create ZIP archive");
            }

            // Export website data as JSON
            $websiteData = $this->getWebsiteData($website);
            $zip->addFromString('website_data.json', json_encode($websiteData, JSON_PRETTY_PRINT));

            // Export website media files
            $this->addWebsiteMedia($zip, $website);

            $zip->close();

            if (!file_exists($filepath)) {
                throw new \Exception("Export file was not created");
            }

            $size = filesize($filepath);
            
            $backup->update([
                'filename' => $filename,
                'path' => $filepath,
                'size' => $size,
                'status' => 'completed',
                'metadata' => [
                    'website_id' => $website->id,
                    'website_name' => $website->name,
                    'exported_at' => now()->toIso8601String(),
                ],
            ]);

            return $backup;
        } catch (\Exception $e) {
            $backup->update([
                'status' => 'failed',
                'metadata' => ['error' => $e->getMessage()],
            ]);
            
            \Log::error('Website export failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get all website data.
     */
    protected function getWebsiteData(Website $website): array
    {
        $website->load(['user', 'theme', 'settings', 'forms', 'pageContent', 'seoMetadata']);

        return [
            'website' => $website->toArray(),
            'page_content' => $website->pageContent->toArray(),
            'seo_metadata' => $website->seoMetadata->toArray(),
            'forms' => $website->forms->map(function ($form) {
                return $form->toArray();
            })->toArray(),
            'settings' => $website->settings ? $website->settings->toArray() : null,
            'exported_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Add website media files to ZIP.
     */
    protected function addWebsiteMedia(ZipArchive $zip, Website $website): void
    {
        $mediaPaths = [];

        // Get banner images from page content
        foreach ($website->pageContent as $pageContent) {
            if ($pageContent->banner_image) {
                $mediaPaths[] = $pageContent->banner_image;
            }
            
            if ($pageContent->content_blocks) {
                foreach ($pageContent->content_blocks as $block) {
                    if ($block['type'] === 'image' && isset($block['content'])) {
                        $mediaPaths[] = $block['content'];
                    }
                }
            }
        }

        // Get form submission files
        foreach ($website->forms as $form) {
            foreach ($form->submissions as $submission) {
                if ($submission->data) {
                    foreach ($submission->data as $value) {
                        if (is_string($value) && str_starts_with($value, 'form-submissions/')) {
                            $mediaPaths[] = $value;
                        }
                    }
                }
            }
        }

        // Get SEO OG images
        foreach ($website->seoMetadata as $seo) {
            if ($seo->og_image) {
                $mediaPaths[] = $seo->og_image;
            }
        }

        // Add files to ZIP
        $storagePath = storage_path('app/public');
        foreach ($mediaPaths as $mediaPath) {
            $fullPath = $storagePath . '/' . $mediaPath;
            if (file_exists($fullPath)) {
                $zip->addFile($fullPath, 'media/' . $mediaPath);
            }
        }
    }
}
